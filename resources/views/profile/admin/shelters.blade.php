@extends('layout')

@section('content')
<main class="container">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Id приюта</th>
                <th scope="col">Название</th>
                <th scope="col">Владелец</th>
                <th scope="col">Адрес</th>
                <th scope="col">Описание</th>
                <th scope="col">Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($shelters as $shelter)
            <tr>
                <th>{{$shelter->id}}</th>
                <td>{{$shelter->name}}</td>
                <td>{{$shelter->owner->fullname}}</td>
                <td>{{$shelter->address}}</td>
                <td>{{$shelter->desc}}</td>
                <td>
                    <div class="d-flex">
                    <form action="{{route('admin.shelters.edit')}}" method="post">
                        @method('put')
                        @csrf
                        <input type="hidden" name="id_shelter" value="{{$shelter->id}}">
                        <input class="btn-text theme-primary" type="submit" value="Изменить">
                    </form>

                    @if ($shelter->is_frozen)
                    <form action="{{route('admin.shelters.defrost')}}" method="post">
                        @method('put')
                        @csrf
                        <input type="hidden" name="id_shelter" value="{{$shelter->id}}">
                        <input class="btn-text theme-primary" type="submit" value="Разморозить">
                    </form>
                    @else
                    <form action="{{route('admin.shelters.freeze')}}" method="post">
                        @method('put')
                        @csrf
                        <input type="hidden" name="id_shelter" value="{{$shelter->id}}">
                        <input class="btn-text theme-primary" type="submit" value="Заморозить">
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