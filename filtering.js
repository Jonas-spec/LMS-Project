$(window).on('load', function() { 
    // Initialize DataTable and store instance
    var table = $('#example').DataTable({
        "ajax": {
            "url": "retrieve_st_light.php",
            "type": "GET",
            "dataSrc": function(response) {
                console.log("Raw response:", response);
                if (!response.data) {
                    console.error("No data in response:", response);
                    return [];
                }
                console.log("Data received:", response.data);
                return response.data; 
            },
            "error": function(xhr, status, error) {
                console.error("AJAX Error:", status, error);
            }
        },
        "columns": [
            { "data": "id" },
            { "data": "pole_number" },
            { "data": "unique_id" },
            { "data": "status" },
            { "data": "intensity" },
            { "data": "model" },
            {
                "data": null,
                "render": function(data, type, row) {
                    if (row.latitude && row.longitude) {
                        return '<a href="https://www.google.com/maps?q=' + row.latitude + ',' + row.longitude + '" target="_blank">View Location</a>';
                    } else {
                        return 'No Location Available';
                    }
                }
            },
            {
                "data": null,
                "render": function(data, type, row) {
                    return '<a href="control.php?unique_id=' + row.unique_id + '" class="btn btn-sm btn-primary"><i class="fas fa-cog"></i> Control</a>';
                }
            }
        ]
    });
    // Track selected status and intensity range
    var selectedStatus = '';
    var selectedIntensityRange = 50; // Default range value

    // Event listener for the Status dropdown
    $('#statusFilter').on('change', function() {
        selectedStatus = $(this).val();
        table.draw(); // Redraw the table with filtered data
    });

    // Event listener for the Intensity range input
    $('#intensityRange').on('input', function() {
        selectedIntensityRange = $(this).val();
        table.draw(); // Redraw the table with filtered data
    });

    // Custom filtering function based on selected status and intensity range
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
        var rowStatus = data[3]; // Status is in the 4th column
        var rowIntensity = parseFloat(data[4]) || 0; // Intensity is in the 5th column

        // Filter by status
        if (selectedStatus && rowStatus !== selectedStatus) {
            return false;
        }

        // Filter by intensity range
        if (rowIntensity > selectedIntensityRange) {
            return false;
        }

        return true;
    });

         // Initialize Select2 on the Status Filter
  
        // Initialize DataTable and store instance

        // Track selected status and intensity range
        var selectedStatus = '';
        var selectedIntensityRange = 100; // Default range value

        // Event listener for the Status filter (Select2)
        $('#statusFilter').on('change', function() {
            selectedStatus = $(this).val();
            table.draw(); // Redraw the table with filtered data
        });

        // Event listener for the Intensity range input
        $('#intensityRange').on('input', function() {
            selectedIntensityRange = $(this).val();
            table.draw(); // Redraw the table with filtered data
        });

        // Custom filtering function based on selected status and intensity range
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            var rowStatus = data[3]; // Status is in the 4th column
            var rowIntensity = parseFloat(data[4]) || 0; // Intensity is in the 5th column

            // Filter by status
            if (selectedStatus && rowStatus !== selectedStatus) {
                return false;
            }

            // Filter by intensity range
            if (rowIntensity > selectedIntensityRange) {
                return false;
            }

            return true;
        });
    });