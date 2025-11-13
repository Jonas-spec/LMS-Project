
$(document).ready(function() {
    // Delete button click handler
    $('.delete-btn').on('click', function() {
        var notificationId = $(this).data('id'); // Get notification ID

        // Show SweetAlert confirmation
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'No, cancel!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Proceed with AJAX deletion if confirmed
                $.ajax({
                    url: 'delete_notification.php',  // URL to the delete script
                    type: 'POST',  // Send POST request
                    data: { id: notificationId },  // Send notification ID
                    success: function(response) {
                        if (response.success) {
                            // Show success notification with IziToast
                            iziToast.success({
                                title: 'Deleted',
                                message: 'Notification deleted successfully!',
                                position: 'topRight'
                            });

                            // Remove the row from the table after deletion
                            setTimeout(function() {
                                location.reload(); // Reload the page to update the table
                            }, 2000); // Wait for 2 seconds before reloading
                        } else {
                            // Show error notification with IziToast
                            iziToast.error({
                                title: 'Error',
                                message: 'Failed to delete the notification.',
                                position: 'topRight'
                            });
                        }
                    },
                    error: function() {
                        // Show generic error notification with IziToast
                        iziToast.error({
                            title: 'Error',
                            message: 'An unexpected error occurred.',
                            position: 'topRight'
                        });
                    }
                });
            }
        });
    });
});
