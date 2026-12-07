@extends('layout')

@section('content')
<div class="container flex-grow-1 d-flex align-items-center justify-content-center my-4">
    <div class="row w-100 mx-0 justify-content-center">
        <div class="col-12 xl:col-12">
            <div class="row g-0 rounded-9 overflow-hidden shadow" style="min-height: 75vh;">
                <div class="col-12 md:col-3 p-5 py-10 profile-nav">
                    <h1 class="h3 mb-2">Найдёныш</h1>
                    <p class="mb-4">Личный кабинет - {{auth()->user()->fullname}}</p>

                    <nav class="d-grid gap-6 py-6">
                        @if (auth()->user()->role_id == 1)
                        <a class="btn-outline theme-primary text-start justify-content-start">Моя информация</a>
                        <a class="btn-outline theme-primary text-start justify-content-start" href="{{route('requests')}}">Мои заявки</a>
                        <a class="btn-outline theme-primary text-start justify-content-start" href="{{ route('profile.user.reviews') }}">Мои отзывы</a>
                        <a class="btn-outline theme-primary text-start justify-content-start" href="{{ route('role-form.create') }}">Сменить роль</a>
                        @elseif (auth()->user()->role_id == 2)
                        <a class="btn-outline theme-primary text-start justify-content-start">Моя информация</a>
                        <a class="btn-outline theme-primary text-start justify-content-start" href="{{route('admin.users')}}">Пользователи</a>
                        <a class="btn-outline theme-primary text-start justify-content-start" href="{{route('admin.moderation')}}">Заявки на смену роли</a>
                        <a class="btn-outline theme-primary text-start justify-content-start" href="{{ route('admin.shelters') }}">Приюты</a>
                        <a class="btn-outline theme-primary text-start justify-content-start" href="{{ route('admin.animals') }}">Животные</a>
                        @elseif (auth()->user()->role_id == 3)
                        @if($hasShelter == true)
                        <a class="btn-outline theme-primary text-start justify-content-start" href="{{ route('shelter.applications') }}">Заявки на встречу</a>
                        <a class="btn-outline theme-primary text-start justify-content-start" href="{{ route('shelter.pets') }}">Животные приюта</a>
                        <a class="btn-outline theme-primary text-start justify-content-start" href="{{ route('shelter.animals.create') }}">Добавить животное</a>
                        <a class="btn-outline theme-primary text-start justify-content-start" href="{{ route('shelter.reviews') }}">Отзывы</a>
                        @else
                        <a class="btn-outline theme-primary text-start justify-content-start" href="{{ route('shelter.create') }}">Добавить приют</a>
                        @endif
@endif
                    </nav>
                </div>
                <div class="col-12 md:col-9 p-5 py-12 bg-1">
                        @include('profile.user.updateData')        
                </div>
            </div>
        </div>
    </div>
</div>
@endsection