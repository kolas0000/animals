@extends('layout')

@section('content')
<main class="container">
    <h3>Отзыв на заявку №{{ $application->id }} — {{ $application->animal->name }}</h3>
    <form action="{{ route('user.createReview') }}" method="post">
        @csrf
        <input type="hidden" value="{{ $application->id }}" name="id_request">
        <div class="mb-3">
            <p class="mb-0 fw-semibold">Оцените приют</p>
            <div class="rating">
                
                <input type="radio" name="rating" value="5" id="star5">
                <label for="star5">★</label>

                <input type="radio" name="rating" value="4" id="star4">
                <label for="star4">★</label>

                <input type="radio" name="rating" value="3" id="star3">
                <label for="star3">★</label>

                <input type="radio" name="rating" value="2" id="star2">
                <label for="star2">★</label>

                <input type="radio" name="rating" value="1" id="star1">
                <label for="star1">★</label>
            </div>
        </div>
        @error('grade')
        <div class="alert theme-danger" role="alert">
            {{ $message }}
        </div>
        @enderror
        <div class="mb-3">
            <label class="form-label">Описание</label>
            <input type="text" class="form-control" name="desc" required>
        </div>
        @error('desc')
        <div class="alert theme-danger" role="alert">
            {{ $message }}
        </div>
        @enderror
        <input class="btn-text theme-primary" type="submit" value="Добавить">
    </form>
</main>
@endsection