@extends('layout')

@section('content')
<main class="container">
<table class="table">
  <thead>
    <tr>
      <th scope="col">Номер заявки</th>
      <th scope="col">Кличка животного</th>
      <th scope="col">Дата встречи</th>
      <th scope="col">Приют</th>
      <th scope="col">Статус</th>
      <th scope="col">Действие</th>

    </tr>
  </thead>
  <tbody>
    @foreach ($shelterRequests as $shelterRequest)
    <tr>
      <th>{{$shelterRequest->id}}</th>
      <td><a href="{{ route('Myanimal', $shelterRequest->animal->id) }}">{{$shelterRequest->animal->name}}</a></td>
      <td>{{date('d.m.Y', strtotime($shelterRequest->meeting_date))}}</td>
      <td>{{$shelterRequest->animal->shelter->name}}</td>
      <td>{{$shelterRequest->status->name}}</td>
             <td>
                    @if ($shelterRequest->status->name == 'Завершена' && !$shelterRequest->review)
                                <a class="btn-text theme-primary" href="{{route('createReview', $shelterRequest->id)}}">Оставить отзыв</a>
                    @endif
                </td>
    </tr>
    @endforeach
</table>
</main>
@endsection