@extends('layout')

@section('content')
<main class="container">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Номер заявки</th>
                <th scope="col">Пользователь</th>
                <th scope="col">Животное</th>
                <th scope="col">Дата встречи</th>
                <th scope="col">Статус</th>
                <th scope="col">Действие</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($applications as $application)
            <tr class="align-middle">
                <th>{{ $application->id }}</th>
                <td>{{ $application->user->fullname ?? '-' }}</td>
                <td>{{ $application->animal->name ?? '-' }}</td>
                <td>{{ date('d.m.Y H:i', strtotime($application->meeting_date)) }}</td>
                <td>{{ $application->status->name ?? '-' }}</td>
                <td>
                    @if ($application->status->name == 'На подтверждении')
                        <div class="d-flex gap-2">
                            <form action="{{ route('shelter.applications.accept') }}" method="post">
                                @method('put')
                                @csrf
                                <input type="hidden" name="id_application" value="{{ $application->id }}">
                                <input class="btn-text theme-primary" type="submit" value="Принять">
                            </form>
                            <form action="{{ route('shelter.applications.reject') }}" method="post">
                                @method('put')
                                @csrf
                                <input type="hidden" name="id_application" value="{{ $application->id }}">
                                <input class="btn-text theme-primary" type="submit" value="Отклонить">
                            </form>
                        </div>
                        @elseif ($application->status->name == 'Подтверждена')
                        <div class="d-flex gap-2">
                            <form action="{{ route('shelter.applications.take') }}" method="post">
                                @method('put')
                                @csrf
                                <input type="hidden" name="id_application" value="{{ $application->id }}">
                                <input type="hidden" name="id_animal" value="{{ $application->animal->id }}">
                                <input class="btn-text theme-primary" type="submit" value="Забрали">
                            </form>
                            <form action="{{ route('shelter.applications.cancel') }}" method="post">
                                @method('put')
                                @csrf
                                <input type="hidden" name="id_application" value="{{ $application->id }}">
                                <input class="btn-text theme-primary" type="submit" value="Отказались">
                            </form>
                        </div>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</main>
@endsection