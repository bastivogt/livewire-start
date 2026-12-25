<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>{{ config('app.name') }} - {{ $title ?? '' }}</title>

        <script>
            let theme;

            try {
                theme = localStorage.getItem('theme');
            } catch {}

            if (theme !== 'light' && theme !== 'dark') {
                theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            }

            window.appTheme = theme;
            document.documentElement.dataset.theme = theme;
        </script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @livewireStyles
    </head>
    <body>
        
        {{ $slot }}


        @livewireScripts
    </body>
</html>
