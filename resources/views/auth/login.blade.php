<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Sign In — {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts & Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        .login-backdrop {
            background:
                radial-gradient(ellipse 55% 40% at 50% 0%, rgba(196, 128, 96, 0.35), transparent 70%),
                radial-gradient(ellipse 45% 50% at 15% 50%, rgba(160, 148, 140, 0.28), transparent 70%),
                radial-gradient(ellipse 45% 50% at 88% 55%, rgba(226, 222, 218, 0.9), transparent 70%),
                linear-gradient(135deg, #c9c3be 0%, #dedad6 45%, #bfb9b4 100%);
        }
        .signin-btn {
            background: linear-gradient(90deg, #ff5400 0%, #ff3b30 48%, #e44288 100%);
            box-shadow: 0 14px 28px -10px rgba(255, 72, 20, 0.55);
        }
        .signin-btn:hover {
            filter: brightness(1.05);
            box-shadow: 0 16px 32px -10px rgba(255, 72, 20, 0.65);
        }
    </style>
</head>
<body class="login-backdrop min-h-screen antialiased text-[#18181B] flex items-center justify-center p-4 sm:p-8">

    <div class="w-full max-w-[1060px] min-h-[650px] rounded-[36px] bg-[#26201E] shadow-[0_32px_90px_-24px_rgba(24,18,15,0.48)] overflow-hidden grid grid-cols-1 lg:grid-cols-12 relative">

        <!-- Left Dark Showcase Panel -->
        <div class="lg:col-span-6 relative bg-[#26201E] flex flex-col items-center justify-between overflow-hidden min-h-[460px] lg:min-h-[650px] pt-9 px-8">

            <!-- Subtle concentric rings -->
            <div class="pointer-events-none absolute top-[31%] left-1/2 -translate-x-1/2 -translate-y-1/2 w-[310px] h-[310px] rounded-full border border-white/[0.06]"></div>
            <div class="pointer-events-none absolute top-[31%] left-1/2 -translate-x-1/2 -translate-y-1/2 w-[450px] h-[450px] rounded-full border border-white/[0.035]"></div>
            <div class="pointer-events-none absolute -bottom-16 left-1/2 -translate-x-1/2 w-[420px] h-[260px] rounded-full bg-orange-500/10 blur-3xl"></div>

            <!-- Top tagline -->
            <p class="relative z-10 text-[11px] sm:text-xs font-light tracking-wide text-white/75 text-center">
                Global payments made simple &ndash; online payment solutions for you.
            </p>

            <!-- Hero headline -->
            <div class="relative z-10 mt-10 mb-6 text-center">
                <h1 class="text-[42px] sm:text-[52px] font-medium leading-[1.06] tracking-[-0.03em] text-white">
                    Manage<br>your money
                </h1>
            </div>

            <!-- Cartoon Character Illustration -->
            <div class="relative z-10 mt-auto w-full flex justify-center items-end">
                <div class="relative w-[300px] sm:w-[360px] -mb-2">
                    <img
                        src="{{ asset('images/login-cartoon.jpg') }}"
                        alt="Cartoon Developer"
                        class="w-full h-auto object-contain select-none"
                        style="-webkit-mask-image: radial-gradient(ellipse 82% 88% at 50% 58%, black 60%, transparent 100%); mask-image: radial-gradient(ellipse 82% 88% at 50% 58%, black 60%, transparent 100%);"
                    />
                </div>
            </div>

            <!-- Accessibility icon bottom-right of dark panel -->
            <span class="hidden lg:flex items-center justify-center w-6 h-6 rounded-full border border-[#D95A2B]/80 text-[#D95A2B] absolute bottom-5 right-9 z-20" title="Accessibility">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <circle cx="12" cy="7" r="1.5" fill="currentColor"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 11h10m-5 0v4m0 0l-2.5 4m2.5-4l2.5 4"/>
                </svg>
            </span>
        </div>

        <!-- Right White Form Panel -->
        <div class="lg:col-span-6 bg-white rounded-[32px] lg:rounded-[36px] lg:-ml-4 relative z-10 flex flex-col justify-between px-8 sm:px-14 py-9 shadow-[-14px_0_40px_rgba(0,0,0,0.18)]">

            <!-- Top Bar: Logo + Sign Up -->
            <div class="flex items-center justify-between">
                <a href="/" class="inline-flex items-center gap-2.5">
                    <!-- Signature multi-color gradient ring logo -->
                    <span class="w-6 h-6 rounded-full p-[3.5px] inline-flex items-center justify-center" style="background: conic-gradient(from 210deg, #ff5400, #ff8a00, #84cc16, #06b6d4, #6366f1, #ec4899, #ff5400);">
                        <span class="w-full h-full rounded-full bg-white"></span>
                    </span>
                    <span class="text-[17px] font-bold tracking-[-0.02em] text-[#141414]">Payoneer</span>
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 text-[12px] font-medium text-neutral-600 hover:text-[#141414] transition">
                        <svg class="w-4 h-4 text-neutral-500" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                            <circle cx="10" cy="8" r="3.2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 19a6 6 0 0112 0"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 8v4m-2-2h4"/>
                        </svg>
                        <span>Sign Up</span>
                    </a>
                @endif
            </div>

            <!-- Centered Form Area -->
            <div class="w-full max-w-[340px] mx-auto my-auto py-10">
                <h2 class="text-[30px] sm:text-[32px] font-normal tracking-[-0.025em] text-[#141414] mb-7">
                    Sign In
                </h2>

                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" x-data="{ showPassword: false }" class="space-y-4">
                    @csrf

                    <!-- Email or Username -->
                    <div>
                        <label for="email" class="sr-only">{{ __('Email') }}</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="Email or Username"
                            class="w-full rounded-full border border-neutral-200 bg-white px-5 py-3.5 text-[13px] text-[#141414] placeholder:text-neutral-400 shadow-[0_1px_2px_rgba(0,0,0,0.02)] transition focus:border-[#FF5400] focus:outline-none focus:ring-4 focus:ring-[#FF5400]/10"
                        />
                        <x-input-error :messages="$errors->get('email')" class="mt-2 pl-4" />
                    </div>

                    <!-- Password with toggle -->
                    <div>
                        <label for="password" class="sr-only">{{ __('Password') }}</label>
                        <div class="relative">
                            <input
                                id="password"
                                :type="showPassword ? 'text' : 'password'"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Password"
                                class="w-full rounded-full border border-neutral-200 bg-white pl-5 pr-12 py-3.5 text-[13px] text-[#141414] placeholder:text-neutral-400 shadow-[0_1px_2px_rgba(0,0,0,0.02)] transition focus:border-[#FF5400] focus:outline-none focus:ring-4 focus:ring-[#FF5400]/10"
                            />
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute inset-y-0 right-4 flex items-center text-neutral-400 hover:text-neutral-600 transition"
                                :aria-label="showPassword ? 'Hide password' : 'Show password'"
                            >
                                <!-- Eye Off (default when password hidden) -->
                                <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58a2 2 0 102.83 2.83M9.88 5.09A9.77 9.77 0 0112 5c5 0 9.27 3.11 11 7-.6 1.34-1.45 2.55-2.49 3.57M6.61 6.61C4.62 7.86 3.04 9.74 2 12c1.73 3.89 6 7 11 7 1.38 0 2.71-.25 3.93-.7"/>
                                </svg>
                                <!-- Eye Open -->
                                <svg x-show="showPassword" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-2 pl-4" />
                    </div>

                    <!-- Forgot Password -->
                    @if (Route::has('password.request'))
                        <div class="pl-5 pt-0.5">
                            <a href="{{ route('password.request') }}" class="text-[11.5px] font-medium text-[#D95A2B] hover:text-[#B84319] transition">
                                Forgot password?
                            </a>
                        </div>
                    @endif

                    <!-- Sign In Button -->
                    <div class="pt-3">
                        <button
                            type="submit"
                            class="signin-btn w-full rounded-full py-3.5 px-6 text-[13.5px] font-medium text-white inline-flex items-center justify-center gap-2 transition-all duration-200 active:scale-[0.99]"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
                            </svg>
                            <span>Sign In</span>
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer -->
            <div class="flex items-center justify-between text-[10.5px] text-neutral-400">
                <span>&copy; 2005&ndash;{{ date('Y') }} Payoneer Inc.</span>
                <div class="flex items-center gap-4 text-neutral-600 font-medium">
                    <a href="#" class="hover:text-[#141414] transition">Contact Us</a>
                    <span class="inline-flex items-center gap-1 cursor-default">
                        English
                        <svg class="w-3 h-3 text-neutral-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </span>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
