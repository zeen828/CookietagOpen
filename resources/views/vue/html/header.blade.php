
        <header class="sticky-top">
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="container-fluid">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
                        <a class="navbar-brand" href="{{ route('Btc.Home', ['code' => $code]) }}">
                            <img src="https://bootstrap5.hexschool.com/docs/5.1/assets/brand/bootstrap-logo.svg" alt="" width="30" height="24">
                            加密貨幣
                        </a>
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('Btc.Sd') ? 'active' : 'text-primary' }}" href="{{ route('Btc.Sd', ['code' => $code]) }}">屎爹保本流</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('Btc.Get.Prices') ? 'active' : 'text-primary' }}" href="{{ route('Btc.Get.Prices', ['code' => $code]) }}">交易所Api現貨比較</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('Btc.Binance.ApiBtcUsdt') ? 'active' : 'text-primary' }}" href="{{ route('Btc.Binance.ApiBtcUsdt', ['code' => $code]) }}">幣安-Api表格</a>
                            </li>
                        </ul>
                        <form class="d-flex">
                            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
                            <button class="btn btn-outline-success" type="submit">Search</button>
                        </form>
                    </div>
                </div>
            </nav>
        </header>
