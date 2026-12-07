@extends('layout')

@section('content')
<main class="container mt-10 animals-page">
    <div class="animals-breadcrumbs">
        <span><a href="{{route('index')}}">Главная</a></span> / Животные
    </div>

    <div class="my-6 d-flex flex-column align-items-start">
        <h2>Все животные</h2>
        <p class="descH2 mb-0">Полный реестр анкет из приютов-партнёров. Отфильтруйте по виду, возрасту и статусу.</p>
    </div>
        @error('role')
                            <div class="alert theme-danger mb-5"  role="alert">
                                {{ $message }}
                            </div>
                            @enderror
    <form action="{{ route('filters') }}" method="post" class="animals-filters d-flex flex-wrap align-items-center gap-2">
        @csrf
        <select class="animals-filter-select" name="filterOne">
            <option value="">Приют</option>
            @foreach ($shelters as $shelter)
            <option value="{{ $shelter->id }}">{{ $shelter->name }}</option>
            @endforeach
        </select>
        <select class="animals-filter-select" name="filterTwo">
            <option value="">Статус</option>
            @foreach ($statuses as $status)
            <option value="{{ $status->id }}">{{ $status->name }}</option>
            @endforeach
        </select>
        <input class="animals-filter-button" value="Показать" type="submit">
    </form>

    <div class="mt-5 row g-4">
        @if ($animals->isEmpty())
        <div class="col-12">
            <p class="text-center" role="status">Животных пока нет</p>
        </div>
        @else
        @foreach($animals as $animal)
        <div class="col-12 md:col-6 lg:col-3" data-bs-toggle="dialog" data-bs-target="#dialog-{{$animal->id}}">
            <section class="card">
                @if ($animal->photo != '')
                <img src="{{asset('storage/'.$animal->photo)}}" style="width:100%; height:200px ">
                @else
                <img src="{{asset('images/notImage.png')}}" style="width:100%; height:200px">
                @endif

                <div class="card-body">
                    <h4 class="card-title d-flex justify-content-between align-items-center">{{$animal->name}} <span>{{date('d.m.Y', strtotime($animal->age))}}</span></h4>
                    <p class="card-text">{{$animal->desc}}</p>
                    <p>📍 {{$animal->shelter->name}}</p>
                </div>
            </section>
        </div>
        <dialog class="dialog dialog-slide-down" id="dialog-{{$animal->id}}">
            <div class="dialog-header">
                <button type="button" class="btn-close" data-bs-dismiss="dialog" aria-label="Close"></button>
            </div>
            <div class="dialog-body d-flex gap-8">
                <img src="{{asset('storage/'.$animal->photo)}}" class="w-50 flex-shrink-0 object-fit-cover rounded-8" alt="{{$animal->name}}">
                <div class="flex-grow-1 min-w-0 d-flex flex-column gap-5">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="fs-2xl fw-bold mb-0">{{$animal->name}}</h2>
                        <p class="shelters rounded-pill px-3 py-2 mb-0 d-flex align-items-baseline gap-2">
                            @if($animal->statusAnimal->name == 'в приюте')
                            <span class="tile-green d-inline-block rounded-circle p-1"></span>
                            @else ($animal->statusAnimal->name == 'забрали')
                            <span class="tile-red d-inline-block rounded-circle p-1"></span>
                            @endif
                            {{$animal->statusAnimal->name}}
                        </p>
                    </div>
                    <span class="shelters d-inline-block align-self-start rounded-pill px-6 py-2 fw-semibold">Дата рождения: {{date('d.m.Y', strtotime($animal->age))}}</span>
                    <p>{{$animal->desc}}</p>
                    <div class="d-flex flex-column justify-content-between flex-grow-1">
                        <div class="shelters w-100 p-5">
                            <p class="fw-bold fs-lg">Приют "{{$animal->shelter->name}}"
                            <p>
                            <p class="fs-md">📍 {{$animal->shelter->address}}</p>
                        </div>

                        <form action="{{ route('shelter.applications.store') }}" method="post" class="d-flex flex-column gap-5 tile-dark px-4 py-6 rounded-8">
                            @csrf
                            <input type="hidden" name="animal_id" value="{{$animal->id}}">
                            <h4 class="fs-lg fw-semibold mb-0">Записаться на встречу</h4>
                            <input class="form-control bg-secondary text-white border-0 col-12" type="datetime-local" name="meeting_date" required>
                         
                            <button class="btn tile-green text-dark w-100 py-3" type="submit">Отправить заявку</button>
                        </form>
                    </div>
                </div>
            </div>

        </dialog>
        @endforeach
        @endif


</main>
@endsection