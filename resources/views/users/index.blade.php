@extends('layout.layout')

@section('title', 'Usuarios registrados')


@section('content')
    <h1>{{__('userslist.users')}}</h1>

    {{__('userslist.exists')}} {{ $users->count() }} {{__('userslist.usersOnTheSystem')}}.

    @if ($users->count() > 0)
        <table border="1">
            <thead>
                <tr>
                    <td>{{__('userslist.name')}}</td>
                    <td>{{__('userslist.email')}}</td>
                    <td>{{__('userslist.role')}}</td>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->rol }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        {{__('userslist.thereArentUsers')}}
    @endif
@endsection
