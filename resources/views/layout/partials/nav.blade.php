<header>

    {{-- mostrar o 'invitado' o 'nombre de usuario logueado' --}}
    @if (Auth::check())
        {{ Auth::user()->name }}
    @else
        {{ __('nav.guest') }}
    @endif

    <a href="{{ route('index') }}">{{ __('nav.main') }}</a>

    @if (Auth::check())
        {{-- Salir y cuenta solo se mostrará si se está logueado --}}
        <a href="{{ route('logout') }}">{{ __('nav.exit') }}</a>
        <a href="{{ route('users.account') }}">{{ __('nav.account') }}</a>
        @isadmin
            {{-- Usuarios solo se mostrará si se esta logueado y se es admin --}}
            <a href="{{ route('users.index') }}">{{ __('nav.users') }}</a>
        @endisadmin

        @if (Auth::user()->rol == 'vip')
            {{-- Ofertas solo se mostrará si se esta logueado y se es miembro 'vip' --}}
            <a href="{{ route('sales') }}">{{ __('nav.sales') }}</a>
        @endif
    @else
        {{-- Regístrate solo se mostrará si no se está logueado --}}
        <a href="">{{ __('nav.register') }}</a>
    @endif

</header>
