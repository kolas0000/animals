@extends('layout')

@section('content')
<main class="container">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Id пользователя</th>
                <th scope="col">Логин</th>
                <th scope="col">ФИО</th>
                <th scope="col">Номер телефона</th>
                <th scope="col">Дата рождения</th>
                <th scope="col">Роль</th>
                <th scope="col">Почта</th>
                <th scope="col">Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
            <tr>
                <th>{{$user->id}}</th>
                <td>{{$user->username}}</td>
                <td>{{$user->fullname}}</td>
                <td>{{$user->phone}}</td>
                <td>{{date('d.m.Y', strtotime($user->birthday))}}</td>
                <td>{{$user->role->name}}</td>
                <td>{{$user->email}}</td>
                <td>
                    @if($user->role_id == 4) 
                        <form action="{{route('defrostUser')}}" method="post">
                        @method('put')
                        @csrf
                        <input type="hidden" name="id_user" value="{{$user->id}}">
                        <input class="btn-text theme-primary" type="submit" value="Разморозить">
                    </form>
                    @else 
                    <form action="{{route('deleteUser')}}" method="post">
                        @method('put')
                        @csrf
                        <input type="hidden" name="id_user" value="{{$user->id}}">
                        <input class="btn-text theme-primary" type="submit" value="Удалить">
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
    </table>
</main>
@endsection