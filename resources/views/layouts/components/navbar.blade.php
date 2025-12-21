<nav id="navbar"
class="fixed top-0 w-full z-50
bg-white/5 backdrop-blur-sm
transition-all duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20 items-center">

            <!-- LOGO -->
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-xl bg-white/20 flex items-center justify-center border border-white/30 shadow-lg">
                    <img 
                        src="{{ asset('icons/logo-book.svg') }}" 
                        alt="STUDEE Logo"
                        class="w-9 h-9"
                    >
                </div>

                <a href="{{ route('dashboard') }}" class="text-2xl font-black text-white">
                    STUDEE
                </a>
            </div>

            <!-- MENU DESKTOP -->
            <div class="hidden md:flex gap-2">
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('tasks.index') }}" class="nav-link">My Tasks</a>
            </div>

            <!-- AUTH + INSTALL (DESKTOP) -->
            <div class="hidden md:flex items-center gap-3">

                <!-- INSTALL PWA BUTTON DESKTOP -->
                <button
                    id="installBtnNav"
                    title="Install STUDEE"
                    class="hidden
                           p-2 rounded-xl
                           bg-white/10 border border-white/20
                           hover:bg-white/20
                           transition"
                >
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5 text-white"
                         fill="none" viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
                    </svg>
                </button>

                @auth
                    <span class="text-white font-bold">
                        {{ Auth::user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn-glass">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Login</a>
                    <a href="{{ route('register') }}" class="btn-glass">Register</a>
                @endauth
            </div>

            <!-- MOBILE BUTTON -->
            <button id="menu-btn" class="md:hidden text-white text-2xl">
                ☰
            </button>
        </div>
    </div>

    <!-- MOBILE MENU -->
    <div id="mobile-menu"
         class="hidden md:hidden px-4 pb-4 space-y-3
                bg-white/10 backdrop-blur-xl">

        <a href="{{ route('dashboard') }}" class="mobile-link text-[#3B3B1A]">
            Dashboard
        </a>

        <a href="{{ route('tasks.index') }}" class="mobile-link text-[#3B3B1A]">
            My Tasks
        </a>

        <!-- INSTALL BUTTON MOBILE -->
        <button
            id="installBtnMobile"
            class="hidden w-full
                   flex items-center justify-center gap-2
                   text-sm font-semibold text-white
                   px-4 py-3 rounded-xl
                   bg-[#3B3B1A] hover:opacity-90
                   transition shadow-md">

            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-4 h-4"
                 fill="none" viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 4v12m0 0l-4-4m4 4l4-4M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/>
            </svg>

            <span>Install STUDEE</span>
        </button>
    </div>
</nav>

<!-- NAVBAR + PWA SCRIPT -->
<script>
    const navbar = document.getElementById('navbar');
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        if (window.scrollY > 10) {
            navbar.classList.add(
                'bg-white/10',
                'backdrop-blur-xl',
                'border-b',
                'border-white/20',
                'shadow-2xl'
            );
        } else {
            navbar.classList.remove(
                'bg-white/10',
                'backdrop-blur-xl',
                'border-b',
                'border-white/20',
                'shadow-2xl'
            );
        }
    });

    // Mobile menu toggle
    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });

    // =====================
    // PWA INSTALL HANDLER
    // =====================
    let deferredPrompt;

    const installNav = document.getElementById('installBtnNav');
    const installMobile = document.getElementById('installBtnMobile');

    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;

        installNav?.classList.remove('hidden');
        installMobile?.classList.remove('hidden');
    });

    const installApp = async () => {
        if (deferredPrompt) {
            deferredPrompt.prompt();
            await deferredPrompt.userChoice;
            deferredPrompt = null;
        } else {
            alert(
                "Untuk iPhone:\n" +
                "Tap tombol Share lalu pilih 'Add to Home Screen'"
            );
        }
    };

    installNav?.addEventListener('click', installApp);
    installMobile?.addEventListener('click', installApp);

    window.addEventListener('appinstalled', () => {
        installNav?.classList.add('hidden');
        installMobile?.classList.add('hidden');
    });
</script>
