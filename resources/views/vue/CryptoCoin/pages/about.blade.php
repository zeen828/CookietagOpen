@extends('vue.CryptoCoin.html.layout')

@section('title', $title)

@section('container')
    <!-- Header Start -->
    <div class="container-fluid hero-header bg-light py-5 mb-5">
        <div class="container py-5">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 mb-3 animated slideInDown">About Us</h1>
                    <nav aria-label="breadcrumb animated slideInDown">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="#">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">About Us</li>
                        </ol>
                    </nav>
                </div>
                <div class="col-lg-6 animated fadeIn">
                    <img class="img-fluid animated pulse infinite" style="animation-duration: 3s;" src="img/hero-2.png"
                        alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- Header End -->


    <!-- About Start -->
    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s">
                    <img class="img-fluid" src="/CryptoCoin/img/about.png" alt="">
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="h-100">
                        <h1 class="display-6">About Us</h1>
                        <p class="text-primary fs-5 mb-4">傻人烏托邦：開啟數字貨幣新紀元</p>
                        <p>我們致力於打造一個安全、可靠的數字貨幣平台，我們的目標是為用戶提供無縫的加密貨幣交易體驗，同時推動財經環境的公平性與包容性。</p>
                        <p class="mb-4">在傻人烏托邦，我們不僅提供一個交易平台，而是一個完整的數字貨幣生態系統。從頂尖的安全措施到獨特的社群互動，我們的使命是讓每一位用戶都能在這個快速發展的世界中找到自己的位置。</p>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fa fa-check bg-light text-primary btn-sm-square rounded-circle me-3 fw-bold"></i>
                            <span>創新引領未來</span>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="fa fa-check bg-light text-primary btn-sm-square rounded-circle me-3 fw-bold"></i>
                            <span>安全是我們的基石</span>
                        </div>
                        <div class="d-flex align-items-center mb-4">
                            <i class="fa fa-check bg-light text-primary btn-sm-square rounded-circle me-3 fw-bold"></i>
                            <span>一起塑造未來</span>
                        </div>
                        <a class="btn btn-primary py-3 px-4" href="">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->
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
