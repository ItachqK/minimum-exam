<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Вход</title>
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo"><a href="{{ route('login') }}"><b>Портал</b> заявок</a></div>
  <div class="card">
    <div class="card-body login-card-body">
      <p class="login-box-msg">Вход в личный кабинет</p>

      <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="form-group">
          <label for="login">Логин</label>
          <input type="text" id="login" name="login" value="{{ old('login') }}"
                 class="form-control @error('login') is-invalid @enderror" required autofocus>
          @error('login') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
          <label for="password">Пароль</label>
          <input type="password" id="password" name="password"
                 class="form-control @error('password') is-invalid @enderror" required>
          @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-primary btn-block">Войти</button>
      </form>

      <p class="mt-3 mb-0"><a href="{{ route('register') }}">Ещё не зарегистрированы? Регистрация</a></p>
    </div>
  </div>
</div>
</body>
</html>
