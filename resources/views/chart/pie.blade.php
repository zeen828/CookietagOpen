
<div class="row">
    <div class="col-md-3">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">24小時內表現</h3>
            </div>
            <div class="box-body">
                <canvas id="pie-chart-1" width="200" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">一週表現</h3>
            </div>
            <div class="box-body">
                <canvas id="pie-chart-2" width="300" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">一月表現</h3>
            </div>
            <div class="box-body">
                <canvas id="pie-chart-3" width="400" height="400"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">歷史表現</h3>
            </div>
            <div class="box-body">
                <canvas id="pie-chart-4" width="400" height="400"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Create pie chart 1
    var data1 = {
        labels: @json($pieChartData1['labels']),
        datasets: [{
            data: @json($pieChartData1['data']),
            backgroundColor: @json($pieChartData1['backgroundColor']),
            hoverBackgroundColor: @json($pieChartData1['hoverBackgroundColor'])
        }]
    };

    var ctx1 = document.getElementById("pie-chart-1").getContext("2d");
    var pieChart1 = new Chart(ctx1, {
        type: 'pie',
        data: data1
    });

    // Create pie chart 2
    var data2 = {
        labels: @json($pieChartData2['labels']),
        datasets: [{
            data: @json($pieChartData2['data']),
            backgroundColor: @json($pieChartData2['backgroundColor']),
            hoverBackgroundColor: @json($pieChartData2['hoverBackgroundColor'])
        }]
    };

    var ctx2 = document.getElementById("pie-chart-2").getContext("2d");
    var pieChart2 = new Chart(ctx2, {
        type: 'pie',
        data: data2
    });

    // Create pie chart 3
    var data3 = {
        labels: @json($pieChartData3['labels']),
        datasets: [{
            data: @json($pieChartData3['data']),
            backgroundColor: @json($pieChartData3['backgroundColor']),
            hoverBackgroundColor: @json($pieChartData3['hoverBackgroundColor'])
        }]
    };

    var ctx3 = document.getElementById("pie-chart-3").getContext("2d");
    var pieChart3 = new Chart(ctx3, {
        type: 'pie',
        data: data3
    });

    // Create pie chart 4
    var data4 = {
        labels: @json($pieChartData4['labels']),
        datasets: [{
            data: @json($pieChartData4['data']),
            backgroundColor: @json($pieChartData4['backgroundColor']),
            hoverBackgroundColor: @json($pieChartData4['hoverBackgroundColor'])
        }]
    };

    var ctx4 = document.getElementById("pie-chart-4").getContext("2d");
    var pieChart4 = new Chart(ctx4, {
        type: 'pie',
        data: data4
    });

</script>
