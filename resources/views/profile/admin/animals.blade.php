@extends('layout')

@section('content')
<main class="container">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Фото</th>
                <th scope="col">Id животного</th>
                <th scope="col">Кличка</th>
                <th scope="col">Вид</th>
                <th scope="col">Возраст</th>
                <th scope="col">Описание</th>
                <th scope="col">Статус</th>
                <th scope="col">Приют</th>
                <th scope="col">Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($animals as $animal)
            <tr class="align-middle">
                <td><img src="{{asset('storage/'.$animal->photo)}}" width="150" height="150"></td>
                <th>{{$animal->id}}</th>
                <td>{{$animal->name}}</td>
                <td>{{$animal->type}}</td>
                <td>{{$animal->age}}</td>
                <td>{{$animal->desc}}</td>
                <td>{{$animal->statusAnimal->name ?? '-'}}</td>
                <td>{{$animal->shelter->name ?? '-'}}</td>
                <td>
                    <form action="{{route('admin.animals.edit')}}" method="get">
                        @csrf
                        <input type="hidden" name="id_animal" value="{{$animal->id}}">
                        <input class="btn-text theme-primary" type="submit" value="Изменить">
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</main>
@endsection