#include <WiFi.h>
#include <HTTPClient.h>
#include <WebServer.h>
#include <ArduinoJson.h>
#include <esp32-hal-ledc.h> // Include this header for PWM functions

WebServer server(80);  // Set up server on port 80

const char* ssid = "SanTech";
const char* password = "SanTech@IdeasHappen";
const char* serverUrl = "http://192.168.1.85/LMS/update_light_status.php";

const char* unique_id = "SL12";
String getLightSettings = "http://192.168.1.85/LMS/get_light_settings.php?unique_id=" + String(unique_id);

int sensor = 34; // LDR sensor pin
const char* ntpServer = "pool.ntp.org";
const long gmtOffset_sec = 7200;  // Adjust this according to your time zone
const int daylightOffset_sec = 0;
const int redled = 2; // LED pin  

bool ledOn = true;  // Track LED status

// PWM setup
const int pwmFrequency = 5000; // Set frequency (5 kHz)
#define LEDC_TIMER_12_BIT 12

int start_hour = 0;
int start_min = 0;
int end_hour = 0;
int end_min = 0;

void setup() {
    pinMode(redled, OUTPUT);
    digitalWrite(redled, LOW);
    Serial.begin(115200);
    WiFi.begin(ssid, password);

    while (WiFi.status() != WL_CONNECTED) {
        delay(1000);
        Serial.println("Connecting to WiFi...");
    }
    Serial.println("Connected to " + String(ssid) + " WIFI");
    Serial.println(WiFi.localIP());

    // Initialize and get the time from NTP server
    configTime(gmtOffset_sec, daylightOffset_sec, ntpServer);

    // Set up PWM with the new API
    // ledcAttach(redled, pwmFrequency, LEDC_TIMER_12_BIT);
     // Attach the PWM channel to the pin


// Define server route for handling the toggle request
    server.on("/toggle", HTTP_POST, []() {
        String switchStatus = server.arg("switch");
        String unique_id_php = server.arg("unique_id");
        if(unique_id_php  == String(unique_id)){

            if (switchStatus == "ON") {
            digitalWrite(redled, HIGH);  // Turn on LED
                  ledOn = true;  // Set LED on
            server.send(200, "text/plain", "Light ON");
        } else {
             ledOn = false;  // Set LED off
            digitalWrite(redled, LOW);   // Turn off LED
            server.send(200, "text/plain", "Light OFF");
        }

        }
      
    });
    server.begin();


}

void printLocalTime() {
    struct tm timeinfo;
    if (!getLocalTime(&timeinfo)) {
        Serial.println("Failed to obtain time");
        return;
    }
    Serial.println(&timeinfo, "%A, %B %d %Y %H:%M:%S");
}

bool isWithinTimeRange(int start_hour, int start_min, int end_hour, int end_min) {
    struct tm timeinfo;
    if (!getLocalTime(&timeinfo)) {
        Serial.println("Failed to obtain time");
        return false;
    }

    int currentHour = timeinfo.tm_hour;
    int currentMinute = timeinfo.tm_min;

    int currentTimeInMinutes = currentHour * 60 + currentMinute;
    int startTimeInMinutes = start_hour * 60 + start_min;
    int endTimeInMinutes = end_hour * 60 + end_min;

    if (startTimeInMinutes < endTimeInMinutes) {
        return currentTimeInMinutes >= startTimeInMinutes && currentTimeInMinutes <= endTimeInMinutes;
    } else {
        return currentTimeInMinutes >= startTimeInMinutes || currentTimeInMinutes <= endTimeInMinutes;
    }
}

void convertTimeToIntegers(String timeString, int &hour, int &minute) {
    int colonIndex = timeString.indexOf(':');
    if (colonIndex > 0) {
        hour = timeString.substring(0, colonIndex).toInt();
        minute = timeString.substring(colonIndex + 1).toInt();
    }
}

void loop() {

  Serial.print("\nSENSOR DATA: ");
  Serial.print(analogRead(sensor));
  Serial.print("\n\n");




    if (WiFi.status() == WL_CONNECTED) {
        HTTPClient http;
        http.begin(getLightSettings);
        
        int httpResponseCode = http.GET();
        while (httpResponseCode < 0) {
            httpResponseCode = http.GET(); // Retry if there was an error
            Serial.print("sending info error ...");
        }

        String payload = http.getString();
        Serial.println(payload);

        // Parse JSON response
        DynamicJsonDocument doc(1024);
        deserializeJson(doc, payload);

        // float intensity = doc["intensity"];
        String startTime = doc["start_time"];
        String endTime = doc["end_time"];

        convertTimeToIntegers(startTime, start_hour, start_min);
        convertTimeToIntegers(endTime, end_hour, end_min);

        
        // Set the LED intensity (0-255 scale)
        // int ledIntensity = map(intensity, 0, 100, 0, 255);
        // ledcWrite(redled, ledIntensity);
         // Write the PWM duty cycle

        // Serial.print("LED Intensity: ");
        // Serial.println(ledIntensity);

        if (isWithinTimeRange(start_hour, start_min, end_hour, end_min)) {
           if(ledOn){
  digitalWrite(redled, HIGH);
           }

 server.handleClient();  // Handle incoming client requests
            delay(5000);
            int lightIntensity = analogRead(sensor);  // Read LDR value
            lightIntensity =(lightIntensity / 4095.0) * 100;  // Convert to percentage (0% - 100%)
            
            Serial.print("LDR Output Value: ");
            Serial.println(lightIntensity);

            if (WiFi.status() == WL_CONNECTED) {
                HTTPClient http;
                http.begin(serverUrl);
                http.addHeader("Content-Type", "application/x-www-form-urlencoded");
                String postData = "unique_id=SL12&intensity=" + String(lightIntensity);
                
                Serial.println("Sending POST data: " + postData);
                
                int httpResponseCode = http.POST(postData);
                
                if (httpResponseCode > 0) {
                    String response = http.getString();
                    Serial.println(httpResponseCode);
                    Serial.println(response);
                } else {
                    Serial.print("Error on sending POST: ");
                    Serial.println(httpResponseCode);
                }
                
                http.end();
            } else {
                Serial.println("WiFi not connected");
            }
        } else {
            Serial.println("Waiting until " + String(start_hour) + ":" + String(start_min) + " to start sending data...");
// ledcDetach(redled);  
// Detach PWM from the pin
digitalWrite(redled, LOW);  
// Turn off the LED

        }

        printLocalTime();
        delay(10000);  // Wait for 5 seconds before checking again
    }
}
