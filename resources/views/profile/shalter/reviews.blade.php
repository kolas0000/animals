@extends('layout')

@section('content')
<main class="container">
    <h3>Отзывы</h3>
    <div class="progress my-5" role="progressbar" aria-label="Example with label" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
  <div class="progress-bar" style="width: {{$allProgress}}%">{{$allProgress}}%</div>
</div>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Номер отзыва</th>
                <th scope="col">Номер заявки</th>
                <th scope="col">Животное</th>
                <th scope="col">Пользователь</th>
                <th scope="col">Отзыв</th>
                <th scope="col">Оценка</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reviews as $review)
            <tr class="align-middle">
                <th>{{ $review->id }}</th>
                <td>{{ $review->requestShelter->id }}</td>
                <td>{{ $review->requestShelter->animal->name }}</td>
                <td>{{ $review->user->fullname ?? '-' }}</td>
                <td>{{ $review->desc }}</td>
                <td>{{ $review->grade }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</main>
@endsection
