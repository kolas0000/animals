
<div class="d-flex flex-column gap-4">
    <h2>Моя информация</h2>
    <form action="editData" method="post">
        @method('PUT')
        @csrf
        <div class="mb-3">
            <label class="form-label">Логин</label>
            <input type="text" class="form-control" value="{{ $user->username }}" name="login">
        </div>
           @error('login')
            <div class="alert theme-danger" role="alert">{{ $message }}</div>
        @enderror
        <div class="mb-3">
            <label class="form-label">ФИО</label>
            <input type="text" class="form-control" value="{{ $user->fullname }}" name="fullname">
        </div>
           @error('fullname')
            <div class="alert theme-danger" role="alert">{{ $message }}</div>
        @enderror
        <div class="mb-3">
            <label class="form-label">Телефон</label>
            <input type="text" class="form-control" value="{{ $user->phone }}" name="phone">
        </div>
           @error('phone')
            <div class="alert theme-danger" role="alert">{{ $message }}</div>
        @enderror
        <div class="mb-3">
            <label class="form-label">Почта</label>
            <input type="email" class="form-control" value="{{ $user->email }}" name="email">
        </div>
           @error('email')
            <div class="alert theme-danger" role="alert">{{ $message }}</div>
        @enderror
        <div class="mb-3">
            <label class="form-label">Дата рождения</label>
            <input type="date" class="form-control"
                value="{{ old('birthday', date('Y-m-d', strtotime($user->birthday))) }}" name="birthday">
        </div>
        @error('birthday')
            <div class="alert theme-danger" role="alert">{{ $message }}</div>
        @enderror
         <button type="submit" class="btn-solid theme-inverse w-100 mt-5">Изменить</button>
    </form>
</div>
