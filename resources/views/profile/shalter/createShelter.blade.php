@extends('layout')

@section('content')
<main class="container">
    <form action="{{ route('shelter.store') }}" method="post">
        @csrf

        <div class="mb-3">
            <label class="form-label">Название</label>
            <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Адрес</label>
            <input type="text" class="form-control" name="address" value="{{ old('address') }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea class="form-control" name="desc" required>{{ old('desc') }}</textarea>
        </div>

        <input class="btn-text theme-primary" type="submit" value="Добавить">
    </form>
</main>
@endsection
