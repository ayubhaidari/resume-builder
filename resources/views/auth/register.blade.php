<x-guest-layout>
    <!-- Fullscreen Background Animation -->
    <div id="night-background">
        <!-- Clouds (3 layers) -->
        <div class="cloud"></div>
        <div class="cloud"></div>
        <div class="cloud"></div>

        <!-- Stars -->
        <canvas id="stars"></canvas>

        <!-- Moon -->
        <div class="moon"></div>

        <!-- Mist -->
        <div class="mist"></div>

        <!-- Sea -->
        <div class="sea">
            <div class="wave"></div>
            <div class="wave"></div>
        </div>
    </div>

    <!-- Registration Form Container -->
    <div class="login-container">
        <div class="login-card">
            <!-- Logo -->
            <!-- <div class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" />
            </div> -->

            <!-- REGISTRATION FORM -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email Address -->
                <div class="mt-4">
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1 w-full"
                                    type="password"
                                    name="password"
                                    required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full"
                                    type="password"
                                    name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Actions -->
                <div class="flex items-center justify-end mt-4">
                    <a class="underline text-sm text-white hover:text-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>

                    <x-primary-button class="ms-4">
                        {{ __('Register') }}
                    </x-primary-button>
                </div>
            </form>
        </div>
    </div>

    <!-- Styles -->
    <style>
        html, body {
            margin: 0;
            padding: 0;
            height: 100vh;
            overflow: hidden;
            font-family: sans-serif;
        }

        /* NIGHT BACKGROUND */
        #night-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            background: radial-gradient(circle at bottom, #182047, #0a0c1f 60%);
        }

        /* LOGIN/REGISTRATION FORM CONTAINER */
        .login-container {
            position: relative;
            z-index: 10;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh; /* full viewport height */
            padding: 20px;
        }

        .login-card {
            background: rgba(10, 15, 40, 0.65); /* semi-transparent for moon visibility */
            backdrop-filter: blur(10px);
            padding: 20px 10px;
            border-radius: 16px;
            color: #f0f0f0;
            box-shadow: 0 12px 40px rgba(0,0,0,0.6);
            width: 100%;
            max-width: 400px;
            margin-bottom:150px;
        }

        /* Logo */
        .logo {
            text-align: center;
            margin-bottom: 25px;
        }
        .logo img {
            max-width: 120px;
            height: auto;
        }

        /* Labels - Updated to white */
        .input-label {
            color: white !important;
            text-shadow: 0 0 5px rgba(0,0,0,0.7);
        }

        /* Style the label text directly */
        label, span[class*="input-label"] {
            color: white !important;
        }

        /* Inputs */
        input[type="text"], input[type="email"], input[type="password"] {
            background: rgba(255,255,255,0.05);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.2);
            padding: 10px;
            border-radius: 6px;
            width: 100%;
            box-sizing: border-box;
        }
        input::placeholder {
            color: rgba(255,255,255,0.6);
        }

        /* Text color for form elements */
        .mt-2, .text-sm {
            color: white;
        }

        /* Stars Canvas */
        canvas#stars {
            position: absolute;
            top: 0; left: 0;
            width: 100vw;
            height: 100vh;
            display: block;
            z-index: 1;
        }

        /* Moon */
        .moon {
            position: fixed;
            top: 40px;
            left: 40px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: radial-gradient(circle, #ffffff 40%, #e0e6ff 70%, #c5cff7 100%);
            box-shadow:
                0 0 60px 20px rgba(255,255,255,0.25),
                0 0 150px 40px rgba(255,255,255,0.1);
            animation: moonFloat 12s ease-in-out infinite;
            z-index: 5;
            pointer-events: none;
        }

        @keyframes moonFloat {
            0%   { transform: translate(0, 0); }
            50%  { transform: translate(25px, -20px); }
            100% { transform: translate(0, 0); }
        }

        /* Clouds, mist, sea layers */
        .cloud { position: absolute; z-index: 1.5; }
        .mist { z-index: 3; }
        .sea, .wave { z-index: 4; }
    </style>

    <!-- Starfield JS -->
    <script>
        const canvas = document.getElementById('stars');
        const ctx = canvas.getContext('2d');

        let w = canvas.width = window.innerWidth;
        let h = canvas.height = window.innerHeight;

        const numStars = 300;
        let stars = [];

        function initStars() {
            stars = [];
            for (let i = 0; i < numStars; i++) {
                stars.push({
                    x: Math.random() * w,
                    y: Math.random() * h,
                    size: Math.random() * 2,
                    speed: 0.2 + Math.random() * 0.6,
                    blur: Math.random() * 8
                });
            }
        }

        function animateStars() {
            ctx.clearRect(0, 0, w, h);
            stars.forEach(star => {
                ctx.fillStyle = "white";
                ctx.shadowBlur = star.blur;
                ctx.shadowColor = "white";
                ctx.beginPath();
                ctx.arc(star.x, star.y, star.size, 0, Math.PI * 2);
                ctx.fill();
                star.y += star.speed;
                if (star.y > h) {
                    star.y = 0;
                    star.x = Math.random() * w;
                }
            });
            requestAnimationFrame(animateStars);
        }

        initStars();
        animateStars();

        window.addEventListener('resize', () => {
            w = canvas.width = window.innerWidth;
            h = canvas.height = window.innerHeight;
            initStars();
        });
    </script>
</x-guest-layout>