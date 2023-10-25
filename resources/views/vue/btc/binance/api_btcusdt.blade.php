@extends('vue.html.layout')

@section('title', $title)

@section('container')
            <!-- 工作區 -->
            <div class="row">
                <!-- 麵包屑 -->
                <div class="col-12 order-1">
                    <nav style="--bs-breadcrumb-divider: '>';" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#">加密貨幣</a></li>
                            <li class="breadcrumb-item active" aria-current="page"><a href="#">幣安-Api表格</a></li>
                        </ol>
                    </nav>
                </div>

                <div class="col-12 order-2">
                    <div class="row">
                        <div class="col-12">
                            <h1>幣安-Api查詢策略方案</h1>
                            <div id="app">

                                <div class="row">
                                    <div class="col-6 col-sm-3 text-start text-sm-end">
                                        <select class="form-select" aria-label="Default select example" v-model="selectedCoin">
                                            <option value="BTCUSDT">Bitcoin</option>
                                            <option value="ETHUSDT">Ethereum</option>
                                            <option value="LINKUSDT">LINK</option>
                                            <option value="SOLUSDT">Sol</option>
                                            <option value="FILUSDT">FIL</option>
                                        </select>
                                    </div>
                                    <div class="col-6 col-sm-3 text-end text-sm-start">
                                        <select class="form-select" aria-label="Default select example" v-model="selectedInterval">
                                            <option value="1m">1 分鐘</option>
                                            <option value="3m">3 分鐘</option>
                                            <option value="5m">5 分鐘</option>
                                            <option value="15m">15 分鐘</option>
                                            <option value="30m">30 分鐘</option>
                                            <option value="1h">1 小時</option>
                                            <option value="2h">2 小時</option>
                                            <option value="4h">4 小時</option>
                                            <option value="1d">1 日</option>
                                            <option value="1w">1 週</option>
                                        </select>
                                    </div>
                                    <div class="col-6 col-sm-3">
                                        <input type="text" class="form-control" placeholder="資料筆數" v-model="inputLimit">
                                    </div>
                                    <div class="col-6 col-sm-3 text-end text-sm-start">
                                        <button type="button" class="btn btn-success" @click="clickButton">查看</button>
                                    </div>
                                </div>

                                <div class="row" v-if="prices">
                                    <div class="col-12 text-center">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>時間</th>
                                                    <th>開盤<br/>收盤</th>
                                                    <th class="d-none d-md-table-cell">最高<br/>最低</th>
                                                    <th class="d-none d-md-table-cell">均價</th>
                                                    <th class="d-none d-md-table-cell">價差</th>
                                                    <th class="d-none d-md-table-cell">漲跌</th>
                                                    <th class="d-none d-md-table-cell">高低振幅</th>
                                                    <th class="d-none d-md-table-cell">Ｋ棒振幅</th>
                                                    <th>十字星</th>
                                                    <th>突破十字</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr v-for="price in prices" :key="price.date" :class="{ 'text-success': price.close > price.open, 'text-danger': price.close <= price.open, 'bg-warning': price.signal }">
                                                    <td>@{{ formatToDateTime(price.date) }}</td>
                                                    <td>@{{ formatToTwoDecimals(price.open) }}<br/>@{{ formatToTwoDecimals(price.close) }}</td>
                                                    <td class="d-none d-md-table-cell">@{{ formatToTwoDecimals(price.high) }}<br/>@{{ formatToTwoDecimals(price.low) }}</td>
                                                    <td class="d-none d-md-table-cell">@{{ formatToTwoDecimals(price.average) }}</td>
                                                    <td class="d-none d-md-table-cell">@{{ formatToTwoDecimals(price.difference) }}</td>
                                                    <td class="d-none d-md-table-cell">@{{ formatToTwoDecimals(price.quotes) }}</td>
                                                    <td class="d-none d-md-table-cell">@{{ formatToPercentage(price.amplitude) }}</td>
                                                    <td class="d-none d-md-table-cell">@{{ formatToPercentage(price.amplitudeK) }}</td>
                                                    <td :class="{ 'text-light': !price.signal }">@{{ price.signal }}</td>
                                                    <td :class="{ 'text-light': !price.breakthrough, 'text-light bg-success': price.breakoutHigh, 'text-light bg-danger': price.breakoutLow }">@{{ price.breakout }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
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
                    // 過濾方法：不同級別不同時間格式
                    function formatToDateTime(value) {
                        let options = {};
                        switch (selectedInterval.value) {
                            case "1w":
                            case "1d":
                                return new Date(value).toLocaleDateString();
                                break;
                            case "1h":
                            case "2h":
                            case "4h":
                                options = {
                                    hour: '2-digit',
                                };
                                return new Date(value).toLocaleString(options);
                                break;
                            default:
                                options = {
                                    hour: '2-digit',
                                    minute: '2-digit',
                                };
                                // return new Date(value).toLocaleTimeString(options);
                                return new Date(value).toLocaleString(options);
                        }
                    }
                    // 過濾方法：轉換數值到小數點後兩位
                    function formatToTwoDecimals(value) {
                        if (typeof value === 'number') {
                            return parseFloat(value.toFixed(2));
                        }
                        return value;
                    }
                    // 過濾方法：轉換小數點為百分比
                    function formatToPercentage(decimal) {
                        if (typeof decimal === 'number') {
                            return (decimal * 100).toFixed(2) + '%';
                        }
                        return decimal;
                    }
                    // 畫面元素
                    const selectedCoin = ref('BTCUSDT');
                    const selectedInterval = ref('1d');
                    const inputLimit = ref(60);
                    // 計算值
                    const prices = ref(null);
                    // 函式：
                    function clickButton(){
                        fetchBinanceData();
                    }
                    // 函式：取得幣安資料
                    async function fetchBinanceData(){
                        try {
                            // 十字星用
                            let lastCrossStarHigh = null;
                            let lastCrossStarLow = null;

                            // Fetch daily candlestick data for BTCUSDT for the last 30 days
                            const response = await axios.get('https://api.binance.com/api/v3/klines', {
                                params: {
                                    // symbol: 'BTCUSDT',
                                    symbol: selectedCoin.value,
                                    // interval: '1d',
                                    interval: selectedInterval.value,
                                    // limit: 30
                                    limit: inputLimit.value
                                }
                            });

                            // 回傳
                            prices.value = response.data.map((data, index) => {
                                // 運算可以放這邊
                                const openPrice = parseFloat(data[1]);
                                const highPrice = parseFloat(data[2]);
                                const lowPrice = parseFloat(data[3]);
                                const closePrice = parseFloat(data[4]);
                                // JC公式
                                const amplitude = ( highPrice - lowPrice ) / openPrice;// 高低振幅 = (今日高-今日低)/今日開盤
                                const amplitudeK = ( closePrice - openPrice ) / openPrice;// 實體K棒振幅 = (今日收盤-今日開盤)/今日開盤
                                // 十字星
                                const isCrossStar = Math.abs(openPrice - closePrice) <= 0.001 * (highPrice + lowPrice) / 2;
                                // const isCrossStar = Math.abs(openPrice - closePrice) <= 0.01 * Math.max(highPrice, closePrice) && (highPrice - closePrice) >= 0.01 * (highPrice - openPrice) && (openPrice - lowPrice) >= 0.01 * (highPrice - openPrice);
                                // 如果當前是十字星，則更新最高和最低點。
                                if (isCrossStar) {
                                    lastCrossStarHigh = highPrice;
                                    lastCrossStarLow = lowPrice;
                                }
                                // 檢查是否有突破
                                let isBreakout = false;
                                let isBreakoutHigh = false;
                                let isBreakoutLow = false;
                                if (lastCrossStarHigh && highPrice > lastCrossStarHigh) {
                                    isBreakout = true;
                                    isBreakoutHigh = true;
                                    isBreakoutLow = false;
                                    lastCrossStarHigh = null;
                                    lastCrossStarLow = null;
                                } else if (lastCrossStarLow && lowPrice < lastCrossStarLow) {
                                    isBreakout = true;
                                    isBreakoutHigh = false;
                                    isBreakoutLow = true;
                                    lastCrossStarHigh = null;
                                    lastCrossStarLow = null;
                                }

                                const result = {
                                    date: data[0],                  // 開盤時間
                                    // time: data[6],                  // 收盤時間
                                    open: openPrice,                // 開盤
                                    high: highPrice,                // 高點
                                    low: lowPrice,                  // 低點
                                    close: closePrice,              // 收盤
                                    trades: data[8],                // 交易量
                                    average: (openPrice + highPrice + lowPrice + closePrice) / 4,
                                    difference: data[2] - data[3],  // 價差 = 
                                    quotes: data[4] - data[1],      // 行情 = 開盤價 - 收盤價
                                    amplitude: amplitude,           // 高低振幅
                                    amplitudeK: amplitudeK,         // 實體K棒振幅
                                    // 十字星
                                    signal: isCrossStar,            // 十字星訊號
                                    // 突破
                                    breakout: isBreakout,
                                    breakoutHigh: isBreakoutHigh,
                                    breakoutLow: isBreakoutLow,
                                    over: 0
                                };
                                return result;
                            });
                            // 幣安Ｋ線舊到新，做反轉變新到舊
                            prices.value.reverse();
                            // console.log(prices);
                        } catch (error) {
                            console.error('Error fetching BTCUSDT data:', error);
                        }
                    }
                    // 回傳
                    return {
                        // 過濾方法
                        formatToDateTime,
                        formatToTwoDecimals,
                        formatToPercentage,
                        // 畫面元素
                        selectedCoin,
                        selectedInterval,
                        inputLimit,
                        // 計算值
                        prices,
                        // 函式
                        clickButton,
                        // 函式
                        fetchBinanceData,
                    };
                }
            });
            app.mount('#app');
        </script>
@endsection
