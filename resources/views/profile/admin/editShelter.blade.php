@extends('layout')

@section('content')
<main class="container">
    <form action="{{route('admin.shelters.update')}}" method="post">
        @method('put')
        @csrf
        <input type="hidden" name="id_shelter" value="{{$shelter->id}}">

        <div class="mb-3">
            <label class="form-label">Название</label>
            <input type="text" class="form-control" name="name" value="{{$shelter->name}}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Адрес</label>
            <input type="text" class="form-control" name="address" value="{{$shelter->address}}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Описание</label>
            <textarea class="form-control" name="desc" required>{{$shelter->desc}}</textarea>
        </div>

        <input class="btn-text theme-primary" type="submit" value="Сохранить">
    </form>
</main>
@endsection
