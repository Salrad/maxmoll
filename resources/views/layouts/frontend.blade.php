<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Maxmoll') — Магазин техники</title>
    <meta name="description" content="@yield('meta_description', 'Интернет-магазин техники Maxmoll')">
    <!-- Bootstrap 4 CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .product-card { margin-bottom: 1.5rem }
        .product-image { height: 180px; object-fit: cover; width: 100% }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand font-weight-bold" href="{{ route('home') }}">Maxmoll</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mr-auto">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="catalogDropdown" role="button" data-toggle="dropdown">Каталог</a>
          <div class="dropdown-menu" aria-labelledby="catalogDropdown">
            @if(isset($categories) && $categories->count())
              @foreach($categories as $cat)
                <a class="dropdown-item" href="{{ route('category.show', $cat->slug) }}">{{ $cat->name }}</a>
              @endforeach
            @else
              <span class="dropdown-item">Нет категорий</span>
            @endif
          </div>
        </li>
      </ul>
      <ul class="navbar-nav ml-auto align-items-center">
        <li class="nav-item mr-3"><a class="nav-link" href="tel:+71234567890">+7 (123) 456-78-90</a></li>
        @guest
          <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Войти</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Регистрация</a></li>
        @else
          <li class="nav-item dropdown">
            <a id="userDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown">
              {{ auth()->user()->name }}
            </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
              @if(auth()->user()->is_admin)
                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">Админка</a>
              @endif
              <a class="dropdown-item" href="#"
                 onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Выйти
              </a>
              <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
              </form>
            </div>
          </li>
        @endguest
      </ul>
    </div>
  </div>
</nav>
<div class="container py-4">@yield('content')</div>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
@stack('scripts')
</body>
</html>
