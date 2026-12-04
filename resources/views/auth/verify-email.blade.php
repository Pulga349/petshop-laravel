<x-guest-layout>
    <div class="mb-4 text-sm text-neutral-400">
        ¡Gracias por registrarte! Antes de empezar, verificá tu correo electrónico haciendo clic en el enlace que te enviamos. Si no lo recibiste, podemos enviarte otro.
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 border border-success/30 bg-success/10 px-3 py-2 text-sm font-medium text-white">
            Se envió un nuevo enlace de verificación al correo que usaste al registrarte.
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    Reenviar verificación
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-white hover:text-neutral-300">
                Cerrar sesión
            </button>
        </form>
    </div>
</x-guest-layout>
