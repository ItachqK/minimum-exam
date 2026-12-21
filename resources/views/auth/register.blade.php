<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Регистрация</title>
  <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('adminlte/dist/css/adminlte.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body class="hold-transition register-page">
<div class="register-box">
  <div class="register-logo"><a href="{{ route('register') }}"><b>Портал</b> заявок</a></div>
  <div class="card">
    <div class="card-body register-card-body">
      <p class="login-box-msg">Регистрация</p>

      <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="form-group">
          <label for="name">ФИО</label>
          <input type="text" id="name" name="name" value="{{ old('name') }}"
                 class="form-control @error('name') is-invalid @enderror" required>
          @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
          <label for="login">Логин</label>
          <input type="text" id="login" name="login" value="{{ old('login') }}"
                 class="form-control @error('login') is-invalid @enderror" required>
          @error('login') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
          <label for="phone">Телефон</label>
          <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                 class="form-control @error('phone') is-invalid @enderror" required>
          @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
          <label for="email">E-mail</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}"
                 class="form-control @error('email') is-invalid @enderror" required>
          @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
          <label for="password">Пароль</label>
          <input type="password" id="password" name="password"
                 class="form-control @error('password') is-invalid @enderror" required>
          @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
          <label for="password_confirmation">Пароль ещё раз</label>
          <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Зарегистрироваться</button>
      </form>

      <p class="mt-3 mb-0"><a href="{{ route('login') }}">Уже есть аккаунт? Войти</a></p>
    </div>
  </div>
</div>
</body>
</html>
