<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Školski Portal</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="/">Početna</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/ocene') }}">Ocene</a></li>
        <li class="nav-item"><a class="nav-link" href="#">O školi</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Kontakt</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ url('/admin/add-ocene') }}">Administracija</a></li>
      </ul>
    </div>
  </div>
</nav>
