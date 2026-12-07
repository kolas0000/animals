@extends('layout')

@section('content')

<div class="container mt-10">

  <div class="row all-block g-7">
    <div class="col-12 md:col-6 panel-column">
      <div class="main-panel d-flex flex-column justify-content-between">
        <h1>Забрать питомца — в пару кликов</h1>
        <a class="btn-outline theme-primary" href="{{route('animals')}}">Найти</a>
      </div>
    </div>

    <div class="col-12 md:col-6">
      <div class="row g-7">
        <div class="col-6">
          <div class="mini-tile tile-purple d-flex flex-column justify-content-end">
            @if ($animalOne)
              <p>{{ $animalOne->name }}</p>
              <p>{{ $animalOne->type }} · {{ date('d.m.Y', strtotime($animalOne->age)) }}</p>
            @else
              <p>Питомцы ждут вас</p>
              <p>Найдите нового друга</p>
            @endif
          </div>
        </div>
        <div class="col-6">
          <div class="mini-tile tile-green">
            <p>{{$countAnimalsAll}}</p>
            <p>животных ищут дом</p>
          </div>
        </div>
        <div class="col-6">
          <div class="mini-tile tile-peach d-flex flex-column justify-content-end">
            @if ($animalTwo)
              <p>{{ $animalTwo->name }}</p>
              <p>{{ $animalTwo->type }} · {{ date('d.m.Y', strtotime($animalTwo->age)) }}</p>
            @else
              <p>Ищут дом</p>
              <p>Новые анкеты скоро появятся</p>
            @endif
          </div>
        </div>
        <div class="col-6">
          <div class="mini-tile tile-dark">
            <div class="mb-5">{{$countShelterAll}} приютов</div>
            <p>рядом</p>
            <p>на связи</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="my-12 d-flex justify-content-between align-items-end px-12">
    <div>
      <h2>Ждут встречи</h2>
      <p class="descH2">Свежие анкеты животных из приютов-партнёров - с
        фото, статусом и приютом.</p>
    </div>
    <a class="fw-semibold text-decoration-none" href="{{route('animals')}}">Все животные →</a>
  </div>

  <div class="mt-5 row g-4">
    @if ($animals->isEmpty())
      <div class="col-12">
        <p class="text-center">Животных пока нет</p>
      </div>
    @else
      @foreach ($animals as $animal)
      <div class="col-12 lg:col-3">
        <section class="card h-100">
  
            @if ($animal->photo)
              <img class="rounded-5" src="{{ asset('storage/'.$animal->photo) }}" alt="{{ $animal->name }}" style="width: 100%; height: 200px; object-fit: cover;">
            @else
              <img class="rounded-5" src="{{ asset('images/notImage.png') }}" alt="{{ $animal->name }}" style="width: 100%; height: 200px; object-fit: cover;">
            @endif
      
          <div class="card-body">
            <h4 class="card-title d-flex justify-content-between">{{ $animal->name }} <span>{{ date('d.m.Y', strtotime($animal->age)) }}</span></h4>
            <p class="card-text">{{ $animal->type }}{{ $animal->desc }}</p>
            <p>📍 «{{ $animal->shelter->name }}», {{ $animal->shelter->address }}</p>
          </div>
        </section>
      </div>
      @endforeach
    @endif
  </div>

  <div class="shelters py-8 my-12">
  <div class="d-flex justify-content-between align-items-end px-12">
    <div>
      <h2>Приюты рядом</h2>
      <p class="descH2">Название, адрес и описание приюта</p>
    </div>
    <a class="fw-semibold text-decoration-none" href="{{route('shalters')}}">Все приюты →</a>
  </div>
   
  <div class="mx-12">
  <div class="mt-5 row g-4">
    @if ($shelters->isEmpty())
      <div class="col-12">
        <p class="text-center">Приютов пока нет</p>
      </div>
    @else
      @foreach ($shelters as $shelter)
      <div class="col-12 lg:col-4">
        <section class="card h-100">
          <div class="card-body">
            <div class="d-flex align-items-center gap-4 px-5 py-3"><img src="{{ asset('images/home.png') }}" width="26" height="24" alt=""> <h4 class="card-title d-flex justify-content-between mb-0">Приют «{{ $shelter->name }}»</h4></div>
            <p class="card-text px-5 py-3">{{ $shelter->desc }}</p>
            <div class="d-flex column-gap-6 px-5 py-3"><p>{{ $shelter->address }}</p> <p>{{ $shelter->animals_count }} животных</p></div>
          </div>
        </section>
      </div>
      @endforeach
    @endif

  </div>
  </div>
</div>
</div>
@endsection
