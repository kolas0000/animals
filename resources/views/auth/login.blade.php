@extends('layout')

@section('content')
<div class="container d-flex justify-content-center align-items-center flex-grow-1 my-0">
   <div class="loginForm p-10 mb-0 d-flex flex-column gap-3">
    <h2>Добро пожаловать</h2>
    <p>Авторизируйтесь, чтобы записаться на встречу с животным или
управлять приютом.</p>
    <form action="login" method="post">
      @csrf
  <div class="mb-2">
    <label class="form-label">Логин</label>
    <input type="text" class="form-control" placeholder="Логин" name="username">
  </div>
  <div class="mb-2">
    <label class="form-label">Пароль</label>
    <input type="password" class="form-control" placeholder="Пароль" name="password">
  </div>
  <button type="submit" class="btn-solid theme-inverse w-100 mt-2">Войти</button>
</form>
<div class="d-flex justify-content-center">
<p>нет аккаунта? <a class="text-decoration-none" href="auth.register">Зарегистрируйтесь</a></p>
</div>
   </div>
  </div>
@endsection