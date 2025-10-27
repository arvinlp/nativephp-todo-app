<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name','NativePHP ToDo') }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <link rel="manifest" href="/manifest.json">
</head>
<body class="min-h-screen bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    <div class="container mx-auto p-4">
        <header class="flex items-center justify-between mb-4">
            <h1 class="text-2xl font-semibold">{{ config('app.name') }}</h1>
            <div>
                <button id="notify-btn" class="px-3 py-1 border rounded">نوتیف</button>
            </div>
        </header>

        @if(session('status'))
            <div class="mb-2 p-2 bg-green-100 text-green-900 rounded">{{ session('status') }}</div>
        @endif

        @yield('content')
    </div>

    <script>
        // register service worker for PWA
        if('serviceWorker' in navigator){
            navigator.serviceWorker.register('/sw.js').catch(console.error);
        }
        // Desktop notification button (NativePHP will have JS bridge for notifications)
        document.getElementById('notify-btn').addEventListener('click', async ()=>{
            if(window.NativePHP && window.NativePHP.notify){
                window.NativePHP.notify('NativePHP ToDo', 'This is a desktop notification!');
            } else if (Notification && Notification.permission === 'granted'){
                new Notification('NativePHP ToDo', { body: 'این یک نوتیفیکیشن است' });
            } else if (Notification && Notification.permission !== 'denied'){
                Notification.requestPermission().then(p => {
                    if(p==='granted') new Notification('NativePHP ToDo',{body:'خوش آمدید!'});
                });
            }
        });
    </script>
</body>
</html>
