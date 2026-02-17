<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'IronBond Fatherhood Initiative — Empowering fathers to lead, connect, and thrive.')">
    <title>@yield('title', 'IronBond') — Fatherhood Initiative</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400&family=Source+Sans+3:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['Playfair Display', 'Georgia', 'serif'],
                        sans: ['Source Sans 3', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        iron: {
                            50: '#f7f5f2',
                            100: '#ede9e3',
                            200: '#ddd5c8',
                            300: '#c8baa6',
                            400: '#b09a82',
                            500: '#9a8068',
                            600: '#8a6f5a',
                            700: '#735b4a',
                            800: '#5f4c40',
                            900: '#503f37',
                        },
                        bond: {
                            50: '#fdf8f0',
                            100: '#faecd6',
                            200: '#f4d6ab',
                            300: '#ecba76',
                            400: '#e4a04e',
                            500: '#d4913a',
                            600: '#c07528',
                            700: '#a05a22',
                            800: '#824822',
                            900: '#6b3c1f',
                        },
                        navy: {
                            50: '#f0f3f7',
                            100: '#dde3ed',
                            200: '#bcc8db',
                            300: '#93a6c2',
                            400: '#6b82a6',
                            500: '#4d6589',
                            600: '#3d5070',
                            700: '#33415c',
                            800: '#2b374d',
                            900: '#1a2332',
                            950: '#111822',
                        },
                    },
                },
            },
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        ::selection { background: #d4913a; color: #fff; }
        .reveal { opacity: 0; transform: translateY(24px); transition: opacity 0.7s ease, transform 0.7s ease; }
        .reveal.visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body class="bg-white text-navy-800 font-sans antialiased">

    {{-- Navigation --}}
    <nav x-data="{ open: false, scrolled: false }"
         x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 50)"
         :class="scrolled ? 'bg-white/95 backdrop-blur-sm shadow-sm' : 'bg-transparent'"
         class="fixed top-0 inset-x-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 lg:h-20">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-bond-500 rounded-full flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                    </div>
                    <div>
                        <span class="font-serif font-bold text-lg leading-none block" :class="scrolled ? 'text-navy-900' : 'text-white'">IronBond</span>
                        <span class="text-[10px] font-semibold uppercase tracking-widest" :class="scrolled ? 'text-bond-600' : 'text-bond-300'">Fatherhood Initiative</span>
                    </div>
                </a>

                <div class="hidden lg:flex items-center gap-8">
                    @foreach([
                        ['home', 'Home'],
                        ['about', 'About'],
                        ['programs', 'Programs'],
                        ['resources', 'Resources'],
                        ['get-involved', 'Get Involved'],
                        ['contact', 'Contact'],
                    ] as [$route, $label])
                        <a href="{{ route($route) }}"
                           class="text-sm font-medium transition-colors {{ request()->routeIs($route) ? 'text-bond-500' : '' }}"
                           :class="scrolled ? '{{ request()->routeIs($route) ? '' : 'text-navy-600 hover:text-bond-600' }}' : '{{ request()->routeIs($route) ? '' : 'text-white/80 hover:text-white' }}'">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <div class="hidden lg:block">
                    <a href="{{ route('get-involved') }}" class="px-5 py-2.5 bg-bond-500 text-white text-sm font-semibold rounded-lg hover:bg-bond-600 transition-colors">Support Our Mission</a>
                </div>

                <button @click="open = !open" class="lg:hidden" :class="scrolled ? 'text-navy-700' : 'text-white'">
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="open" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div x-show="open" x-cloak x-transition class="lg:hidden pb-6 border-t border-navy-200/20">
                <div class="flex flex-col gap-3 pt-4">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-navy-700 py-1">Home</a>
                    <a href="{{ route('about') }}" class="text-sm font-medium text-navy-700 py-1">About</a>
                    <a href="{{ route('programs') }}" class="text-sm font-medium text-navy-700 py-1">Programs</a>
                    <a href="{{ route('resources') }}" class="text-sm font-medium text-navy-700 py-1">Resources</a>
                    <a href="{{ route('get-involved') }}" class="text-sm font-medium text-navy-700 py-1">Get Involved</a>
                    <a href="{{ route('contact') }}" class="text-sm font-medium text-navy-700 py-1">Contact</a>
                    <a href="{{ route('get-involved') }}" class="mt-2 px-5 py-2.5 bg-bond-500 text-white text-sm font-semibold rounded-lg text-center">Support Our Mission</a>
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-navy-950 text-navy-300">
        <div class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
                <div>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-9 h-9 bg-bond-500 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                        </div>
                        <span class="font-serif font-bold text-white">IronBond</span>
                    </div>
                    <p class="text-sm leading-relaxed text-navy-400">Empowering fathers to lead with purpose, connect with their families, and build lasting bonds that shape the next generation.</p>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Programs</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('programs') }}" class="hover:text-white transition-colors">Dad Academy</a></li>
                        <li><a href="{{ route('programs') }}" class="hover:text-white transition-colors">Father-Child Retreats</a></li>
                        <li><a href="{{ route('programs') }}" class="hover:text-white transition-colors">Mentorship Circles</a></li>
                        <li><a href="{{ route('programs') }}" class="hover:text-white transition-colors">Community Events</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Organization</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('about') }}" class="hover:text-white transition-colors">Our Story</a></li>
                        <li><a href="{{ route('resources') }}" class="hover:text-white transition-colors">Resources</a></li>
                        <li><a href="{{ route('get-involved') }}" class="hover:text-white transition-colors">Get Involved</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contact Us</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white uppercase tracking-wider mb-4">Connect</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="mailto:hello@ironbond.org" class="hover:text-white transition-colors">hello@ironbond.org</a></li>
                        <li><a href="tel:+18005551234" class="hover:text-white transition-colors">(800) 555-1234</a></li>
                        <li class="pt-1 text-navy-500">Atlanta, Georgia</li>
                    </ul>
                    <div class="flex gap-3 mt-4">
                        <a href="#" class="w-9 h-9 bg-navy-800 rounded-full flex items-center justify-center hover:bg-bond-600 transition-colors">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="w-9 h-9 bg-navy-800 rounded-full flex items-center justify-center hover:bg-bond-600 transition-colors">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                        <a href="#" class="w-9 h-9 bg-navy-800 rounded-full flex items-center justify-center hover:bg-bond-600 transition-colors">
                            <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-navy-800 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-navy-500">
                <p>&copy; {{ date('Y') }} IronBond Fatherhood Initiative. All rights reserved. 501(c)(3) Nonprofit.</p>
                <div class="flex gap-6">
                    <a href="#" class="hover:text-navy-300 transition-colors">Privacy Policy</a>
                    <a href="#" class="hover:text-navy-300 transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('visible'); observer.unobserve(entry.target); } });
            }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        });
    </script>
    @stack('scripts')
</body>
</html>
