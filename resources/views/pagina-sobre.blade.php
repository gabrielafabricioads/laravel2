<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sobre - Cursos Técnicos</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">

    <a class="navbar-brand" href="index.html">Cursos Técnicos</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">

      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link" href="{{route('principal')}}">Início</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="index.html#cursos">Cursos</a>
        </li>

        <li class="nav-item">
          <a class="nav-link active" href="{{route('sobre')}}">Sobre</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#">Contato</a>
        </li>

      </ul>

    </div>
  </div>
</nav>


<!-- HEADER -->
<header class="bg-primary text-white text-center p-5">
<h1>Sobre a Instituição</h1>
<p>Conheça nossa história e nosso compromisso com a educação</p>
</header>


<!-- SOBRE -->
<section class="container mt-5">

<div class="row align-items-center">

<div class="col-md-6">
<img src="https://images.unsplash.com/photo-1523050854058-8df90110c9f1" class="img-fluid rounded">
</div>

<div class="col-md-6">
<h2>Nossa História</h2>

<p>
Nossa instituição oferece cursos técnicos voltados para o mercado de trabalho,
preparando alunos para atuar em diversas áreas profissionais.
</p>

<p>
Com infraestrutura moderna, laboratórios especializados e professores
qualificados, buscamos proporcionar uma formação completa e prática.
</p>

<p>
Os cursos disponíveis incluem Desenvolvimento de Sistemas, Administração,
Meio Ambiente e Mecatrônica, formando profissionais preparados para os
desafios da indústria e do setor tecnológico.
</p>

</div>

</div>

</section>


<!-- MISSÃO VISÃO VALORES -->
<section class="container mt-5">

<div class="row text-center">

<div class="col-md-4">
<h3>Missão</h3>
<p>
Formar profissionais qualificados por meio de educação técnica
de qualidade, promovendo conhecimento e inovação.
</p>
</div>

<div class="col-md-4">
<h3>Visão</h3>
<p>
Ser referência em ensino técnico e tecnológico,
contribuindo para o desenvolvimento da sociedade.
</p>
</div>

<div class="col-md-4">
<h3>Valores</h3>
<p>
Ética, responsabilidade social, inovação,
sustentabilidade e compromisso com o aluno.
</p>
</div>

</div>

</section>


<!-- FOOTER -->
<footer class="bg-dark text-white text-center p-3 mt-5">
<p>© 2026 - Portal de Cursos Técnicos</p>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>