<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">DataMahasiswa</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link {{ request()->is('form') ? 'active fw-semibold' : '' }}" href="/form">
            Input Data
          </a>
        </li>

        <li class="nav-item ms-2">
          <a class="nav-link {{ request()->is('/') ? 'active fw-semibold' : '' }}" href="/">
            Tabel Data
          </a>
        </li>

      </ul>
    </div>
  </div>
</nav>
