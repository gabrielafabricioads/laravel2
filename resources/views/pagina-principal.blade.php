<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cursos Técnicos</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<!-- NAVBAR (baseado no código enviado) -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">

    <a class="navbar-brand" href="#">Cursos Técnicos</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">

      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link active" href="{{route('principal')}}">Início</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.html#cursos">Cursos</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{route('sobre')}}">Sobre</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            Cursos
          </a>

          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('ds')}}">Desenvolvimento de sistemas</a></li>
            <li><a class="dropdown-item" href="{{route('adm'}}">Administração</a></li>
            <li><a class="dropdown-item" href="{{route('meio')}}">Meio Ambiente</a></li>
            <li><a class="dropdown-item" href="{{route('mecatrônica')}}">Mecatrônica</a></li>
          </ul>

        </li>

      </ul>

      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Buscar curso">
        <button class="btn btn-outline-success" type="submit">Buscar</button>
      </form>

    </div>
  </div>
</nav>


<!-- HEADER -->
<header class="bg-primary text-white text-center p-5">
<h1>Catálogo de Cursos</h1>
<p>Conheça nossos cursos técnicos profissionalizantes</p>
</header>


<!-- CURSOS -->
<div class="container mt-5" id="cursos">

<div class="row g-4">

<!-- Desenvolvimento de Sistemas -->
<div class="col-md-6 col-lg-3">
<div class="card h-100">

<img src="https://images.unsplash.com/photo-1518770660439-4636190af475" class="card-img-top">

<div class="card-body">
<h5 class="card-title">Desenvolvimento de Sistemas</h5>

<p class="card-text">
Curso focado em programação, desenvolvimento web, banco de dados
e criação de aplicativos e sistemas.
</p>

<a href="#" class="btn btn-primary">Saiba mais</a>

</div>
</div>
</div>


<!-- Administração -->
<div class="col-md-6 col-lg-3">
<div class="card h-100">

<img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40" class="card-img-top">

<div class="card-body">
<h5 class="card-title">Administração</h5>

<p class="card-text">
Forma profissionais para atuar na gestão empresarial,
organização financeira, marketing e recursos humanos.
</p>

<a href="#" class="btn btn-primary">Saiba mais</a>

</div>
</div>
</div>


<!-- Meio Ambiente -->
<div class="col-md-6 col-lg-3">
<div class="card h-100">

<img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6" class="card-img-top">

<div class="card-body">
<h5 class="card-title">Meio Ambiente</h5>

<p class="card-text">
Curso voltado para sustentabilidade, preservação ambiental
e análise de impactos ambientais.
</p>

<a href="#" class="btn btn-primary">Saiba mais</a>

</div>
</div>
</div>


<!-- Mecatrônica -->
<div class="col-md-6 col-lg-3">
<div class="card h-100">

<img src="https://images.unsplash.com/photo-1581092335397-9fa341108a0c" class="card-img-top">

<div class="card-body">
<h5 class="card-title">Mecatrônica</h5>

<p class="card-text">
Integra mecânica, eletrônica e programação para desenvolver
sistemas automatizados e robótica industrial.
</p>

<a href="#" class="btn btn-primary">Saiba mais</a>

</div>
</div>
</div>

</div>
</div>


<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-3 mt-5">
<p>© 2026 - Portal de Cursos Técnicos</p>
</footer>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>