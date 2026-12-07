@extends('layout')

@section('content')
<main class="container">
    <form action="{{ route('shelter.animals.store') }}" method="post" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label class="form-label">Кличка</label>
            <input type="text" class="form-control" name="name" value="{{ old('name') }}" required>
        </div>
   @error('name')
  <div class="alert theme-danger" role="alert">
      {{ $message }}
</div>
  @enderror
        <div class="mb-3">
            <label class="form-label">Вид</label>
            <input type="text" class="form-control" name="type" value="{{ old('type') }}" required>
        </div>
   @error('type')
  <div class="alert theme-danger" role="alert">
      {{ $message }}
</div>
  @enderror
        <div class="mb-3">
            <label class="form-label">Возраст</label>
            <input type="date" class="form-control" name="age" value="{{ old('age') }}" required>
        </div>
   @error('age')
  <div class="alert theme-danger" role="alert">
      {{ $message }}
</div>
  @enderror
        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea class="form-control" name="desc" required>{{ old('desc') }}</textarea>
        </div>
   @error('desc')
  <div class="alert theme-danger" role="alert">
      {{ $message }}
</div>
  @enderror
        <div class="mb-3">
            <label class="form-label">Фото</label>
            <input type="file" class="form-control" name="photo" required>
        </div>
   @error('photo')
  <div class="alert theme-danger" role="alert">
      {{ $message }}
</div>
  @enderror
        <input class="btn-text theme-primary" type="submit" value="Добавить">
    </form>
</main>
@endsection
