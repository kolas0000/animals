@extends('layout')

@section('content')
<main class="container mt-10 animals-page d-flex flex-column flex-grow-1">
    <div class="animals-breadcrumbs">
        <span><a href="{{route('index')}}">Главная</a></span> / Приюты
    </div>

    <div class="my-6 d-flex flex-column align-items-start">
        <h2>Приюты</h2>
        <p class="descH2 mb-0">Информация о приютах: название, адрес, описание и количество
животных.</p>
    </div>
    
    <div class="shelters py-12 my-auto">
        <div class="mx-12"> 
            <div class="row g-4">
                @if ($shelters->isEmpty())
                    <div class="col-12">
                        <p class="text-center" role="status">Приютов пока нет</p>
                    </div>
                @else
                @foreach ($shelters as $shelter)
                         <div class="col-12 lg:col-4">
                    <section class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center gap-4 px-5 py-3"><img src="{{ asset('images/home.png') }}" width="26" height="24" alt=""> <h4 class="card-title d-flex justify-content-between mb-0">Приют «{{$shelter->name}}»</h4></div>
                            <p class="card-text px-5 py-3">{{$shelter->desc}}</p>
                            <div class="d-flex column-gap-6 px-5 py-3"><p>{{$shelter->address}}</p> | <p>{{ $shelter->animals_count }} животных</p></div>
                        </div>
                    </section>
                </div>
                @endforeach
                @endif
            
            </div>
        </div>
    </div>
</main>
@endsection