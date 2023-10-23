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
                            <li class="breadcrumb-item active" aria-current="page"><a href="#">屎爹保本流</a></li>
                        </ol>
                    </nav>
                </div>

                <div class="col-12 order-2 row">
                    <div class="col-2">
                    </div>
                    <div class="col-8">
                        <div id="app">
                            <h1>KINE 娛樂卡</h1>


<div class="canvas_box">
    <div class="cont_text showcont_text">
        <img src="/img/lose1.1695112113716.jpg" alt="" class="imgbg">
        <div class="zhBox">
            <div class="total_zh">
                <img src="data:image/png;base64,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" class="logo">
                <div class="tis">
                    <span>去中心化衍生品龙头</span>
                    <span>1000万USDT 风险保证金实时公示</span>
                </div>
            </div>
            <div class="userName">
                <img src="/img/avatar0.1695112113716.png" alt="" class="avatar">
                <span>will</span>
            </div>
            <div class="zh_fangxiang">
                <span class="sell-icon">空</span>
                <span class="leverage">100x</span>
                <p>BTCUSD 永续</p>
            </div>
            <div class="profitRate profitRate_zh">-98.50%</div>
            <div class="zh_avgPrice">
                <div class="shiju">
                    <p>乾坤未定</p>
                    <p>你我皆是黑马</p>
                </div>
                <div class="liquidationPrice">
                    <div class="left">
                        <p class="name">开仓价格：</p>
                        <p class="amount">$27124.6</p>
                    </div>
                    <div>
                        <p class="name">平仓价格：</p>
                        <p class="amount">$26957.4</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="btom_code">
            <div class="qrcode">
                <img id="d0ba90aa-fb80-4eb9-8308-1d39206a294d" style="display: inline-block;" src="data:image/png;base64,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">
            </div>
            <div class="right">
                <div class="code_text">邀请码：</div>
                <div class="referralCode">90BCD0</div>
                <div class="text">下载 APP 立即交易！</div>
            </div>
        </div>
    </div>
</div>
<img src="https://exchange.kine.io/img/lose1.1695112113716.jpg" alt="" class="imgbg">
<img src="https://exchange.kine.io/img/lose3.1695112113716.jpg" alt="" class="imgbg">
<img src="https://exchange.kine.io/img/lose2.1695112113716.jpg" alt="" class="imgbg">

                            
                        </div>
                    </div>
                    <div class="col-2">
                    </div>
                </div>
            </div>
@endsection


        <script language="javascript">
            $(function() {
                console.log('目前 jQuery 版本：' + $().jquery);
            });
        </script>
<script>
    const { ref, computed } = Vue;  // 從 Vue 中解構 ref 和 computed

    const App = {
        setup() {
            const buySell = ref('buy');
            const total = ref(300);
            const distance = ref(20);
            const greedy = ref(0);
            const onePrice = ref(1630);
            // 使用 computed 計算
            // 投注
            const bet = computed(() => {
                return parseFloat(total.value) * 0.05;
            });
            // 開倉止盈
            const oneOver = computed(() => {
                if(buySell.value == 'buy') {
                    return parseFloat(onePrice.value) + parseFloat(distance.value);
                } else {
                    return parseFloat(onePrice.value) - parseFloat(distance.value);
                }
            });
            // 二倉
            const twoPrice = computed(() => {
                if(buySell.value == 'buy') {
                    return parseFloat(onePrice.value) - parseFloat(distance.value);
                } else {
                    return parseFloat(onePrice.value) + parseFloat(distance.value);
                }
            });
            // 二倉止盈
            const twoOver = computed(() => {
                if(buySell.value == 'buy') {
                    return parseFloat(onePrice.value) + parseFloat(distance.value);
                } else {
                    return parseFloat(onePrice.value) - parseFloat(distance.value);
                }
            });
            // 三倉
            const threePrice = computed(() => {
                if(buySell.value == 'buy') {
                    return parseFloat(twoPrice.value) - parseFloat(distance.value);
                } else {
                    return parseFloat(twoPrice.value) + parseFloat(distance.value);
                }
            });
            // 三倉止盈
            const threeOver = computed(() => {
                if(buySell.value == 'buy') {
                    return parseFloat(onePrice.value) + parseFloat(distance.value);
                } else {
                    return parseFloat(onePrice.value) - parseFloat(distance.value);
                }
            });

            return {
                buySell,
                total,
                bet,
                distance,
                greedy,
                onePrice,
                oneOver,
                twoPrice,
                twoOver,
                threePrice,
                threeOver
            };
        }
    }

    Vue.createApp(App).mount('#app');
</script>

@endsection
