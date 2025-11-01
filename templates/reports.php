<?php include 'header.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                    <div class="page-header clearfix">
                        <h2 class="pull-left">گزارشات فروش</h2>
                        <a href="../src/reports/export.php?format=pdf" class="btn btn-danger pull-right" style="margin-left: 5px;">خروجی PDF</a>
                        <a href="../src/reports/export.php?format=excel" class="btn btn-success pull-right" style="margin-left: 5px;">خروجی Excel</a>
                        <button id="toggle-view" class="btn btn-info pull-right">نمایش نمودار</button>
                    </div>
                    <?php
                    include '../src/reports/filters.php';
                    ?>
                    <div id="chart-container" style="display: none;">
                        <canvas id="sales-chart"></canvas>
                    </div>
                    <div id="table-container">
                    <?php
                    include '../src/reports/reports.php';
                    ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function(){
            $("#toggle-view").click(function(){
                $("#chart-container, #table-container").toggle();
                if ($("#chart-container").is(":visible")) {
                    $("#toggle-view").text("Show Table");
                    renderChart();
                } else {
                    $("#toggle-view").text("Show Chart");
                }
            });
        });

        function renderChart(){
            // Function to get data from the table and render the chart
            var data = {
                labels: [],
                datasets: [{
                    label: 'Total Pieces Sold',
                    data: [],
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            };

            $("#table-container table tbody tr").each(function(){
                var label = $(this).find("td:eq(3)").text(); // Product Name
                var value = parseInt($(this).find("td:eq(6)").text()); // Total Pieces
                data.labels.push(label);
                data.datasets[0].data.push(value);
            });

            var ctx = document.getElementById('sales-chart').getContext('2d');
            var myChart = new Chart(ctx, {
                type: 'bar',
                data: data,
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }
    </script>
</body>
</html>