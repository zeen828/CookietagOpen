@extends('vue.html.layout')

@section('title', $title)

@section('container')
            <!-- 工作區 -->
            <div class="row">
                <!-- 麵包屑 -->
                <div class="col-12 order-2 order-sm-1">
                    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">加密貨幣</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="#">幣安-Api表格</a></li>
                        </ol>
                    </nav>
                </div>

                <div class="col-12 order-2 row">
                    <div class="col-2">
                    </div>
                    <div class="col-8">
                        <div id="app">
                            <table border="1">
                                <thead>
                                    <tr>
                                        <th>Date</th>
                                        <th>High Price</th>
                                        <th>Low Price</th>
                                        <th>Difference</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="price in prices" :key="price.date">
                                        <td>@{{ price.date }}</td>
                                        <td>@{{ price.high }}</td>
                                        <td>@{{ price.low }}</td>
                                        <td>@{{ price.difference }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-2">
                    </div>
                </div>
            </div>
@endsection

@section('footer-javascript')
        <script language="javascript">
            $(function() {
                console.log('目前 jQuery 版本：' + $().jquery);
            });
            // Vue.js Composition API
            const { ref, onMounted } = Vue;

const app = Vue.createApp({
    setup() {
        const prices = ref([]);

        onMounted(async () => {
            try {
                // Fetch daily candlestick data for BTCUSDT for the last 30 days
                const response = await axios.get('https://api.binance.com/api/v3/klines', {
                    params: {
                        symbol: 'BTCUSDT',
                        interval: '1d',
                        limit: 30
                    }
                });
                prices.value = response.data.map(data => ({
                    date: new Date(data[0]).toDateString(),
                    high: data[2],
                    low: data[3],
                    difference: data[2] - data[3]
                }));
            } catch (error) {
                console.error('Error fetching BTCUSDT data:', error);
            }
        });

        return {
            prices
        };
    }
});

app.mount('#app');
        </script>
@endsection
