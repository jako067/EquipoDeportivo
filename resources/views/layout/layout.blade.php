<!DOCTYPE html>
<html lang="Poner aquí el idioma en el que está configurado la web">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title') {{__('layaout.ExamDiego')}}</title>
    </head>

    <body>
        @include('layout.partials.nav')
        {{-- Sustituir ES por el idioma en el que esté congfigurado la aplicación --}}
        {{__('layaout.IdiomOfTheApplication')}}

        @yield('content')
    </body>
</html>

