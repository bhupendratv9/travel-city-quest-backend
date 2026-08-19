<x-layouts.guest title="Admin Login">

    <main class="w-full max-w-[440px] mx-auto">

        <!-- Central White Card -->
        <div class="login-card p-2 flex flex-col items-center">

            <!-- Branding Section -->
            <div class="mb-stack-lg flex flex-col items-center gap-2">

                <div class=" rounded-lg flex items-center justify-center mb-2">
                    <div class="text-center mb-1">
                        <img src="{{ asset('images/Logo.webp') }}"
                            alt="{{ config('app.name') }}"
                            class="mx-auto h-32 w-auto mb-0">

                        @isset($subtitle)
                        <p class="text-sm text-on-surface-variant tracking-wide uppercase">
                            {{ $subtitle }}
                        </p>
                        @endisset
                    </div>
                </div>

                <p class="text-label-md text-slate-500 uppercase tracking-widest font-semibold">
                    Admin Portal
                </p>

            </div>

            <!-- Errors -->
            @if ($errors->any())
            <div class="w-full mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-600">
                {{ $errors->first() }}
            </div>
            @endif

            <!-- Login Form -->
            <form method="POST"
                action="{{ route('login.post') }}"
                class="w-full space-y-stack-md">

                @csrf

                <!-- Email Field -->
                <div class="space-y-1">

                    <label class="text-label-md text-slate-700 block font-semibold" for="email">
                        Email Address
                    </label>

                    <div class="relative">

                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">
                            mail
                        </span>

                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            placeholder="admin@cityquest.com"
                            required
                            class="w-full pl-10 pr-4 py-3 bg-white border border-slate-200 rounded-lg text-[#0f1419] text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary-container outline-none transition-all placeholder:text-slate-300" />

                    </div>

                </div>

                <!-- Password Field -->
                <div class="space-y-1">

                    <label class="text-label-md text-slate-700 block font-semibold" for="password">
                        Password
                    </label>

                    <div class="relative">

                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">
                            lock
                        </span>

                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="••••••••"
                            required
                            class="w-full pl-10 pr-12 py-3 bg-white border border-slate-200 rounded-lg text-[#0f1419] text-body-md focus:ring-2 focus:ring-primary/20 focus:border-primary-container outline-none transition-all placeholder:text-slate-300" />

                        <button
                            type="button"
                            id="togglePassword"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">

                            <span class="material-symbols-outlined text-[20px]" id="eyeIcon">
                                visibility
                            </span>

                        </button>

                    </div>

                </div>

                <!-- Remember Me -->
                <!-- <div class="flex items-center justify-between py-2">

                    <label class="flex items-center gap-2 cursor-pointer group">

                        <input
                            type="checkbox"
                            name="remember"
                            class="w-4 h-4 rounded border-slate-300 text-primary-container focus:ring-primary/20" />

                        <span class="text-body-md text-slate-600 group-hover:text-slate-900 transition-colors">
                            Remember me
                        </span>

                    </label>

                    <a href="#" class="text-label-md text-primary-container hover:underline">
                        Forgot password?
                    </a>

                </div> -->

                <!-- Submit Button -->
                <button
                    type="submit"
                    class="w-full bg-[#2196f3] hover:bg-[#1e88e5] text-white text-headline-md py-4 rounded-lg shadow-sm transition-all active:scale-[0.98] mt-4 flex items-center justify-center gap-2 font-semibold">

                    <span>Sign In</span>

                    <span class="material-symbols-outlined text-[20px]">
                        login
                    </span>

                </button>

            </form>

            <!-- Support Footer -->


        </div>

        <!-- System Status -->


    </main>

    <script>
        const password = document.getElementById("password");
        const togglePassword = document.getElementById("togglePassword");
        const eyeIcon = document.getElementById("eyeIcon");

        togglePassword.addEventListener("click", () => {

            if (password.type === "password") {
                password.type = "text";
                eyeIcon.textContent = "visibility_off";
            } else {
                password.type = "password";
                eyeIcon.textContent = "visibility";
            }

        });
    </script>

</x-layouts.guest>