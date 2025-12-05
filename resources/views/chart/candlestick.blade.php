
<div class="row">
    <div class="col-md-10">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">布林通道試驗</h3>
            </div>
            <div class="box-body">
                <canvas id="candlestickChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Include chartjs-chart-financial 插件 -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-financial"></script>
<!-- Include date-fns 日期適配器 -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns@3.0.0"></script>

<script>
    // 教程: https://www.runoob.com/chartjs/chartjs-line.html
    const ctx = document.getElementById('candlestickChart');
    // const labels = ['一月份', '二月份', '三月份','四月份', '五月份', '六月份', '七月份'];  // 设置 X 轴上对应的标签
    const labels = @json($xData);  // 设置 X 轴上对应的标签
    const data = {
        labels: labels,
            datasets: [
            // 'rgba(255, 99, 132, 1)',
            // 'rgba(54, 162, 235, 1)',
            // 'rgba(255, 206, 86, 1)',
            // 'rgba(75, 192, 192, 1)',
            // 'rgba(153, 102, 255, 1)',
            // 'rgba(255, 159, 64, 1)'
            {
                // label: '布林上',
                label: @json($bollingerUp['label']),
                // data: [265, 259, 280, 281, 256, 255, 240],
                data: @json($bollingerUp['data']),
                fill: false,
                borderColor: 'rgba(255, 99, 132, 1)', // 设置线的颜色(紅)
                tension: 0.1
            },
            {
                // label: '布林SMA',
                label: @json($bollinger['label']),
                // data: [165, 159, 180, 181, 156, 155, 140],
                data: @json($bollinger['data']),
                fill: false,
                borderColor: 'rgba(255, 206, 86, 1)', // 设置线的颜色(黃)
                tension: 0.1
            },
            {
                // label: '布林下',
                label: @json($bollingerDo['label']),
                // data: [65, 59, 80, 81, 56, 55, 40],
                data: @json($bollingerDo['data']),
                fill: false,
                borderColor: 'rgba(75, 192, 192, 1)', // 设置线的颜色(綠)
                tension: 0.1
            },
            {
                // label: 'SMA',
                label: @json($ma['label']),
                // data: [615, 519, 810, 811, 516, 515, 410],
                data: @json($ma['data']),
                fill: false,
                borderColor: 'rgba(54, 162, 235, 1)', // 设置线的颜色(藍)
                tension: 0.1
            }
        ]
    };
    const config = {
        type: 'line', // 设置图表类型
        data: data,
    };
    const myChart = new Chart(ctx, config);
</script>