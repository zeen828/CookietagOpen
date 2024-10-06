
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
<!-- Include chartjs-chart-financial 插件 -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-chart-financial"></script>
<!-- Include date-fns 日期適配器 -->
<script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns@3.0.0"></script>

<script>
    // 教程: https://www.runoob.com/chartjs/chartjs-line.html
    const ctx{{ $id }}Main = document.getElementById('candlestickChart{{ $id }}Main');
    const config{{ $id }}Main = {
        type: 'candlestick', // 设置图表类型
        data: {
            datasets: [
                {
                    label: @json($bollingerMain['label']),
                    type: 'candlestick',
                    data: @json($bollingerMain['data']),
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
        type: 'candlestick', // 设置图表类型
        data: {
            datasets: [
                {
                    label: @json($bollingerSub['label']),
                    type: 'candlestick',
                    data: @json($bollingerSub['data']),
                },
                // {
                //     label: @json($bollingerSubH['label']),
                //     type: 'line',
                //     data: @json($bollingerSubH['data']),
                //     fill: false,
                //     // borderColor: 'rgba(255, 99, 132, 1)', // 设置线的颜色
                //     borderColor: '{{ $bollingerSubH['color'] }}',
                //     tension: 0.1
                // },
                // {
                //     label: @json($bollingerSubL['label']),
                //     type: 'line',
                //     data: @json($bollingerSubL['data']),
                //     fill: false,
                //     // borderColor: 'rgba(255, 99, 132, 1)', // 设置线的颜色
                //     borderColor: '{{ $bollingerSubL['color'] }}',
                //     tension: 0.1
                // },
                {
                    label: @json($bollingerOpen['label']),
                    type: 'line',
                    data: @json($bollingerOpen['data']),
                    fill: false,
                    // borderColor: 'rgba(255, 99, 132, 1)', // 设置线的颜色
                    borderColor: '{{ $bollingerOpen['color'] }}',
                    tension: 0.1
                },
                {
                    label: @json($bollingerProfit['label']),
                    type: 'line',
                    data: @json($bollingerProfit['data']),
                    fill: false,
                    // borderColor: 'rgba(255, 99, 132, 1)', // 设置线的颜色
                    borderColor: '{{ $bollingerProfit['color'] }}',
                    tension: 0.1
                },
                {
                    label: @json($bollingerStop['label']),
                    type: 'line',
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