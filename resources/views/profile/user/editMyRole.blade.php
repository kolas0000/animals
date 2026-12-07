@extends('layout')

@section('content')
<main class="container">
    <div class="d-flex flex-column gap-4">
        <h2>Заявка на смену роли</h2>
        <p>Заявка будет отправлена администратору.</p>

        @if (session('success'))
        <div class="alert theme-success">{{ session('success') }}</div>
        @elseif (session('dunger'))
        <div class="alert theme-warning">{{ session('dunger') }}</div>
        @endif

        <form action="{{ route('role-form.show') }}" method="post">
            @csrf
            <div class="mb-3">
                <label class="form-label">Новая роль</label>
                <select class="form-control" name="role_id" required>
                    <option value="">Выберите роль</option>
                    @foreach ($roles as $role)
                    <option value="{{ $role->id }}">
                        {{ $role->name }}
                    </option>
                    @endforeach
                </select>
                @error('role_id')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            @if ($roles->isEmpty())
            <p>Нет доступных ролей для смены.</p>
            @else
            <button type="submit" class="btn-solid theme-inverse w-100 mt-2">Отправить заявку</button>
            @endif
        </form>
    </div>
</main>
@endsection