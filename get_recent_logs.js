function loadRecentLogs() {
  $.ajax({
    url: 'get_recent_logs.php',  // Create this script to fetch recent logs
    method: 'GET',
    success: function(data) {
      let logs = JSON.parse(data);
      let tableBody = $('#recentLogsTable tbody');
      tableBody.empty(); // Clear existing rows

      logs.forEach(function(log) {
        let row = `<tr>
                     <td>${log.unique_id}</td>
                     <td>${log.status}</td>
                     <td>${log.intensity}</td>
                     <td>${log.timestamp}</td>
                   </tr>`;
        tableBody.append(row);
      });
    }
  });
}

// loadRecentLogs();  
setInterval(loadRecentLogs,1000);
