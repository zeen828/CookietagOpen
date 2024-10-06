
<div class="row">
    <div class="col-md-10">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">交易對比對</h3>
            </div>
            <div class="box-body">
                <canvas id="myKLineChart" width="400" height="200"></canvas>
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
    // 取得畫布的上下文
    var ctx = document.getElementById('myKLineChart').getContext('2d');

    // 資料範例
    var data = [
        { t: '2024-10-01', o: 20.5, h: 22.0, l: 19.5, c: 21.0 },
        { t: '2024-10-02', o: 21.0, h: 23.0, l: 20.0, c: 22.5 },
        { t: '2024-10-03', o: 22.5, h: 24.0, l: 21.5, c: 23.0 },
        { t: '2024-10-04', o: 23.0, h: 24.5, l: 22.0, c: 23.5 },
        { t: '2024-10-05', o: 23.5, h: 25.0, l: 22.5, c: 24.0 },
    ];

    // 創建 K 線圖
    var myKLineChart = new Chart(ctx, {
        type: 'candlestick', // 指定圖表類型為 K 線圖
        data: {
            datasets: [{
                label: 'K-Line Chart',
                data: data, // 使用我們定義的 K 線數據
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)'
            }]
        },
        options: {
            scales: {
                x: {
                    type: 'timeseries', // 使用時間軸
                    time: {
                        unit: 'day' // 設定時間單位為天
                    }
                },
                y: {
                    beginAtZero: false // 確保 Y 軸範圍正確，不從 0 開始
                }
            }
        }
    });
</script>