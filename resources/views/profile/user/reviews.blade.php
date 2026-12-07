@extends('layout')

@section('content')
<main class="container">
<table class="table">
  <thead>
    <tr>
      <th scope="col">Номер заявки</th>
      <th scope="col">Животное</th>
      <th scope="col">Описание</th>
      <th scope="col">Оценка</th>
      <th scope="col">Дата создания</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($Reviews as $Review)
    <tr>
      <th>{{ $Review->requestShelter?->id ?? 'Старая запись' }}</th>
      <td>{{ $Review->requestShelter?->animal?->name ?? '—' }}</td>
      <td>{{$Review->desc}}</td>
      <td>{{ $Review->grade }}</td>
      <td>{{date('d.m.Y', strtotime($Review->created_at))}}</td>
    </tr>
    @endforeach
</table>
</main>
@endsection