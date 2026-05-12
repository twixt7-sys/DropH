<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'DropH') }}</title>
</head>
<body class="antialiased bg-slate-50 p-8 text-slate-800">
    <main class="mx-auto max-w-lg rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        <h1 class="text-2xl font-semibold text-slate-900">{{ config('app.name', 'DropH') }}</h1>
        <p class="mt-3 text-lg text-slate-600">
            The web interface is a standalone Vue app in the <code class="rounded bg-slate-100 px-1">frontend/</code> directory.
        </p>
        <p class="mt-4">
            <a href="{{ config('app.frontend_url') }}" class="text-lg font-semibold text-blue-600 underline hover:text-blue-700">
                Open the web app
            </a>
        </p>
        <p class="mt-6 text-sm text-slate-500">
            Run <code class="rounded bg-slate-100 px-1">npm run dev</code> inside <code class="rounded bg-slate-100 px-1">frontend</code> (or <code class="rounded bg-slate-100 px-1">composer run dev</code> from the project root).
        </p>
    </main>
</body>
</html>
