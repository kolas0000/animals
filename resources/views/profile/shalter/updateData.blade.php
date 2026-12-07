@extends('layout')

@section('content')
<main class="container">
    <form action="{{ route('shelter.animals.update') }}" method="post" enctype="multipart/form-data">
        @method('put')
        @csrf
        <input type="hidden" name="id_animal" value="{{ $animal->id }}">

        <div class="mb-3">
            <label class="form-label">Кличка</label>
            <input type="text" class="form-control" name="name" value="{{ $animal->name }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Вид</label>
            <input type="text" class="form-control" name="type" value="{{ $animal->type }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Возраст</label>
            <input type="date" class="form-control" name="age" value="{{ $animal->age }}" min="0" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea class="form-control" name="desc" required>{{ $animal->desc }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Фото</label>
            <input type="file" class="form-control" name="photo">
        </div>

        <input class="btn-text theme-primary" type="submit" value="Сохранить">
    </form>
</main>
@endsection