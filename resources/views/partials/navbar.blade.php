<nav class="navbar navbar-expand-lg navbar-dark site-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('gods.index') }}">
            <span class="brand-lightning" aria-hidden="true">⚡</span>
            <span>Олимп</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#mainNavbar" aria-controls="mainNavbar"
            aria-expanded="false" aria-label="Открыть меню">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('gods.index') ? 'active' : '' }}"
                        href="{{ route('gods.index') }}">Боги</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('gods.index') }}#about">О проекте</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-accent rounded-pill px-4 ms-lg-2" href="{{ route('gods.create') }}">
                        <i class="fa-solid fa-plus me-1" aria-hidden="true"></i>Добавить
                    </a>
                </li>
                <li class="nav-item">
                    <button class="btn btn-outline-light rounded-pill px-4 ms-lg-2" id="subscribeButton" type="button">
                        Подписаться
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>
