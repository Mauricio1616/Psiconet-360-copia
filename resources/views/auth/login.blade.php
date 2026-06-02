<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center p-4 bg-b-pri md:bg-gray-100 bg-b-pri md:bg-none">

        <div class="max-w-4xl w-full bg-white rounded-2xl shadow-lg flex flex-col md:flex-row overflow-hidden">

            <!-- Left panel: Login form -->
            <div class="w-full md:w-1/2 p-6 md:p-10 flex flex-col justify-center">
                <!-- Logo en móvil -->
                <div class="text-center mb-6 md:hidden">
                    <img src="{{ asset('img/logo-r.png') }}" alt="Psiconet 360"
                        class="mx-auto w-28 h-auto drop-shadow-[0_10px_10px_rgba(0,0,0,0.4)]">
                </div>



                <x-validation-errors class="mb-4" />

                @if (session('status'))
                    <div class="mb-4 text-green-600 text-center">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    <!-- Texto en desktop -->
                    <h1 class="hidden md:block text-4xl font-bold mb-6 text-[#022873] text-center md:text-left"><img src="{{ asset('img/logo.png') }}" alt="Psiconet 360"
                        class="mx-auto w-28 h-auto "></h1>

                    <div class="relative">
                        <x-input id="registroUniversitario" type="text" name="registroUniversitario"
                            :value="old('registroUniversitario')" required autofocus placeholder="Registro universitario"
                            class="w-full border-gray-300 rounded-xl pl-12 pr-4 py-2 focus:ring-2 focus:ring-[#BF0413]" />
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-[#8C142A]">
                            <i class="bi bi-person-fill"></i>
                        </span>
                    </div>

                    <div class="relative">
                        <x-input id="password" type="password" name="password" required placeholder="Contraseña"
                            class="w-full border-gray-300 rounded-xl pl-12 pr-12 py-2 focus:ring-2 focus:ring-[#BF0413]" />
                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-[#8C142A]">
                            <i class="bi bi-lock-fill"></i>
                        </span>
                        <span id="togglePwd"
                            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-[#8C142A] cursor-pointer">
                            <i class="bi bi-eye"></i>
                        </span>
                    </div>

                    <div class="flex flex-col sm:flex-row justify-between items-center">
                        <label class="flex items-center space-x-2 mb-2 sm:mb-0">
                            <x-checkbox id="remember_me" name="remember" />
                            <span class="text-gray-600 text-sm">Recordarme</span>
                        </label>
                        @if (Route::has('password.request'))
                            <a class="text-[#022873] text-sm hover:underline hover:text-[#BF0413]"
                                href="{{ route('password.request') }}">
                                ¿Olvidaste tu contraseña?
                            </a>
                        @endif
                    </div>

                    <x-button
                        class="w-full py-2 rounded-xl bg-[#022873] hover:bg-[#BF0413] text-[#CCD1D9] font-semibold flex items-center justify-center space-x-2">
                        Iniciar sesión
                    </x-button>
                </form>
            </div>

            <!-- Divider -->
            <div class="hidden md:block w-0.5 bg-[#022873]"></div>

            <!-- Right panel: Branding & Info -->
            <div class="w-full md:w-1/2 bg-[#022873] text-[#CCD1D9] p-6 md:p-10 hidden md:flex flex-col justify-center">
                <p class="text-2xl md:text-3xl font-bold mb-6 text-white">COMPROMISO</p>
                <ul class="space-y-2 text-sm md:text-lg">
                    <li>Con tu desarrollo personal.</li>
                    <li>Con tu formación profesional.</li>
                    <li>Con el desarrollo socioeconómico.</li>
                    <li>Con tu futuro.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Toggle password script -->
    <script>
        const pwd = document.getElementById('password');
        const toggle = document.getElementById('togglePwd');
        toggle.addEventListener('click', () => {
            if (pwd.type === 'password') {
                pwd.type = 'text';
                toggle.innerHTML = '<i class="bi bi-eye-slash"></i>';
            } else {
                pwd.type = 'password';
                toggle.innerHTML = '<i class="bi bi-eye"></i>';
            }
        });
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</x-guest-layout>
