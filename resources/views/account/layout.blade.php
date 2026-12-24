<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="same-origin">
    <title>{{ $title }} · VBATVERSE</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-stone-50 text-slate-900 antialiased">
    <main class="mx-auto flex min-h-dvh w-full {{ ($wide ?? false) ? 'max-w-3xl' : 'max-w-md' }} flex-col justify-center px-6 py-10">
        <a href="{{ route('home') }}" class="mb-9 flex w-fit items-center gap-2 text-lg font-black tracking-tight">
            <svg class="size-8 text-teal-800" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                <rect x="2" y="6" width="25" height="20" rx="4"/><path d="M30 13v6M8 12l6 9 7-11"/>
            </svg>
            VBATVERSE
        </a>
        <h1 class="mb-2 text-3xl wrap-anywhere font-bold tracking-tight">{{ $title }}</h1>
        @if (session('status'))
            <p role="status" class="my-3 rounded-md bg-teal-100 p-3 text-sm text-teal-950">{{ session('status') }}</p>
        @endif
        @if ($errors->any())
            <ul role="alert" class="my-3 space-y-1 text-sm font-medium text-red-800">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        @yield('content')
    </main>
</body>
</html>
