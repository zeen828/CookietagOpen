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
                            <li class="breadcrumb-item active" aria-current="page"><a href="#">屎爹保本流</a></li>
                        </ol>
                    </nav>
                </div>

                <div class="col-12 order-2">
                    <div class="row">
                        <div class="col-12 col-sm-8">
                            <h1>ETH以太坊 屎爹保本流</h1>
                            <div id="app">

                                <div class="row">
                                    <div class="col-6 text-start text-sm-end">
                                        <input type="radio" class="btn-check" name="BuySellOptions" id="BuySellRadio1" v-model="buySell" value="buy">
                                        <label class="btn btn-outline-success" for="BuySellRadio1">買入/做多</label><br>
                                    </div>
                                    <div class="col-6 text-end text-sm-start">
                                        <input type="radio" class="btn-check" name="BuySellOptions" id="BuySellRadio2" v-model="buySell" value="sell">
                                        <label class="btn btn-outline-danger" for="BuySellRadio2">賣出/做空</label>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-sm-4">
                                        <div class="mb-3">
                                            <label for="onePrice" class="form-label">第一倉點位</label>
                                            <input type="text" class="form-control" id="onePrice" placeholder="第一倉買入的價格" v-model="onePrice">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-4">
                                        <div class="mb-3">
                                            <label for="greedy" class="form-label">頭倉止盈</label>
                                            <input type="text" class="form-control" id="greedy" placeholder="期望止盈" v-model="greedy">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-4">
                                        <div class="mb-3">
                                            <label for="distance" class="form-label">距離大小</label>
                                            <input type="text" class="form-control" id="distance" placeholder="距離" v-model="distance">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="row">
                                        <div class="col">頭倉 @{{ bet * 0.3 }}U</div><div class="col">市價 @{{ onePrice }}</div><div class="col">Ｘ20</div><div class="col">止損 @{{ twoPrice }}</div><div class="col">止盈 @{{ greedy }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col">二倉 @{{ bet * 0.3 }}U</div><div class="col">限價 @{{ twoPrice }}</div><div class="col">Ｘ40</div><div class="col">止損 @{{ threePrice }}</div><div class="col">止盈 @{{ onePrice }}</div>
                                    </div>
                                    <div class="row">
                                        <div class="col">三倉 @{{ bet * 0.4 }}U</div><div class="col">限價 @{{ threePrice }}</div><div class="col">Ｘ50</div><div class="col">止損</div><div class="col">止盈 @{{ twoPrice }}</div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-12 col-sm-6">
                                        <div class="mb-3">
                                            <label for="total" class="form-label">交易帳戶總額</label>
                                            <input type="text" class="form-control" id="total" placeholder="交易帳戶總額" v-model="total">
                                        </div>
                                    </div>
                                    <div class="col-12 col-sm-6">
                                        <div class="mb-3">
                                            <label for="bet" class="form-label">開單</label>
                                            <input type="text" class="form-control" id="bet" placeholder="投資單價" v-model="bet">
                                        </div>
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
