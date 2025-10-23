<nav class="navbar navbar-expand-lg navbar-dark bg-shopee shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard', ['username' => request()->query('username')]) }}">
            Shopee KW
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <form class="d-flex mx-auto" role="search" style="width: 50%;">
                <input class="form-control me-2" type="search" placeholder="Cari diskon 10.10..." aria-label="Search">
                <button class="btn btn-light" type="submit">Cari</button>
            </form>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('pengelolaan') ? 'active' : '' }}" 
                       href="{{ route('pengelolaan', ['username' => request()->query('username')]) }}">
                       Produk
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Keranjang</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ Route::is('profile') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        {{ request()->query('username', 'Guest') }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item" 
                               href="{{ route('profile', ['username' => request()->query('username')]) }}">
                               Akun Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('login.form') }}">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>