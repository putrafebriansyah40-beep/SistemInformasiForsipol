<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FORSIPOL KM PNP | Forum Studi Islam Politeknik Negeri Padang</title>

    <!-- Favicon & Icons (Google Search & Mobile Devices) -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon-192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/logo-forsipol-square.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="canonical" href="https://forsipol-km-pnp.vercel.app/">

    <!-- SEO Meta Tags -->
    <meta name="description" content="Website Resmi FORSIPOL (Forum Studi Islam Politeknik) KM PNP - Unit Kegiatan Mahasiswa Kerohanian Islam di Politeknik Negeri Padang. Wadah dakwah, ukhuwah, dan pembinaan karakter Islami mahasiswa.">
    <meta name="keywords" content="FORSIPOL, FORSIPOL PNP, FORSIPOL KM PNP, Forum Studi Islam Politeknik, Politeknik Negeri Padang, UKM Kerohanian Islam PNP, Mahasiswa PNP, Kampus PNP">
    <meta name="author" content="FORSIPOL KM PNP">
    <meta name="robots" content="index, follow">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://forsipol-km-pnp.vercel.app/">
    <meta property="og:title" content="FORSIPOL KM PNP | Forum Studi Islam Politeknik Negeri Padang">
    <meta property="og:description" content="Website Resmi FORSIPOL KM PNP - Unit Kegiatan Mahasiswa Kerohanian Islam Politeknik Negeri Padang.">
    <meta property="og:image" content="{{ asset('images/logo-forsipol-square.png') }}">
    <meta property="og:site_name" content="FORSIPOL KM PNP">
    <meta property="og:locale" content="id_ID">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="https://forsipol-km-pnp.vercel.app/">
    <meta name="twitter:title" content="FORSIPOL KM PNP | Forum Studi Islam Politeknik Negeri Padang">
    <meta name="twitter:description" content="Website Resmi FORSIPOL KM PNP - Unit Kegiatan Mahasiswa Kerohanian Islam Politeknik Negeri Padang.">
    <meta name="twitter:image" content="{{ asset('images/logo-forsipol-square.png') }}">

    <!-- Structured Data (JSON-LD) for Google Site Name & Organization -->
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "WebSite",
        "name": "FORSIPOL KM PNP",
        "alternateName": ["FORSIPOL", "FORSIPOL PNP", "Forum Studi Islam Politeknik Negeri Padang"],
        "url": "https://forsipol-km-pnp.vercel.app/"
    }
    </script>
    <script type="application/ld+json">
    {
        "@@context": "https://schema.org",
        "@@type": "Organization",
        "name": "FORSIPOL KM PNP",
        "url": "https://forsipol-km-pnp.vercel.app/",
        "logo": "{{ asset('images/logo-forsipol-square.png') }}"
    }
    </script>

    <!-- Google Fonts: Bricolage Grotesque (Display), Plus Jakarta Sans (Body/UI), JetBrains Mono (Tabular/Codes) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,700;12..96,800&family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ink-50 text-ink-900 antialiased selection:bg-primary-600 selection:text-white overflow-x-clip">
    <!-- Skip Link for Accessibility -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:top-4 focus:left-4 focus:z-[60] focus:px-4 focus:py-2 focus:rounded-lg focus:bg-primary-700 focus:text-white focus:text-sm focus:font-semibold">
        Lewati ke konten utama
    </a>

    <!-- Navbar -->
    <x-navbar />

    <!-- Main Content -->
    <main id="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <x-footer />

    <!-- Counter Animation (Reduced-Motion Aware) -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const counters = document.querySelectorAll('.counter');

            const formatFinal = (counter) => {
                const target = parseInt(counter.getAttribute('data-target') || '0', 10);
                const suffix = counter.getAttribute('data-suffix') || '';
                counter.textContent = target + suffix;
            };

            if (prefersReduced) {
                counters.forEach(formatFinal);
                return;
            }

            const animateCounter = (counter) => {
                const target = parseInt(counter.getAttribute('data-target') || '0', 10);
                const suffix = counter.getAttribute('data-suffix') || '';
                if (target <= 0) {
                    counter.textContent = '0' + suffix;
                    return;
                }

                const duration = 1200;
                const startTime = performance.now();

                const step = (now) => {
                    const t = Math.min((now - startTime) / duration, 1);
                    const eased = 1 - Math.pow(1 - t, 3);
                    const value = Math.round(eased * target);
                    counter.textContent = value + suffix;
                    if (t < 1) {
                        requestAnimationFrame(step);
                    } else {
                        counter.textContent = target + suffix;
                    }
                };

                requestAnimationFrame(step);
            };

            const statsSection = document.getElementById('stats');
            if (statsSection && 'IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.querySelectorAll('.counter').forEach(animateCounter);
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.25 });

                observer.observe(statsSection);
            } else {
                counters.forEach(formatFinal);
            }
        });
    </script>
</body>
</html>
