<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Component;

new class extends Component {
    public $email = '';
    public $password = '';

    public function ingresar()
    {
        $this->validate(
            [
                'email' => ['required', 'email'],
                'password' => ['required'],
            ],
            [
                'email.required' => 'El correo electrónico es obligatorio.',
                'email.email' => 'Ingrese un correo electrónico válido.',
                'password.required' => 'La contraseña es obligatoria.',
            ]
        );

        $clave = 'login:' . strtolower(trim($this->email));

        if (RateLimiter::tooManyAttempts($clave, 5)) {
            $segundos = RateLimiter::availableIn($clave);
            $this->addError('email', "Demasiados intentos. Espera {$segundos} segundos.");
            return;
        }

        if (Auth::attempt(['email' => trim($this->email), 'password' => $this->password])) {
    RateLimiter::clear($clave);
    session()->regenerate();
    session()->forget('url.intended');
    return redirect()->route('productos.index');
}

        RateLimiter::hit($clave, 60);
        $this->addError('email', 'Correo o contraseña incorrectos.');
    }
};
?>

<div class="max-w-md mx-auto mt-10 bg-white p-8 rounded-xl shadow-md border border-[#F8BBD0]">
    <div class="text-center mb-6">
        <span class="inline-block px-3 py-1 text-xs font-semibold text-[#880E4F] bg-[#FCE4EC] rounded-full mb-2">
            Acceso al Sistema
        </span>
        <h1 class="text-2xl font-bold text-[#D81B60]">Iniciar Sesión</h1>
        <p class="text-sm text-gray-500 mt-1">Ingresa tus credenciales para gestionar el almacén</p>
    </div>

    <form wire:submit="ingresar" class="space-y-4">
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Correo electrónico</label>
            <input
                id="email"
                type="email"
                wire:model="email"
                placeholder="admin@almacen.pe"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#D81B60] focus:border-[#D81B60]"
            >
            @error('email')
                <p class="text-sm text-red-600 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
            <input
                id="password"
                type="password"
                wire:model="password"
                placeholder="••••••••"
                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#D81B60] focus:border-[#D81B60]"
            >
            @error('password')
                <p class="text-sm text-red-600 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="w-full py-2.5 px-4 bg-[#D81B60] hover:bg-[#AD1457] text-white font-semibold rounded-lg shadow-sm transition cursor-pointer"
        >
            Ingresar
        </button>
    </form>
</div>
