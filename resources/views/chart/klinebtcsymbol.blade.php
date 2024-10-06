
<div class="row">
    <div class="col-md-10">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">交易對比對</h3>
            </div>
            <div class="box-body">
                <canvas id="candlestickChart{{ $id }}Main"></canvas>
                <canvas id="candlestickChart{{ $id }}Sub"></canvas>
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
        type: 'line', // 设置图表类型
        data: {
            labels: @json($xData),// 设置 X 轴上对应的标签
            datasets: [
                {
                    label: @json($bollingerMain['label']),
                    data: @json($bollingerMain['data']),
                    fill: false,
                    // borderColor: 'rgba(255, 206, 86, 1)', // 设置线的颜色(黃)
                    borderColor: '{{ $bollingerMain['color'] }}',
                    tension: 0.1
                }
            ]
        },
        options: {
            indexAxis: 'x',
        }
    };
    const myChart{{ $id }}Main = new Chart(ctx{{ $id }}Main, config{{ $id }}Main);

    const ctx{{ $id }}Sub = document.getElementById('candlestickChart{{ $id }}Sub');
    const config{{ $id }}Sub = {
        type: 'line', // 设置图表类型
        data: {
            labels: @json($xData),// 设置 X 轴上对应的标签
            datasets: [
                {
                    label: @json($bollingerSub['label']),
                    data: @json($bollingerSub['data']),
                    fill: false,
                    // borderColor: 'rgba(54, 162, 235, 1)', // 设置线的颜色(藍)
                    borderColor: '{{ $bollingerSub['color'] }}',
                    tension: 0.1
                },
                {
                    label: @json($bollingerSubH['label']),
                    data: @json($bollingerSubH['data']),
                    fill: false,
                    // borderColor: 'rgba(255, 99, 132, 1)', // 设置线的颜色
                    borderColor: '{{ $bollingerSubH['color'] }}',
                    tension: 0.1
                },
                {
                    label: @json($bollingerSubL['label']),
                    data: @json($bollingerSubL['data']),
                    fill: false,
                    // borderColor: 'rgba(255, 99, 132, 1)', // 设置线的颜色
                    borderColor: '{{ $bollingerSubL['color'] }}',
                    tension: 0.1
                },
                {
                    label: @json($bollingerOpen['label']),
                    data: @json($bollingerOpen['data']),
                    fill: false,
                    // borderColor: 'rgba(255, 99, 132, 1)', // 设置线的颜色
                    borderColor: '{{ $bollingerOpen['color'] }}',
                    tension: 0.1
                },
                {
                    label: @json($bollingerProfit['label']),
                    data: @json($bollingerProfit['data']),
                    fill: false,
                    // borderColor: 'rgba(255, 99, 132, 1)', // 设置线的颜色
                    borderColor: '{{ $bollingerProfit['color'] }}',
                    tension: 0.1
                },
                {
                    label: @json($bollingerStop['label']),
                    data: @json($bollingerStop['data']),
                    fill: false,
                    // borderColor: 'rgba(255, 99, 132, 1)', // 设置线的颜色
                    borderColor: '{{ $bollingerStop['color'] }}',
                    tension: 0.1
                }
            ]
        },
        options: {
            indexAxis: 'x',
        }
    };
    const myChart{{ $id }}Sub = new Chart(ctx{{ $id }}Sub, config{{ $id }}Sub);
</script>