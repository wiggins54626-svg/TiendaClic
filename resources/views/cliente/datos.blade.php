<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">Mis datos</h2>
        <p class="mt-1 text-sm text-muted">Se usan para rellenar tu dirección de envío cuando compras.</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            {{-- Mensaje de confirmación --}}
            @if (session('success'))
                <div class="alert-ok">{{ session('success') }}</div>
            @endif

            {{-- Errores de validación --}}
            @if ($errors->any())
                <div class="alert-bad">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Datos de la cuenta (solo lectura) --}}
            <div class="card card-body">
                <h3 class="section-title mb-4">Mi cuenta</h3>

                <div class="grid grid-cols-1 gap-4 text-sm md:grid-cols-2">
                    <div>
                        <p class="text-muted">Nombre</p>
                        <p class="text-ink">{{ Auth::user()->name }}</p>
                    </div>

                    <div>
                        <p class="text-muted">Correo electrónico</p>
                        <p class="text-ink">{{ Auth::user()->email }}</p>
                    </div>
                </div>

                <p class="mt-4 text-sm text-muted">
                    Para cambiar tu nombre, correo o contraseña ve a
                    <a href="{{ route('profile.edit') }}" class="text-brand-300 hover:text-brand-400">Mi perfil</a>.
                </p>
            </div>

            {{-- Datos de contacto y envío --}}
            <div class="card card-body">
                <h3 class="section-title mb-6">Contacto y envío</h3>

                <form method="POST" action="{{ route('mis-datos.update') }}">

                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 mb-4">

                        <div>
                            <label for="telefono" class="label">Teléfono</label>

                            <input
                                type="text"
                                id="telefono"
                                name="telefono"
                                value="{{ old('telefono', $cliente->telefono ?? '') }}"
                                required
                                class="input @error('telefono') !border-bad @enderror"
                            >
                        </div>

                        <div>
                            <label for="ciudad" class="label">Ciudad</label>

                            <input
                                type="text"
                                id="ciudad"
                                name="ciudad"
                                value="{{ old('ciudad', $cliente->ciudad ?? '') }}"
                                required
                                class="input @error('ciudad') !border-bad @enderror"
                            >
                        </div>

                    </div>

                    <div class="mb-6">
                        <label for="direccion" class="label">Dirección de envío</label>

                        <input
                            type="text"
                            id="direccion"
                            name="direccion"
                            value="{{ old('direccion', $cliente->direccion ?? '') }}"
                            required
                            class="input @error('direccion') !border-bad @enderror"
                        >
                    </div>

                    <div class="flex justify-end gap-3">

                        <a href="{{ route('dashboard') }}" class="btn-secondary">
                            Cancelar
                        </a>

                        <button type="submit" class="btn-primary">
                            Guardar datos
                        </button>

                    </div>

                </form>
            </div>

        </div>
    </div>
</x-app-layout>
