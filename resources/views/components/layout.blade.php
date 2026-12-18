<!DOCTYPE html>
<html lang="ca">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@isset($title){{ $title }} · @endisset{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-white text-ink antialiased">
    <header class="border-b border-ink/10">
        <nav class="mx-auto flex max-w-5xl items-center justify-between px-6 py-5">
            <a href="{{ route('home') }}" class="font-serif text-2xl font-semibold tracking-tight text-ink">{{ config('app.name') }}</a>

            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="text-ink/70 transition hover:text-brand">Etiquetes</a>

                @auth
                <a href="{{ route('panel.labels.index') }}" class="text-ink/70 transition hover:text-brand">Les meues etiquetes</a>
                <span class="font-semibold text-ink">{{ Auth::user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="cursor-pointer text-ink/70 transition hover:text-brand">Ix</button>
                </form>
                @endauth

                @guest
                <a href="{{ route('login') }}" class="text-ink/70 transition hover:text-brand">Accedeix</a>
                <a href="{{ route('register') }}" class="text-ink/70 transition hover:text-brand">Registra't</a>
                @endguest
            </div>
        </nav>
    </header>

    <main class="mx-auto w-full max-w-5xl flex-1 px-6 py-16">
        {{ $slot }}
    </main>

    <footer class="border-t border-ink/10">
        <div class="mx-auto max-w-5xl px-6 py-8 text-sm text-ink/60">
            © {{ date('Y') }} {{ config('app.name') }} · Projecte de la unitat 5 de DWES
        </div>
    </footer>
</body>

</html>