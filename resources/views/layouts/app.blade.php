<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Панель') — {{ config('site.labels.application_plural', 'Заявки') }}</title>
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/toastr/toastr.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body class="hold-transition layout-fixed {{ auth()->user()->isAdmin() ? 'sidebar-mini' : 'user-area' }}">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      @if (auth()->user()->isAdmin())
        <li class="nav-item">
          <a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Меню"><i class="fas fa-bars"></i></a>
        </li>
      @else
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('applications.index') ? 'active' : '' }}"
             href="{{ route('applications.index') }}">Мои {{ mb_strtolower(config('site.labels.application_plural', 'заявки')) }}</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('applications.create') ? 'active' : '' }}"
             href="{{ route('applications.create') }}">Новая</a>
        </li>
      @endif
    </ul>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <span class="nav-link">
          <i class="fas fa-user mr-1"></i>{{ auth()->user()->name() }}
          <span class="badge badge-light ml-1">{{ auth()->user()->isAdmin() ? 'админ' : 'пользователь' }}</span>
        </span>
      </li>
      <li class="nav-item">
        <form method="POST" action="{{ route('logout') }}">@csrf
          <button class="nav-link btn btn-link" type="submit">Выйти</button>
        </form>
      </li>
    </ul>
  </nav>

  @if (auth()->user()->isAdmin())
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
      <a href="{{ route('home') }}" class="brand-link">
        <i class="fas fa-layer-group brand-image ml-2 mt-2" style="opacity:.85"></i>
        <span class="brand-text font-weight-light">Панель</span>
      </a>
      <div class="sidebar">
        <nav class="mt-2">
          <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
            <li class="nav-item">
              <a href="{{ route('admin.index') }}" class="nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
                <i class="nav-icon fas fa-tachometer-alt"></i><p>Дашборд</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="{{ route('admin.applications') }}" class="nav-link {{ request()->routeIs('admin.applications') ? 'active' : '' }}">
                <i class="nav-icon fas fa-clipboard-list"></i><p>Все {{ mb_strtolower(config('site.labels.application_plural', 'заявки')) }}</p>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </aside>
  @endif

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid"><h1 class="m-0">@yield('heading')</h1></div>
    </section>

    <section class="content">
      <div class="container-fluid">
        @if (session('success'))
          <div class="alert alert-success alert-dismissible">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
          <div class="alert alert-danger alert-dismissible">{{ $errors->first() }}</div>
        @endif

        @yield('content')
      </div>
    </section>
  </div>

  <footer class="main-footer">
    <div class="float-right d-none d-sm-inline">Laravel 10 · PHP 8.1 · AdminLTE 3</div>
    <strong>Пресет: {{ config('site.preset') }}</strong>
  </footer>
</div>

<script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>
<script src="{{ asset('adminlte/plugins/toastr/toastr.min.js') }}"></script>
<script>
  if (window.toastr) {
    toastr.options = { positionClass: 'toast-top-right', timeOut: 3500, closeButton: true, progressBar: true };
    @if (session('success'))
      toastr.success(@json(session('success')));
    @endif
  }
</script>
</body>
</html>
