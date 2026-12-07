@extends('layout')

@section('content')  
            <div class="container flex-grow-1 d-flex justify-content-center my-4 gap-8">
                @if ($myAnimal->photo != '')
                     <img src="{{asset('storage/'.$myAnimal->photo)}}" class="w-50 flex-shrink-0 object-fit-cover rounded-8" alt="{{$myAnimal->name}}">
                @else 
                    <img src="{{asset('images/notImage.png')}}" class="w-50 flex-shrink-0 object-fit-cover rounded-8" alt="{{$myAnimal->name}}">
                @endif
                <div class="flex-grow-1 min-w-0 d-flex flex-column gap-5">
                    <div class="d-flex justify-content-between align-items-center">
                        <h2 class="fs-2xl fw-bold mb-0">{{$myAnimal->name}}</h2>
                    </div>
                    <span class="shelters d-inline-block align-self-start rounded-pill px-6 py-2 fw-semibold">Дата рождения: {{date('d.m.Y', strtotime($myAnimal->age))}}</span>
                    <p>Тип животного: {{$myAnimal->type}}</p>
                    <p>{{$myAnimal->desc}}</p>
                  
                </div>
            </div>
@endsection