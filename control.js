$(document).ready(function () {


         // Toggle button handler
         $('#btn').change(function () {
            let status = $(this).is(':checked') ? 'ON' : 'OFF';
            let unique_id = $("#unique_id").val();
            let toggling  = true;


            let data = {
                status:status,
                unique_id:unique_id,
                toggling:toggling
            }
            console.log(JSON.stringify(data));
            
            // AJAX request to PHP for cURL handling
            $.ajax({
                url: 'toggle_light.php',
                type: 'POST',
                data: { switch: status,unique_id : unique_id,toggling:toggling},
                success: function (response) {
                    console.log('Light toggled:', response);
                },
                error: function (xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        });

    function isValidTimeInput(value, max) {
        // Check if the value is an integer, within range, and not negative
        const regex = /^[0-9]{1,2}$/; // Allow only up to 2 digits
        const numValue = parseInt(value, 10);
        return regex.test(value) && numValue >= 0 && numValue <= max;
    }

    function showErrorMessage(message) {
        iziToast.error({
            title: 'Error',
            message: message,
            position: 'topRight',
            timeout: 3000 // Duration in milliseconds
        });
    }

    function validateInputs() {
        const startHour = $('#startHour').val();
        const startMinute = $('#startMinute').val();
        const endHour = $('#endHour').val();
        const endMinute = $('#endMinute').val();

        let isValid = true;

        if (!isValidTimeInput(startHour, 23)) {
            isValid = false;
            showErrorMessage("Start Hour must be an integer between 00 and 23.");
        }

        if (!isValidTimeInput(startMinute, 59)) {
            isValid = false;
            showErrorMessage("Start Minute must be an integer between 00 and 59.");
        }

        if (!isValidTimeInput(endHour, 23)) {
            isValid = false;
            showErrorMessage("End Hour must be an integer between 00 and 23.");
        }

        if (!isValidTimeInput(endMinute, 59)) {
            isValid = false;
            showErrorMessage("End Minute must be an integer between 00 and 59.");
        }

        return isValid;
    }

    $('#saveSettings').click(function (e) {
        e.preventDefault(); // Prevent form submission if inputs are invalid
        if (!validateInputs()) {
            return;
        }

        // Proceed with AJAX request if validation passes
        let startHour = $('#startHour').val().padStart(2, '0'); // Ensure 2-digit format
        let startMinute = $('#startMinute').val().padStart(2, '0');
        let endHour = $('#endHour').val().padStart(2, '0');
        let endMinute = $('#endMinute').val().padStart(2, '0');
        let unique_id = $("#unique_id").val();

        $.ajax({
            url: 'toggle_light.php',
            type: 'POST',
            data: {
                unique_id: unique_id,
                switch: $('#btn').is(':checked') ? 'ON' : 'OFF',
                start_time: startHour + ':' + startMinute,
                end_time: endHour + ':' + endMinute,
                intensity: 0
            },
            success: function (response) {
                iziToast.success({
                    title: 'Success',
                    message: 'Settings saved successfully!',
                    position: 'topRight',
                    timeout: 3000 // Duration in milliseconds
                });
                console.log('Settings saved:', response);
            },
            error: function (xhr, status, error) {
                iziToast.error({
                    title: 'Error',
                    message: 'Failed to save settings.',
                    position: 'topRight',
                    timeout: 3000 // Duration in milliseconds
                });
                console.error('Error:', error);
            }
        });
    });
});
