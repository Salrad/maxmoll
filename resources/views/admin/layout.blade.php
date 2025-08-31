<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>@yield('title','Admin')</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head><body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">← На главную</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#adminNavbar"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="adminNavbar">
      <ul class="navbar-nav mr-auto" style="gap:10px;">
        <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Категории</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Продукты</a></li>
      </ul>
      <ul class="navbar-nav ml-auto">
        @auth
          <li class="nav-item"><span class="navbar-text text-light mr-2">{{ auth()->user()->name }}</span></li>
          <li class="nav-item"><form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-light btn-sm">Выйти</button></form></li>
        @endauth
      </ul>
    </div>
  </div>
</nav>
<div class="container">@yield('admin_content')</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body></html>
