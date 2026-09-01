<x-guest-layout>
    <h2 class="text-center text-lg font-bold text-azul-950 mb-1">Iniciar sesión</h2>
    <p class="text-center text-xs text-gray-400 mb-5">Ingresá con tu nombre de usuario</p>

    @if (session('status'))
        <div class="mb-4 text-sm text-emerald-600">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-3 py-2 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form id="reiLoginForm" method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Usuario</label>
            <div class="relative">
                <i data-lucide="user" class="absolute left-3 top-3 size-4 text-gray-400"></i>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus placeholder="ej. jeffryzeas"
                       class="w-full rounded-lg border-gray-300 pl-9 focus:border-azul-600 focus:ring-azul-600">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
            <div class="relative">
                <i data-lucide="lock" class="absolute left-3 top-3 size-4 text-gray-400"></i>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full rounded-lg border-gray-300 pl-9 focus:border-azul-600 focus:ring-azul-600">
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remember" class="rounded text-azul-600 focus:ring-azul-600">
            Recordarme
        </label>

        {{-- reCAPTCHA v3 (invisible, sin casilla) --}}
        @if(!empty($perfil->recaptcha_site))
            <input type="hidden" name="g-recaptcha-response" id="reiRecaptchaToken">
        @endif

        <button class="w-full inline-flex items-center justify-center gap-2 bg-azul-800 hover:bg-oro-500 text-white font-semibold px-4 py-2.5 rounded-lg">
            <i data-lucide="log-in" class="size-4"></i> Entrar
        </button>

        @if(!empty($perfil->recaptcha_site))
            <p class="text-center text-[10px] text-gray-400">Protegido por reCAPTCHA</p>
        @endif
    </form>

    <script src="https://unpkg.com/lucide@latest"></script>
    <script>lucide.createIcons();</script>

    @if(!empty($perfil->recaptcha_site))
        <script src="https://www.google.com/recaptcha/api.js?render={{ $perfil->recaptcha_site }}"></script>
        <script>
            (function(){
                var form = document.getElementById('reiLoginForm');
                var enviando = false;
                form.addEventListener('submit', function(e){
                    if (enviando) return;           // ya tiene token, dejar pasar
                    e.preventDefault();
                    grecaptcha.ready(function(){
                        grecaptcha.execute('{{ $perfil->recaptcha_site }}', {action: 'login'}).then(function(token){
                            document.getElementById('reiRecaptchaToken').value = token;
                            enviando = true;
                            form.submit();
                        });
                    });
                });
            })();
        </script>
    @endif
</x-guest-layout>
