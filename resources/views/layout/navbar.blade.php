<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-3">
  <div class="container">
    <!-- Brand -->
    <a class="navbar-brand" href="#">MyBrand</a>

    <!-- Toggle button (untuk mobile) -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav">
        @if (Auth::user()->usertype == 'admin')
        <li class="nav-item">
          <a class="nav-link" href="{{ route('produk.index') }}">Produk</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('kategori.index') }}">Kategori</a>
        </li>
        @endif

        @if (Auth::user()->usertype == 'kasir')
        <li class="nav-item">
          <a class="nav-link" href="{{ route('laporan.index') }}">Laporan</a>
        </li>
        @endif
      </ul>
    </div>



    @auth
        <div class="dropdown">
            <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                {{ Auth::user()->name }}
            </button>
            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                <li><a class="dropdown-item" href=" route('profile')">Profile</a>
                </li>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">Logout</button>
                </form>
            </ul>
        </div>
    @else
    <a href="{{ route('login') }}">Login</a> | <a href="{{ route('register') }}">Register</a>
    @endauth
  </div>
</nav>
