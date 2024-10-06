
<div class="row">
    <div class="col-md-10">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">交易對比對</h3>
            </div>
            <div class="box-body">
                <canvas id="candlestickChart{{ $id }}Main"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // 教程: https://www.runoob.com/chartjs/chartjs-line.html
    const ctx{{ $id }}Main = document.getElementById('candlestickChart{{ $id }}Main');
    const config{{ $id }}Main = {
        type: 'bar', // 设置图表类型
        data: {
            labels: ['January', 'February', 'March', 'April', 'May', 'June', 'July'],// 设置 X 轴上对应的标签
            datasets: [
                {
                    label: 'Monthly Sales', // 標籤
                    data: [65, 59, 80, 81, 56, 55, 40], // 柱狀圖數據
                    backgroundColor: [
                        'rgba(255, 99, 132, 0.2)',
                        'rgba(54, 162, 235, 0.2)',
                        'rgba(255, 206, 86, 0.2)',
                        'rgba(75, 192, 192, 0.2)',
                        'rgba(153, 102, 255, 0.2)',
                        'rgba(255, 159, 64, 0.2)',
                        'rgba(255, 99, 132, 0.2)'
                    ],
                    borderColor: [
                        'rgba(255, 99, 132, 1)',
                        'rgba(54, 162, 235, 1)',
                        'rgba(255, 206, 86, 1)',
                        'rgba(75, 192, 192, 1)',
                        'rgba(153, 102, 255, 1)',
                        'rgba(255, 159, 64, 1)',
                        'rgba(255, 99, 132, 1)'
                    ],
                    borderWidth: 1 // 邊框寬度
                }
            ]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true // Y 軸從 0 開始
                }
            }
        }
    };
    const myChart{{ $id }}Main = new Chart(ctx{{ $id }}Main, config{{ $id }}Main);
</script>