<x-guest-layout>
    <h2 class="text-center text-lg font-bold text-azul-950 mb-1">Iniciar sesión</h2>
    <p class="text-center text-xs text-gray-400 mb-5 flex items-center justify-center gap-1"><i data-lucide="shield-check" class="size-3.5 text-emerald-500"></i> Acceso seguro</p>

    @if (session('status'))
        <div class="mb-4 text-sm text-emerald-600">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 text-red-700 px-3 py-2 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form id="reiLoginForm" method="POST" action="{{ route('login') }}" class="space-y-4" autocomplete="on">
        @csrf

        {{-- Trampa anti-bots (invisible para personas) --}}
        <div style="position:absolute;left:-9999px;top:-9999px" aria-hidden="true">
            <label>No llenar</label>
            <input type="text" name="website" tabindex="-1" autocomplete="off">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Usuario</label>
            <div class="relative">
                <i data-lucide="user" class="absolute left-3 top-3 size-4 text-gray-400"></i>
                <input type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username"
                       class="w-full rounded-lg border-gray-300 pl-9 focus:border-azul-600 focus:ring-azul-600">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Contraseña</label>
            <div class="relative">
                <i data-lucide="lock" class="absolute left-3 top-3 size-4 text-gray-400"></i>
                <input type="password" name="password" required autocomplete="current-password" placeholder="••••••••"
                       class="w-full rounded-lg border-gray-300 pl-9 pr-10 focus:border-azul-600 focus:ring-azul-600">
                <button type="button" onclick="reiVerClave(this)" tabindex="-1" class="absolute right-3 top-2.5 text-gray-400 hover:text-azul-800"><i data-lucide="eye" class="size-4"></i></button>
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remember" class="rounded text-azul-600 focus:ring-azul-600">
            Recordarme
        </label>

        @if(!empty($perfil->recaptcha_site))
            <input type="hidden" name="g-recaptcha-response" id="reiRecaptchaToken">
        @endif

        <button id="reiBtnEntrar" class="w-full inline-flex items-center justify-center gap-2 bg-azul-800 hover:bg-oro-500 text-white font-semibold px-4 py-2.5 rounded-lg transition-colors">
            <i data-lucide="log-in" class="size-4"></i> <span>Entrar</span>
        </button>

        <p class="text-center text-[10px] text-gray-400">Protegido con verificación de seguridad</p>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function(){
            if (window.lucide) window.lucide.createIcons();
        });

        function reiVerClave(btn){
            var inp = btn.parentElement.querySelector('input');
            inp.type = inp.type === 'password' ? 'text' : 'password';
        }

        // Loading no bloqueante en el botón al enviar
        var reiForm = document.getElementById('reiLoginForm');
        function reiLoadingBoton(){
            var b = document.getElementById('reiBtnEntrar');
            if (!b) return;
            b.disabled = true;
            b.innerHTML = '<svg class="animate-spin size-4" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" stroke="white" stroke-opacity="0.3" stroke-width="3"></circle><path d="M22 12a10 10 0 0 1-10 10" stroke="white" stroke-width="3" stroke-linecap="round"></path></svg> <span>Ingresando...</span>';
        }
    </script>

    @if(!empty($perfil->recaptcha_site))
        <script src="https://www.google.com/recaptcha/api.js?render={{ $perfil->recaptcha_site }}"></script>
        <script>
            (function(){
                var enviando = false;
                reiForm.addEventListener('submit', function(e){
                    if (enviando) return;
                    e.preventDefault();
                    reiLoadingBoton();
                    grecaptcha.ready(function(){
                        grecaptcha.execute('{{ $perfil->recaptcha_site }}', {action: 'login'}).then(function(token){
                            document.getElementById('reiRecaptchaToken').value = token;
                            enviando = true;
                            reiForm.submit();
                        });
                    });
                });
            })();
        </script>
    @else
        <script>
            reiForm.addEventListener('submit', function(){ reiLoadingBoton(); });
        </script>
    @endif
</x-guest-layout>
