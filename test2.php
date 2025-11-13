<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Toggle Switch</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background-color: #f5f5f5; /* Light theme background */
            transition: background-color 0.5s;
        }

        .container {
            position: relative;
        }

        input {
            display: none;
        }

        .switch {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background-color: #ddd; /* Light theme switch background */
            border-radius: 50px;
            position: relative;
            width: 100px;
            height: 50px;
            padding: 5px;
            cursor: pointer;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            transition: background-color 0.5s;
        }

        .pin {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            height: 40px;
            width: 40px;
            border-radius: 50%;
            transition: transform 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 2px solid #ffffff;
            background-color: transparent; /* Transparent background for pin */
        }

        .pin img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: none; /* Hide by default */
        }

        input#switch-on:checked ~ .switch {
            background-color: #4caf50; /* Active color for switch */
        }

        input#switch-off:checked ~ .switch {
            background-color: #f44336; /* Inactive color for switch */
        }

        input#switch-on:checked ~ .switch .pin {
            transform: translateX(50px); /* Move the pin to the right */
        }

        input#switch-on:checked ~ .switch .pin-on {
            display: flex; /* Show the green GIF */
        }

        input#switch-off:checked ~ .switch .pin-off {
            display: flex; /* Show the red GIF */
        }

        .pin-on,
        .pin-off {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: none; /* Hide by default */
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .switch {
                width: 80px; /* Smaller switch on smaller screens */
                height: 40px;
            }

            .pin {
                height: 30px;
                width: 30px;
            }
        }

        /* Dark Theme Styles */
        body.dark {
            background-color: #333;
        }

        body.dark .switch {
            background-color: #555; /* Dark theme switch background */
        }

        body.dark input#switch-on:checked ~ .switch {
            background-color: #4caf50; /* Active color for dark theme */
        }

        body.dark input#switch-off:checked ~ .switch {
            background-color: #f44336; /* Inactive color for dark theme */
        }
    </style>
</head>
<body>
    <div class="container">
        <input id="switch-on" type="radio" name="switch" checked="checked"/>
        <input id="switch-off" type="radio" name="switch"/>
        <div class="switch">
            <div class="pin pin-on">
                <img src="green.gif" alt="Green GIF">
            </div>
            <div class="pin pin-off">
                <img src="red.gif" alt="Red GIF">
            </div>
            <label for="switch-on" class="pin"></label>
            <label for="switch-off" class="pin"></label>
        </div>
    </div>

    <script>
        // Example toggle for dark mode
        const toggleTheme = () => {
            document.body.classList.toggle('dark');
        };

        // Uncomment to test dark mode toggle
        // toggleTheme();
    </script>
</body>
</html>
