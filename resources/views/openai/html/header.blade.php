        <header class="sticky-top">
            <nav class="navbar navbar-expand-lg navbar-light bg-light">
                <div class="container-fluid">
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
                        <a class="navbar-brand" href="{{ route('Ai.List', ['code' => $code]) }}">
                            <img src="https://bootstrap5.hexschool.com/docs/5.1/assets/brand/bootstrap-logo.svg" alt="" width="30" height="24">
                            Open Ai
                        </a>
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        @if ($code != 'ai')
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('Ai') ? 'active' : 'text-primary' }}" href="{{ route('Ai.List', ['code' => 'ai']) }}">開啟</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('Ai') ? 'active' : 'text-primary' }}" href="{{ route('Ai.List', ['code' => 'will']) }}">關閉</a>
                            </li>
                        @endif
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('Ai.Guzzle.ChatGPT') ? 'active' : 'text-primary' }}" href="{{ route('Ai.Guzzle.ChatGPT', ['code' => $code]) }}">Guzzle ChatGPT</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('Ai.ChatGPT') ? 'active' : 'text-primary' }}" href="{{ route('Ai.ChatGPT', ['code' => $code]) }}">ChatGPT</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('Ai.Image') ? 'active' : 'text-primary' }}" href="{{ route('Ai.Image', ['code' => $code]) }}">Image</a>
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
