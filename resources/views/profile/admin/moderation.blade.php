@extends('layout')

@section('content')
<main class="container">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Id заявки</th>
                <th scope="col">Пользователь</th>
                <th scope="col">Текущая роль</th>
                <th scope="col">Новая роль</th>
                <th scope="col">Статус</th>
                <th scope="col">Дата заявки</th>
                <th scope="col">Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($roleRequests as $roleRequest)
            <tr>
                <th>{{$roleRequest->id}}</th>
                <td>{{$roleRequest->user->fullname}}</td>
                <td>{{$roleRequest->user->role->name}}</td>
                <td>{{$roleRequest->role->name}}</td>
                <td>{{$roleRequest->status->name}}</td>
                <td>{{date('d.m.Y', strtotime($roleRequest->created_at))}}</td>
                <td>
                    <div class="d-flex">
                    @if ($roleRequest->status->name == 'На подтверждении')
                    <form action="{{route('admin.moderation.accept')}}" method="post">
                        @method('put')
                        @csrf
                        <input type="hidden" name="id_request" value="{{$roleRequest->id}}">
                        <input class="btn-text theme-primary" type="submit" value="Принять">
                    </form>
                    <form action="{{route('admin.moderation.reject')}}" method="post">
                        @method('put')
                        @csrf
                        <input type="hidden" name="id_request" value="{{$roleRequest->id}}">
                        <input class="btn-text theme-primary" type="submit" value="Отклонить">
                    </form>
                    @endif
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</main>
@endsection