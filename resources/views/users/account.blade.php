@extends('layout.layout')

@section('title', 'Cuenta')


@section('content')
    <h1>{{__('account.informationOfTheAccount')}}</h1>
        {{__('account.ShowTheNameEmailLanguage')}} <br>

   {{__('account.name')}}: {{Auth::user()->name}} <br>

    {{__('account.email')}}: {{Auth::user()->email}} <br>
    {{__('account.role')}}: {{Auth::user()->rol}}   <br>
    {{__('account.language')}} : {{__('account.languageConf')}}

    @endsection
