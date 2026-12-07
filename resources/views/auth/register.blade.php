@extends('layout')

@section('content')
 <div class="container d-flex justify-content-center align-items-center flex-grow-1 my-10">
   <div class="loginForm py-10 px-10 mb-3 d-flex flex-column gap-4">
    <h2>Добро пожаловать</h2>
    <p>Зарегистрируйтесь, чтобы записаться на встречу с животным или
управлять приютом.</p>
    <form action="{{ route('addUser') }}" method="post">
      @csrf
  <div class="mb-3">
    <label class="form-label">Логин</label>
    <input type="text" class="form-control" placeholder="Логин" name="login">
  </div>
  @error('login')
  <div class="alert theme-danger" role="alert">
      {{ $message }}
</div>
  @enderror
  <div class="mb-3">
    <label class="form-label">ФИО</label>
    <input type="text" class="form-control" placeholder="ФИО" name="fullname">
  </div>
    @error('fullname')
  <div class="alert theme-danger" role="alert">
      {{ $message }}
</div>
  @enderror
  <div class="mb-3">
    <label class="form-label">Телефона</label>
    <input type="text" class="form-control" placeholder="8-XXX-XXX-XXXX" name="phone">
  </div>
    @error('phone')
  <div class="alert theme-danger" role="alert">
      {{ $message }}
</div>
  @enderror
  <div class="mb-3">
    <label class="form-label">Почта</label>
    <input type="text" class="form-control" placeholder="Почта" name="email">
  </div>
    @error('email')
  <div class="alert theme-danger" role="alert">
      {{ $message }}
</div>
  @enderror
  <div class="mb-3">
    <label class="form-label">Дата рождения</label>
    <input type="date" class="form-control" placeholder="Дата рождения" name="birthday">
  </div>
    @error('birthday')
  <div class="alert theme-danger" role="alert">
      {{ $message }}
</div>
  @enderror
  <div class="mb-3">
    <label class="form-label">Пароль</label>
    <input type="password" class="form-control" placeholder="Пароль" name="password">
  </div>
    @error('password')
  <div class="alert theme-danger" role="alert">
      {{ $message }}
</div>
  @enderror
  <button type="submit" class="btn-solid theme-inverse w-100 mt-5">Войти</button>
</form>
<div class="d-flex justify-content-center">
<p>есть аккаунта? <a class="text-decoration-none" href="auth.login">Войдите</a></p>
</div>
   </div>
  </div>
@endsection