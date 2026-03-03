<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FreeMate | Professional Invoicing Redefined</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CDN Fallback for Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #030712;
            color: #f9fafb;
            margin: 0;
            padding: 0;
        }

        h1,
        h2,
        h3,
        .font-outfit {
            font-family: 'Outfit', sans-serif;
        }

        .glass {
            background: rgba(17, 24, 39, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .text-gradient {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-primary {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
            transition: all 0.3s ease;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.5);
        }

        .hero-pattern {
            background-image: radial-gradient(circle at 2px 2px, rgba(255, 255, 255, 0.05) 1px, transparent 0);
            background-size: 40px 40px;
        }

        /* Ensure no overlapping on small screens */
        @media (max-width: 768px) {
            .hero-content {
                padding-top: 2rem;
            }
        }
    </style>
</head>

<body class="antialiased selection:bg-indigo-500 selection:text-white min-h-screen">
    <div class="relative min-h-screen hero-pattern flex flex-col">
        <!-- Glow Effects -->
        <div class="absolute top-0 left-0 w-full h-full pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-indigo-600/10 blur-[120px] rounded-full"></div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] bg-purple-600/10 blur-[120px] rounded-full"></div>
        </div>

        <!-- Navigation -->
        <nav class="relative z-50 max-w-7xl mx-auto w-full px-6 py-8 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 btn-primary rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <span class="text-2xl font-bold font-outfit tracking-tight">Free<span class="text-indigo-400">Mate</span></span>
            </div>

            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-400">
                <a href="#features" class="hover:text-white transition-colors no-underline">Features</a>
                <a href="#about" class="hover:text-white transition-colors no-underline">Safety</a>
            </div>

            <div class="flex items-center gap-4">
                @if (Route::has('login'))
                @auth
                <a href="{{ url('/admin') }}" class="glass px-6 py-2.5 rounded-full text-sm font-semibold hover:bg-gray-800 transition-all no-underline text-white">Go to Admin</a>
                @else
                <a href="{{ route('filament.admin.auth.login') }}" class="text-sm font-semibold text-gray-300 hover:text-white transition-colors no-underline">Admin Login</a>
                @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn-primary px-6 py-2.5 rounded-full text-sm font-semibold shadow-lg transition-all">Register</a>
                @endif
                @endauth
                @endif
            </div>
        </nav>

        <!-- Hero Section -->
        <main class="relative z-10 max-w-7xl mx-auto px-6 flex-grow flex flex-col lg:flex-row items-center gap-12 lg:gap-16 pt-12 pb-24">
            <div class="flex-1 text-center lg:text-left">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-400 text-xs font-bold uppercase tracking-wider mb-8">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                    </span>
                    Laravel 12 & FilamentPHP Powered
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-7xl font-extrabold leading-tight mb-8">
                    Invoicing for <br>
                    <span class="text-gradient">Modern Business.</span>
                </h1>
                <p class="text-lg text-gray-400 mb-10 max-w-2xl mx-auto lg:mx-0 leading-relaxed">
                    Automate your billing, track expenses, and get paid faster. FreeMate provides a seamless experience for both admins and clients with enterprise-grade security.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-4">
                    <a href="{{ route('filament.admin.auth.login') }}" class="btn-primary w-full sm:w-auto px-10 py-4 rounded-full text-lg font-bold shadow-xl">Launch Dashboard</a>
                    <a href="#features" class="glass w-full sm:w-auto px-10 py-4 rounded-full text-lg font-bold hover:bg-gray-800 transition-all flex items-center justify-center gap-2 text-white no-underline">
                        Explore Features
                    </a>
                </div>
            </div>

            <div class="flex-1 w-full max-w-xl lg:max-w-2xl relative">
                <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-3xl blur opacity-20 transition duration-1000"></div>
                <div class="relative glass rounded-3xl p-4 overflow-hidden shadow-2xl">
                    <img src="{{ asset('images/hero.png') }}" onerror="this.src='https://placehold.co/800x600/111827/6366f1?text=FreeMate+Dashboard'" alt="FreeMate Dashboard Preview" class="rounded-2xl w-full h-auto object-cover">
                </div>

                <!-- Floating Stats Card -->
                <div class="absolute -bottom-6 -left-6 hidden md:block glass p-5 rounded-2xl shadow-2xl">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-green-500/20 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 font-bold uppercase tracking-tight">Revenue Today</p>
                            <p class="text-lg font-bold text-white leading-none mt-1">+ SAR 2,450.00</p>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Feature Section -->
        <section id="features" class="relative z-10 max-w-7xl mx-auto px-6 py-24 border-t border-gray-800/50 w-full">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold mb-4 font-outfit">Everything you need to <span class="text-indigo-400">Scale.</span></h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="glass p-8 rounded-3xl hover:bg-gray-800/50 transition-all">
                    <div class="w-12 h-12 bg-indigo-500/10 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-outfit text-white">Automated Tracking</h3>
                    <p class="text-gray-400 leading-relaxed text-sm">Real-time invoice status tracking. Know exactly when your clients view and pay their invoices.</p>
                </div>

                <!-- Feature 2 -->
                <div class="glass p-8 rounded-3xl hover:bg-gray-800/50 transition-all">
                    <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-outfit text-white">Secure Portal</h3>
                    <p class="text-gray-400 leading-relaxed text-sm">Dedicated client portal where they can manage their own billing history securely and privately.</p>
                </div>

                <!-- Feature 3 -->
                <div class="glass p-8 rounded-3xl hover:bg-gray-800/50 transition-all">
                    <div class="w-12 h-12 bg-pink-500/10 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold mb-3 font-outfit text-white">Smart PDF Reports</h3>
                    <p class="text-gray-400 leading-relaxed text-sm">Generate beautiful, localized PDF invoices in multiple languages with just one click.</p>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="relative z-10 py-12 border-t border-gray-800/50 mt-auto">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-8">
                <span class="text-xl font-bold font-outfit tracking-tight text-white/30">FreeMate</span>
                <p class="text-gray-500 text-sm">© {{ date('Y') }} FreeMate. Built with Laravel 12.</p>
            </div>
        </footer>
    </div>
</body>

</html>