  // Fetch notifications when the dropdown is clicked
  $(document).ready(function(){


    function fetch_notification(){

        $.ajax({
            url: 'fetch_notifications.php',
            type: 'GET',
            success: function (data) {
                // alert(data);
                let notifications = JSON.parse(data);
                let notificationList = $('#notification-list');
                let notificationBadge = $('#notification-badge');
    
                notificationList.html('');  // Clear current notifications
    
                notifications.notifications.forEach(function (notification) {
                    // Initialize variables for short message and badge color
                    let shortMessage = "";
                    let badgeClass = "";
                
                    // Check the status and define corresponding short messages and badge colors
                    if (notification.st_status === "off") {
                        shortMessage = "Light is off";
                        badgeClass = "badge bg-danger"; // Red badge for "off" status
                    } else if (notification.st_status === "low_intensity") {
                        shortMessage = "Low light intensity";
                        badgeClass = "badge bg-warning"; // Yellow badge for "low_intensity" status
                    } else if (notification.st_status === "working") {
                        shortMessage = "Light is working";
                        badgeClass = "badge bg-primary"; // Blue badge for "working" status
                    }
                
                    // Append the formatted notification with a badge and short message
                    notificationList.append(
                        `<a href="notification_details.php?id=${notification.id}" class="dropdown-item mark-as-seen" data-id="${notification.id}">
                            <span class="${badgeClass}">${notification.unique_id}</span> <span me-2">${shortMessage}</span>
                            <span class="float-end text-secondary fs-7">${notification.time_ago}</span>
                        </a>
                        <div class="dropdown-divider"></div>`
                    );
                });
                
    
                notificationBadge.text(notifications.unseen_count);  // Update badge count
                $('#notification-header').text(`New ${notifications.unseen_count} Notifications`);  // Update header
            }
        });

    }

    setInterval(fetch_notification,1000);



  })


// Mark notification as seen when clicked
$(document).on('click', '.mark-as-seen', function (e) {
    e.preventDefault();

    let notificationId = $(this).data('id');
    $.ajax({
        url: 'mark_as_seen.php',
        type: 'POST',
        data: { notification_id: notificationId },
        success: function (data) {
            let unseenCount = JSON.parse(data).unseen_count;
            $('#notification-badge').text(unseenCount);  // Update badge count
        }
    });

    // Redirect to the notification details page
    window.location.href = $(this).attr('href');
});