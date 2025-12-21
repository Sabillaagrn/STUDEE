<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    {{-- PWA --}}
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#3B3B1A">

    <!-- Modern PWA -->
    <meta name="mobile-web-app-capable" content="yes">

    <!-- iOS Support -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="STUDEE">

    <!-- Mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'STUDEE')</title>

    {{-- Tailwind via Vite --}}
    @vite('resources/css/app.css')
</head>

<body class="min-h-screen flex flex-col bg-[#3B3B1A] text-white">

    {{-- NAVBAR --}}
    @include('layouts.components.navbar')

    {{-- CONTENT --}}
    <main class="flex-1 w-full pt-20">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    @include('layouts.components.footer')

    {{-- PAGE SCRIPTS --}}
    @yield('scripts')

    {{-- PWA: SERVICE WORKER --}}
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker
                    .register('/service-worker.js', { scope: '/' })
                    .then(reg => {
                        console.log('✅ Service Worker registered:', reg.scope);
                    })
                    .catch(err => {
                        console.error('❌ Service Worker failed:', err);
                    });
            });
        }

        let deferredPrompt;
    const installBtn = document.getElementById('installBtn');

    window.addEventListener('beforeinstallprompt', (e) => {
        // Stop default mini-infobar
        e.preventDefault();

        // Simpan event
        deferredPrompt = e;

        // Tampilkan tombol install
        installBtn.classList.remove('hidden');
    });

    installBtn?.addEventListener('click', async () => {
        if (!deferredPrompt) return;

        deferredPrompt.prompt();

        const { outcome } = await deferredPrompt.userChoice;
        console.log('Install result:', outcome);

        deferredPrompt = null;
        installBtn.classList.add('hidden');
    });

    // Jika sudah di-install, sembunyikan tombol
    window.addEventListener('appinstalled', () => {
        console.log('PWA installed');
        installBtn.classList.add('hidden');
    });
    </script>
</body>
</html>
