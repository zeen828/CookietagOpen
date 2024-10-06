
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

<!-- <script src="https://cdn.jsdelivr.net/npm/luxon@3.4.4"></script> -->

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Include chartjs-chart-financial 插件 -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-financial"></script>
<!-- Include date-fns 日期適配器 -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns@3.0.0"></script>

<script>
    // 教程: https://www.runoob.com/chartjs/chartjs-line.html

    // var barCount = 60;
    // var initialDateStr = new Date().toUTCString();

    // var barData = new Array(barCount);
    // var lineData = new Array(barCount);

    // getRandomData(initialDateStr);

    // function randomNumber(min, max) {
    //     return Math.random() * (max - min) + min;
    // }

    // function randomBar(target, index, date, lastClose) {
    //     var open = +randomNumber(lastClose * 0.95, lastClose * 1.05).toFixed(2);
    //     var close = +randomNumber(open * 0.95, open * 1.05).toFixed(2);
    //     var high = +randomNumber(Math.max(open, close), Math.max(open, close) * 1.1).toFixed(2);
    //     var low = +randomNumber(Math.min(open, close) * 0.9, Math.min(open, close)).toFixed(2);

    //     if (!target[index]) {
    //         target[index] = {};
    //     }

    //     Object.assign(target[index], {
    //         x: date.valueOf(),
    //         o: open,
    //         h: high,
    //         l: low,
    //         c: close
    //     });

    // }

    // function getRandomData(dateStr) {
    //     var date = luxon.DateTime.fromRFC2822(dateStr);

    //     for (let i = 0; i < barData.length;) {
    //         date = date.plus({days: 1});
    //         if (date.weekday <= 5) {
    //         randomBar(barData, i, date, i === 0 ? 30 : barData[i - 1].c);
    //         lineData[i] = {x: barData[i].x, y: barData[i].c};
    //         i++;
    //         }
    //     }
    // }

    // console.log(barCount);
    // console.log(barData);
    // console.log(lineData);
    // 取得畫布的上下文
    var ctx = document.getElementById('myKLineChart').getContext('2d');

    var lineData = [
        { x: 1728285147000, y: 37.7 },
        { x: 1728286147000, y: 37.5 },
        { x: 1728287147000, y: 37.7 },
        { x: 1728288147000, y: 37.2 },
        { x: 1728289147000, y: 37.8 },
        { x: 1728210147000, y: 37.8 },
    ];

    // 資料範例
    var TestData = [
        {x: 1728285147000, o: 31.94, h: 32.82, l: 30.31, c: 41.4},
        {x: 1728286147000, o: 32.94, h: 32.82, l: 30.31, c: 42.4},
        {x: 1728287147000, o: 33.94, h: 32.82, l: 30.31, c: 43.4},
        {x: 1728288147000, o: 34.94, h: 32.82, l: 30.31, c: 44.4},
        {x: 1728289147000, o: 35.94, h: 32.82, l: 30.31, c: 45.4},
        {x: 1728210147000, o: 36.94, h: 32.82, l: 30.31, c: 46.4},
        // { t: '2024-10-01', o: 20.5, h: 22.0, l: 19.5, c: 21.0 },
        // { t: '2024-10-02', o: 21.0, h: 23.0, l: 20.0, c: 22.5 },
        // { t: '2024-10-03', o: 22.5, h: 24.0, l: 21.5, c: 23.0 },
        // { t: '2024-10-04', o: 23.0, h: 24.5, l: 22.0, c: 23.5 },
        // { t: '2024-10-05', o: 23.5, h: 25.0, l: 22.5, c: 24.0 },
    ];

    // 創建 K 線圖
    var myKLineChart = new Chart(ctx, {
        type: 'candlestick', // 指定圖表類型為 K 線圖
        // data: {
        //     datasets: [{
        //         label: 'K-Line Chart',
        //         data: data, // 使用我們定義的 K 線數據
        //         borderColor: 'rgba(75, 192, 192, 1)',
        //         backgroundColor: 'rgba(75, 192, 192, 0.2)'
        //     }]
        // },
        data: {
            datasets: [
                {
                    label: 'CHRT - Chart.js Corporation',
                    type: 'candlestick',
                    // data: barData,
                    data: TestData,
                },
                // {
                //     label: 'Close price',
                //     type: 'line',
                //     data: lineData,
                //     hidden: true,
                // }

                {
                    label: 'Moving Average Line',
                    data: lineData, // 折線圖的數據
                    type: 'line', // 設置這個 dataset 為折線圖
                    borderColor: 'rgba(255, 99, 132, 1)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    fill: false, // 不填充
                    borderWidth: 2
                }
            ]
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