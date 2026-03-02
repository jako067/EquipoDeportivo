@extends('layout.layout')

@section('title', 'Principal')


@section('content')
    <h1>{{__('index.mainPage')}}</h1>
    @auth

        {{-- El siguiente div solo se mostrará si se está logueado --}}
        <h2>{{__('index.welcome')}}{{Auth::check() ? Auth::user()->name : 'invitado'}}</h2>
    @else
        {{-- El siguiente div solo se mostrará si no se está logueado --}}
        <div>
            <h1>{{__('index.access')}}</h1>

            <form action="{{ route('login') }}" method="post">
                @csrf

                <label for="email">{{__('index.electronicEmail')}}</label>
                <br>
                <input type="text" name="email" id="email" value="">
                <br>

                <label for="password">{{__('index.password')}}</label>
                <br>
                <input type="password" name="password" id="password">
                <br>

                <input type="submit" value="{{__('index.getin')}}">
            </form>

            @isset($error)
                <div>
                   {{__('index.errorEnteringToTheApplicaction')}}
                </div>
            @endisset
        </div>
    @endauth
@endsection
