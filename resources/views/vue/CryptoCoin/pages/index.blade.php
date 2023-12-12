@extends('vue.CryptoCoin.html.layout')

@section('title', $title)

@section('container')
    <!-- Header Start -->
    <div class="container-fluid hero-header bg-light py-5 mb-5">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 mb-3 animated slideInDown">加入傻人烏托邦，開啟您的加密貨幣之旅！</h1>
                    <p class="animated slideInDown">傻人烏托邦致力於創造一個全新的加密貨幣生態系統，讓每個人都能輕鬆接觸並使用數字貨幣。我們的目標是透過創新技術打造一個去中心化、公平且透明的交易平台，為用戶提供安全、便捷的加密貨幣體驗。在傻人烏托邦，我們相信數字貨幣是未來的趨勢，並致力於推動這一願景，讓更多人享受到數字經濟的紅利。</p>
                    <a href="" class="btn btn-primary py-3 px-4 animated slideInDown">Explore More</a>
                </div>
                <div class="col-lg-6 animated fadeIn">
                    <img class="img-fluid animated pulse infinite" style="animation-duration: 3s;" src="/CryptoCoin/img/hero-1.png"
                        alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- Facts Start -->
    <div class="container-xxl bg-light py-5 my-5">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6 text-center wow fadeIn" data-wow-delay="0.1s">
                    <img class="img-fluid mb-4" src="/CryptoCoin/img/icon-9.png" alt="">
                    <h1 class="display-4" data-toggle="counter-up">123456</h1>
                    <p class="fs-5 text-primary mb-0">Today Transactions</p>
                </div>
                <div class="col-lg-4 col-md-6 text-center wow fadeIn" data-wow-delay="0.3s">
                    <img class="img-fluid mb-4" src="/CryptoCoin/img/icon-10.png" alt="">
                    <h1 class="display-4" data-toggle="counter-up">123456</h1>
                    <p class="fs-5 text-primary mb-0">Monthly Transactions</p>
                </div>
                <div class="col-lg-4 col-md-6 text-center wow fadeIn" data-wow-delay="0.5s">
                    <img class="img-fluid mb-4" src="/CryptoCoin/img/icon-2.png" alt="">
                    <h1 class="display-4" data-toggle="counter-up">123456</h1>
                    <p class="fs-5 text-primary mb-0">Total Transactions</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Facts End -->


    <!-- Features Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <h1 class="display-6">為什是你！</h1>
                <p class="text-primary fs-5 mb-5">購買傻幣讓你傻人有傻福</p>
            </div>
            <div class="row g-5">
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="d-flex align-items-start">
                        <img class="img-fluid flex-shrink-0" src="/CryptoCoin/img/icon-7.png" alt="">
                        <div class="ps-4">
                            <h5 class="mb-3">幫忙數錢</h5>
                            <span>傻人通常都不知道被賣了，還會幫忙數錢做免費勞工。</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="d-flex align-items-start">
                        <img class="img-fluid flex-shrink-0" src="/CryptoCoin/img/icon-6.png" alt="">
                        <div class="ps-4">
                            <h5 class="mb-3">傻子帳戶</h5>
                            <span>傻子身上有非警示帳戶，透過傻子再怎麼景是來是能劉動資金。</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="d-flex align-items-start">
                        <img class="img-fluid flex-shrink-0" src="/CryptoCoin/img/icon-5.png" alt="">
                        <div class="ps-4">
                            <h5 class="mb-3">旋轉交易</h5>
                            <span>可以不斷的話數你，一直推高額產品讓你生等。</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="d-flex align-items-start">
                        <img class="img-fluid flex-shrink-0" src="/CryptoCoin/img/icon-4.png" alt="">
                        <div class="ps-4">
                            <h5 class="mb-3">團結力量大</h5>
                            <span>透過傻子的追星心態，可以凝聚更多的傻子，壯大傻子烏托邦。</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="d-flex align-items-start">
                        <img class="img-fluid flex-shrink-0" src="/CryptoCoin/img/icon-3.png" alt="">
                        <div class="ps-4">
                            <h5 class="mb-3">劃大餅</h5>
                            <span>美好的夢想，一個接一個。</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="d-flex align-items-start">
                        <img class="img-fluid flex-shrink-0" src="/CryptoCoin/img/icon-8.png" alt="">
                        <div class="ps-4">
                            <h5 class="mb-3">變現</h5>
                            <span>你的帳戶有錢，不怕被列管，缺錢就跟傻子領一下，不斷領不斷花源源不絕。</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Features End -->


    <!-- Token Sale Start -->
    <div class="container-xxl bg-light py-5 my-5">
        <div class="container py-5">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 500px;">
                <h1 class="display-6">傻人幣上市</h1>
                <p class="text-primary fs-5 mb-5">銷售倒數計時</p>
            </div>
            <div class="row g-3">
                <div class="col-6 col-md-3 wow fadeIn" data-wow-delay="0.1s">
                    <div class="bg-white text-center p-3">
                        <h1 class="mb-0">9</h1>
                        <span class="text-primary fs-5">Days</span>
                    </div>
                </div>
                <div class="col-6 col-md-3 wow fadeIn" data-wow-delay="0.3s">
                    <div class="bg-white text-center p-3">
                        <h1 class="mb-0">7</h1>
                        <span class="text-primary fs-5">Hours</span>
                    </div>
                </div>
                <div class="col-6 col-md-3 wow fadeIn" data-wow-delay="0.5s">
                    <div class="bg-white text-center p-3">
                        <h1 class="mb-0">8</h1>
                        <span class="text-primary fs-5">Minutes</span>
                    </div>
                </div>
                <div class="col-6 col-md-3 wow fadeIn" data-wow-delay="0.7s">
                    <div class="bg-white text-center p-3">
                        <h1 class="mb-0">0</h1>
                        <span class="text-primary fs-5">Seconds</span>
                    </div>
                </div>
                <div class="col-12 text-center py-4">
                    <a class="btn btn-primary py-3 px-4" href="">Buy Token</a>
                </div>
                <div class="col-12 text-center">
                    <img class="img-fluid m-1" src="/CryptoCoin/img/payment-1.png" alt="" style="width: 50px;">
                    <img class="img-fluid m-1" src="/CryptoCoin/img/payment-2.png" alt="" style="width: 50px;">
                    <img class="img-fluid m-1" src="/CryptoCoin/img/payment-3.png" alt="" style="width: 50px;">
                    <img class="img-fluid m-1" src="/CryptoCoin/img/payment-4.png" alt="" style="width: 50px;">
                </div>
            </div>
        </div>
    </div>
    <!-- Token Sale Start -->
@endsection

@section('footer-javascript')
        <script language="javascript">
            $(function() {
                console.log('目前 jQuery 版本：' + $().jquery);
            });
            const { createApp, ref } = Vue;
            createApp({
                setup() {
                    const message = ref('Hello vue!');
                    return {
                    message
                    }
                }
            }).mount('#app')
        </script>
@endsection
