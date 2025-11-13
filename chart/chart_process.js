$(document).ready(function() {
  let intensityChart; // Declare the chart variable

  // Load statistics (working, low intensity, off)
  function loadStats() {
      $.ajax({
          url: 'chart/get_light_stats.php',  // Create this script to return counts of lights by status
          method: 'GET',
          success: function(data) {
              const stats = JSON.parse(data);
              $('#working-lights').text(stats.working);
              $('#low-intensity-lights').text(stats.low_intensity);
              $('#off-lights').text(stats.off);
          },
          error: function() {
              console.error("Failed to fetch light stats.");
          }
      });
  }

  // Load historical intensity data and render/update chart
  function loadChartData() {
      $.ajax({
          url: 'chart/get_intensity_data.php',  // Create this script to return intensity data over time
          method: 'GET',
          success: function(data) {
              const chartData = JSON.parse(data);
              const ctx = document.getElementById('intensityChart').getContext('2d');

              if (intensityChart) {
                  // Update the existing chart
                  intensityChart.data.labels = chartData.timestamps;
                  intensityChart.data.datasets[0].data = chartData.intensities;
                  intensityChart.update(); // Refresh the chart
              } else {
                  // Create a new chart if it doesn't exist
                  intensityChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: chartData.timestamps,
                        datasets: [{
                            label: 'Intensity',
                            data: chartData.intensities,
                            borderColor: 'rgba(75, 192, 192, 1)',
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            fill: true,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false, // Ensure chart adapts to parent container
                        scales: {
                            x: {
                                title: { display: true, text: 'Timestamp' }
                            },
                            y: {
                                title: { display: true, text: 'Intensity' }
                            }
                        }
                    }
                });
                
              }
          },
          error: function() {
              console.error("Failed to fetch chart data.");
          }
      });
  }

  // Load everything when the page is ready
  loadStats();
  loadChartData();

  // Update stats every 5 seconds
  setInterval(loadStats, 1000);  // 5000 ms = 5 seconds

  // Update chart data every 10 seconds
  setInterval(loadChartData, 1000);  // 10000 ms = 10 seconds
});
