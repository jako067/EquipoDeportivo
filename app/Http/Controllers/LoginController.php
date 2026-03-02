<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller
{
    public function login(Request $request): View|RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('web')->attempt($credentials)) {

            $request->session()->regenerate();
            return redirect()->route('index');
        } else {
            $error = "Error al acceder a la aplicación";
            return view('index', compact('error'));
        }
        // Intentar hacer el login
        // si se consigue hacer el login se debe redirigir a la ruta index
        // si no se consigue hacer el login se deber devolver la vista index enviando el siguiente error:
        //        $error = 'Error al acceder a la aplicación';
    }

    public function logout(Request $request): RedirectResponse
    {

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('index');
        // Desloguear y redirigir a la ruta index

    }
}
