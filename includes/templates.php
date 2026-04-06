<?php

function embedded_template_map()
{
    return [
        'index' => <<<'HTML'
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LensCraft - Premium Camera Rentals</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap"
      rel="stylesheet"
    />
    <style>
      body {
        font-family: "Inter", sans-serif;
      }
      .font-serif {
        font-family: "Playfair Display", serif;
      }
      .hero-gradient {
        background: linear-gradient(
          135deg,
          #000000 0%,
          #0a0a0a 50%,
          #050505 100%
        );
      }
      .neutral-accent {
        color: #666;
      }
      .neutral-bg {
        background-color: #3b82f6;
      }
      .card-hover {
        transition:
          transform 0.3s ease,
          box-shadow 0.3s ease;
      }
      .card-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(255, 255, 255, 0.08);
      }
      .nav-blur {
        background: rgba(0, 0, 0, 0.9);
        backdrop-filter: blur(12px);
      }
      /* Animations */
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(30px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      @keyframes float {
        0%,
        100% {
          transform: translateY(0);
        }
        50% {
          transform: translateY(-10px);
        }
      }
      .animate-fade-in {
        opacity: 0;
        animation: fadeInUp 0.8s ease-out forwards;
      }
      .animate-float {
        animation: float 6s ease-in-out infinite;
      }
      .delay-100 {
        animation-delay: 0.1s !important;
      }
      .delay-200 {
        animation-delay: 0.2s !important;
      }
      .delay-300 {
        animation-delay: 0.3s !important;
      }
      .delay-400 {
        animation-delay: 0.4s !important;
      }
      .delay-500 {
        animation-delay: 0.5s !important;
      }
    </style>
  </head>

  <body class="bg-neutral-950 text-neutral-100">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 nav-blur border-b border-neutral-800">
      <div
        class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center"
      >
        <div class="text-2xl font-bold font-serif text-white tracking-tight">
          LensCraft
        </div>
        <div
          class="hidden md:flex space-x-8 text-sm font-medium text-neutral-400"
        >
          <a href="products.html" class="hover:text-white transition-colors">Kamera</a>
          <a href="products.html" class="hover:text-white transition-colors">Lensa</a>
          <a href="products.html" class="hover:text-white transition-colors"
            >Paket Bundling</a
          >
          <a href="#cara-kerja" class="hover:text-white transition-colors"
            >Cara Kerja</a
          >
          <a href="mailto:hallo@lenscraft.local" class="hover:text-white transition-colors">Kontak</a>
        </div>
        <a
          href="login.html"
          class="px-6 py-2 border border-neutral-700 rounded-full text-sm font-medium hover:bg-neutral-800 transition-colors inline-block"
        >
          Masuk
        </a>
      </div>
    </nav>

    <!-- Hero -->
    <section class="hero-gradient py-20 md:py-32 animate-on-scroll">
      <div class="max-w-7xl mx-auto px-4 md:px-6">
        <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-center">
          <div class="space-y-6 md:space-y-8">
            <div
              class="inline-flex items-center px-3 py-1 border border-neutral-800 rounded-full text-xs font-medium text-neutral-400 bg-neutral-900/50"
            >
              <span class="w-2 h-2 rounded-full neutral-bg mr-2"></span>
              <span>Dipercaya 10.000+ fotografer</span>
            </div>
            <h1
              class="text-5xl md:text-6xl lg:text-7xl font-serif leading-tight"
            >
              Sewa <span class="text-neutral-300">peralatan terbaik</span>
              untuk sesi berikutnya
            </h1>
            <p class="text-lg text-neutral-400 leading-relaxed max-w-xl">
              Kamera dan lensa profesional siap dipakai dengan sewa harian atau
              mingguan, dukungan tim, dan proses pemesanan yang sederhana.
            </p>
            <div class="flex flex-col sm:flex-row gap-4">
              <a
                href="products.html"
                class="px-8 py-4 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-all transform hover:scale-105 text-center"
              >
                Lihat Katalog
              </a>
              <a
                href="#cara-kerja"
                class="px-8 py-4 border border-neutral-700 rounded-lg font-medium hover:bg-neutral-800 transition-colors hover:scale-105 text-center"
              >
                Cara Kerja
              </a>
            </div>
            <div class="flex items-center gap-8 text-sm text-neutral-500">
              <div class="flex items-center gap-2">
                <svg
                  class="w-5 h-5 text-white"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                  />
                </svg>
                <span>Rating 4,9/5</span>
              </div>
              <div class="flex items-center gap-2">
                <svg
                  class="w-5 h-5 text-white"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                    clip-rule="evenodd"
                  />
                </svg>
                <span>Dukungan 24/7</span>
              </div>
            </div>
          </div>
          <div class="relative hidden md:block">
            <div
              class="absolute inset-0 bg-gradient-to-tr from-white/10 to-transparent rounded-3xl blur-3xl"
            ></div>
            <div
              class="relative bg-neutral-900 p-4 rounded-3xl border border-neutral-800 shadow-2xl"
            >
              <div class="h-80 rounded-2xl overflow-hidden">
                <img
                  src="images/hero-camera.jpg"
                  alt="Premium Camera"
                  class="w-full h-full object-cover hero-image hidden md:block"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Features -->
    <section id="keunggulan" class="py-24 px-6 animate-on-scroll">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-16">
          <h2 class="text-3xl md:text-4xl font-serif mb-4">
            Kenapa memilih <span class="text-neutral-300">LensCraft</span>?
          </h2>
          <p class="text-neutral-400 max-w-2xl mx-auto">
            Peralatan profesional siap dipakai tanpa biaya investasi besar dan
            tanpa repot pemeliharaan.
          </p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
          <!-- Feature 1 -->
          <div
            class="bg-neutral-900/50 border border-neutral-800 p-8 rounded-2xl card-hover"
          >
            <div
              class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-6"
            >
              <svg
                class="w-6 h-6 text-black"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                ></path>
              </svg>
            </div>
            <h3 class="text-xl font-semibold mb-3">Tarif Harian Terjangkau</h3>
            <p class="text-neutral-400 text-sm leading-relaxed">
              Rent professional gear for a fraction of retail price. Weekly
              discounts available.
            </p>
          </div>
          <!-- Feature 2 -->
          <div
            class="bg-neutral-900/50 border border-neutral-800 p-8 rounded-2xl card-hover"
          >
            <div
              class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-6"
            >
              <svg
                class="w-6 h-6 text-black"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                ></path>
              </svg>
            </div>
            <h3 class="text-xl font-semibold mb-3">Asuransi Termasuk</h3>
            <p class="text-neutral-400 text-sm leading-relaxed">
              Every rental comes with comprehensive coverage. Shoot with peace
              of mind.
            </p>
          </div>
          <!-- Feature 3 -->
          <div
            class="bg-neutral-900/50 border border-neutral-800 p-8 rounded-2xl card-hover"
          >
            <div
              class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mb-6"
            >
              <svg
                class="w-6 h-6 text-black"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M13 10V3L4 14h7v7l9-11h-7z"
                ></path>
              </svg>
            </div>
            <h3 class="text-xl font-semibold mb-3">Pengiriman Cepat</h3>
            <p class="text-neutral-400 text-sm leading-relaxed">
              Free same-day delivery in select areas. Track your gear in
              real-time.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Popular Gear -->
    <section class="py-24 px-6 animate-on-scroll">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-serif mb-3">
            Peralatan <span class="text-neutral-300">Populer</span>
          </h2>
          <p class="text-neutral-400">
            Pilihan favorit untuk produksi foto dan video
          </p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
          <div
            class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden card-hover"
          >
            <img
                  src="images/gear-placeholder.svg"
              class="w-full h-48 object-cover"
            />
            <div class="p-6">
              <div class="text-xs font-medium text-neutral-500 mb-1">
                Mirrorless
              </div>
              <h3 class="text-lg font-semibold mb-2">Sony Alpha A7 IV</h3>
              <div class="flex justify-between items-center">
                <span class="text-xl"
                  >$99<span class="text-sm text-neutral-500">/day</span></span
                >
                <a
                  href="products.html"
                  class="px-4 py-2 bg-neutral-800 text-sm rounded hover:bg-neutral-700 inline-block"
                >
                  Lihat
                </a>
              </div>
            </div>
          </div>
          <div
            class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden card-hover"
          >
            <img
                  src="images/gear-placeholder.svg"
              class="w-full h-48 object-cover"
            />
            <div class="p-6">
              <div class="text-xs font-medium text-neutral-500 mb-1">
                Mirrorless
              </div>
              <h3 class="text-lg font-semibold mb-2">Canon EOS R5</h3>
              <div class="flex justify-between items-center">
                <span class="text-xl"
                  >$129<span class="text-sm text-neutral-500">/day</span></span
                >
                <a
                  href="products.html"
                  class="px-4 py-2 bg-neutral-800 text-sm rounded hover:bg-neutral-700 inline-block"
                >
                  Lihat
                </a>
              </div>
            </div>
          </div>
          <div
            class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden card-hover"
          >
            <img
                  src="images/gear-placeholder.svg"
              class="w-full h-48 object-cover"
            />
            <div class="p-6">
              <div class="text-xs font-medium text-neutral-500 mb-1">
                Mirrorless
              </div>
              <h3 class="text-lg font-semibold mb-2">Fujifilm X-T5</h3>
              <div class="flex justify-between items-center">
                <span class="text-xl"
                  >$79<span class="text-sm text-neutral-500">/day</span></span
                >
                <a
                  href="products.html"
                  class="px-4 py-2 bg-neutral-800 text-sm rounded hover:bg-neutral-700 inline-block"
                >
                  Lihat
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- How It Works -->
    <section id="cara-kerja" class="py-24 px-6 border-t border-neutral-800 animate-on-scroll">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-serif mb-3">
            Cara <span class="text-neutral-300">Kerja</span>
          </h2>
        </div>
        <div class="grid md:grid-cols-4 gap-8">
          <div class="text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 border border-neutral-700 rounded-full flex items-center justify-center text-2xl font-bold text-neutral-300"
            >
              1
            </div>
            <h3 class="font-semibold mb-2">Pilih</h3>
            <p class="text-neutral-400 text-sm">
              Jelajahi katalog kamera, lensa, dan aksesori yang tersedia.
            </p>
          </div>
          <div class="text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 border border-neutral-700 rounded-full flex items-center justify-center text-2xl font-bold text-neutral-300"
            >
              2
            </div>
            <h3 class="font-semibold mb-2">Atur Durasi</h3>
            <p class="text-neutral-400 text-sm">
              Tentukan tanggal sewa yang sesuai dengan jadwal produksi Anda.
            </p>
          </div>
          <div class="text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 border border-neutral-700 rounded-full flex items-center justify-center text-2xl font-bold text-neutral-300"
            >
              3
            </div>
            <h3 class="font-semibold mb-2">Konfirmasi</h3>
            <p class="text-neutral-400 text-sm">
              Masuk ke akun Anda lalu kirim permintaan rental untuk ditinjau.
            </p>
          </div>
          <div class="text-center">
            <div
              class="w-16 h-16 mx-auto mb-4 border border-neutral-700 rounded-full flex items-center justify-center text-2xl font-bold text-neutral-300"
            >
              4
            </div>
            <h3 class="font-semibold mb-2">Gunakan</h3>
            <p class="text-neutral-400 text-sm">
              Ambil atau terima peralatan, lalu kembalikan setelah selesai.
            </p>
          </div>
        </div>
      </div>
    </section>

    <!-- Testimonials -->
    <section class="py-24 px-6 border-t border-neutral-800 animate-on-scroll">
      <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
          <h2 class="text-3xl font-serif mb-3">
            What <span class="text-neutral-300">Photographers Say</span>
          </h2>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
          <div class="bg-neutral-900 border border-neutral-800 p-8 rounded-2xl">
            <p class="text-neutral-300 italic mb-4">
              "LensCraft saved my wedding shoot when my camera died. Next-day
              delivery and flawless gear."
            </p>
            <div class="font-semibold">Sarah K.</div>
            <div class="text-sm text-neutral-500">Event Photographer</div>
          </div>
          <div class="bg-neutral-900 border border-neutral-800 p-8 rounded-2xl">
            <p class="text-neutral-300 italic mb-4">
              "Best rental service I've used. The insurance gave me total peace
              of mind."
            </p>
            <div class="font-semibold">Mike R.</div>
            <div class="text-sm text-neutral-500">Commercial Shooter</div>
          </div>
          <div class="bg-neutral-900 border border-neutral-800 p-8 rounded-2xl">
            <p class="text-neutral-300 italic mb-4">
              "Affordable, reliable, and amazing gear selection. My go-to for
              any project."
            </p>
            <div class="font-semibold">Jenna L.</div>
            <div class="text-sm text-neutral-500">Content Creator</div>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="py-24 px-6">
      <div
        class="max-w-4xl mx-auto bg-gradient-to-r from-neutral-900 to-neutral-800 border border-neutral-800 rounded-3xl p-12 text-center"
      >
        <h2 class="text-3xl md:text-4xl font-serif mb-6">
          Siap meningkatkan kualitas produksi Anda?
        </h2>
        <p class="text-neutral-400 mb-8 max-w-xl mx-auto">
          Masuk dan pilih peralatan yang Anda butuhkan untuk jadwal berikutnya.
        </p>
        <a
          href="login.html"
          class="inline-block px-8 py-4 bg-white text-black font-bold rounded-lg hover:bg-neutral-200 transition-all text-lg no-underline"
        >
          Mulai Sekarang
        </a>
      </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-neutral-800 py-12 px-6">
      <div
        class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center"
      >
        <div class="flex space-x-6 text-sm text-neutral-500">
          <a href="register.html" class="hover:text-white">Privasi</a>
          <a href="register.html" class="hover:text-white">Syarat</a>
          <a href="mailto:hallo@lenscraft.local" class="hover:text-white">Kontak</a>
        </div>
        <div class="mt-4 md:mt-0 text-sm text-neutral-600">
          © 2026 LensCraft. Seluruh hak cipta dilindungi.
        </div>
      </div>
    </footer>

    <script>
      // Intersection Observer for scroll animations
      const observerOptions = {
        root: null,
        rootMargin: "0px",
        threshold: 0.1,
      };
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = "1";
            entry.target.style.transform = "translateY(0)";
          }
        });
      }, observerOptions);

      document.querySelectorAll(".animate-on-scroll").forEach((section) => {
        section.style.opacity = "0";
        section.style.transform = "translateY(30px)";
        section.style.transition =
          "opacity 0.8s ease-out, transform 0.8s ease-out";
        observer.observe(section);
      });

      // Hero float animation for image
      const heroImg = document.querySelector(".hero-image");
      if (heroImg) {
        heroImg.classList.add("animate-float");
      }
    </script>
  </body>
</html>

HTML,
        'login' => <<<'HTML'
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LensCraft - Sign In</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        --bg-page: #050505;
        --bg-panel: rgba(17, 17, 17, 0.84);
        --bg-panel-soft: rgba(17, 17, 17, 0.62);
        --bg-field: rgba(28, 28, 28, 0.92);
        --border-soft: rgba(255, 255, 255, 0.08);
        --border-strong: rgba(255, 255, 255, 0.14);
        --text-soft: #a3a3a3;
        --text-muted: #737373;
        --accent-brass: #c7a65a;
        --accent-brass-soft: rgba(199, 166, 90, 0.18);
      }
      body {
        font-family: "Inter", sans-serif;
        background:
          radial-gradient(circle at top left, rgba(199, 166, 90, 0.1), transparent 28%),
          radial-gradient(circle at 85% 15%, rgba(255, 255, 255, 0.05), transparent 22%),
          var(--bg-page);
      }
      .font-serif {
        font-family: "Playfair Display", serif;
      }
      .nav-blur {
        background: rgba(5, 5, 5, 0.86);
        backdrop-filter: blur(18px);
      }
      .auth-panel {
        background: linear-gradient(180deg, rgba(22, 22, 22, 0.92), rgba(12, 12, 12, 0.88));
        border: 1px solid var(--border-soft);
        box-shadow:
          0 24px 70px rgba(0, 0, 0, 0.34),
          inset 0 1px 0 rgba(255, 255, 255, 0.04);
      }
      .helper-panel {
        background: var(--bg-panel-soft);
        border: 1px solid rgba(255, 255, 255, 0.06);
      }
      .button-primary {
        transition:
          transform 0.25s ease,
          box-shadow 0.25s ease,
          background-color 0.25s ease;
      }
      .button-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 16px 28px rgba(0, 0, 0, 0.24);
      }
      .subtle-link {
        color: #e5e5e5;
        text-decoration-color: rgba(199, 166, 90, 0.6);
        text-underline-offset: 0.24em;
      }
      .input-focus {
        transition:
          border-color 0.2s ease,
          box-shadow 0.2s ease,
          background-color 0.2s ease;
      }
      .input-focus:focus {
        border-color: var(--accent-brass);
        box-shadow: 0 0 0 3px var(--accent-brass-soft);
        background-color: rgba(32, 32, 32, 0.96);
      }
      /* Animations */
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(30px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      .animate-fade-in {
        opacity: 0;
        animation: fadeInUp 0.8s ease-out forwards;
      }
      .delay-100 {
        animation-delay: 0.1s !important;
      }
      .delay-200 {
        animation-delay: 0.2s !important;
      }
    </style>
  </head>

  <body class="bg-neutral-950 text-neutral-100 min-h-screen flex flex-col">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 nav-blur border-b border-neutral-800">
      <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="index.html" class="text-2xl font-bold font-serif text-white tracking-tight">
          LensCraft
        </a>
        <div class="text-sm text-neutral-400">
          Akses rental premium
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 flex items-center justify-center pt-24 pb-12 px-6">
      <div class="max-w-md w-full space-y-8 animate-fade-in">
        <!-- Header -->
        <div class="text-center space-y-4">
          <h1 class="text-4xl font-serif mt-4">Masuk kembali</h1>
          <p class="text-neutral-400 text-sm leading-relaxed max-w-sm mx-auto">
            Lanjutkan ke katalog, kelola rental aktif, dan pantau permintaan dari satu ruang kerja yang sama.
          </p>
        </div>

        <!-- Login Form -->
        <form class="space-y-6 auth-panel p-8 rounded-[1.75rem]" id="login-form">
          <!-- Username -->
          <div>
            <label for="username" class="block text-sm font-medium text-neutral-300 mb-2">
              Username atau Email
            </label>
            <input
              type="text"
              id="username"
              name="username"
              required
              class="w-full px-4 py-3 bg-neutral-800/90 border border-neutral-700 rounded-xl text-neutral-100 placeholder-neutral-500 input-focus outline-none"
              placeholder="Masukkan username atau email"
            />
          </div>

          <!-- Password -->
          <div class="relative">
            <label for="password" class="block text-sm font-medium text-neutral-300 mb-2">
              Kata Sandi
            </label>
            <input
              type="password"
              id="password"
              name="password"
              required
              class="w-full px-4 pr-12 py-3 bg-neutral-800/90 border border-neutral-700 rounded-xl text-neutral-100 placeholder-neutral-500 input-focus outline-none"
              placeholder="Masukkan kata sandi"
            />
            <button
              type="button"
              onclick="togglePassword('password', this)"
              class="absolute right-3 top-9 text-neutral-400 hover:text-white transition-colors p-1"
              aria-label="Toggle password visibility"
            >
              <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
            </button>
          </div>

          <!-- Remember & Forgot -->
          <div class="flex items-center justify-between text-sm">
            <label class="flex items-center gap-2 text-neutral-400 cursor-pointer">
              <input type="checkbox" name="remember" class="rounded border-neutral-600 bg-neutral-800 text-[var(--accent-brass)] focus:ring-0" />
              <span>Ingat saya</span>
            </label>
            <a href="forgot-password.html" class="text-neutral-400 hover:text-white transition-colors">
              Lupa kata sandi?
            </a>
          </div>

          <!-- Submit Button -->
          <button
            type="submit"
            class="w-full py-3 bg-white text-black font-semibold rounded-xl hover:bg-neutral-200 button-primary active:scale-[0.98]"
            id="login-btn"
          >
            Masuk
          </button>

          <!-- Register Link -->
          <div class="text-center text-sm text-neutral-400">
            Belum punya akun?
            <a href="register.html" class="subtle-link hover:text-white font-medium">Buat akun</a>
          </div>
        </form>

        <!-- Demo Accounts Notice -->
        <div class="helper-panel p-6 rounded-2xl text-center">
          <h3 class="text-sm font-semibold text-neutral-200 mb-2">Akses Demo</h3>
          <div class="text-xs text-neutral-500 space-y-1">
            <div><span class="text-neutral-400">Admin:</span> admin / admin123</div>
            <div><span class="text-neutral-400">Petugas:</span> staff / staff123</div>
            <div><span class="text-neutral-400">Peminjam:</span> user / user123</div>
          </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-xs text-neutral-500 pt-4">
          <p>© 2026 LensCraft. Sistem Rental Kamera.</p>
          <p class="mt-1">Mockup antarmuka untuk alur login dan katalog.</p>
        </div>
      </div>
    </main>

    <script>
     // Demo user database
     const users = {
       admin: { password: 'admin123', name: 'Administrator', role: 'admin', username: 'admin' },
       staff: { password: 'staff123', name: 'Staff Member', role: 'staff', username: 'staff' },
       user: { password: 'user123', name: 'John Doe', role: 'user', username: 'user' }
     };

     function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('svg');

        if (input.type === 'password') {
          input.type = 'text';
          // Change to eye-off icon
          icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />';
        } else {
          input.type = 'password';
          // Change back to eye icon
          icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
        }
      }

     function buildRedirectUrl(role, selectedProductId) {
       if (role === 'admin') return 'admin.html';
       if (role === 'staff') return 'staff.html';
       if (selectedProductId) return `product-detail.html?id=${selectedProductId}`;
       return 'products-floating.html';
     }

     // Login form handling
     document.getElementById('login-form').addEventListener('submit', function(e) {
       e.preventDefault();

       const username = document.getElementById('username').value.trim();
       const password = document.getElementById('password').value;
       const rememberMe = document.querySelector('input[name="remember"]').checked;

       // Validate inputs
       if (!username || !password) {
         alert('Please enter both username and password.');
         return;
       }

       // Check credentials
       const user = users[username];
       if (!user || user.password !== password) {
         alert('Invalid username or password. Please try again.');
         return;
       }

       // Create session
       const sessionData = {
         username: user.username,
         name: user.name,
         role: user.role,
         loginTime: new Date().toISOString()
       };

       // Store in localStorage or sessionStorage based on "Remember me"
       if (rememberMe) {
         localStorage.setItem('currentUser', JSON.stringify(sessionData));
       } else {
         sessionStorage.setItem('currentUser', JSON.stringify(sessionData));
       }

       // Check if there's a product_id in the URL to redirect to rental creation
       const urlParams = new URLSearchParams(window.location.search);
       const productId = urlParams.get('product_id');

       window.location.href = buildRedirectUrl(user.role, productId);
     });

     // Check if user is already logged in
     document.addEventListener('DOMContentLoaded', function() {
       const user = localStorage.getItem('currentUser') || sessionStorage.getItem('currentUser');
       if (user) {
         // User is already logged in, redirect to appropriate page
         const userData = JSON.parse(user);
         const urlParams = new URLSearchParams(window.location.search);
         const productId = urlParams.get('product_id');
         window.location.href = buildRedirectUrl(userData.role, productId);
       }
     });
    </script>
  </body>
</html>

HTML,
        'register' => <<<'HTML'
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LensCraft - Buat Akun</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        --bg-page: #050505;
        --bg-panel: rgba(17, 17, 17, 0.84);
        --bg-panel-soft: rgba(17, 17, 17, 0.62);
        --border-soft: rgba(255, 255, 255, 0.08);
        --text-soft: #a3a3a3;
        --accent-brass: #c7a65a;
        --accent-brass-soft: rgba(199, 166, 90, 0.18);
      }
      body {
        font-family: "Inter", sans-serif;
        background:
          radial-gradient(circle at top left, rgba(199, 166, 90, 0.1), transparent 28%),
          radial-gradient(circle at 85% 15%, rgba(255, 255, 255, 0.05), transparent 22%),
          var(--bg-page);
      }
      .font-serif {
        font-family: "Playfair Display", serif;
      }
      .nav-blur {
        background: rgba(5, 5, 5, 0.86);
        backdrop-filter: blur(18px);
      }
      .auth-panel {
        background: linear-gradient(180deg, rgba(22, 22, 22, 0.92), rgba(12, 12, 12, 0.88));
        border: 1px solid var(--border-soft);
        box-shadow:
          0 24px 70px rgba(0, 0, 0, 0.34),
          inset 0 1px 0 rgba(255, 255, 255, 0.04);
      }
      .button-primary {
        transition:
          transform 0.25s ease,
          box-shadow 0.25s ease,
          background-color 0.25s ease;
      }
      .button-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 16px 28px rgba(0, 0, 0, 0.24);
      }
      .subtle-link {
        color: #e5e5e5;
        text-decoration-color: rgba(199, 166, 90, 0.6);
        text-underline-offset: 0.24em;
      }
      .input-focus {
        transition:
          border-color 0.2s ease,
          box-shadow 0.2s ease,
          background-color 0.2s ease;
      }
      .input-focus:focus {
        border-color: var(--accent-brass);
        box-shadow: 0 0 0 3px var(--accent-brass-soft);
        background-color: rgba(32, 32, 32, 0.96);
      }
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(30px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      .animate-fade-in {
        opacity: 0;
        animation: fadeInUp 0.8s ease-out forwards;
      }
      .delay-100 {
        animation-delay: 0.1s !important;
      }
      .delay-200 {
        animation-delay: 0.2s !important;
      }
    </style>
  </head>

  <body class="bg-neutral-950 text-neutral-100 min-h-screen flex flex-col">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 nav-blur border-b border-neutral-800">
      <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="index.html" class="text-2xl font-bold font-serif text-white tracking-tight">
          LensCraft
        </a>
        <div class="text-sm text-neutral-400">
          Registrasi akun rental
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 flex items-center justify-center pt-24 pb-12 px-6">
      <div class="max-w-md w-full space-y-8 animate-fade-in">
        <!-- Header -->
        <div class="text-center space-y-4">
          <h1 class="text-4xl font-serif mt-4">Buat akun LensCraft</h1>
          <p class="text-neutral-400 text-sm leading-relaxed max-w-sm mx-auto">
            Daftar untuk menyewa peralatan, mengelola booking, dan menerima pembaruan status rental dalam satu tempat.
          </p>
        </div>

        <!-- Register Form -->
        <form class="space-y-5 auth-panel p-8 rounded-[1.75rem]" action="#" method="POST">
          <!-- Full Name -->
          <div>
            <label for="fullname" class="block text-sm font-medium text-neutral-300 mb-2">
              Nama Lengkap
            </label>
            <input
              type="text"
              id="fullname"
              name="fullname"
              required
              class="w-full px-4 py-3 bg-neutral-800/90 border border-neutral-700 rounded-xl text-neutral-100 placeholder-neutral-500 input-focus outline-none"
              placeholder="Masukkan nama lengkap"
            />
          </div>

          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-medium text-neutral-300 mb-2">
              Email
            </label>
            <input
              type="email"
              id="email"
              name="email"
              required
              class="w-full px-4 py-3 bg-neutral-800/90 border border-neutral-700 rounded-xl text-neutral-100 placeholder-neutral-500 input-focus outline-none"
              placeholder="your.email@example.com"
            />
          </div>

          <!-- Username -->
          <div>
            <label for="username" class="block text-sm font-medium text-neutral-300 mb-2">
              Username
            </label>
            <input
              type="text"
              id="username"
              name="username"
              required
              class="w-full px-4 py-3 bg-neutral-800/90 border border-neutral-700 rounded-xl text-neutral-100 placeholder-neutral-500 input-focus outline-none"
              placeholder="Pilih username"
            />
          </div>

          <!-- Password -->
          <div class="relative">
            <label for="password" class="block text-sm font-medium text-neutral-300 mb-2">
              Kata Sandi
            </label>
            <input
              type="password"
              id="password"
              name="password"
              required
              minlength="6"
              class="w-full px-4 pr-12 py-3 bg-neutral-800/90 border border-neutral-700 rounded-xl text-neutral-100 placeholder-neutral-500 input-focus outline-none"
              placeholder="Buat kata sandi minimal 6 karakter"
            />
            <button
              type="button"
              onclick="togglePassword('password', this)"
              class="absolute right-3 top-9 text-neutral-400 hover:text-white transition-colors p-1"
              aria-label="Toggle password visibility"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
            </button>
          </div>

          <!-- Confirm Password -->
          <div class="relative">
            <label for="confirm_password" class="block text-sm font-medium text-neutral-300 mb-2">
              Konfirmasi Kata Sandi
            </label>
            <input
              type="password"
              id="confirm_password"
              name="confirm_password"
              required
              class="w-full px-4 pr-12 py-3 bg-neutral-800/90 border border-neutral-700 rounded-xl text-neutral-100 placeholder-neutral-500 input-focus outline-none"
              placeholder="Masukkan ulang kata sandi"
            />
            <button
              type="button"
              onclick="togglePassword('confirm_password', this)"
              class="absolute right-3 top-9 text-neutral-400 hover:text-white transition-colors p-1"
              aria-label="Toggle password visibility"
            >
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
              </svg>
            </button>
          </div>

          <!-- Terms Checkbox -->
          <div>
            <label class="flex items-start gap-2 text-sm text-neutral-400 cursor-pointer">
              <input type="checkbox" name="terms" required class="rounded border-neutral-600 bg-neutral-800 text-[var(--accent-brass)] focus:ring-0 mt-0.5" />
              <span>
                Saya menyetujui <button type="button" onclick="openModal('terms')" class="subtle-link hover:text-white bg-transparent border-none p-0 cursor-pointer">Syarat Layanan</button> dan <button type="button" onclick="openModal('privacy')" class="subtle-link hover:text-white bg-transparent border-none p-0 cursor-pointer">Kebijakan Privasi</button>
              </span>
            </label>
          </div>

          <!-- Submit Button -->
          <button
            type="submit"
            class="w-full py-3 bg-white text-black font-semibold rounded-xl hover:bg-neutral-200 button-primary active:scale-[0.98]"
          >
            Buat Akun
          </button>

          <!-- Login Link -->
          <div class="text-center text-sm text-neutral-400">
            Sudah punya akun?
            <a href="login.html" class="subtle-link hover:text-white font-medium">Masuk</a>
          </div>
        </form>

        <!-- Footer -->
        <div class="text-center text-xs text-neutral-500 pt-4">
          <p>© 2026 LensCraft. Sistem Rental Kamera.</p>
          <p class="mt-1">Semua akun baru ditinjau dalam 24 jam.</p>
        </div>
      </div>
    </main>

    <!-- TOS/PP Modal -->
    <div id="modal-overlay" class="fixed inset-0 z-50 bg-neutral-950/80 backdrop-blur-sm hidden flex items-center justify-center p-4">
      <div class="bg-neutral-900 border border-neutral-800 rounded-[1.75rem] w-full max-w-2xl max-h-[80vh] flex flex-col animate-fade-in shadow-2xl">
        <div class="flex items-center justify-between p-6 border-b border-neutral-800">
          <h2 id="modal-title" class="text-xl font-semibold text-white">Title</h2>
          <button onclick="closeModal()" class="text-neutral-400 hover:text-white transition-colors p-1">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        <div id="modal-content" class="flex-1 overflow-y-auto p-6 text-sm text-neutral-300 leading-relaxed">
          <!-- Content will be injected here -->
        </div>
        <div class="p-6 border-t border-neutral-800">
          <button onclick="closeModal()" class="w-full py-3 bg-white text-black font-semibold rounded-xl hover:bg-neutral-200 transition-colors button-primary">
            Tutup
          </button>
        </div>
      </div>
    </div>

    <script>
      const modalData = {
        terms: {
          title: 'Terms of Service',
          content: `
            <h3 class="text-lg font-semibold text-white mb-4">LensCraft - Terms of Service</h3>
            <p class="mb-4">Last updated: March 2026</p>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">1. Acceptance of Terms</h4>
            <p class="mb-4">By accessing and using LensCraft, you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to these Terms of Service, you should not use our platform.</p>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">2. User Accounts</h4>
            <p class="mb-4">To use certain features of LensCraft, you must register for an account. You agree to provide accurate, current, and complete information during the registration process and to update such information to keep it accurate, current, and complete.</p>
            <p class="mb-4">You are responsible for safeguarding your credentials and for all activities that occur under your account. You agree to immediately notify us of any unauthorized use of your account.</p>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">3. Rental Services</h4>
            <p class="mb-4">LensCraft provides a platform for renting photography and videography equipment. All rentals are subject to availability and confirmation of payment.</p>
            <p class="mb-4">Rental periods are defined at the time of booking. Late returns may incur additional charges at the daily rate. Damaged or lost equipment will be charged at replacement cost.</p>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">4. Payment Terms</h4>
            <p class="mb-4">All rental fees must be paid in full before equipment delivery. We accept various payment methods as indicated at checkout.</p>
            <p class="mb-4">Refunds are at the discretion of LensCraft and are subject to our cancellation policy.</p>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">5. User Conduct</h4>
            <p class="mb-4">You agree not to use LensCraft for any unlawful purpose or in any way that could damage, disable, overburden, or impair our services.</p>
            <p class="mb-4">You are responsible for maintaining the equipment in good condition during the rental period and returning it in the same condition as received.</p>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">6. Limitation of Liability</h4>
            <p class="mb-4">LensCraft shall not be liable for any indirect, incidental, special, or consequential damages arising out of or in connection with your use of our services.</p>
            <p class="mb-4">Our total liability shall not exceed the amount paid by you for the rental in question.</p>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">7. Changes to Terms</h4>
            <p class="mb-4">We reserve the right to modify these Terms of Service at any time. Continued use of the platform after changes constitutes your acceptance of the updated terms.</p>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">8. Contact Information</h4>
            <p class="mb-4">For questions about these Terms of Service, please contact us at support@lenscraft.com</p>
          `
        },
        privacy: {
          title: 'Privacy Policy',
          content: `
            <h3 class="text-lg font-semibold text-white mb-4">LensCraft - Privacy Policy</h3>
            <p class="mb-4">Last updated: March 2026</p>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">1. Information We Collect</h4>
            <p class="mb-4">We collect information you provide directly to us, including but not limited to:</p>
            <ul class="list-disc pl-6 mb-4 space-y-2">
              <li>Name, email address, and phone number</li>
              <li>Billing and shipping addresses</li>
              <li>Account credentials</li>
              <li>Rental history and preferences</li>
            </ul>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">2. How We Use Your Data</h4>
            <p class="mb-4">We use the information we collect to:</p>
            <ul class="list-disc pl-6 mb-4 space-y-2">
              <li>Process your registrations and rentals</li>
              <li>Send you transaction updates and support messages</li>
              <li>Improve our services and user experience</li>
              <li>Comply with legal obligations</li>
            </ul>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">3. Data Sharing</h4>
            <p class="mb-4">We do not sell your personal data. We may share your information with:</p>
            <ul class="list-disc pl-6 mb-4 space-y-2">
              <li>Service providers who assist our operations (payment processing, delivery)</li>
              <li>Legal authorities when required by law</li>
              <li>Business partners with your consent</li>
            </ul>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">4. Data Security</h4>
            <p class="mb-4">We implement appropriate technical and organizational measures to protect your personal data. However, no method of transmission is 100% secure, and we cannot guarantee absolute security.</p>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">5. Your Rights</h4>
            <p class="mb-4">You have the right to access, correct, or delete your personal data. You may also opt out of marketing communications at any time.</p>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">6. Cookies</h4>
            <p class="mb-4">We use cookies to enhance your experience, analyze site traffic, and personalize content. You can manage cookie preferences through your browser settings.</p>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">7. Changes to Privacy Policy</h4>
            <p class="mb-4">We may update this policy periodically. The updated version will be indicated by an updated 'Last updated' date.</p>

            <h4 class="text-base font-semibold text-white mt-6 mb-3">8. Contact</h4>
            <p class="mb-4">For privacy concerns, contact our Data Protection Officer at privacy@lenscraft.com</p>
          `
        }
      };

      function openModal(type) {
        const data = modalData[type];
        if (!data) return;

        document.getElementById('modal-title').textContent = data.title;
        document.getElementById('modal-content').innerHTML = data.content;
        document.getElementById('modal-overlay').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
      }

      function closeModal() {
        document.getElementById('modal-overlay').classList.add('hidden');
        document.body.style.overflow = '';
      }

      // Close modal on overlay click
      document.getElementById('modal-overlay').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
      });

      // Close modal on Escape key
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeModal();
      });

      function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('svg');

        if (input.type === 'password') {
          input.type = 'text';
          // Change to eye-off icon
          icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />';
        } else {
          input.type = 'password';
          // Change back to eye icon
          icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />';
        }
      }
    </script>
  </body>
</html>

HTML,
        'forgot-password' => <<<'HTML'
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LensCraft - Lupa Kata Sandi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        --bg-page: #050505;
        --bg-panel-soft: rgba(17, 17, 17, 0.62);
        --border-soft: rgba(255, 255, 255, 0.08);
        --text-soft: #a3a3a3;
        --accent-brass: #c7a65a;
        --accent-brass-soft: rgba(199, 166, 90, 0.18);
      }
      body {
        font-family: "Inter", sans-serif;
        background:
          radial-gradient(circle at top left, rgba(199, 166, 90, 0.1), transparent 28%),
          radial-gradient(circle at 85% 15%, rgba(255, 255, 255, 0.05), transparent 22%),
          #050505;
      }
      .font-serif {
        font-family: "Playfair Display", serif;
      }
      .nav-blur {
        background: rgba(5, 5, 5, 0.86);
        backdrop-filter: blur(18px);
      }
      .auth-panel {
        background: linear-gradient(180deg, rgba(22, 22, 22, 0.92), rgba(12, 12, 12, 0.88));
        border: 1px solid var(--border-soft);
        box-shadow:
          0 24px 70px rgba(0, 0, 0, 0.34),
          inset 0 1px 0 rgba(255, 255, 255, 0.04);
      }
      .helper-panel {
        background: var(--bg-panel-soft);
        border: 1px solid rgba(255, 255, 255, 0.06);
      }
      .button-primary {
        transition:
          transform 0.25s ease,
          box-shadow 0.25s ease,
          background-color 0.25s ease;
      }
      .button-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 16px 28px rgba(0, 0, 0, 0.24);
      }
      .input-focus {
        transition:
          border-color 0.2s ease,
          box-shadow 0.2s ease,
          background-color 0.2s ease;
      }
      .input-focus:focus {
        border-color: var(--accent-brass);
        box-shadow: 0 0 0 3px var(--accent-brass-soft);
        background-color: rgba(32, 32, 32, 0.96);
      }
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(30px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      .animate-fade-in {
        opacity: 0;
        animation: fadeInUp 0.8s ease-out forwards;
      }
    </style>
  </head>

  <body class="bg-neutral-950 text-neutral-100 min-h-screen flex flex-col">
    <!-- Navigation -->
    <nav class="fixed top-0 w-full z-50 nav-blur border-b border-neutral-800">
      <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="index.html" class="text-2xl font-bold font-serif text-white tracking-tight">
          LensCraft
        </a>
        <div class="text-sm text-neutral-400">
          Bantuan akses akun
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-1 flex items-center justify-center pt-24 pb-12 px-6">
      <div class="max-w-md w-full space-y-8 animate-fade-in">
        <!-- Header -->
        <div class="text-center space-y-4">
          <h1 class="text-4xl font-serif mt-4">Lupa kata sandi?</h1>
          <p class="text-neutral-400 text-sm leading-relaxed max-w-sm mx-auto">
            Masukkan email terdaftar dan kami akan mengirimkan tautan untuk mengatur ulang akses akun Anda.
          </p>
        </div>

        <!-- Lupa Kata Sandi Form -->
        <form class="space-y-6 auth-panel p-8 rounded-[1.75rem]" action="#" method="POST">
          <!-- Email -->
          <div>
            <label for="email" class="block text-sm font-medium text-neutral-300 mb-2">
              Alamat Email
            </label>
            <input
              type="email"
              id="email"
              name="email"
              required
              class="w-full px-4 py-3 bg-neutral-800/90 border border-neutral-700 rounded-xl text-neutral-100 placeholder-neutral-500 input-focus outline-none"
              placeholder="Masukkan email yang terdaftar"
            />
          </div>

          <!-- Submit Button -->
          <button
            type="submit"
            class="w-full py-3 bg-white text-black font-semibold rounded-xl hover:bg-neutral-200 button-primary active:scale-[0.98]"
          >
            Kirim tautan reset
          </button>

          <!-- Back to Login Link -->
          <div class="text-center text-sm text-neutral-400">
            Sudah ingat kata sandi?
            <a href="login.html" class="text-white hover:underline font-medium">Kembali ke masuk</a>
          </div>
        </form>

        <!-- Info Box -->
        <div class="helper-panel p-6 rounded-2xl">
          <h3 class="text-sm font-semibold text-neutral-300 mb-2">Langkah berikutnya</h3>
          <ul class="text-xs text-neutral-500 space-y-2">
            <li>• Periksa inbox email Anda, termasuk folder spam.</li>
            <li>• Buka tautan reset yang dikirim oleh sistem.</li>
            <li>• Buat kata sandi baru lalu masuk kembali.</li>
            <li>• Tautan reset berlaku selama 24 jam.</li>
          </ul>
        </div>

        <!-- Footer -->
        <div class="text-center text-xs text-neutral-500 pt-4">
          <p>© 2026 LensCraft. Sistem Rental Kamera.</p>
        </div>
      </div>
    </main>
  </body>
</html>

HTML,
        'products' => <<<'HTML'
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LensCraft - Jelajahi Peralatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        --accent-brass: #c7a65a;
        --accent-brass-soft: rgba(199, 166, 90, 0.18);
        --panel-border: rgba(255, 255, 255, 0.08);
      }
      body { font-family: "Inter", sans-serif; }
      .font-serif { font-family: "Playfair Display", serif; }
      .card-hover { transition: transform 0.3s ease, box-shadow 0.3s ease; }
      .card-hover:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(255, 255, 255, 0.08); }
        .nav-blur { background: rgba(5, 5, 5, 0.86); backdrop-filter: blur(18px); }
        .filter-btn { @apply flex items-center justify-center w-12 h-12 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-400 hover:bg-neutral-700 hover:text-white transition-colors; }
        .search-input:focus { border-color: var(--accent-brass); box-shadow: 0 0 0 3px var(--accent-brass-soft); }
      @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
      .animate-fade-in { opacity: 0; animation: fadeInUp 0.8s ease-out forwards; }
      .image-zoom { transition: transform 0.5s ease; }
       .badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; border: 1px solid; }
       .filter-shell {
         background: linear-gradient(180deg, rgba(18, 18, 18, 0.9), rgba(11, 11, 11, 0.82));
         border: 1px solid var(--panel-border);
         box-shadow: 0 18px 42px rgba(0, 0, 0, 0.24);
       }
       .control-focus:focus {
         border-color: var(--accent-brass);
         box-shadow: 0 0 0 3px var(--accent-brass-soft);
       }

       .line-clamp-2 {
         overflow: hidden;
         display: -webkit-box;
         -webkit-box-orient: vertical;
         -webkit-line-clamp: 2;
       }

       .scrollbar-hide::-webkit-scrollbar { display: none; }
       .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

       /* Enhanced card hover */
       .card-hover {
         transition: transform 0.3s ease, box-shadow 0.3s ease;
       }
       .card-hover:hover {
         transform: translateY(-6px);
         box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05);
       }

       /* Ensure card content stays structured */
       .card-content {
         display: flex;
         flex-direction: column;
         height: 100%;
       }
    </style>
  </head>
  <body class="bg-neutral-950 text-neutral-100 min-h-screen">
    <nav class="fixed top-0 w-full z-50 nav-blur border-b border-neutral-800">
      <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="index.html" class="text-2xl font-bold font-serif text-white tracking-tight">LensCraft</a>
        <div class="hidden md:flex items-center gap-4">
          <a href="products.html" class="px-4 py-2 text-sm font-medium hover:text-white transition-colors">Jelajahi Peralatan</a>
          <a href="login.html" class="px-4 py-2 text-sm font-medium hover:text-white transition-colors">Masuk</a>
        </div>
        <button id="mobile-menu-btn" class="md:hidden text-neutral-400 hover:text-white transition-colors p-2">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
      </div>
      <!-- Mobile Menu -->
      <div id="mobile-menu" class="hidden md:hidden bg-neutral-900/95 border-t border-neutral-800">
        <div class="px-6 py-4 space-y-3">
          <a href="products.html" class="block py-2 text-sm font-medium text-neutral-300 hover:text-white transition-colors">Jelajahi Peralatan</a>
          <a href="login.html" class="block py-2 text-sm font-medium text-neutral-300 hover:text-white transition-colors">Masuk</a>
        </div>
      </div>
    </nav>

    <main class="flex-1 pt-24 pb-12 px-6">
      <div class="max-w-7xl mx-auto space-y-8 animate-fade-in">
         <!-- Header -->
        <div class="text-center space-y-4">
          <h1 class="text-4xl md:text-5xl font-serif text-white">Rental kamera & lensa profesional</h1>
          <p class="text-neutral-400 max-w-2xl mx-auto">
            Jelajahi pilihan kamera dan lensa profesional untuk kebutuhan foto dan video Anda.
          </p>
        </div>

        <!-- Filters -->
        <div class="flex justify-center">
          <div class="flex items-center gap-2 w-full max-w-2xl filter-shell rounded-[1.6rem] p-3">
            <!-- Filter Dropdown Button -->
            <div class="relative">
              <button id="filter-btn" class="flex items-center justify-center w-12 h-12 bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-400 hover:bg-neutral-700 hover:text-white transition-colors" aria-label="Toggle filters">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
              </button>
              <!-- Filter Dropdown Panel -->
              <div id="filter-dropdown" class="absolute left-0 top-full mt-3 w-72 bg-neutral-900 border border-neutral-800 rounded-2xl shadow-xl z-10 hidden p-4">
                <div class="space-y-4">
                  <div>
                    <label class="block text-xs font-medium text-neutral-300 mb-2">Kategori</label>
                    <select id="category" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-100 text-sm focus:outline-none control-focus">
                      <option value="">Semua Kategori</option>
                      <option value="mirrorless">Mirrorless</option>
                      <option value="lens">Lensa</option>
                      <option value="video">Video</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-neutral-300 mb-2">Urutkan</label>
                    <select id="sort" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-100 text-sm focus:outline-none control-focus">
                      <option value="featured">Unggulan</option>
                      <option value="price-low">Harga: Rendah ke Tinggi</option>
                      <option value="price-high">Harga: Tinggi ke Rendah</option>
                      <option value="name">Nama</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <!-- Search Bar -->
            <div class="flex-1 relative">
              <input type="text" id="search" placeholder="Cari peralatan..." class="w-full pl-4 pr-12 py-3 bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-100 placeholder-neutral-500 focus:outline-none control-focus" />
              <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-white transition-colors" aria-label="Search">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
              </button>
              <!-- Search Suggestions -->
              <div id="suggestions" class="hidden absolute z-20 mt-2 w-full bg-neutral-900 border border-neutral-800 rounded-lg shadow-xl max-h-60 overflow-y-auto">
                <div id="suggestions-list"></div>
              </div>
            </div>
          </div>
        </div>

         <!-- Products Grid -->
         <div id="products-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"></div>

        <!-- Pagination -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 py-6 border-t border-neutral-800">
          <!-- Page Numbers -->
          <div class="flex items-center gap-1 overflow-x-auto max-w-full scrollbar-hide" id="pagination-container">
            <button id="prev-btn" class="px-3 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-300 hover:bg-neutral-700 hover:text-white transition-colors disabled:opacity-50 flex-shrink-0" disabled>Sebelumnya</button>
            <div id="page-numbers" class="flex items-center gap-1"></div>
            <button id="next-btn" class="px-3 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-300 hover:bg-neutral-700 hover:text-white transition-colors flex-shrink-0">Berikutnya</button>
          </div>

          <!-- Jump to Page -->
          <div class="flex items-center gap-2 text-sm flex-shrink-0">
            <label for="jump-page" class="text-neutral-400">Lompat ke halaman:</label>
            <div class="relative">
              <input type="text" id="jump-page" inputmode="numeric" pattern="[0-9]*" maxlength="3" value="1" class="w-16 py-2 pr-6 bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-100 text-center focus:outline-none control-focus" />
              <button onclick="goToPageFromJump()" class="absolute right-1 top-1/2 -translate-y-1/2 px-1.5 py-0.5 text-[10px] font-medium bg-neutral-700 text-white rounded hover:bg-neutral-600 transition-colors">Go</button>
            </div>
          </div>
        </div>
      </div>
    </main>

    <footer class="border-t border-neutral-800 py-12 bg-neutral-900/50">
      <div class="max-w-7xl mx-auto px-6 text-center text-sm text-neutral-500">
        <p>© 2026 LensCraft. Sistem Rental Kamera.</p>
        <p class="mt-1">Semua rental memerlukan registrasi akun dan persetujuan admin.</p>
      </div>
    </footer>

    <script>
      // Product dataset
      const products = [
        { id: 1, name: "Sony Alpha A7 IV", brand: "Sony", category: "mirrorless", price: 99, discount: 0, description: "33MP full-frame mirrorless with 4K 60p video, 10fps shooting, and advanced autofocus.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 2, name: "Canon EOS R5", brand: "Canon", category: "mirrorless", price: 129, discount: 15, description: "45MP full-frame mirrorless with 8K video, IBIS, and lightning-fast autofocus system.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 3, name: "Fujifilm X-T5", brand: "Fujifilm", category: "mirrorless", price: 79, discount: 20, description: "40MP APS-C mirrorless with classic design, film simulations, and excellent handling.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 4, name: "Nikon Z8", brand: "Nikon", category: "mirrorless", price: 119, discount: 0, description: "45.7MP full-frame mirrorless with 8K video, compact body, and pro-grade features.", image: "images/gear-placeholder.svg", inStock: false },
        { id: 5, name: "Sony FE 24-70mm f/2.8 GM", brand: "Sony", category: "lens", price: 49, discount: 25, description: "Professional standard zoom lens with exceptional sharpness and beautiful bokeh.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 6, name: "Canon RF 70-200mm f/2.8L IS", brand: "Canon", category: "lens", price: 59, discount: 0, description: "Telephoto zoom with image stabilization, perfect for portraits and sports.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 7, name: "Panasonic GH6", brand: "Panasonic", category: "video", price: 89, discount: 10, description: "Video-focused mirrorless with 5.7K 30p, unlimited recording, and pro video features.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 8, name: "Sigma fp L", brand: "Sigma", category: "mirrorless", price: 69, discount: 0, description: "World's smallest full-frame camera with 61MP sensor, modular design, and cinematic features.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 9, name: "Sony A7 III", brand: "Sony", category: "mirrorless", price: 89, discount: 30, description: "Popular full-frame mirrorless with 24MP sensor, excellent autofocus, and great low-light performance.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 10, name: "Canon EOS R6 Mark II", brand: "Canon", category: "mirrorless", price: 109, discount: 0, description: "High-speed full-frame mirrorless with 24MP sensor, 40fps burst, and advanced AF tracking.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 11, name: "Fujifilm X-S20", brand: "Fujifilm", category: "mirrorless", price: 79, discount: 12, description: "26MP APS-C mirrorless with 6-stop IBIS, 6.2K 30p video, and excellent film simulations.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 12, name: "Nikon Z6 II", brand: "Nikon", category: "mirrorless", price: 99, discount: 0, description: "24.5MP full-frame mirrorless with dual EXPEED processors, 14fps burst, and 6K video.", image: "images/gear-placeholder.svg", inStock: false },
        { id: 13, name: "Sony FE 50mm f/1.4 GM", brand: "Sony", category: "lens", price: 79, discount: 0, description: "Ultra-fast prime lens with exceptional sharpness and beautiful bokeh for portraits.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 14, name: "Canon RF 85mm f/1.2L", brand: "Canon", category: "lens", price: 99, discount: 18, description: "Legendary portrait lens with extreme f/1.2 aperture and stunning image quality.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 15, name: "Nikon Z 70-200mm f/2.8 VR S", brand: "Nikon", category: "lens", price: 89, discount: 22, description: "Professional telephoto zoom with 5-stop vibration reduction and fast autofocus.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 16, name: "Panasonic Lumix S5 II", brand: "Panasonic", category: "mirrorless", price: 99, discount: 0, description: "24MP full-frame mirrorless with phase detect AF, 6K video, and excellent stabilization.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 17, name: "Sigma 18-35mm f/1.8 DC HSM", brand: "Sigma", category: "lens", price: 59, discount: 0, description: "High-performance standard zoom for APS-C with constant f/1.8 aperture.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 18, name: "Fujifilm GFX100 II", brand: "Fujifilm", category: "mirrorless", price: 199, discount: 0, description: "102MP medium format mirrorless with incredible detail, 8K video, and IBIS.", image: "images/gear-placeholder.svg", inStock: false }
      ];

       // State
       let allProducts = [...products];
       let filteredProducts = [...allProducts];
       let currentPage = 1;
       let itemsPerPage = 8;
       let currentSearchTerm = '';
       let currentKategori = '';
       let currentSort = 'featured';

       // Calculate items per page based on screen size
       function getItemsPerPage() {
         if (window.innerWidth >= 1280) return 16; // xl: 4 cols -> 4 rows
         if (window.innerWidth >= 1024) return 12; // lg: 3 cols -> 4 rows
         if (window.innerWidth >= 640) return 8;  // sm: 2 cols -> 4 rows
         return 4; // mobile: 1 col -> 4 rows
       }

      // DOM elements
      const searchInput = document.getElementById('search');
      const categorySelect = document.getElementById('category');
      const sortSelect = document.getElementById('sort');
      const productsGrid = document.getElementById('products-grid');
      const filterBtn = document.getElementById('filter-btn');
      const filterDropdown = document.getElementById('filter-dropdown');
      const suggestions = document.getElementById('suggestions');
      const suggestionsList = document.getElementById('suggestions-list');

      // Debounce function
      function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
          const later = () => {
            clearTimeout(timeout);
            func(...args);
          };
          clearTimeout(timeout);
          setTimeout(later, wait);
        };
      }

      // Escape HTML for safe rendering
      function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
      }

      // Get filtered and sorted products based on current state
      function getFilteredProducts() {
        const searchTerm = currentSearchTerm.toLowerCase();
        const category = currentKategori;
        const sortBy = currentSort;

        let result = allProducts.filter(p => {
          const matchesSearch = searchTerm === '' || p.name.toLowerCase().includes(searchTerm) || p.brand.toLowerCase().includes(searchTerm);
          const matchesKategori = category === '' || p.category === category;
          return matchesSearch && matchesKategori;
        });

        // Sort (use discounted price if discount exists)
        switch (sortBy) {
          case 'price-low':
            result.sort((a, b) => {
              const aFinal = a.price * (1 - (a.discount || 0) / 100);
              const bFinal = b.price * (1 - (b.discount || 0) / 100);
              return aFinal - bFinal;
            });
            break;
          case 'price-high':
            result.sort((a, b) => {
              const aFinal = a.price * (1 - (a.discount || 0) / 100);
              const bFinal = b.price * (1 - (b.discount || 0) / 100);
              return bFinal - aFinal;
            });
            break;
          case 'name':
            result.sort((a, b) => a.name.localeCompare(b.name));
            break;
          // featured: default order
        }
        return result;
      }


       // Render product card
       function renderProductCard(product) {
         const card = document.createElement('div');
         card.className = 'bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden card-hover animate-fade-in flex flex-col';
         card.style.animationDelay = '0.05s';
         
         const discountBadge = product.discount > 0
           ? `<span class="absolute top-3 right-3 inline-flex items-center px-2 py-1 text-xs font-bold bg-green-900/50 text-green-400 border border-green-800/50 rounded-sm backdrop-blur-sm z-10">-${product.discount}%</span>`
           : '';
         
         const stockBadge = product.inStock
           ? '<span class="absolute top-3 left-3 inline-flex items-center px-2.5 py-1 text-xs font-semibold bg-neutral-900/80 backdrop-blur-sm text-neutral-100 border border-neutral-700/50 rounded-full">Tersedia</span>'
           : '<span class="absolute top-3 left-3 inline-flex items-center px-2.5 py-1 text-xs font-semibold bg-red-900/40 text-red-400 border border-red-800/50 rounded-full backdrop-blur-sm">Tidak Tersedia</span>';
         
         const priceDisplay = product.discount > 0
           ? `<span class="text-xl font-bold text-white">$${Math.round(product.price * (1 - product.discount / 100))}<span class="text-sm font-normal text-neutral-500 ml-1">/day</span></span>`
           : `<span class="text-xl font-bold text-white">$${product.price}<span class="text-sm font-normal text-neutral-500 ml-1">/day</span></span>`;
         
         card.innerHTML = `
           <div class="relative aspect-[4/3] overflow-hidden bg-neutral-800 flex-shrink-0">
             <img src="${product.image}" alt="${escapeHtml(product.name)}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105" onerror="this.src='images/gear-placeholder.svg'">
             ${stockBadge}
             ${discountBadge}
           </div>
           <div class="p-5 flex flex-col flex-1 min-h-0">
             <div class="flex-1 flex flex-col min-h-0 space-y-3">
               <div>
                 <p class="text-xs font-semibold text-neutral-400 uppercase tracking-wider mb-1.5">${escapeHtml(product.brand)}</p>
                 <h3 class="font-medium text-white leading-snug line-clamp-2 text-base">${escapeHtml(product.name)}</h3>
               </div>
             </div>
             <div class="pt-4 mt-4 border-t border-neutral-800 flex-shrink-0">
               <div class="flex items-center justify-between gap-3">
                 <div>
                   ${priceDisplay}
                   ${product.discount > 0 ? `<span class="text-sm text-neutral-600 line-through ml-2">$${product.price}</span>` : ''}
                 </div>
                 <a href="product-detail.html?id=${product.id}" class="px-5 py-2.5 bg-neutral-800 border border-neutral-700 hover:bg-neutral-700 text-white text-sm font-medium rounded-xl transition-colors whitespace-nowrap">Detail</a>
               </div>
             </div>
           </div>
         `;
         return card;
       }

      // Render products grid
      function renderProducts() {
        productsGrid.innerHTML = '';
        const start = (currentPage - 1) * itemsPerPage;
        const end = start + itemsPerPage;
        const pageProducts = filteredProducts.slice(start, end);
        pageProducts.forEach(product => {
          productsGrid.appendChild(renderProductCard(product));
        });
       }

        // Search action - loads products when triggered
        function performSearch() {
          currentSearchTerm = searchInput.value.trim();
          currentKategori = categorySelect.value;
          currentSort = sortSelect.value;
          filteredProducts = getFilteredProducts();
          itemsPerPage = getItemsPerPage();
          currentPage = 1;
          renderProducts();
          renderPagination();
        }

       // Get pages to show for adaptive pagination
      function getPagesToShow(current, total) {
        const pages = [];
        const windowSize = 5;
        if (total <= windowSize + 2) {
          for (let i = 1; i <= total; i++) pages.push(i);
          return pages;
        }
        pages.push(1);
        let start = Math.max(2, current - Math.floor(windowSize / 2));
        let end = start + windowSize - 1;
        if (end > total - 1) {
          end = total - 1;
          start = end - windowSize + 1;
          if (start < 2) start = 2;
        }
        if (start > 2) pages.push('...');
        for (let i = start; i <= end; i++) pages.push(i);
        if (end < total - 1) pages.push('...');
        pages.push(total);
        return pages;
      }

      // Render pagination
      function renderPagination() {
        const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
        const container = document.getElementById('page-numbers');
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        
        container.innerHTML = '';
        const pages = getPagesToShow(currentPage, totalPages);
        
        pages.forEach(page => {
          if (page === '...') {
            const ellipsis = document.createElement('span');
            ellipsis.className = 'px-2 text-neutral-500 flex-shrink-0 select-none';
            ellipsis.textContent = '...';
            container.appendChild(ellipsis);
          } else {
            const btn = document.createElement('button');
            btn.className = 'px-3 py-2 text-sm font-medium border rounded-lg flex-shrink-0 transition-colors bg-neutral-800 border-neutral-700 text-neutral-300';
            if (page === currentPage) {
              btn.classList.remove('bg-neutral-800', 'text-neutral-300', 'border-neutral-700');
              btn.classList.add('bg-white', 'text-black', 'border-neutral-700');
            }
            btn.textContent = page;
            btn.addEventListener('click', () => goToPage(page));
            container.appendChild(btn);
          }
        });
        
        prevBtn.disabled = currentPage === 1;
        nextBtn.disabled = currentPage === totalPages || totalPages === 0;
        document.getElementById('jump-page').max = totalPages;
      }

      function goToPage(page) {
        const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
        if (page < 1 || page > totalPages) return;
        currentPage = page;
        renderProducts();
        renderPagination();
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }

      // Jump to page from input
      function goToPageFromJump() {
        const input = document.getElementById('jump-page');
        const page = parseInt(input.value);
        if (!isNaN(page)) {
          goToPage(page);
        } else {
          alert('Enter a valid page number');
        }
      }

      // Search suggestions (shows as user types, but doesn't filter products)
      function updateSuggestions() {
        const term = searchInput.value.trim().toLowerCase();
        if (!term) {
          suggestions.classList.add('hidden');
          return;
        }
        const matches = allProducts.filter(p => 
          p.name.toLowerCase().includes(term) || p.brand.toLowerCase().includes(term)
        ).slice(0, 5);
        suggestionsList.innerHTML = '';
        if (matches.length === 0) {
          suggestionsList.innerHTML = '<div class="px-4 py-2 text-neutral-400 text-sm">No results</div>';
        } else {
          matches.forEach(p => {
            const div = document.createElement('div');
            div.className = 'px-4 py-2 hover:bg-neutral-800 cursor-pointer text-neutral-100';
            div.textContent = p.name;
            div.addEventListener('click', () => {
              searchInput.value = p.name;
              suggestions.classList.add('hidden');
              performSearch();
            });
            suggestionsList.appendChild(div);
          });
        }
        suggestions.classList.remove('hidden');
      }

      // Event Listeners
      filterBtn.addEventListener('click', () => {
        filterDropdown.classList.toggle('hidden');
      });

      // Close dropdown when clicking outside
      document.addEventListener('click', (e) => {
        if (!filterDropdown.contains(e.target) && !filterBtn.contains(e.target)) {
          filterDropdown.classList.add('hidden');
        }
      });

      // Close mobile menu when clicking on a link or outside
      document.addEventListener('click', (e) => {
        const menu = document.getElementById('mobile-menu');
        const btn = document.getElementById('mobile-menu-btn');
        if (!menu.contains(e.target) && !btn.contains(e.target) && !menu.classList.contains('hidden')) {
          menu.classList.add('hidden');
        }
      });

      // Search when clicking the search button
      document.querySelector('button[aria-label="Search"]').addEventListener('click', performSearch);

      // Also allow Enter key to trigger search
      searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
          performSearch();
        }
      });

      // Add keydown listener for suggestions navigation
      searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
          suggestions.classList.add('hidden');
        }
      });

      // Update suggestions as user types (for autocomplete)
      searchInput.addEventListener('input', debounce(updateSuggestions, 200));

      // Close suggestions when clicking outside
      document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !suggestions.contains(e.target)) {
          suggestions.classList.add('hidden');
        }
      });

      categorySelect.addEventListener('change', () => {
        filterDropdown.classList.add('hidden');
        performSearch();
      });
      sortSelect.addEventListener('change', () => {
        filterDropdown.classList.add('hidden');
        performSearch();
      });

      // Mobile menu toggle
      document.getElementById('mobile-menu-btn').addEventListener('click', (e) => {
        e.stopPropagation(); // Prevent document click from immediately closing
        document.getElementById('mobile-menu').classList.toggle('hidden');
      });

      document.getElementById('prev-btn').addEventListener('click', () => goToPage(currentPage - 1));
      document.getElementById('next-btn').addEventListener('click', () => goToPage(currentPage + 1));
      document.getElementById('jump-page').addEventListener('input', (e) => {
        const digitsOnly = e.target.value.replace(/\D/g, '').slice(0, 3);
        e.target.value = digitsOnly;
      });

      // Jump to page
      window.goToPage = goToPage;

      // Initialize
      (function init() {
        itemsPerPage = getItemsPerPage();
        renderProducts();
        renderPagination();
      })();

      // Recalculate items per page on window resize
      let resizeTimeout;
      window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
          const newItemsPerPage = getItemsPerPage();
          if (newItemsPerPage !== itemsPerPage) {
            itemsPerPage = newItemsPerPage;
            currentPage = 1;
            renderProducts();
            renderPagination();
          }
        }, 250);
      });
    </script>
  </body>
</html>

HTML,
        'products-floating' => <<<'HTML'
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LensCraft - Jelajahi Peralatan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        --accent-brass: #c7a65a;
        --accent-brass-soft: rgba(199, 166, 90, 0.18);
        --panel-border: rgba(255, 255, 255, 0.08);
      }
      body { font-family: "Inter", sans-serif; }
      .font-serif { font-family: "Playfair Display", serif; }
      .card-hover { transition: transform 0.3s ease, box-shadow 0.3s ease; }
      .card-hover:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(255, 255, 255, 0.08); }
        .nav-blur { background: rgba(5, 5, 5, 0.86); backdrop-filter: blur(18px); }
        .filter-btn { @apply flex items-center justify-center w-12 h-12 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-400 hover:bg-neutral-700 hover:text-white transition-colors; }
        .search-input:focus { border-color: var(--accent-brass); box-shadow: 0 0 0 3px var(--accent-brass-soft); }
      @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
      .animate-fade-in { opacity: 0; animation: fadeInUp 0.8s ease-out forwards; }
      .image-zoom { transition: transform 0.5s ease; }
       .badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; border: 1px solid; }
       .filter-shell {
         background: linear-gradient(180deg, rgba(18, 18, 18, 0.9), rgba(11, 11, 11, 0.82));
         border: 1px solid var(--panel-border);
         box-shadow: 0 18px 42px rgba(0, 0, 0, 0.24);
       }
       .control-focus:focus {
         border-color: var(--accent-brass);
         box-shadow: 0 0 0 3px var(--accent-brass-soft);
       }

        .line-clamp-2 {
          overflow: hidden;
          display: -webkit-box;
          -webkit-box-orient: vertical;
          -webkit-line-clamp: 2;
        }

        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }

        /* Enhanced card hover */
        .card-hover {
          transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
          transform: translateY(-6px);
          box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05);
        }

        /* Ensure card content stays structured */
        .card-content {
          display: flex;
          flex-direction: column;
          height: 100%;
        }

        /* Floating middle navigation */
        /* Floating middle navigation */
        .floating-nav {
          position: fixed;
          bottom: 1.5rem;
          left: 50%;
          transform: translateX(-50%);
          background: rgba(17, 17, 17, 0.6);
          backdrop-filter: blur(12px);
          border: 1px solid rgba(255, 255, 255, 0.1);
          border-radius: 1.6rem;
          padding: 0.8rem 1.3rem;
          display: flex;
          align-items: center;
          gap: 0.75rem;
          box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
          z-index: 40;
          transition:
            background 0.2s ease,
            opacity 0.2s ease,
            border-color 0.2s ease,
            box-shadow 0.2s ease;
        }

        .floating-nav:hover {
          background: rgba(17, 17, 17, 0.75);
        }

        .floating-nav.footer-near:not(:hover) {
          background: rgba(17, 17, 17, 0.2);
          border-color: rgba(255, 255, 255, 0.08);
          box-shadow: 0 8px 18px rgba(0, 0, 0, 0.22);
          opacity: 0.2;
        }

        .floating-nav-btn {
          display: flex;
          flex-direction: column;
          align-items: center;
          justify-content: center;
          min-width: 3.75rem;
          width: auto;
          height: 3.75rem;
          border-radius: 1.05rem;
          padding: 0 0.55rem;
          background: transparent;
          border: none;
          color: #9ca3af;
          cursor: pointer;
          transition: all 0.2s ease;
        }

        .floating-nav-btn:hover {
          background: rgba(255, 255, 255, 0.08);
          color: #f3f4f6;
        }

        .floating-nav-btn.active {
          background: linear-gradient(135deg, #b78a37 0%, #8f6421 100%);
          color: white;
        }

        .floating-nav-btn svg {
          width: 1.5rem;
          height: 1.5rem;
        }

        .floating-nav-btn span {
          font-size: 0.58rem;
          font-weight: 500;
          text-transform: none;
          letter-spacing: 0.02em;
          white-space: nowrap;
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
          .floating-nav {
            bottom: 1rem;
            padding: 0.6rem 1rem;
            gap: 0.55rem;
          }
          .floating-nav-btn {
            min-width: 3.1rem;
            width: auto;
            height: 3.1rem;
            padding: 0 0.45rem;
          }
          .floating-nav-btn svg {
            width: 1.18rem;
            height: 1.18rem;
          }
          .floating-nav-btn span {
            font-size: 0.49rem;
          }
        }
   </style>
  </head>
  <body class="bg-neutral-950 text-neutral-100 min-h-screen">
    <nav class="fixed top-0 left-0 right-0 z-50 nav-blur border-b border-neutral-800 h-16">
      <div class="flex items-center justify-between h-full px-6">
        <div class="flex items-center gap-4">
          <a href="index.html" class="text-2xl font-bold font-serif text-white tracking-tight">LensCraft</a>
          <span class="hidden md:inline-block text-sm text-neutral-500 border-l border-neutral-800 pl-4">Jelajahi Peralatan</span>
        </div>
        <div class="flex items-center gap-3 border-l border-neutral-800 pl-4">
          <div class="text-right hidden sm:block">
            <div class="text-sm font-medium text-white">John Doe</div>
            <div class="text-xs text-neutral-500">Logged in</div>
          </div>
          <div class="w-10 h-10 bg-neutral-800 rounded-full flex items-center justify-center border border-neutral-700">
            <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </div>
          <a href="login.html" class="text-sm text-neutral-400 hover:text-white transition-colors" title="Logout">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
            </svg>
          </a>
        </div>
      </div>
    </nav>

    <main class="flex-1 pt-24 pb-12 px-6">
      <div class="max-w-7xl mx-auto space-y-8 animate-fade-in">
         <!-- Header -->
        <div class="text-center space-y-4">
          <h1 class="text-4xl md:text-5xl font-serif text-white">Rental kamera & lensa profesional</h1>
          <p class="text-neutral-400 max-w-2xl mx-auto">
            Jelajahi koleksi pilihan kamera dan lensa profesional untuk produksi foto maupun video dengan alur rental yang cepat.
          </p>
        </div>

        <!-- Filters -->
        <div class="flex justify-center">
          <div class="flex items-center gap-2 w-full max-w-2xl filter-shell rounded-[1.6rem] p-3">
            <!-- Filter Dropdown Button -->
            <div class="relative">
              <button id="filter-btn" class="flex items-center justify-center w-12 h-12 bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-400 hover:bg-neutral-700 hover:text-white transition-colors" aria-label="Toggle filters">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
              </button>
              <!-- Filter Dropdown Panel -->
              <div id="filter-dropdown" class="absolute left-0 top-full mt-3 w-72 bg-neutral-900 border border-neutral-800 rounded-2xl shadow-xl z-10 hidden p-4">
                <div class="space-y-4">
                  <div>
                    <label class="block text-xs font-medium text-neutral-300 mb-2">Kategori</label>
                    <select id="category" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-100 text-sm focus:outline-none control-focus">
                      <option value="">Semua Kategori</option>
                      <option value="mirrorless">Mirrorless</option>
                      <option value="lens">Lensa</option>
                      <option value="video">Video</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-neutral-300 mb-2">Urutkan</label>
                    <select id="sort" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-100 text-sm focus:outline-none control-focus">
                      <option value="featured">Unggulan</option>
                      <option value="price-low">Harga: Rendah ke Tinggi</option>
                      <option value="price-high">Harga: Tinggi ke Rendah</option>
                      <option value="name">Nama</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <!-- Search Bar -->
            <div class="flex-1 relative">
              <input type="text" id="search" placeholder="Cari peralatan..." class="w-full pl-4 pr-12 py-3 bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-100 placeholder-neutral-500 focus:outline-none control-focus" />
              <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-white transition-colors" aria-label="Search">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
              </button>
              <!-- Search Suggestions -->
              <div id="suggestions" class="hidden absolute z-20 mt-2 w-full bg-neutral-900 border border-neutral-800 rounded-lg shadow-xl max-h-60 overflow-y-auto">
                <div id="suggestions-list"></div>
              </div>
            </div>
          </div>
        </div>

         <!-- Products Grid -->
         <div id="products-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"></div>

        <!-- Pagination -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 py-6 border-t border-neutral-800">
          <!-- Page Numbers -->
          <div class="flex items-center gap-1 overflow-x-auto max-w-full scrollbar-hide" id="pagination-container">
            <button id="prev-btn" class="px-3 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-300 hover:bg-neutral-700 hover:text-white transition-colors disabled:opacity-50 flex-shrink-0" disabled>Sebelumnya</button>
            <div id="page-numbers" class="flex items-center gap-1"></div>
            <button id="next-btn" class="px-3 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-300 hover:bg-neutral-700 hover:text-white transition-colors flex-shrink-0">Berikutnya</button>
          </div>

          <!-- Jump to Page -->
          <div class="flex items-center gap-2 text-sm flex-shrink-0">
            <label for="jump-page" class="text-neutral-400">Lompat ke halaman:</label>
            <div class="relative">
              <input type="text" id="jump-page" inputmode="numeric" pattern="[0-9]*" maxlength="3" value="1" class="w-16 py-2 pr-6 bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-100 text-center focus:outline-none control-focus" />
              <button onclick="goToPageFromJump()" class="absolute right-1 top-1/2 -translate-y-1/2 px-1.5 py-0.5 text-[10px] font-medium bg-neutral-700 text-white rounded hover:bg-neutral-600 transition-colors">Go</button>
            </div>
          </div>
        </div>
      </div>
    </main>

    <footer class="border-t border-neutral-800 py-12 bg-neutral-900/50">
      <div class="max-w-7xl mx-auto px-6 text-center text-sm text-neutral-500">
        <p>© 2026 LensCraft. Sistem Rental Kamera.</p>
        <p class="mt-1">Semua rental memerlukan registrasi akun dan persetujuan admin.</p>
      </div>
    </footer>

    <!-- Floating Middle Navigation -->
    <nav class="floating-nav" role="navigation" aria-label="Quick navigation">
      <button class="floating-nav-btn" data-nav="home" aria-label="Beranda">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
        </svg>
        <span>Beranda</span>
      </button>
      <button class="floating-nav-btn" data-nav="rentals" aria-label="My Rental">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
        </svg>
        <span>Rental</span>
      </button>
      <button class="floating-nav-btn" data-nav="settings" aria-label="Pengaturan">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        <span>Pengaturan</span>
      </button>
    </nav>

    <script>
      // Product dataset
      const products = [
        { id: 1, name: "Sony Alpha A7 IV", brand: "Sony", category: "mirrorless", price: 99, discount: 0, description: "33MP full-frame mirrorless with 4K 60p video, 10fps shooting, and advanced autofocus.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 2, name: "Canon EOS R5", brand: "Canon", category: "mirrorless", price: 129, discount: 15, description: "45MP full-frame mirrorless with 8K video, IBIS, and lightning-fast autofocus system.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 3, name: "Fujifilm X-T5", brand: "Fujifilm", category: "mirrorless", price: 79, discount: 20, description: "40MP APS-C mirrorless with classic design, film simulations, and excellent handling.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 4, name: "Nikon Z8", brand: "Nikon", category: "mirrorless", price: 119, discount: 0, description: "45.7MP full-frame mirrorless with 8K video, compact body, and pro-grade features.", image: "images/gear-placeholder.svg", inStock: false },
        { id: 5, name: "Sony FE 24-70mm f/2.8 GM", brand: "Sony", category: "lens", price: 49, discount: 25, description: "Professional standard zoom lens with exceptional sharpness and beautiful bokeh.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 6, name: "Canon RF 70-200mm f/2.8L IS", brand: "Canon", category: "lens", price: 59, discount: 0, description: "Telephoto zoom with image stabilization, perfect for portraits and sports.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 7, name: "Panasonic GH6", brand: "Panasonic", category: "video", price: 89, discount: 10, description: "Video-focused mirrorless with 5.7K 30p, unlimited recording, and pro video features.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 8, name: "Sigma fp L", brand: "Sigma", category: "mirrorless", price: 69, discount: 0, description: "World's smallest full-frame camera with 61MP sensor, modular design, and cinematic features.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 9, name: "Sony A7 III", brand: "Sony", category: "mirrorless", price: 89, discount: 30, description: "Popular full-frame mirrorless with 24MP sensor, excellent autofocus, and great low-light performance.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 10, name: "Canon EOS R6 Mark II", brand: "Canon", category: "mirrorless", price: 109, discount: 0, description: "High-speed full-frame mirrorless with 24MP sensor, 40fps burst, and advanced AF tracking.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 11, name: "Fujifilm X-S20", brand: "Fujifilm", category: "mirrorless", price: 79, discount: 12, description: "26MP APS-C mirrorless with 6-stop IBIS, 6.2K 30p video, and excellent film simulations.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 12, name: "Nikon Z6 II", brand: "Nikon", category: "mirrorless", price: 99, discount: 0, description: "24.5MP full-frame mirrorless with dual EXPEED processors, 14fps burst, and 6K video.", image: "images/gear-placeholder.svg", inStock: false },
        { id: 13, name: "Sony FE 50mm f/1.4 GM", brand: "Sony", category: "lens", price: 79, discount: 0, description: "Ultra-fast prime lens with exceptional sharpness and beautiful bokeh for portraits.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 14, name: "Canon RF 85mm f/1.2L", brand: "Canon", category: "lens", price: 99, discount: 18, description: "Legendary portrait lens with extreme f/1.2 aperture and stunning image quality.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 15, name: "Nikon Z 70-200mm f/2.8 VR S", brand: "Nikon", category: "lens", price: 89, discount: 22, description: "Professional telephoto zoom with 5-stop vibration reduction and fast autofocus.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 16, name: "Panasonic Lumix S5 II", brand: "Panasonic", category: "mirrorless", price: 99, discount: 0, description: "24MP full-frame mirrorless with phase detect AF, 6K video, and excellent stabilization.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 17, name: "Sigma 18-35mm f/1.8 DC HSM", brand: "Sigma", category: "lens", price: 59, discount: 0, description: "High-performance standard zoom for APS-C with constant f/1.8 aperture.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 18, name: "Fujifilm GFX100 II", brand: "Fujifilm", category: "mirrorless", price: 199, discount: 0, description: "102MP medium format mirrorless with incredible detail, 8K video, and IBIS.", image: "images/gear-placeholder.svg", inStock: false }
      ];

       // State
       let allProducts = [...products];
       let filteredProducts = [...allProducts];
       let currentPage = 1;
       let itemsPerPage = 8;
       let currentSearchTerm = '';
       let currentKategori = '';
       let currentSort = 'featured';

       // Calculate items per page based on screen size
       function getItemsPerPage() {
         if (window.innerWidth >= 1280) return 16; // xl: 4 cols -> 4 rows
         if (window.innerWidth >= 1024) return 12; // lg: 3 cols -> 4 rows
         if (window.innerWidth >= 640) return 8;  // sm: 2 cols -> 4 rows
         return 4; // mobile: 1 col -> 4 rows
       }

      // DOM elements
      const searchInput = document.getElementById('search');
      const categorySelect = document.getElementById('category');
      const sortSelect = document.getElementById('sort');
      const productsGrid = document.getElementById('products-grid');
      const filterBtn = document.getElementById('filter-btn');
      const filterDropdown = document.getElementById('filter-dropdown');
      const suggestions = document.getElementById('suggestions');
      const suggestionsList = document.getElementById('suggestions-list');

      // Debounce function
      function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
          const later = () => {
            clearTimeout(timeout);
            func(...args);
          };
          clearTimeout(timeout);
          setTimeout(later, wait);
        };
      }

      // Escape HTML for safe rendering
      function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
      }

      // Get filtered and sorted products based on current state
      // Get filtered and sorted products based on current state
      function getFilteredProducts() {
        const searchTerm = currentSearchTerm.toLowerCase();
        const category = currentKategori;
        const sortBy = currentSort;

        let result = allProducts.filter(p => {
          const matchesSearch = searchTerm === '' || p.name.toLowerCase().includes(searchTerm) || p.brand.toLowerCase().includes(searchTerm);
          const matchesKategori = category === '' || p.category === category;
          return matchesSearch && matchesKategori;
        });

        // Sort (use discounted price if discount exists)
        switch (sortBy) {
          case 'price-low':
            result.sort((a, b) => {
              const aFinal = a.price * (1 - (a.discount || 0) / 100);
              const bFinal = b.price * (1 - (b.discount || 0) / 100);
              return aFinal - bFinal;
            });
            break;
          case 'price-high':
            result.sort((a, b) => {
              const aFinal = a.price * (1 - (a.discount || 0) / 100);
              const bFinal = b.price * (1 - (b.discount || 0) / 100);
              return bFinal - aFinal;
            });
            break;
          case 'name':
            result.sort((a, b) => a.name.localeCompare(b.name));
            break;
          // featured: default order
        }
        return result;
      }

       // Render product card
       function renderProductCard(product) {
        const card = document.createElement('div');
        card.className = 'bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden card-hover animate-fade-in flex flex-col';
        card.style.animationDelay = '0.05s';
        
        const discountBadge = product.discount > 0
          ? `<span class="absolute top-3 right-3 inline-flex items-center px-2 py-1 text-xs font-bold bg-green-900/50 text-green-400 border border-green-800/50 rounded-sm backdrop-blur-sm z-10">-${product.discount}%</span>`
          : '';
        
        const stockBadge = product.inStock
          ? '<span class="absolute top-3 left-3 inline-flex items-center px-2.5 py-1 text-xs font-semibold bg-neutral-900/80 backdrop-blur-sm text-neutral-100 border border-neutral-700/50 rounded-full">Tersedia</span>'
          : '<span class="absolute top-3 left-3 inline-flex items-center px-2.5 py-1 text-xs font-semibold bg-red-900/40 text-red-400 border border-red-800/50 rounded-full backdrop-blur-sm">Tidak Tersedia</span>';
        
        const priceDisplay = product.discount > 0
          ? `<span class="text-xl font-bold text-white">$${Math.round(product.price * (1 - product.discount / 100))}<span class="text-sm font-normal text-neutral-500 ml-1">/day</span></span>`
          : `<span class="text-xl font-bold text-white">$${product.price}<span class="text-sm font-normal text-neutral-500 ml-1">/day</span></span>`;
        
        card.innerHTML = `
          <div class="relative aspect-[4/3] overflow-hidden bg-neutral-800 flex-shrink-0">
            <img src="${product.image}" alt="${escapeHtml(product.name)}" class="w-full h-full object-cover transition-transform duration-500 hover:scale-105" onerror="this.src='images/gear-placeholder.svg'">
            ${stockBadge}
            ${discountBadge}
          </div>
          <div class="p-5 flex flex-col flex-1 min-h-0">
            <div class="flex-1 flex flex-col min-h-0 space-y-3">
              <div>
                <p class="text-xs font-semibold text-neutral-400 uppercase tracking-wider mb-1.5">${escapeHtml(product.brand)}</p>
                <h3 class="font-medium text-white leading-snug line-clamp-2 text-base">${escapeHtml(product.name)}</h3>
              </div>
            </div>
            <div class="pt-4 mt-4 border-t border-neutral-800 flex-shrink-0">
              <div class="flex items-center justify-between gap-3">
                <div>
                  ${priceDisplay}
                  ${product.discount > 0 ? `<span class="text-sm text-neutral-600 line-through ml-2">$${product.price}</span>` : ''}
                </div>
                <a href="product-detail.html?id=${product.id}" class="px-5 py-2.5 bg-neutral-800 border border-neutral-700 hover:bg-neutral-700 text-white text-sm font-medium rounded-xl transition-colors whitespace-nowrap">Detail</a>
              </div>
            </div>
          </div>
        `;
        return card;
      }

      // Render products grid
      function renderProducts() {
        productsGrid.innerHTML = '';
        const start = (currentPage - 1) * itemsPerPage;
        const end = start + itemsPerPage;
        const pageProducts = filteredProducts.slice(start, end);
        pageProducts.forEach(product => {
          productsGrid.appendChild(renderProductCard(product));
        });
       }

       // Search action - loads products when triggered
       function performSearch() {
         currentSearchTerm = searchInput.value.trim();
         currentKategori = categorySelect.value;
         currentSort = sortSelect.value;
         filteredProducts = getFilteredProducts();
         itemsPerPage = getItemsPerPage();
         currentPage = 1;
         renderProducts();
         renderPagination();
       }

      // Get pages to show for adaptive pagination
      function getPagesToShow(current, total) {
        const pages = [];
        const windowSize = 5;
        if (total <= windowSize + 2) {
          for (let i = 1; i <= total; i++) pages.push(i);
          return pages;
        }
        pages.push(1);
        let start = Math.max(2, current - Math.floor(windowSize / 2));
        let end = start + windowSize - 1;
        if (end > total - 1) {
          end = total - 1;
          start = end - windowSize + 1;
          if (start < 2) start = 2;
        }
        if (start > 2) pages.push('...');
        for (let i = start; i <= end; i++) pages.push(i);
        if (end < total - 1) pages.push('...');
        pages.push(total);
        return pages;
      }

      // Render pagination
      function renderPagination() {
        const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
        const container = document.getElementById('page-numbers');
        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        
        container.innerHTML = '';
        const pages = getPagesToShow(currentPage, totalPages);
        
        pages.forEach(page => {
          if (page === '...') {
            const ellipsis = document.createElement('span');
            ellipsis.className = 'px-2 text-neutral-500 flex-shrink-0 select-none';
            ellipsis.textContent = '...';
            container.appendChild(ellipsis);
          } else {
            const btn = document.createElement('button');
            btn.className = 'px-3 py-2 text-sm font-medium border rounded-lg flex-shrink-0 transition-colors bg-neutral-800 border-neutral-700 text-neutral-300';
            if (page === currentPage) {
              btn.classList.remove('bg-neutral-800', 'text-neutral-300', 'border-neutral-700');
              btn.classList.add('bg-white', 'text-black', 'border-neutral-700');
            }
            btn.textContent = page;
            btn.addEventListener('click', () => goToPage(page));
            container.appendChild(btn);
          }
        });
        
        prevBtn.disabled = currentPage === 1;
        nextBtn.disabled = currentPage === totalPages || totalPages === 0;
        document.getElementById('jump-page').max = totalPages;
      }

      function goToPage(page) {
        const totalPages = Math.ceil(filteredProducts.length / itemsPerPage);
        if (page < 1 || page > totalPages) return;
        currentPage = page;
        renderProducts();
        renderPagination();
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }

      // Jump to page from input
      function goToPageFromJump() {
        const input = document.getElementById('jump-page');
        const page = parseInt(input.value);
        if (!isNaN(page)) {
          goToPage(page);
        } else {
          alert('Enter a valid page number');
        }
      }

      // Search suggestions (shows as user types, but doesn't filter products)
      function updateSuggestions() {
        const term = searchInput.value.trim().toLowerCase();
        if (!term) {
          suggestions.classList.add('hidden');
          return;
        }
        const matches = allProducts.filter(p => 
          p.name.toLowerCase().includes(term) || p.brand.toLowerCase().includes(term)
        ).slice(0, 5);
        suggestionsList.innerHTML = '';
        if (matches.length === 0) {
          suggestionsList.innerHTML = '<div class="px-4 py-2 text-neutral-400 text-sm">No results</div>';
        } else {
          matches.forEach(p => {
            const div = document.createElement('div');
            div.className = 'px-4 py-2 hover:bg-neutral-800 cursor-pointer text-neutral-100';
            div.textContent = p.name;
            div.addEventListener('click', () => {
              searchInput.value = p.name;
              suggestions.classList.add('hidden');
              performSearch();
            });
            suggestionsList.appendChild(div);
          });
        }
        suggestions.classList.remove('hidden');
      }

      // Event Listeners
      filterBtn.addEventListener('click', () => {
        filterDropdown.classList.toggle('hidden');
      });

      // Close dropdown when clicking outside
      document.addEventListener('click', (e) => {
        if (!filterDropdown.contains(e.target) && !filterBtn.contains(e.target)) {
          filterDropdown.classList.add('hidden');
        }
      });

      // Search when clicking the search button
      document.querySelector('button[aria-label="Search"]').addEventListener('click', performSearch);

      // Also allow Enter key to trigger search
      searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') {
          performSearch();
        }
      });

      // Add keydown listener for suggestions navigation
      searchInput.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
          suggestions.classList.add('hidden');
        }
      });

      // Update suggestions as user types (for autocomplete)
      searchInput.addEventListener('input', debounce(updateSuggestions, 200));

      // Close suggestions when clicking outside
      document.addEventListener('click', (e) => {
        if (!searchInput.contains(e.target) && !suggestions.contains(e.target)) {
          suggestions.classList.add('hidden');
        }
      });

      categorySelect.addEventListener('change', () => {
        filterDropdown.classList.add('hidden');
        performSearch();
      });
      sortSelect.addEventListener('change', () => {
        filterDropdown.classList.add('hidden');
        performSearch();
      });

      document.getElementById('prev-btn').addEventListener('click', () => goToPage(currentPage - 1));
      document.getElementById('next-btn').addEventListener('click', () => goToPage(currentPage + 1));
      document.getElementById('jump-page').addEventListener('input', (e) => {
        const digitsOnly = e.target.value.replace(/\D/g, '').slice(0, 3);
        e.target.value = digitsOnly;
      });

      // Jump to page
      window.goToPage = goToPage;

      // Set active button based on current page
      function syncFloatingNavFooterState() {
        const floatingNav = document.querySelector('.floating-nav');
        const footer = document.querySelector('footer');
        if (!floatingNav || !footer) return;

        const footerRect = footer.getBoundingClientRect();
        const threshold = floatingNav.offsetHeight + 48;
        const isNearFooter = footerRect.top <= window.innerHeight - threshold;
        floatingNav.classList.toggle('footer-near', isNearFooter);
      }

      document.addEventListener('DOMContentLoaded', () => {
        const currentPage = window.location.pathname.split('/').pop() || 'index.html';
        const pageMap = {
          'index.html': 'home',
          'rentals.html': 'rentals',
          'products-floating.html': 'home',
          'settings.html': 'settings'
        };
        
        const activeNav = pageMap[currentPage];
        if (activeNav) {
          document.querySelectorAll('.floating-nav-btn').forEach(btn => {
            btn.classList.remove('active');
            if (btn.dataset.nav === activeNav) {
              btn.classList.add('active');
            }
          });
        }
        
        // Initialize products
        itemsPerPage = getItemsPerPage();
        renderProducts();
        renderPagination();

        // Floating navigation functionality
        const floatingNavButtons = document.querySelectorAll('.floating-nav-btn');
        floatingNavButtons.forEach(btn => {
          btn.addEventListener('click', function() {
            // Remove active class from all buttons
            floatingNavButtons.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            // Navigate based on data-nav attribute
            const navType = this.dataset.nav;
            const pages = {
              'home': 'products-floating.html',
              'rentals': 'rentals.html',
              'settings': 'settings.html'
            };
            if (pages[navType]) {
              window.location.href = pages[navType];
            }
          });
        });

        syncFloatingNavFooterState();
        window.addEventListener('scroll', syncFloatingNavFooterState, { passive: true });
        window.addEventListener('resize', syncFloatingNavFooterState);
      });

      // Recalculate items per page on window resize
      let resizeTimeout;
      window.addEventListener('resize', () => {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
          const newItemsPerPage = getItemsPerPage();
          if (newItemsPerPage !== itemsPerPage) {
            itemsPerPage = newItemsPerPage;
            currentPage = 1;
            renderProducts();
            renderPagination();
          }
        }, 250);
      });
    </script>
  </body>
</html>

HTML,
        'product-detail' => <<<'HTML'
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LensCraft - Product Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        --accent-brass: #c7a65a;
        --accent-brass-soft: rgba(199, 166, 90, 0.18);
      }
      body { font-family: "Inter", sans-serif; }
       .font-serif { font-family: "Playfair Display", serif; }
       .card-hover {
         transition: transform 0.3s ease, box-shadow 0.3s ease;
       }
       .card-hover:hover {
         transform: translateY(-6px);
         box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.05);
       }
      .nav-blur { background: rgba(5, 5, 5, 0.86); backdrop-filter: blur(18px); }
      .button-primary {
        transition:
          transform 0.25s ease,
          box-shadow 0.25s ease,
          background-color 0.25s ease;
      }
      .button-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 16px 28px rgba(0, 0, 0, 0.24);
      }
      .control-focus:focus {
        border-color: var(--accent-brass);
        box-shadow: 0 0 0 3px var(--accent-brass-soft);
      }
      @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
      .animate-fade-in { opacity: 0; animation: fadeInUp 0.8s ease-out forwards; }
      .delay-100 { animation-delay: 0.1s !important; }
      .delay-200 { animation-delay: 0.2s !important; }
      .image-zoom { transition: transform 0.5s ease; }
      .image-zoom:hover { transform: scale(1.05); }
      .badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; border: 1px solid; }
    </style>
  </head>
  <body class="bg-neutral-950 text-neutral-100 min-h-screen">
    <nav class="fixed top-0 w-full z-50 nav-blur border-b border-neutral-800">
      <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
        <a href="index.html" class="text-2xl font-bold font-serif text-white tracking-tight">LensCraft</a>
        <div class="flex items-center gap-6">
          <a href="products.html" class="text-sm text-neutral-400 hover:text-white transition-colors">Jelajahi Peralatan</a>
          <a href="login.html" class="px-4 py-2 bg-white text-black text-sm font-semibold rounded-xl hover:bg-neutral-200 transition-colors button-primary">Masuk</a>
        </div>
      </div>
    </nav>

    <main class="pt-24 pb-20 px-6">
      <div class="max-w-7xl mx-auto" id="product-detail-container"></div>
      <section class="max-w-7xl mx-auto mt-20" id="related-products">
        <h2 class="text-2xl font-serif text-white mb-8">Peralatan Terkait</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6" id="related-grid"></div>
      </section>
    </main>

    <!-- Konfirmasiation Modal -->
    <div id="confirm-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-200">
      <div class="absolute inset-0 bg-neutral-950/80 backdrop-blur-sm" onclick="closeKonfirmasiModal()"></div>
      <div class="relative bg-neutral-900 border border-neutral-800 rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden transform scale-95 opacity-0 transition-all duration-200" id="confirm-modal-content">
        <div class="p-8">
          <div class="text-center mb-6">
            <div class="w-16 h-16 bg-yellow-900/30 border border-yellow-800 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h3 class="text-2xl font-serif text-white mb-2">Konfirmasi permintaan rental</h3>
            <p class="text-neutral-400 text-sm">Periksa detail akhir sebelum mengirim permintaan rental Anda.</p>
          </div>
          
          <div class="bg-neutral-800/50 border border-neutral-700 rounded-xl p-4 mb-6">
            <div class="flex items-center justify-between mb-2">
              <span class="text-sm text-neutral-400">Peralatan</span>
              <span class="text-sm font-medium text-white" id="confirm-product-name"></span>
            </div>
            <div class="flex items-center justify-between mb-2">
              <span class="text-sm text-neutral-400">Periode Rental</span>
              <span class="text-sm font-medium text-white" id="confirm-rental-dates"></span>
            </div>
            <div class="flex items-center justify-between mb-2">
              <span class="text-sm text-neutral-400">Dikirim</span>
              <span class="text-sm font-medium text-white capitalize" id="confirm-delivery-method"></span>
            </div>
            <div class="border-t border-neutral-700 pt-2 mt-2">
              <div class="flex items-center justify-between">
                <span class="text-base font-semibold text-white">Total</span>
                <span class="text-lg font-bold text-white" id="confirm-total"></span>
              </div>
            </div>
          </div>
          
          <div class="flex gap-3">
            <button onclick="closeKonfirmasiModal()" class="flex-1 py-3 px-4 bg-neutral-800 border border-neutral-700 hover:bg-neutral-700 text-white text-sm font-medium rounded-xl transition-colors">
              Batal
            </button>
            <button onclick="confirmAndSubmit()" class="flex-1 py-3 px-4 bg-white text-black text-sm font-semibold rounded-xl transition-colors button-primary">
              Konfirmasi & Kirim
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Success Modal -->
    <div id="success-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-200">
      <div class="absolute inset-0 bg-neutral-950/80 backdrop-blur-sm" onclick="closeModal()"></div>
      <div class="relative bg-neutral-900 border border-neutral-800 rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden transform scale-95 opacity-0 transition-all duration-200" id="modal-content">
        <div class="p-8">
          <div class="text-center mb-6">
            <div class="w-16 h-16 bg-green-900/30 border border-green-800 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
            </div>
            <h3 class="text-2xl font-serif text-white mb-2">Permintaan rental terkirim</h3>
            <p class="text-neutral-400 text-sm">Permintaan Anda berhasil masuk ke sistem dan menunggu peninjauan.</p>
          </div>
          
          <div class="bg-neutral-800/50 border border-neutral-700 rounded-xl p-4 mb-6">
            <div class="flex items-center justify-between mb-3">
              <span class="text-sm text-neutral-400">ID Rental</span>
              <span class="text-sm font-semibold text-white" id="modal-rental-id"></span>
            </div>
            <div class="flex items-center justify-between mb-3">
              <span class="text-sm text-neutral-400">Peralatan</span>
              <span class="text-sm font-medium text-white text-right" id="modal-product-name"></span>
            </div>
            <div class="flex items-center justify-between mb-3">
              <span class="text-sm text-neutral-400">Periode Rental</span>
              <span class="text-sm font-medium text-white" id="modal-rental-dates"></span>
            </div>
            <div class="flex items-center justify-between mb-3">
              <span class="text-sm text-neutral-400">Metode Pengiriman</span>
              <span class="text-sm font-medium text-white capitalize" id="modal-delivery-method"></span>
            </div>
            <div class="border-t border-neutral-700 pt-3 mt-3">
              <div class="flex items-center justify-between">
                <span class="text-base font-semibold text-white">Total</span>
                <span class="text-xl font-bold text-white" id="modal-total"></span>
              </div>
            </div>
          </div>
          
          <p class="text-xs text-neutral-500 text-center mb-6">
            Anda akan diberi tahu setelah permintaan rental disetujui. Pantau pembaruan di halaman rental saya.
          </p>
          
          <div class="flex gap-3">
            <button onclick="closeModal()" class="flex-1 py-3 px-4 bg-neutral-800 border border-neutral-700 hover:bg-neutral-700 text-white text-sm font-medium rounded-xl transition-colors">
              Lanjut jelajah
            </button>
            <button onclick="viewRentals()" class="flex-1 py-3 px-4 bg-white text-black text-sm font-semibold rounded-xl transition-colors button-primary">
              Lihat Rental
            </button>
          </div>
        </div>
      </div>
    </div>

    <footer class="border-t border-neutral-800 py-12 bg-neutral-900/50">
      <div class="max-w-7xl mx-auto px-6 text-center text-sm text-neutral-500">
        <p>© 2026 LensCraft. Sistem Rental Kamera.</p>
        <p class="mt-1">Semua rental memerlukan registrasi akun dan persetujuan admin.</p>
      </div>
    </footer>

    <script>
      // Product dataset (also in products.html)
      const products = [
        { id: 1, name: "Sony Alpha A7 IV", brand: "Sony", category: "mirrorless", price: 99, discount: 0, description: "33MP full-frame mirrorless with 4K 60p video, 10fps shooting, and advanced autofocus.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 2, name: "Canon EOS R5", brand: "Canon", category: "mirrorless", price: 129, discount: 15, description: "45MP full-frame mirrorless with 8K video, IBIS, and lightning-fast autofocus system.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 3, name: "Fujifilm X-T5", brand: "Fujifilm", category: "mirrorless", price: 79, discount: 20, description: "40MP APS-C mirrorless with classic design, film simulations, and excellent handling.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 4, name: "Nikon Z8", brand: "Nikon", category: "mirrorless", price: 119, discount: 0, description: "45.7MP full-frame mirrorless with 8K video, compact body, and pro-grade features.", image: "images/gear-placeholder.svg", inStock: false },
        { id: 5, name: "Sony FE 24-70mm f/2.8 GM", brand: "Sony", category: "lens", price: 49, discount: 25, description: "Professional standard zoom lens with exceptional sharpness and beautiful bokeh.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 6, name: "Canon RF 70-200mm f/2.8L IS", brand: "Canon", category: "lens", price: 59, discount: 0, description: "Telephoto zoom with image stabilization, perfect for portraits and sports.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 7, name: "Panasonic GH6", brand: "Panasonic", category: "video", price: 89, discount: 10, description: "Video-focused mirrorless with 5.7K 30p, unlimited recording, and pro video features.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 8, name: "Sigma fp L", brand: "Sigma", category: "mirrorless", price: 69, discount: 0, description: "World's smallest full-frame camera with 61MP sensor, modular design, and cinematic features.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 9, name: "Sony A7 III", brand: "Sony", category: "mirrorless", price: 89, discount: 30, description: "Popular full-frame mirrorless with 24MP sensor, excellent autofocus, and great low-light performance.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 10, name: "Canon EOS R6 Mark II", brand: "Canon", category: "mirrorless", price: 109, discount: 0, description: "High-speed full-frame mirrorless with 24MP sensor, 40fps burst, and advanced AF tracking.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 11, name: "Fujifilm X-S20", brand: "Fujifilm", category: "mirrorless", price: 79, discount: 12, description: "26MP APS-C mirrorless with 6-stop IBIS, 6.2K 30p video, and excellent film simulations.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 12, name: "Nikon Z6 II", brand: "Nikon", category: "mirrorless", price: 99, discount: 0, description: "24.5MP full-frame mirrorless with dual EXPEED processors, 14fps burst, and 6K video.", image: "images/gear-placeholder.svg", inStock: false },
        { id: 13, name: "Sony FE 50mm f/1.4 GM", brand: "Sony", category: "lens", price: 79, discount: 0, description: "Ultra-fast prime lens with exceptional sharpness and beautiful bokeh for portraits.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 14, name: "Canon RF 85mm f/1.2L", brand: "Canon", category: "lens", price: 99, discount: 18, description: "Legendary portrait lens with extreme f/1.2 aperture and stunning image quality.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 15, name: "Nikon Z 70-200mm f/2.8 VR S", brand: "Nikon", category: "lens", price: 89, discount: 22, description: "Professional telephoto zoom with 5-stop vibration reduction and fast autofocus.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 16, name: "Panasonic Lumix S5 II", brand: "Panasonic", category: "mirrorless", price: 99, discount: 0, description: "24MP full-frame mirrorless with phase detect AF, 6K video, and excellent stabilization.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 17, name: "Sigma 18-35mm f/1.8 DC HSM", brand: "Sigma", category: "lens", price: 59, discount: 0, description: "High-performance standard zoom for APS-C with constant f/1.8 aperture.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 18, name: "Fujifilm GFX100 II", brand: "Fujifilm", category: "mirrorless", price: 199, discount: 0, description: "102MP medium format mirrorless with incredible detail, 8K video, and IBIS.", image: "images/gear-placeholder.svg", inStock: false }
      ];


      let allProduk = [...products];
      let currentProduct = null;

      function getProductIdFromUrl() {
        const params = new URLSearchParams(window.location.search);
        return parseInt(params.get('id')) || null;
      }

      function getProductById(id) {
        return allProduk.find(p => p.id === id);
      }

      function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
      }

      function renderProductDetail(product) {
        const container = document.getElementById('product-detail-container');
        const stockBadge = product.inStock
          ? '<span class="badge bg-green-900/80 text-green-300 border border-green-800 px-3 py-1">Tersedia</span>'
          : '<span class="badge bg-red-900/80 text-red-300 border border-red-800 px-3 py-1">Tidak Tersedia</span>';
        const categoryLabel = product.category.charAt(0).toUpperCase() + product.category.slice(1);

        container.innerHTML = `
          <nav class="mb-8 animate-fade-in">
            <ol class="flex items-center gap-2 text-sm text-neutral-400">
              <li><a href="products.html" class="hover:text-white transition-colors">Produk</a></li>
              <li>/</li>
              <li><span class="text-neutral-200">${escapeHtml(product.name)}</span></li>
            </ol>
          </nav>

          <div class="grid lg:grid-cols-2 gap-12 items-start">
            <div class="animate-fade-in delay-100 lg:sticky lg:top-24">
              <div class="relative aspect-square bg-neutral-900 rounded-2xl overflow-hidden border border-neutral-800 image-zoom">
                <img src="${product.image}" 
                     alt="${product.name.replace(/"/g, '&quot;')}" 
                     class="w-full h-full object-cover"
                     onerror="this.src='images/gear-placeholder.svg'" />
              </div>
            </div>

            <div class="animate-fade-in delay-200 space-y-6">
              <div>
                <div class="flex items-center gap-3 mb-3">
                  <span class="badge bg-neutral-800 text-neutral-300 border border-neutral-700">${categoryLabel}</span>
                  ${stockBadge}
                </div>
                <h1 class="text-4xl md:text-5xl font-serif text-white mb-2">${product.name.replace(/"/g, '&quot;')}</h1>
                <div class="flex items-center gap-3 mb-4">
                  <span class="text-xl text-neutral-400">${product.brand.replace(/"/g, '"')}</span>
                </div>
              </div>

              <div class="border-t border-neutral-800 pt-6">
                <div class="flex items-baseline gap-3 mb-2">
                  ${product.discount > 0 ? `
                    <span class="text-xl text-neutral-500 line-through">$${product.price}</span>
                    <span class="text-3xl font-bold text-green-400">$${Math.round(product.price * (1 - product.discount / 100))}<span class="text-lg font-normal text-neutral-500">/hari</span></span>
                    <span class="px-3 py-1 text-sm font-medium bg-green-900/50 text-green-300 border border-green-800 rounded-full">-${product.discount}% OFF</span>
                  ` : `
                    <span class="text-3xl font-bold text-white">$${product.price}<span class="text-lg font-normal text-neutral-500">/hari</span></span>
                  `}
                </div>
              </div>

              <div class="border-t border-neutral-800 pt-6">
                <h3 class="text-lg font-semibold text-white mb-3">Deskripsi</h3>
                <p class="text-neutral-400 leading-relaxed">${product.description.replace(/"/g, '&quot;')}</p>
              </div>

              <div class="border-t border-neutral-800 pt-6">
                <h3 class="text-lg font-semibold text-white mb-3">Spesifikasi</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                  <div class="bg-neutral-900/50 p-4 rounded-lg border border-neutral-800">
                    <div class="text-neutral-500 text-xs uppercase mb-1">Kategori</div>
                    <div class="text-white font-medium">${categoryLabel}</div>
                  </div>
                  <div class="bg-neutral-900/50 p-4 rounded-lg border border-neutral-800">
                    <div class="text-neutral-500 text-xs uppercase mb-1">Merek</div>
                    <div class="text-white font-medium">${product.brand.replace(/"/g, '&quot;')}</div>
                  </div>
                  <div class="bg-neutral-900/50 p-4 rounded-lg border border-neutral-800">
                    <div class="text-neutral-500 text-xs uppercase mb-1">Ketersediaan</div>
                    <div class="text-white font-medium">${product.inStock ? 'Siap Disewa' : 'Belum Tersedia'}</div>
                  </div>
                </div>
              </div>

              <div class="border-t border-neutral-800 pt-6">
                <div id="rental-form-${product.id}" class="space-y-6 ${product.inStock ? '' : 'opacity-50 pointer-events-none'}">
                  <div class="grid grid-cols-2 gap-4">
                    <div>
                      <label class="block text-sm font-medium text-neutral-300 mb-2">Tanggal Mulai</label>
                      <input type="date"
                             id="start-date-${product.id}"
                             class="w-full px-4 py-3 bg-neutral-900 border border-neutral-700 rounded-xl text-neutral-100 focus:outline-none control-focus"
                             min="${new Date().toISOString().split('T')[0]}"
                             value="${new Date().toISOString().split('T')[0]}"
                             onchange="calculateTotal(${product.id})">
                    </div>
                    <div>
                      <label class="block text-sm font-medium text-neutral-300 mb-2">Tanggal Selesai</label>
                      <input type="date"
                             id="end-date-${product.id}"
                             class="w-full px-4 py-3 bg-neutral-900 border border-neutral-700 rounded-xl text-neutral-100 focus:outline-none control-focus"
                             min="${new Date().toISOString().split('T')[0]}"
                             value="${new Date(Date.now() + 86400000).toISOString().split('T')[0]}"
                             onchange="calculateTotal(${product.id})">
                    </div>
                  </div>

                  <div>
                    <label class="block text-sm font-medium text-neutral-300 mb-3">Metode Pengiriman</label>
                    <div class="grid grid-cols-2 gap-3">
                      <label class="relative flex items-center justify-center p-4 bg-neutral-900 border-2 border-neutral-700 rounded-lg cursor-pointer hover:border-neutral-500 transition-colors">
                        <input type="radio"
                               name="delivery-method-${product.id}"
                               value="pickup"
                               class="sr-only"
                               checked
                               onchange="calculateTotal(${product.id})">
                        <div class="text-center">
                          <svg class="w-6 h-6 mx-auto mb-2 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z" />
                          </svg>
                          <div class="text-sm font-medium text-neutral-200">Ambil Sendiri</div>
                          <div class="text-xs text-neutral-500 mt-1">Gratis</div>
                        </div>
                        <div class="absolute inset-0 border-2 rounded-lg hidden delivery-method-selected-${product.id}" style="border-color: var(--accent-brass);"></div>
                      </label>
                      <label class="relative flex items-center justify-center p-4 bg-neutral-900 border-2 border-neutral-700 rounded-lg cursor-pointer hover:border-neutral-500 transition-colors">
                        <input type="radio"
                               name="delivery-method-${product.id}"
                               value="delivery"
                               class="sr-only"
                               onchange="calculateTotal(${product.id})">
                        <div class="text-center">
                          <svg class="w-6 h-6 mx-auto mb-2 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                          </svg>
                          <div class="text-sm font-medium text-neutral-200">Dikirim</div>
                          <div class="text-xs text-neutral-500 mt-1">+$15.00</div>
                        </div>
                        <div class="absolute inset-0 border-2 rounded-lg hidden delivery-method-selected-${product.id}" style="border-color: var(--accent-brass);"></div>
                      </label>
                    </div>
                  </div>

                  <div class="bg-neutral-900/50 p-4 rounded-lg border border-neutral-800">
                    <div class="flex items-center justify-between mb-2">
                      <span class="text-sm text-neutral-400">Tarif Harian</span>
                      <span class="text-sm text-neutral-200" id="daily-rate-display-${product.id}">
                        ${product.discount > 0 ? `$${Math.round(product.price * (1 - product.discount / 100))}` : `$${product.price}`}
                      </span>
                    </div>
                    <div class="flex items-center justify-between mb-2">
                      <span class="text-sm text-neutral-400">Lama Sewa</span>
                      <span class="text-sm text-neutral-200" id="days-display-${product.id}">1 hari</span>
                    </div>
                    <div class="flex items-center justify-between mb-2" id="delivery-row-${product.id}">
                      <span class="text-sm text-neutral-400">Biaya Pengiriman</span>
                      <span class="text-sm text-neutral-200" id="delivery-fee-display-${product.id}">$0.00</span>
                    </div>
                    ${product.discount > 0 ? `
                    <div class="flex items-center justify-between mb-2">
                      <span class="text-sm text-neutral-400">Diskon (${product.discount}%)</span>
                      <span class="text-sm text-green-400">-$${(product.price * product.discount / 100).toFixed(2)}</span>
                    </div>
                    ` : ''}
                    <div class="border-t border-neutral-700 pt-3 mt-3">
                      <div class="flex items-center justify-between">
                        <span class="text-base font-semibold text-white">Total</span>
                        <span class="text-xl font-bold text-white" id="total-display-${product.id}">$${product.discount > 0 ? Math.round(product.price * (1 - product.discount / 100)) : product.price}</span>
                      </div>
                    </div>
                  </div>

                  <button onclick="showKonfirmasiModal(${product.id})"
                          class="w-full py-4 px-6 bg-white text-black text-center font-semibold rounded-xl transition-colors button-primary flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Ajukan Rental
                  </button>
                </div>
                <p class="text-xs text-neutral-500 text-center mt-3">
                  Anda harus masuk untuk menyelesaikan rental. Akun baru perlu ditinjau admin terlebih dahulu.
                </p>
              </div>

              <div class="border-t border-neutral-800 pt-6">
                <h3 class="text-sm font-semibold text-white mb-3">Syarat Rental</h3>
                <ul class="text-sm text-neutral-400 space-y-2">
                  <li>• Daily and weekly rates available</li>
                  <li>• All equipment is professionally tested and cleaned</li>
                  <li>• Damage insurance included in rental price</li>
                  <li>• Ambil Sendiri and return at designated locations</li>
                  <li>• Batallation free up to 24 hours before pickup</li>
                </ul>
              </div>
            </div>
          </div>
        `;
      }

      function renderRelatedProduk(product) {
        const related = allProduk.filter(p => p.id !== product.id && p.category === product.category).slice(0, 4);
        const grid = document.getElementById('related-grid');
        if (related.length === 0) {
          grid.innerHTML = '<p class="text-neutral-500">No related products in this category.</p>';
          return;
        }
        grid.innerHTML = related.map(p => {
          const discountBadge = p.discount > 0
            ? `<span class="absolute top-3 right-3 inline-flex items-center px-2 py-1 text-xs font-bold bg-green-900/50 text-green-400 border border-green-800/50 rounded-sm backdrop-blur-sm z-10">-${p.discount}%</span>`
            : '';
          
          const stockBadge = p.inStock
            ? '<span class="absolute top-3 left-3 inline-flex items-center px-2.5 py-1 text-xs font-semibold bg-neutral-900/80 backdrop-blur-sm text-neutral-100 border border-neutral-700/50 rounded-full">Tersedia</span>'
            : '<span class="absolute top-3 left-3 inline-flex items-center px-2.5 py-1 text-xs font-semibold bg-red-900/40 text-red-400 border border-red-800/50 rounded-full backdrop-blur-sm">Tidak Tersedia</span>';
          
          const priceDisplay = p.discount > 0
            ? `<span class="text-xl font-bold text-white">$${Math.round(p.price * (1 - p.discount / 100))}<span class="text-sm font-normal text-neutral-500 ml-1">/hari</span></span>`
            : `<span class="text-xl font-bold text-white">$${p.price}<span class="text-sm font-normal text-neutral-500 ml-1">/hari</span></span>`;
          
          return `
          <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden card-hover animate-fade-in flex flex-col cursor-pointer" onclick="window.location.href='product-detail.html?id=${p.id}'">
            <div class="relative aspect-[4/3] overflow-hidden bg-neutral-800 flex-shrink-0">
              <img src="${p.image}"
                   alt="${p.name.replace(/"/g, '"')}"
                   class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                   onerror="this.src='images/gear-placeholder.svg'" />
              ${stockBadge}
              ${discountBadge}
            </div>
            <div class="p-5 flex flex-col flex-1 min-h-0">
              <div class="flex-1 flex flex-col min-h-0 space-y-3">
                <div>
                  <p class="text-xs font-semibold text-neutral-400 uppercase tracking-wider mb-1.5">${escapeHtml(p.brand)}</p>
                  <h3 class="font-medium text-white leading-snug line-clamp-2 text-base">${escapeHtml(p.name)}</h3>
                </div>
              </div>
              <div class="pt-4 mt-4 border-t border-neutral-800 flex-shrink-0">
                <div class="flex items-center justify-between gap-3">
                  <div>
                    ${priceDisplay}
                    ${p.discount > 0 ? `<span class="text-sm text-neutral-600 line-through ml-2">$${p.price}</span>` : ''}
                  </div>
                </div>
              </div>
            </div>
          </div>
          `;
        }).join('');
      }

      function init() {
        const productId = getProductIdFromUrl();
        const container = document.getElementById('product-detail-container');
        if (!productId) {
          container.innerHTML = `
            <div class="text-center py-20">
              <h1 class="text-2xl font-serif text-white mb-4">Product Not Found</h1>
              <p class="text-neutral-400 mb-8">Please select a product from our catalog.</p>
              <a href="products.html" class="px-6 py-3 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-colors inline-block">Browse Produk</a>
            </div>`;
          return;
        }

        const product = getProductById(productId);
        if (!product) {
          container.innerHTML = `
            <div class="text-center py-20">
              <h1 class="text-2xl font-serif text-white mb-4">Product Not Found</h1>
              <p class="text-neutral-400 mb-8">The requested product does not exist.</p>
              <a href="products.html" class="px-6 py-3 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-colors inline-block">Browse Produk</a>
            </div>`;
          return;
        }

        currentProduct = product;
        renderProductDetail(product);
        renderRelatedProduk(product);
        
        // Initialize rental form after rendering
        setTimeout(() => {
          calculateTotal(product.id);
          initDikirimMethodSelection(product.id);
        }, 0);
        
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }

      document.addEventListener('DOMContentLoaded', init);

      // Calculate rental total based on dates and delivery method
      function calculateTotal(productId) {
        const product = getProductById(productId);
        if (!product) return;

        const startDateInput = document.getElementById(`start-date-${productId}`);
        const endDateInput = document.getElementById(`end-date-${productId}`);
        
        if (!startDateInput || !endDateInput) return;

        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);
        
        // Validate dates
        if (startDate > endDate) {
          endDateInput.value = startDateInput.value;
        }
        
        // Calculate days (inclusive)
        const timeDiff = Math.abs(new Date(endDateInput.value) - new Date(startDateInput.value));
        const days = Math.ceil(timeDiff / (1000 * 60 * 60 * 24)) + 1;
        
        // Get delivery method
        const deliveryMethod = document.querySelector(`input[name="delivery-method-${productId}"]:checked`)?.value || 'pickup';
        const deliveryFee = deliveryMethod === 'delivery' ? 15 : 0;
        
        // Calculate daily rate with discount
        const dailyRate = product.discount > 0
          ? Math.round(product.price * (1 - product.discount / 100))
          : product.price;
        
        const subtotal = dailyRate * days;
        const total = subtotal + deliveryFee;
        
        // Update display
        const daysDisplay = document.getElementById(`days-display-${productId}`);
        const deliveryFeeDisplay = document.getElementById(`delivery-fee-display-${productId}`);
        const deliveryRow = document.getElementById(`delivery-row-${productId}`);
        const totalDisplay = document.getElementById(`total-display-${productId}`);
        
        if (daysDisplay) {
          daysDisplay.textContent = `${days} hari`;
        }
        
        if (deliveryFeeDisplay) {
          deliveryFeeDisplay.textContent = `$${deliveryFee.toFixed(2)}`;
        }
        
        if (deliveryRow) {
          deliveryRow.style.display = deliveryMethod === 'delivery' ? 'flex' : 'none';
        }
        
        if (totalDisplay) {
          totalDisplay.textContent = `$${total.toFixed(2)}`;
        }
        
        // Update delivery method selection visual
        updateDikirimMethodSelection(productId);
      }

      // Update visual selection for delivery method
      function updateDikirimMethodSelection(productId) {
        const deliveryMethods = document.querySelectorAll(`input[name="delivery-method-${productId}"]`);
        deliveryMethods.forEach(method => {
          const label = method.closest('label');
          const selectedIndicator = label.querySelector(`.delivery-method-selected-${productId}`);
          if (selectedIndicator) {
            selectedIndicator.style.display = method.checked ? 'block' : 'none';
          }
        });
      }

      // Create rental and save to localStorage
      function createRental(productId) {
        const product = getProductById(productId);
        if (!product) {
          alert('Product not found');
          return;
        }

        const startDateInput = document.getElementById(`start-date-${productId}`);
        const endDateInput = document.getElementById(`end-date-${productId}`);
        const deliveryMethodInput = document.querySelector(`input[name="delivery-method-${productId}"]:checked`);
        
        if (!startDateInput || !endDateInput || !deliveryMethodInput) {
          alert('Please fill in all required fields');
          return;
        }

        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        // Validate dates
        if (startDate < today) {
          alert('Start date cannot be in the past');
          return;
        }
        
        if (endDate < startDate) {
          alert('End date must be after start date');
          return;
        }

        // Calculate days and total
        const timeDiff = Math.abs(endDate - startDate);
        const days = Math.ceil(timeDiff / (1000 * 60 * 60 * 24)) + 1;
        
        const dailyRate = product.discount > 0
          ? Math.round(product.price * (1 - product.discount / 100))
          : product.price;
        
        const deliveryFee = deliveryMethodInput.value === 'delivery' ? 15 : 0;
        const total = (dailyRate * days) + deliveryFee;

        // Generate rental ID
        const rentalId = `RENT-${new Date().getFullYear()}-${String(Math.floor(Math.random() * 900) + 100)}`;

        // Create rental object
        const rental = {
          id: rentalId,
          product: {
            id: product.id,
            name: product.name,
            brand: product.brand,
            category: product.category,
            image: product.image
          },
          startDate: startDateInput.value,
          endDate: endDateInput.value,
          totalDays: days,
          dailyRate: dailyRate,
          discount: product.discount,
          deliveryMethod: deliveryMethodInput.value,
          deliveryFee: deliveryFee,
          total: total,
          status: 'pending',
          createdAt: new Date().toISOString().split('T')[0],
          approvedAt: null,
          completedAt: null,
          cancelledAt: null,
          cancelReason: null
        };

        // Save to localStorage
        try {
          const storedRentals = JSON.parse(localStorage.getItem('rentals') || '[]');
          storedRentals.push(rental);
          localStorage.setItem('rentals', JSON.stringify(storedRentals));
          
          // Show success modal
          showSuccessModal(rental);
          
          // Reset form
          startDateInput.value = new Date().toISOString().split('T')[0];
          endDateInput.value = new Date(Date.now() + 86400000).toISOString().split('T')[0];
          document.querySelector(`input[name="delivery-method-${productId}"][value="pickup"]`).checked = true;
          calculateTotal(productId);
          
        } catch (error) {
          console.error('Error saving rental:', error);
          alert('Failed to save rental. Please try again.');
        }
      }

      // Store rental data for confirmation
      let pendingRental = null;

      function getCurrentUser() {
        return localStorage.getItem('currentUser') || sessionStorage.getItem('currentUser');
      }

      // Show confirmation modal
      function showKonfirmasiModal(productId) {
        const product = getProductById(productId);
        if (!product) return;

        if (!getCurrentUser()) {
          window.location.href = `login.html?product_id=${productId}`;
          return;
        }

        const startDateInput = document.getElementById(`start-date-${productId}`);
        const endDateInput = document.getElementById(`end-date-${productId}`);
        const deliveryMethodInput = document.querySelector(`input[name="delivery-method-${productId}"]:checked`);
        
        if (!startDateInput || !endDateInput || !deliveryMethodInput) {
          alert('Please fill in all required fields');
          return;
        }

        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        
        // Validate dates
        if (startDate < today) {
          alert('Start date cannot be in the past');
          return;
        }
        
        if (endDate < startDate) {
          alert('End date must be after start date');
          return;
        }

        // Calculate total
        const timeDiff = Math.abs(endDate - startDate);
        const days = Math.ceil(timeDiff / (1000 * 60 * 60 * 24)) + 1;
        const dailyRate = product.discount > 0
          ? Math.round(product.price * (1 - product.discount / 100))
          : product.price;
        const deliveryFee = deliveryMethodInput.value === 'delivery' ? 15 : 0;
        const total = (dailyRate * days) + deliveryFee;

        // Store pending rental data
        pendingRental = {
          productId: productId,
          startDate: startDateInput.value,
          endDate: endDateInput.value,
          deliveryMethod: deliveryMethodInput.value,
          total: total,
          days: days,
          dailyRate: dailyRate,
          deliveryFee: deliveryFee
        };

        // Populate confirmation modal
        document.getElementById('confirm-product-name').textContent = product.name;
        document.getElementById('confirm-rental-dates').textContent = `${startDateInput.value} to ${endDateInput.value}`;
        document.getElementById('confirm-delivery-method').textContent = deliveryMethodInput.value;
        document.getElementById('confirm-total').textContent = `$${total.toFixed(2)}`;

        // Show confirmation modal
        const modal = document.getElementById('confirm-modal');
        const modalContent = document.getElementById('confirm-modal-content');
        
        modal.classList.remove('hidden');
        void modal.offsetWidth;
        modal.classList.remove('opacity-0');
        modalContent.classList.remove('opacity-0', 'scale-95');
        modalContent.classList.add('scale-100');
      }

      // Close confirmation modal
      function closeKonfirmasiModal() {
        const modal = document.getElementById('confirm-modal');
        const modalContent = document.getElementById('confirm-modal-content');
        
        modal.classList.add('opacity-0');
        modalContent.classList.remove('scale-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        
        setTimeout(() => {
          modal.classList.add('hidden');
        }, 200);
      }

      // Konfirmasi and submit rental
      function confirmAndSubmit() {
        if (!pendingRental) return;

        const product = getProductById(pendingRental.productId);
        if (!product) {
          alert('Product not found');
          return;
        }

        // Generate rental ID
        const rentalId = `RENT-${new Date().getFullYear()}-${String(Math.floor(Math.random() * 900) + 100)}`;

        // Create rental object
        const rental = {
          id: rentalId,
          product: {
            id: product.id,
            name: product.name,
            brand: product.brand,
            category: product.category,
            image: product.image
          },
          startDate: pendingRental.startDate,
          endDate: pendingRental.endDate,
          totalDays: pendingRental.days,
          dailyRate: pendingRental.dailyRate,
          discount: product.discount,
          deliveryMethod: pendingRental.deliveryMethod,
          deliveryFee: pendingRental.deliveryFee,
          total: pendingRental.total,
          status: 'pending',
          createdAt: new Date().toISOString().split('T')[0],
          approvedAt: null,
          completedAt: null,
          cancelledAt: null,
          cancelReason: null
        };

        // Save to localStorage
        try {
          const storedRentals = JSON.parse(localStorage.getItem('rentals') || '[]');
          storedRentals.push(rental);
          localStorage.setItem('rentals', JSON.stringify(storedRentals));

          // Close confirmation modal
          closeKonfirmasiModal();
          
          // Show success modal
          showSuccessModal(rental);
          
          // Reset form
          const startDateInput = document.getElementById(`start-date-${pendingRental.productId}`);
          const endDateInput = document.getElementById(`end-date-${pendingRental.productId}`);
          startDateInput.value = new Date().toISOString().split('T')[0];
          endDateInput.value = new Date(Date.now() + 86400000).toISOString().split('T')[0];
          document.querySelector(`input[name="delivery-method-${pendingRental.productId}"][value="pickup"]`).checked = true;
          calculateTotal(pendingRental.productId);
          
          pendingRental = null;
          
        } catch (error) {
          console.error('Error saving rental:', error);
          alert('Failed to save rental. Please try again.');
        }
      }

      // Show success modal
      function showSuccessModal(rental) {
        const modal = document.getElementById('success-modal');
        const modalContent = document.getElementById('modal-content');
        
        document.getElementById('modal-rental-id').textContent = rental.id;
        document.getElementById('modal-product-name').textContent = rental.product.name;
        document.getElementById('modal-rental-dates').textContent = `${rental.startDate} to ${rental.endDate}`;
        document.getElementById('modal-delivery-method').textContent = rental.deliveryMethod;
        document.getElementById('modal-total').textContent = `$${rental.total.toFixed(2)}`;
        
        // Show modal with animation
        modal.classList.remove('hidden');
        // Trigger reflow
        void modal.offsetWidth;
        modal.classList.remove('opacity-0');
        modalContent.classList.remove('opacity-0', 'scale-95');
        modalContent.classList.add('scale-100');
      }

      // Close modal
      function closeModal() {
        const modal = document.getElementById('success-modal');
        const modalContent = document.getElementById('modal-content');
        
        modal.classList.add('opacity-0');
        modalContent.classList.remove('scale-100');
        modalContent.classList.add('scale-95', 'opacity-0');
        
        // Wait for transition to complete before hiding
        setTimeout(() => {
          modal.classList.add('hidden');
        }, 200);
      }

      // View rentals page
      function viewRentals() {
        closeModal();
        window.location.href = 'rentals.html';
      }

      // Initialize delivery method selection on page load
      function initDikirimMethodSelection(productId) {
        updateDikirimMethodSelection(productId);
      }
    </script>
  </body>
</html>

HTML,
        'rentals' => <<<'HTML'
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LensCraft - Rental Saya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        --accent-brass: #c7a65a;
        --accent-brass-deep: #8f6421;
        --accent-brass-soft: rgba(199, 166, 90, 0.18);
        --panel-border: rgba(255, 255, 255, 0.08);
      }
      body { font-family: "Inter", sans-serif; }
      .font-serif { font-family: "Playfair Display", serif; }
      .nav-blur { background: rgba(5, 5, 5, 0.86); backdrop-filter: blur(18px); }
      .sidebar-blur { background: rgba(5, 5, 5, 0.94); backdrop-filter: blur(18px); }
      .filter-shell {
        background: linear-gradient(180deg, rgba(18, 18, 18, 0.9), rgba(11, 11, 11, 0.82));
        border: 1px solid var(--panel-border);
        box-shadow: 0 18px 42px rgba(0, 0, 0, 0.24);
      }
      .button-primary {
        transition:
          transform 0.25s ease,
          box-shadow 0.25s ease,
          background-color 0.25s ease;
      }
      .button-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 16px 28px rgba(0, 0, 0, 0.24);
      }
      .control-focus:focus {
        border-color: var(--accent-brass);
        box-shadow: 0 0 0 3px var(--accent-brass-soft);
      }
      
      @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
      }
      .animate-fade-in { opacity: 0; animation: fadeInUp 0.8s ease-out forwards; }
      
      .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
        border: 1px solid;
      }
      .badge-success {
        background-color: rgba(34, 197, 94, 0.15);
        color: #4ade80;
        border-color: rgba(34, 197, 94, 0.3);
      }
      #modal-status {
        border: none;
      }
      .badge-warning {
        background-color: rgba(251, 191, 36, 0.15);
        color: #fbbf24;
        border-color: rgba(251, 191, 36, 0.3);
      }
      .badge-danger {
        background-color: rgba(239, 68, 68, 0.15);
        color: #f87171;
        border-color: rgba(239, 68, 68, 0.3);
      }
      .badge-info {
        background-color: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
        border-color: rgba(59, 130, 246, 0.3);
      }
      .badge-neutral {
        background-color: rgba(107, 114, 128, 0.15);
        color: #9ca3af;
        border-color: rgba(107, 114, 128, 0.3);
      }
      
      .card-hover {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
      }
      .card-hover:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.4);
      }

      .sidebar-scroll::-webkit-scrollbar { width: 6px; }
      .sidebar-scroll::-webkit-scrollbar-thumb { background-color: #333; border-radius: 3px; }
      .nav-item-active {
        background-color: rgba(255, 255, 255, 0.1);
        border-left: 3px solid #fff;
        color: #fff;
      }

      /* Tab styles */
      .tab-btn {
        @apply px-6 py-3 text-sm font-medium border-b-2 border-transparent transition-colors;
      }
      .tab-btn.active {
        border-bottom-color: var(--accent-brass);
        color: #fff;
      }
      .tab-btn:not(.active) {
        color: #9ca3af;
      }
      .tab-btn:not(.active):hover {
        color: #d1d5db;
      }

      /* Filter dropdown */
      .filter-dropdown {
        min-width: 200px;
      }

      /* Floating middle navigation */
      .floating-nav {
        position: fixed;
        bottom: 1.5rem;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(17, 17, 17, 0.6);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 1.6rem;
        padding: 0.8rem 1.3rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
        z-index: 40;
        transition:
          background 0.2s ease,
          opacity 0.2s ease,
          border-color 0.2s ease,
          box-shadow 0.2s ease;
      }

      .floating-nav:hover {
        background: rgba(17, 17, 17, 0.75);
      }

      .floating-nav.footer-near:not(:hover) {
        background: rgba(17, 17, 17, 0.2);
        border-color: rgba(255, 255, 255, 0.08);
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.22);
        opacity: 0.2;
      }

      .floating-nav-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-width: 3.75rem;
        width: auto;
        height: 3.75rem;
        border-radius: 1.05rem;
        padding: 0 0.55rem;
        background: transparent;
        border: none;
        color: #9ca3af;
        cursor: pointer;
        transition: all 0.2s ease;
      }

      .floating-nav-btn:hover {
        background: rgba(255, 255, 255, 0.08);
        color: #f3f4f6;
      }

      .floating-nav-btn.active {
        background: linear-gradient(135deg, var(--accent-brass) 0%, var(--accent-brass-deep) 100%);
        color: white;
      }

      .floating-nav-btn svg {
        width: 1.5rem;
        height: 1.5rem;
      }

      .floating-nav-btn span {
        font-size: 0.58rem;
        font-weight: 500;
        text-transform: none;
        letter-spacing: 0.02em;
        white-space: nowrap;
      }

      /* Responsive adjustments */
      @media (max-width: 640px) {
        .floating-nav {
          bottom: 1rem;
          padding: 0.6rem 1rem;
          gap: 0.55rem;
        }
        .floating-nav-btn {
          min-width: 3.1rem;
          width: auto;
          height: 3.1rem;
          padding: 0 0.45rem;
        }
        .floating-nav-btn svg {
          width: 1.18rem;
          height: 1.18rem;
        }
        .floating-nav-btn span {
          font-size: 0.49rem;
        }
      }
    </style>
  </head>

  <body class="bg-neutral-950 text-neutral-100 min-h-screen">
    <!-- Top Navigation Bar -->
    <nav class="fixed top-0 left-0 right-0 z-50 nav-blur border-b border-neutral-800 h-16">
      <div class="flex items-center justify-between h-full px-6">
        <!-- Logo and Toggle -->
        <div class="flex items-center gap-4">
          <a href="products-floating.html" class="text-2xl font-bold font-serif text-white tracking-tight">LensCraft</a>
          <span class="hidden md:inline-block text-sm text-neutral-500 border-l border-neutral-800 pl-4">Rental Saya</span>
        </div>

        <!-- Right side -->
        <div class="flex items-center gap-3 border-l border-neutral-800 pl-4">
          <span class="text-sm text-neutral-400">Demo Mode</span>
        </div>
      </div>
    </nav>

    <!-- Main Content -->
    <main class="pt-20 pb-12 px-6">
      <div class="max-w-7xl mx-auto animate-fade-in">
        <!-- Page Header -->
        <div class="mb-8 space-y-3">
          <h1 class="text-3xl md:text-4xl font-serif text-white mb-2">Rental Saya</h1>
          <p class="text-neutral-400">Kelola rental aktif dan riwayat rental Anda</p>
        </div>

        <!-- Tabs -->
        <div class="border-b border-neutral-800 mb-8">
          <div class="flex gap-8 overflow-x-auto scrollbar-hide">
            <button class="tab-btn active" data-tab="all">Semua</button>
            <button class="tab-btn" data-tab="active">Aktif</button>
            <button class="tab-btn" data-tab="pending">Menunggu</button>
            <button class="tab-btn" data-tab="complete">Selesai</button>
          </div>
        </div>

        <!-- Filters & Actions Bar -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6 filter-shell rounded-[1.6rem] p-4">
          <div class="flex items-center gap-3 w-full sm:w-auto">
            <!-- Filter Button -->
            <div class="relative">
              <button id="filter-btn" class="flex items-center gap-2 px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-xl text-sm text-neutral-300 hover:bg-neutral-700 hover:text-white transition-colors" aria-label="Filter rentals">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                <span>Filter</span>
              </button>
              <!-- Filter Dropdown -->
              <div id="filter-dropdown" class="absolute left-0 top-full mt-3 w-64 bg-neutral-900 border border-neutral-800 rounded-2xl shadow-xl z-10 hidden p-4 filter-dropdown">
                <div class="space-y-4">
                  <div>
                    <label class="block text-xs font-medium text-neutral-300 mb-2">Rentang Tanggal</label>
                    <select id="date-range" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-100 text-sm focus:outline-none control-focus">
                      <option value="all">Semua Waktu</option>
                      <option value="30">30 hari terakhir</option>
                      <option value="90">90 hari terakhir</option>
                      <option value="365">1 tahun terakhir</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-xs font-medium text-neutral-300 mb-2">Jenis Peralatan</label>
                    <select id="equipment-type" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-100 text-sm focus:outline-none control-focus">
                      <option value="all">Semua Peralatan</option>
                      <option value="mirrorless">Kamera Mirrorless</option>
                      <option value="lens">Lensa</option>
                      <option value="video">Peralatan Video</option>
                    </select>
                  </div>
                  <div class="pt-2 border-t border-neutral-800">
                    <button id="clear-filters" class="w-full px-3 py-2 text-sm text-neutral-400 hover:text-white transition-colors">Reset Filter</button>
                  </div>
                </div>
              </div>
            </div>

            <!-- Search -->
            <div class="flex-1 relative max-w-md">
              <input type="text" id="rental-search" placeholder="Cari rental..." class="w-full pl-4 pr-12 py-2 bg-neutral-800 border border-neutral-700 rounded-xl text-neutral-100 placeholder-neutral-500 text-sm focus:outline-none control-focus" />
              <button class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-white transition-colors" aria-label="Search">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
              </button>
            </div>
          </div>

          <div class="text-sm text-neutral-400">
            <span id="rental-count">0</span> rentals
          </div>
        </div>

        <!-- Semua Rentals Tab Content -->
        <div id="tab-all" class="tab-content">
          <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">
            <!-- Table Header (hidden on mobile) -->
            <div class="hidden sm:grid grid-cols-12 gap-4 p-4 bg-neutral-800/50 border-b border-neutral-800 text-xs font-medium text-neutral-400 uppercase tracking-wider">
              <div class="col-span-5">Peralatan</div>
              <div class="col-span-2">Periode Sewa</div>
              <div class="col-span-2">Total</div>
              <div class="col-span-2">Status</div>
              <div class="col-span-1 text-right">Aksi</div>
            </div>

            <!-- Rental Items -->
            <div id="all-rentals-list" class="divide-y divide-neutral-800">
              <!-- Rental items will be populated by JavaScript -->
            </div>

            <!-- Empty State -->
            <div id="all-empty" class="hidden p-12 text-center">
              <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-neutral-800 flex items-center justify-center">
                <svg class="w-8 h-8 text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-white mb-2">Belum Ada Rental</h3>
              <p class="text-neutral-400 text-sm mb-6 max-w-md mx-auto">Belum ada rental di akun Anda. Jelajahi katalog untuk memilih peralatan berikutnya.</p>
              <a href="products.html" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                </svg>
                Jelajahi Peralatan
              </a>
            </div>
          </div>
        </div>

        <!-- Aktif Tab Content -->
        <div id="tab-active" class="tab-content hidden">
          <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">
            <!-- Table Header (hidden on mobile) -->
            <div class="hidden sm:grid grid-cols-12 gap-4 p-4 bg-neutral-800/50 border-b border-neutral-800 text-xs font-medium text-neutral-400 uppercase tracking-wider">
              <div class="col-span-5">Peralatan</div>
              <div class="col-span-2">Periode Sewa</div>
              <div class="col-span-2">Total</div>
              <div class="col-span-2">Status</div>
              <div class="col-span-1 text-right">Aksi</div>
            </div>
            <div id="active-rentals-list" class="divide-y divide-neutral-800">
              <!-- Populated by JS -->
            </div>
            <div id="active-empty" class="hidden p-12 text-center">
              <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-neutral-800 flex items-center justify-center">
                <svg class="w-8 h-8 text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-white mb-2">Tidak Ada Rental Aktif</h3>
              <p class="text-neutral-400 text-sm mb-6 max-w-md mx-auto">Saat ini tidak ada rental aktif.</p>
            </div>
          </div>
        </div>

        <!-- Menunggu Tab Content -->
        <div id="tab-pending" class="tab-content hidden">
          <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">
            <!-- Table Header (hidden on mobile) -->
            <div class="hidden sm:grid grid-cols-12 gap-4 p-4 bg-neutral-800/50 border-b border-neutral-800 text-xs font-medium text-neutral-400 uppercase tracking-wider">
              <div class="col-span-5">Peralatan</div>
              <div class="col-span-2">Periode Sewa</div>
              <div class="col-span-2">Total</div>
              <div class="col-span-2">Status</div>
              <div class="col-span-1 text-right">Aksi</div>
            </div>
            <div id="pending-rentals-list" class="divide-y divide-neutral-800">
              <!-- Populated by JS -->
            </div>
            <div id="pending-empty" class="hidden p-12 text-center">
              <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-neutral-800 flex items-center justify-center">
                <svg class="w-8 h-8 text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-white mb-2">Tidak Ada Rental Menunggu</h3>
              <p class="text-neutral-400 text-sm">Tidak ada rental yang sedang menunggu persetujuan.</p>
            </div>
          </div>
        </div>

        <!-- Selesai Tab Content -->
        <div id="tab-complete" class="tab-content hidden">
          <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">
            <!-- Table Header (hidden on mobile) -->
            <div class="hidden sm:grid grid-cols-12 gap-4 p-4 bg-neutral-800/50 border-b border-neutral-800 text-xs font-medium text-neutral-400 uppercase tracking-wider">
              <div class="col-span-5">Peralatan</div>
              <div class="col-span-2">Periode Sewa</div>
              <div class="col-span-2">Total</div>
              <div class="col-span-2">Status</div>
              <div class="col-span-1 text-right">Aksi</div>
            </div>
            <div id="complete-rentals-list" class="divide-y divide-neutral-800">
              <!-- Populated by JS -->
            </div>
            <div id="complete-empty" class="hidden p-12 text-center">
              <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-neutral-800 flex items-center justify-center">
                <svg class="w-8 h-8 text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
              </div>
              <h3 class="text-lg font-semibold text-white mb-2">Belum Ada Rental Selesai</h3>
              <p class="text-neutral-400 text-sm">Belum ada riwayat rental selesai atau dibatalkan.</p>
            </div>
          </div>
        </div>
      </div>
    </main>

    <!-- Return Confirmation Modal -->
    <div id="return-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-200">
      <div class="absolute inset-0 bg-neutral-950/80 backdrop-blur-sm" onclick="closeReturnModal()"></div>
      <div class="relative bg-neutral-900 border border-neutral-800 rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden transform scale-95 opacity-0 transition-all duration-200" id="return-modal-content">
        <div class="p-8">
          <div class="text-center mb-6">
            <div class="w-16 h-16 bg-yellow-900/30 border border-yellow-800 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
              </svg>
            </div>
            <h3 class="text-2xl font-serif text-white mb-2">Kembalikan Peralatan</h3>
            <p class="text-neutral-400 text-sm">Are you sure you want to return this rental?</p>
          </div>
          
          <div class="bg-neutral-800/50 border border-neutral-700 rounded-xl p-4 mb-6">
            <div class="flex items-center gap-3 mb-3">
              <div class="w-12 h-12 bg-neutral-800 rounded-lg overflow-hidden flex-shrink-0">
                <img id="return-product-image" src="images/gear-placeholder.svg" alt="" class="w-full h-full object-cover" onerror="this.src='images/gear-placeholder.svg'">
              </div>
              <div class="min-w-0">
                <h4 class="text-sm font-semibold text-white truncate" id="return-product-name"></h4>
                <p class="text-xs text-neutral-400" id="return-product-brand"></p>
                <p class="text-xs text-neutral-500 mt-0.5" id="return-rental-id"></p>
              </div>
            </div>
            <div class="space-y-2 text-xs">
              <div class="flex justify-between">
                <span class="text-neutral-500">Periode Sewa</span>
                <span class="text-neutral-200" id="return-rental-dates"></span>
              </div>
              <div class="flex justify-between">
                <span class="text-neutral-500">Total</span>
                <span class="text-white font-semibold" id="return-total"></span>
              </div>
            </div>
          </div>
          
          <p class="text-xs text-neutral-500 text-center mb-6">
            Please ensure the equipment is packed properly and ready for pickup/drop-off.
          </p>
          
          <div class="flex gap-3">
            <button onclick="closeReturnModal()" class="flex-1 py-3 px-4 bg-neutral-800 border border-neutral-700 hover:bg-neutral-700 text-white text-sm font-medium rounded-xl transition-colors">
              Cancel
            </button>
            <button onclick="confirmReturn()" class="flex-1 py-3 px-4 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-xl transition-colors">
              Konfirmasi Pengembalian
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Rental Details Modal -->
    <div id="rental-details-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-200">
      <div class="absolute inset-0 bg-neutral-950/80 backdrop-blur-sm" onclick="closeRentalDetailsModal()"></div>
      <div class="relative bg-neutral-900 border border-neutral-800 rounded-2xl shadow-2xl max-w-2xl w-full mx-4 overflow-hidden transform scale-95 opacity-0 transition-all duration-200" id="rental-details-modal-content">
        <div class="p-8">
          <!-- Modal Header -->
          <div class="flex items-start justify-between mb-6">
            <div>
              <h3 class="text-2xl font-serif text-white mb-1">Rental Details</h3>
              <p class="text-sm text-neutral-400" id="modal-rental-id"></p>
            </div>
            <button onclick="closeRentalDetailsModal()" class="text-neutral-400 hover:text-white transition-colors">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>

          <!-- Modal Content -->
          <div class="space-y-4">
            <!-- Product Header -->
            <div class="flex gap-4">
              <div class="w-20 h-20 sm:w-24 sm:h-24 bg-neutral-800 rounded-lg overflow-hidden border border-neutral-700 flex-shrink-0">
                <img id="modal-product-image" src="images/gear-placeholder.svg" alt="" class="w-full h-full object-cover" onerror="this.src='images/gear-placeholder.svg'">
              </div>
              <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between gap-2 mb-1">
                  <div>
                    <h4 class="text-base sm:text-lg font-semibold text-white mb-1" id="modal-product-name"></h4>
                    <p class="text-xs sm:text-sm text-neutral-400" id="modal-product-brand"></p>
                  </div>
                  <span id="modal-status" class="badge flex-shrink-0 text-xs"></span>
                </div>
                <p class="text-xs sm:text-sm text-neutral-400 leading-relaxed line-clamp-2" id="modal-description"></p>
              </div>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-4">
              <!-- Rental Info -->
              <div class="bg-neutral-800/50 border border-neutral-700 rounded-xl p-3 sm:p-4">
                <h5 class="text-xs sm:text-sm font-semibold text-neutral-300 mb-2 sm:mb-3">Periode Sewa</h5>
                <div class="space-y-2 text-xs sm:text-sm">
                  <div class="flex justify-between">
                    <span class="text-neutral-400">From</span>
                    <span class="text-white" id="modal-rental-dates"></span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-neutral-400">Durasi</span>
                    <span class="text-white" id="modal-duration"></span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-neutral-400">Delivery</span>
                    <span class="text-white capitalize" id="modal-delivery"></span>
                  </div>
                </div>
              </div>

              <!-- Pricing Summary -->
              <div class="bg-neutral-800/50 border border-neutral-700 rounded-xl p-3 sm:p-4">
                <h5 class="text-xs sm:text-sm font-semibold text-neutral-300 mb-2 sm:mb-3">Pricing</h5>
                <div class="space-y-2 text-xs sm:text-sm">
                  <div class="flex justify-between">
                    <span class="text-neutral-400">Daily rate</span>
                    <span class="text-white" id="modal-daily-rate"></span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-neutral-400">Days</span>
                    <span class="text-white" id="modal-days"></span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-neutral-400">Delivery</span>
                    <span class="text-white" id="modal-delivery-fee"></span>
                  </div>
                  <div id="modal-discount-row" class="flex justify-between hidden">
                    <span class="text-neutral-400">Discount</span>
                    <span class="text-green-400" id="modal-discount"></span>
                  </div>
                  <div class="border-t border-neutral-700 pt-2 mt-2 flex justify-between">
                    <span class="font-semibold text-white">Total</span>
                    <span class="text-lg sm:text-xl font-bold text-white" id="modal-total"></span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Timeline -->
            <div class="bg-neutral-800/50 border border-neutral-700 rounded-xl p-3 sm:p-4">
              <h5 class="text-xs sm:text-sm font-semibold text-neutral-300 mb-2 sm:mb-3">Timeline</h5>
              <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 sm:gap-3 text-xs sm:text-sm">
                <div>
                  <div class="text-neutral-500 text-[10px] sm:text-xs uppercase mb-1">Dibuat</div>
                  <div class="text-white" id="modal-created-at"></div>
                </div>
                <div id="modal-approved-container">
                  <div class="text-neutral-500 text-[10px] sm:text-xs uppercase mb-1">Disetujui</div>
                  <div class="text-white" id="modal-approved-at"></div>
                </div>
                <div id="modal-completed-container">
                  <div class="text-neutral-500 text-[10px] sm:text-xs uppercase mb-1">Selesai</div>
                  <div class="text-white" id="modal-completed-at"></div>
                </div>
                <div id="modal-cancelled-container">
                  <div class="text-neutral-500 text-[10px] sm:text-xs uppercase mb-1">Dibatalkan</div>
                  <div class="text-white" id="modal-cancelled-at"></div>
                </div>
              </div>
            </div>
          </div>

          <!-- Modal Footer -->
          <div class="mt-6 pt-4 border-t border-neutral-800 flex justify-end gap-3">
            <button onclick="closeRentalDetailsModal()" class="px-6 py-2.5 bg-neutral-800 border border-neutral-700 hover:bg-neutral-700 text-white text-sm font-medium rounded-xl transition-colors">
              Tutup
            </button>
            <button id="modal-action-btn" class="px-6 py-2.5 bg-white text-black hover:bg-neutral-200 text-sm font-semibold rounded-xl transition-colors button-primary hidden">
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Return Success Modal -->
    <div id="return-success-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-200">
      <div class="absolute inset-0 bg-neutral-950/80 backdrop-blur-sm" onclick="closeReturnSuccessModal()"></div>
      <div class="relative bg-neutral-900 border border-neutral-800 rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden transform scale-95 opacity-0 transition-all duration-200" id="return-success-modal-content">
        <div class="p-8">
          <div class="text-center mb-6">
            <div class="w-16 h-16 bg-green-900/30 border border-green-800 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
              </svg>
            </div>
            <h3 class="text-2xl font-serif text-white mb-2">Return Confirmed!</h3>
            <p class="text-neutral-400 text-sm">The equipment has been marked as returned.</p>
          </div>
          
          <div class="bg-neutral-800/50 border border-neutral-700 rounded-xl p-4 mb-6">
            <div class="flex items-center gap-3 mb-2">
              <div class="w-10 h-10 bg-neutral-800 rounded-lg overflow-hidden flex-shrink-0">
                <img id="success-product-image" src="images/gear-placeholder.svg" alt="" class="w-full h-full object-cover" onerror="this.src='images/gear-placeholder.svg'">
              </div>
              <div class="min-w-0">
                <h4 class="text-sm font-semibold text-white truncate" id="success-product-name"></h4>
                <p class="text-xs text-neutral-500" id="success-rental-id"></p>
              </div>
            </div>
          </div>
          
          <div class="flex gap-3">
            <button onclick="closeReturnSuccessModal()" class="flex-1 py-3 px-4 bg-neutral-800 border border-neutral-700 hover:bg-neutral-700 text-white text-sm font-medium rounded-xl transition-colors">
              Tutup
            </button>
            <button onclick="closeReturnSuccessModal(); window.location.href='rentals.html';" class="flex-1 py-3 px-4 bg-white text-black hover:bg-neutral-200 text-sm font-semibold rounded-xl transition-colors button-primary">
              Lihat Rental
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Error Modal -->
    <div id="error-modal" class="fixed inset-0 z-50 flex items-center justify-center hidden opacity-0 transition-opacity duration-200">
      <div class="absolute inset-0 bg-neutral-950/80 backdrop-blur-sm" onclick="closeErrorModal()"></div>
      <div class="relative bg-neutral-900 border border-neutral-800 rounded-2xl shadow-2xl max-w-md w-full mx-4 overflow-hidden transform scale-95 opacity-0 transition-all duration-200" id="error-modal-content">
        <div class="p-8">
          <div class="text-center mb-6">
            <div class="w-16 h-16 bg-red-900/30 border border-red-800 rounded-full flex items-center justify-center mx-auto mb-4">
              <svg class="w-8 h-8 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </div>
            <h3 class="text-2xl font-serif text-white mb-2">Terjadi Kesalahan</h3>
            <p class="text-neutral-400 text-sm" id="error-message"></p>
          </div>

          <div class="flex gap-3">
            <button onclick="closeErrorModal()" class="flex-1 py-3 px-4 bg-neutral-800 border border-neutral-700 hover:bg-neutral-700 text-white text-sm font-medium rounded-xl transition-colors">
              Tutup
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="border-t border-neutral-800 py-12 bg-neutral-900/50">
      <div class="max-w-7xl mx-auto px-6 text-center text-sm text-neutral-500">
        <p>© 2026 LensCraft. Sistem Rental Kamera.</p>
        <p class="mt-1">Butuh bantuan? Hubungi tim dukungan kami.</p>
      </div>
    </footer>

    <!-- Floating Middle Navigation -->
    <nav class="floating-nav" role="navigation" aria-label="Quick navigation">
      <button class="floating-nav-btn" data-nav="home" aria-label="Beranda">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
        </svg>
        <span>Beranda</span>
      </button>
      <button class="floating-nav-btn" data-nav="rentals" aria-label="Rental Saya">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
        </svg>
        <span>Rentals</span>
      </button>
      <button class="floating-nav-btn" data-nav="settings" aria-label="Pengaturan">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        <span>Pengaturan</span>
      </button>
    </nav>

    <script>
      // Sample rental data (used as fallback when localStorage is empty)
      const sampleRentals = [
        {
          id: 'RENT-2026-001',
          product: { id: 1, name: 'Sony Alpha A7 IV', brand: 'Sony', category: 'mirrorless', image: 'images/gear-placeholder.svg' },
          startDate: '2026-03-15',
          endDate: '2026-03-20',
          totalDays: 5,
          dailyRate: 99,
          discount: 0,
          total: 495,
          status: 'active',
          createdAt: '2026-03-10',
          approvedAt: '2026-03-12'
        },
        {
          id: 'RENT-2026-002',
          product: { id: 5, name: 'Sony FE 24-70mm f/2.8 GM', brand: 'Sony', category: 'lens', image: 'images/gear-placeholder.svg' },
          startDate: '2026-03-18',
          endDate: '2026-03-25',
          totalDays: 7,
          dailyRate: 49,
          discount: 25,
          total: 257.25,
          status: 'active',
          createdAt: '2026-03-14',
          approvedAt: '2026-03-15'
        },
        {
          id: 'RENT-2026-003',
          product: { id: 2, name: 'Canon EOS R5', brand: 'Canon', category: 'mirrorless', image: 'images/gear-placeholder.svg' },
          startDate: '2026-04-01',
          endDate: '2026-04-08',
          totalDays: 7,
          dailyRate: 129,
          discount: 15,
          total: 769.65,
          status: 'upcoming',
          createdAt: '2026-03-20',
          approvedAt: '2026-03-21'
        },
        {
          id: 'RENT-2026-004',
          product: { id: 7, name: 'Panasonic GH6', brand: 'Panasonic', category: 'video', image: 'images/gear-placeholder.svg' },
          startDate: '2026-02-01',
          endDate: '2026-02-05',
          totalDays: 4,
          dailyRate: 89,
          discount: 10,
          total: 320.40,
          status: 'completed',
          createdAt: '2026-01-25',
          approvedAt: '2026-01-26',
          completedAt: '2026-02-05',
          rating: 5
        },
        {
          id: 'RENT-2026-005',
          product: { id: 3, name: 'Fujifilm X-T5', brand: 'Fujifilm', category: 'mirrorless', image: 'images/gear-placeholder.svg' },
          startDate: '2026-02-10',
          endDate: '2026-02-12',
          totalDays: 2,
          dailyRate: 79,
          discount: 20,
          total: 126.40,
          status: 'completed',
          createdAt: '2026-02-05',
          approvedAt: '2026-02-06',
          completedAt: '2026-02-12',
          rating: 4
        },
        {
          id: 'RENT-2026-006',
          product: { id: 9, name: 'Sony A7 III', brand: 'Sony', category: 'mirrorless', image: 'images/gear-placeholder.svg' },
          startDate: '2026-03-01',
          endDate: '2026-03-05',
          totalDays: 4,
          dailyRate: 89,
          discount: 30,
          total: 248.40,
          status: 'cancelled',
          createdAt: '2026-02-20',
          cancelledAt: '2026-02-25',
          cancelReason: 'Schedule conflict'
        }
      ];

      // Product dataset (same as in product-detail.html)
      const products = [
        { id: 1, name: "Sony Alpha A7 IV", brand: "Sony", category: "mirrorless", price: 99, discount: 0, description: "33MP full-frame mirrorless with 4K 60p video, 10fps shooting, and advanced autofocus.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 2, name: "Canon EOS R5", brand: "Canon", category: "mirrorless", price: 129, discount: 15, description: "45MP full-frame mirrorless with 8K video, IBIS, and lightning-fast autofocus system.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 3, name: "Fujifilm X-T5", brand: "Fujifilm", category: "mirrorless", price: 79, discount: 20, description: "40MP APS-C mirrorless with classic design, film simulations, and excellent handling.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 4, name: "Nikon Z8", brand: "Nikon", category: "mirrorless", price: 119, discount: 0, description: "45.7MP full-frame mirrorless with 8K video, compact body, and pro-grade features.", image: "images/gear-placeholder.svg", inStock: false },
        { id: 5, name: "Sony FE 24-70mm f/2.8 GM", brand: "Sony", category: "lens", price: 49, discount: 25, description: "Professional standard zoom lens with exceptional sharpness and beautiful bokeh.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 6, name: "Canon RF 70-200mm f/2.8L IS", brand: "Canon", category: "lens", price: 59, discount: 0, description: "Telephoto zoom with image stabilization, perfect for portraits and sports.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 7, name: "Panasonic GH6", brand: "Panasonic", category: "video", price: 89, discount: 10, description: "Video-focused mirrorless with 5.7K 30p, unlimited recording, and pro video features.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 8, name: "Sigma fp L", brand: "Sigma", category: "mirrorless", price: 69, discount: 0, description: "World's smallest full-frame camera with 61MP sensor, modular design, and cinematic features.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 9, name: "Sony A7 III", brand: "Sony", category: "mirrorless", price: 89, discount: 30, description: "Popular full-frame mirrorless with 24MP sensor, excellent autofocus, and great low-light performance.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 10, name: "Canon EOS R6 Mark II", brand: "Canon", category: "mirrorless", price: 109, discount: 0, description: "High-speed full-frame mirrorless with 24MP sensor, 40fps burst, and advanced AF tracking.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 11, name: "Fujifilm X-S20", brand: "Fujifilm", category: "mirrorless", price: 79, discount: 12, description: "26MP APS-C mirrorless with 6-stop IBIS, 6.2K 30p video, and excellent film simulations.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 12, name: "Nikon Z6 II", brand: "Nikon", category: "mirrorless", price: 99, discount: 0, description: "24.5MP full-frame mirrorless with dual EXPEED processors, 14fps burst, and 6K video.", image: "images/gear-placeholder.svg", inStock: false },
        { id: 13, name: "Sony FE 50mm f/1.4 GM", brand: "Sony", category: "lens", price: 79, discount: 0, description: "Ultra-fast prime lens with exceptional sharpness and beautiful bokeh for portraits.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 14, name: "Canon RF 85mm f/1.2L", brand: "Canon", category: "lens", price: 99, discount: 18, description: "Legendary portrait lens with extreme f/1.2 aperture and stunning image quality.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 15, name: "Nikon Z 70-200mm f/2.8 VR S", brand: "Nikon", category: "lens", price: 89, discount: 22, description: "Professional telephoto zoom with 5-stop vibration reduction and fast autofocus.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 16, name: "Panasonic Lumix S5 II", brand: "Panasonic", category: "mirrorless", price: 99, discount: 0, description: "24MP full-frame mirrorless with phase detect AF, 6K video, and excellent stabilization.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 17, name: "Sigma 18-35mm f/1.8 DC HSM", brand: "Sigma", category: "lens", price: 59, discount: 0, description: "High-performance standard zoom for APS-C with constant f/1.8 aperture.", image: "images/gear-placeholder.svg", inStock: true },
        { id: 18, name: "Fujifilm GFX100 II", brand: "Fujifilm", category: "mirrorless", price: 199, discount: 0, description: "102MP medium format mirrorless with incredible detail, 8K video, and IBIS.", image: "images/gear-placeholder.svg", inStock: false }
      ];

      // Load rentals from localStorage and merge with sample data
      function loadRentals() {
        // Get rentals from localStorage
        const storedRentals = JSON.parse(localStorage.getItem('rentals') || '[]');

        // If we have stored rentals, use them; otherwise use sample data
        if (storedRentals.length > 0) {
          return storedRentals;
        }

        // First time load: use sample data and save to localStorage
        localStorage.setItem('rentals', JSON.stringify(sampleRentals));
        return sampleRentals;
      }

      const rentals = loadRentals();

      // State
      let currentTab = 'all';
      let filteredRentals = [...rentals];

      // DOM Elements
      const tabButtons = document.querySelectorAll('.tab-btn');
      const tabContents = document.querySelectorAll('.tab-content');
      const filterBtn = document.getElementById('filter-btn');
      const filterDropdown = document.getElementById('filter-dropdown');
      const searchInput = document.getElementById('rental-search');
      const dateRangeSelect = document.getElementById('date-range');
      const equipmentTypeSelect = document.getElementById('equipment-type');
      const clearFiltersBtn = document.getElementById('clear-filters');

      // Tab switching
      tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
          const tab = btn.dataset.tab;
          switchTab(tab);
        });
      });

      function switchTab(tab) {
        currentTab = tab;
        
        // Update button states
        tabButtons.forEach(btn => {
          btn.classList.toggle('active', btn.dataset.tab === tab);
        });
        
        // Update content visibility
        tabContents.forEach(content => {
          content.classList.toggle('hidden', content.id !== `tab-${tab}`);
        });
        
        // Filter and render
        filterAndRenderRentals();
      }

      // Get rentals for a specific tab
      function getRentalsForTab(status) {
        switch(status) {
          case 'all':
            return rentals;
          case 'active':
            return rentals.filter(r => r.status === 'active');
          case 'pending':
            return rentals.filter(r => r.status === 'pending' || r.status === 'upcoming');
          case 'complete':
            return rentals.filter(r => r.status === 'completed' || r.status === 'cancelled');
          default:
            return rentals;
        }
      }

      // Filter dropdown toggle
      filterBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        filterDropdown.classList.toggle('hidden');
      });

      document.addEventListener('click', () => {
        filterDropdown.classList.add('hidden');
      });

      // Filter functionality
      function applyFilters() {
        const searchTerm = searchInput.value.toLowerCase();
        const dateRange = dateRangeSelect.value;
        const equipmentType = equipmentTypeSelect.value;
        
        // Get base rentals for current tab
        let baseRentals = getRentalsForTab(currentTab);
        
        filteredRentals = baseRentals.filter(rental => {
          // Search filter
          if (searchTerm) {
            const matchesSearch =
              rental.id.toLowerCase().includes(searchTerm) ||
              rental.product.name.toLowerCase().includes(searchTerm) ||
              rental.product.brand.toLowerCase().includes(searchTerm);
            if (!matchesSearch) return false;
          }
          
          // Date range filter
          if (dateRange !== 'all') {
            const daysAgo = (Date.now() - new Date(rental.createdAt)) / (1000 * 60 * 60 * 24);
            if (daysAgo > parseInt(dateRange)) return false;
          }
          
          // Peralatan type filter
          if (equipmentType !== 'all' && rental.product.category !== equipmentType) {
            return false;
          }
          
          return true;
        });
        
        renderRentals();
      }

      searchInput.addEventListener('input', applyFilters);
      dateRangeSelect.addEventListener('change', applyFilters);
      equipmentTypeSelect.addEventListener('change', applyFilters);
      clearFiltersBtn.addEventListener('click', () => {
        searchInput.value = '';
        dateRangeSelect.value = 'all';
        equipmentTypeSelect.value = 'all';
        applyFilters();
      });

      function filterAndRenderRentals() {
        applyFilters();
      }

      // Render rentals for current tab
      function renderRentals() {
        // Get rentals for current tab
        const tabRentals = getRentalsForTab(currentTab);
        
        // Apply current filters
        const searchTerm = searchInput.value.toLowerCase();
        const dateRange = dateRangeSelect.value;
        const equipmentType = equipmentTypeSelect.value;
        
        const filtered = tabRentals.filter(rental => {
          // Search filter
          if (searchTerm) {
            const matchesSearch =
              rental.id.toLowerCase().includes(searchTerm) ||
              rental.product.name.toLowerCase().includes(searchTerm) ||
              rental.product.brand.toLowerCase().includes(searchTerm);
            if (!matchesSearch) return false;
          }
          
          // Date range filter
          if (dateRange !== 'all') {
            const daysAgo = (Date.now() - new Date(rental.createdAt)) / (1000 * 60 * 60 * 24);
            if (daysAgo > parseInt(dateRange)) return false;
          }
          
          // Peralatan type filter
          if (equipmentType !== 'all' && rental.product.category !== equipmentType) {
            return false;
          }
          
          return true;
        });
        
        const container = document.getElementById(`${currentTab}-rentals-list`);
        const emptyState = document.getElementById(`${currentTab}-empty`);
        
        if (filtered.length === 0) {
          container.classList.add('hidden');
          emptyState.classList.remove('hidden');
        } else {
          container.classList.remove('hidden');
          emptyState.classList.add('hidden');
          
          container.innerHTML = filtered.map(rental => createRentalRow(rental)).join('');
        }
        
        // Update count - show all rentals count for "Semua" tab, otherwise show filtered count
        const countElement = document.getElementById('rental-count');
        if (currentTab === 'all') {
          countElement.textContent = rentals.length;
        } else {
          countElement.textContent = filtered.length;
        }
      }

      function createRentalRow(rental) {
        const startDate = new Date(rental.startDate).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        const endDate = new Date(rental.endDate).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        
        const statusBadge = getStatusBadge(rental.status);
        const discountDisplay = rental.discount > 0 ? `<span class="text-xs text-neutral-500 line-through ml-1">$${rental.dailyRate}/day</span>` : '';
        
        let actions = '';
        if (rental.status === 'active') {
          actions = `
            <div class="flex gap-2 justify-end">
              <button onclick="viewRentalDetails('${rental.id}')" class="p-2 text-neutral-400 hover:text-white transition-colors" title="Lihat Detail">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
              </button>
              <button onclick="returnRental('${rental.id}')" class="p-2 text-neutral-400 hover:text-green-400 transition-colors" title="Kembalikan Peralatan">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
                </svg>
              </button>
            </div>
          `;
        } else {
          // Semua status lain hanya menampilkan detail
          actions = `
            <div class="flex gap-2 justify-end">
              <button onclick="viewRentalDetails('${rental.id}')" class="p-2 text-neutral-400 hover:text-white transition-colors" title="Lihat Detail">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
              </button>
            </div>
          `;
        }

        return `
          <div class="card-hover group">
            <!-- Mobile Layout (stacked) -->
            <div class="p-4 sm:hidden">
              <div class="flex items-start justify-between gap-3 mb-3">
                <div class="flex items-center gap-3 min-w-0 flex-1">
                  <div class="w-12 h-12 bg-neutral-800 rounded-lg overflow-hidden flex-shrink-0">
                    <img src="${rental.product.image}" alt="${rental.product.name}" class="w-full h-full object-cover" onerror="this.src='images/gear-placeholder.svg'">
                  </div>
                  <div class="min-w-0">
                    <h4 class="text-sm font-semibold text-white truncate">${rental.product.name}</h4>
                    <p class="text-xs text-neutral-400">${rental.product.brand} • ${capitalizeFirst(rental.product.category)}</p>
                    <p class="text-xs text-neutral-500 mt-0.5">${rental.id}</p>
                  </div>
                </div>
                <div class="flex-shrink-0">${statusBadge}</div>
              </div>
              
              <div class="space-y-2 text-xs mb-3">
                <div class="flex justify-between">
                  <span class="text-neutral-500">Periode Sewa</span>
                  <span class="text-neutral-200">${startDate} - ${endDate}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-neutral-500">Durasi</span>
                  <span class="text-neutral-200">${rental.totalDays} day${rental.totalDays > 1 ? 's' : ''}</span>
                </div>
                ${rental.discount > 0 ? `
                <div class="flex justify-between">
                  <span class="text-neutral-500">Discount</span>
                  <span class="text-green-400">${rental.discount}%</span>
                </div>
                ` : ''}
                <div class="flex justify-between">
                  <span class="text-neutral-500">Total</span>
                  <span class="text-white font-semibold">$${rental.total.toFixed(2)}</span>
                </div>
              </div>
              
              <div class="flex justify-end gap-2 pt-2 border-t border-neutral-800">
                ${actions.replace(/justify-end/g, '')}
              </div>
            </div>

            <!-- Desktop Layout (table-like) -->
            <div class="hidden sm:grid grid-cols-12 gap-4 p-4 items-center">
              <!-- Peralatan -->
              <div class="col-span-5 flex items-center gap-4">
                <div class="w-16 h-16 bg-neutral-800 rounded-lg overflow-hidden flex-shrink-0">
                  <img src="${rental.product.image}" alt="${rental.product.name}" class="w-full h-full object-cover" onerror="this.src='images/gear-placeholder.svg'">
                </div>
                <div class="min-w-0">
                  <h4 class="text-sm font-semibold text-white truncate">${rental.product.name}</h4>
                  <p class="text-xs text-neutral-400">${rental.product.brand} • ${capitalizeFirst(rental.product.category)}</p>
                  <p class="text-xs text-neutral-500 mt-1">${rental.id}</p>
                </div>
              </div>

              <!-- Periode Sewa -->
              <div class="col-span-2 text-sm">
                <div class="text-neutral-200">${startDate}</div>
                <div class="text-neutral-500 text-xs">sampai ${endDate}</div>
                <div class="text-neutral-400 text-xs mt-1">${rental.totalDays} day${rental.totalDays > 1 ? 's' : ''}</div>
              </div>

              <!-- Total -->
              <div class="col-span-2">
                <div class="text-sm font-semibold text-white">$${rental.total.toFixed(2)}</div>
                ${rental.discount > 0 ? `<div class="text-xs text-neutral-500">${rental.discount}% diskon diterapkan</div>` : ''}
              </div>

              <!-- Status -->
              <div class="col-span-2">
                ${statusBadge}
              </div>

              <!-- Aksi -->
              <div class="col-span-1">
                ${actions}
              </div>
            </div>
          </div>
        `;
      }

      function getStatusBadge(status) {
        const badges = {
          active: '<span class="badge badge-success">Aktif</span>',
          upcoming: '<span class="badge badge-info">Akan Datang</span>',
          completed: '<span class="badge badge-neutral">Selesai</span>',
          cancelled: '<span class="badge badge-danger">Dibatalkan</span>',
          pending: '<span class="badge badge-warning">Menunggu</span>'
        };
        return badges[status] || badges.pending;
      }

      function capitalizeFirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
      }

      // Action handlers
      function viewRentalDetails(rentalId) {
        const rental = rentals.find(r => r.id === rentalId);
        if (!rental) return;

        // Get product details
        const product = products.find(p => p.id === rental.product.id);
        if (!product) return;

        // Populate modal with rental data
        document.getElementById('modal-rental-id').textContent = rental.id;
        document.getElementById('modal-product-name').textContent = rental.product.name;
        document.getElementById('modal-product-brand').textContent = `${rental.product.brand} • ${capitalizeFirst(rental.product.category)}`;
        document.getElementById('modal-product-image').src = rental.product.image;
        document.getElementById('modal-description').textContent = product.description;
      
        // Dates
        const startDate = new Date(rental.startDate).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        const endDate = new Date(rental.endDate).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        document.getElementById('modal-rental-dates').textContent = `${startDate} - ${endDate}`;
        document.getElementById('modal-duration').textContent = `${rental.totalDays} day${rental.totalDays > 1 ? 's' : ''}`;
      
        // Status
        document.getElementById('modal-status').innerHTML = getStatusBadge(rental.status);
      
        // Pricing
        const dailyRateDisplay = rental.discount > 0
          ? `<span class="text-sm text-neutral-500 line-through ml-1">$${rental.dailyRate}/day</span>`
          : '';
        document.getElementById('modal-daily-rate').innerHTML = `<span class="text-white">$${rental.dailyRate}/day</span> ${dailyRateDisplay}`;
        document.getElementById('modal-days').textContent = rental.totalDays;
        document.getElementById('modal-delivery-fee').textContent = `$${rental.deliveryFee ? rental.deliveryFee.toFixed(2) : '0.00'}`;
      
        if (rental.discount > 0) {
          document.getElementById('modal-discount-row').classList.remove('hidden');
          document.getElementById('modal-discount').textContent = `${rental.discount}% ($${(rental.dailyRate * rental.discount / 100).toFixed(2)} saved)`;
        } else {
          document.getElementById('modal-discount-row').classList.add('hidden');
        }
      
        document.getElementById('modal-total').textContent = `$${rental.total.toFixed(2)}`;
        document.getElementById('modal-delivery').textContent = rental.deliveryMethod || 'pickup';
      
        // Timeline
        document.getElementById('modal-created-at').textContent = new Date(rental.createdAt).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
      
        // Show/hide timeline rows based on status
        const approvedContainer = document.getElementById('modal-approved-container');
        const completedContainer = document.getElementById('modal-completed-container');
        const cancelledContainer = document.getElementById('modal-cancelled-container');
      
        if (rental.approvedAt) {
          approvedContainer.classList.remove('hidden');
          document.getElementById('modal-approved-at').textContent = new Date(rental.approvedAt).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        } else {
          approvedContainer.classList.add('hidden');
        }
      
        if (rental.completedAt) {
          completedContainer.classList.remove('hidden');
          document.getElementById('modal-completed-at').textContent = new Date(rental.completedAt).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        } else {
          completedContainer.classList.add('hidden');
        }
      
        if (rental.cancelledAt) {
          cancelledContainer.classList.remove('hidden');
          document.getElementById('modal-cancelled-at').textContent = new Date(rental.cancelledAt).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        } else {
          cancelledContainer.classList.add('hidden');
        }
      
        // Show modal with animation
        const modal = document.getElementById('rental-details-modal');
        const modalContent = document.getElementById('rental-details-modal-content');
      
        modal.classList.remove('hidden');
        void modal.offsetWidth;
        modal.classList.remove('opacity-0');
        modalContent.classList.remove('opacity-0', 'scale-95');
        modalContent.classList.add('scale-100');
      }

      function closeRentalDetailsModal() {
        const modal = document.getElementById('rental-details-modal');
        const modalContent = document.getElementById('rental-details-modal-content');
      
        modal.classList.add('opacity-0');
        modalContent.classList.remove('scale-100');
        modalContent.classList.add('scale-95', 'opacity-0');
      
        setTimeout(() => {
          modal.classList.add('hidden');
        }, 200);
      }

      // Return rental functionality
      let pendingReturnRentalId = null;

      function returnRental(rentalId) {
        const rental = rentals.find(r => r.id === rentalId);
        if (!rental) return;

        // Store pending rental ID
        pendingReturnRentalId = rentalId;

        // Populate return modal
        document.getElementById('return-product-name').textContent = rental.product.name;
        document.getElementById('return-product-brand').textContent = `${rental.product.brand} • ${capitalizeFirst(rental.product.category)}`;
        document.getElementById('return-product-image').src = rental.product.image;
        document.getElementById('return-rental-id').textContent = rental.id;
      
        const startDate = new Date(rental.startDate).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        const endDate = new Date(rental.endDate).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        document.getElementById('return-rental-dates').textContent = `${startDate} - ${endDate}`;
        document.getElementById('return-total').textContent = `$${rental.total.toFixed(2)}`;
      
        // Show return modal
        const modal = document.getElementById('return-modal');
        const modalContent = document.getElementById('return-modal-content');
      
        modal.classList.remove('hidden');
        void modal.offsetWidth;
        modal.classList.remove('opacity-0');
        modalContent.classList.remove('opacity-0', 'scale-95');
        modalContent.classList.add('scale-100');
      }

      function closeReturnModal() {
        const modal = document.getElementById('return-modal');
        const modalContent = document.getElementById('return-modal-content');
      
        modal.classList.add('opacity-0');
        modalContent.classList.remove('scale-100');
        modalContent.classList.add('scale-95', 'opacity-0');
      
        setTimeout(() => {
          modal.classList.add('hidden');
          pendingReturnRentalId = null;
        }, 200);
      }

      function closeReturnSuccessModal() {
        const modal = document.getElementById('return-success-modal');
        const modalContent = document.getElementById('return-success-modal-content');
      
        modal.classList.add('opacity-0');
        modalContent.classList.remove('scale-100');
        modalContent.classList.add('scale-95', 'opacity-0');
      
        setTimeout(() => {
          modal.classList.add('hidden');
        }, 200);
      }

      function closeErrorModal() {
        const modal = document.getElementById('error-modal');
        const modalContent = document.getElementById('error-modal-content');
      
        modal.classList.add('opacity-0');
        modalContent.classList.remove('scale-100');
        modalContent.classList.add('scale-95', 'opacity-0');
      
        setTimeout(() => {
          modal.classList.add('hidden');
        }, 200);
      }

      function confirmReturn() {
        if (!pendingReturnRentalId) return;

        // In a real app, this would make an API call to update the rental status
        const rentalIndex = rentals.findIndex(r => r.id === pendingReturnRentalId);
        if (rentalIndex !== -1) {
          // Update rental status to completed
          rentals[rentalIndex].status = 'completed';
          rentals[rentalIndex].completedAt = new Date().toISOString().split('T')[0];
          
          // Save to localStorage
          localStorage.setItem('rentals', JSON.stringify(rentals));
          
          // Tutup return modal
          closeReturnModal();
          
          // Show success modal
          showReturnSuccessModal(rentals[rentalIndex]);
          
          // Refresh the list after modal closes
          setTimeout(() => {
            filterAndRenderRentals();
          }, 500);
        } else {
          // Show error modal instead of alert
          showErrorModal('Rental not found. Please try again.');
        }
      }

      // Show return success modal
      function showReturnSuccessModal(rental) {
        const modal = document.getElementById('return-success-modal');
        const modalContent = document.getElementById('return-success-modal-content');
        
        document.getElementById('success-rental-id').textContent = rental.id;
        document.getElementById('success-product-name').textContent = rental.product.name;
        
        modal.classList.remove('hidden');
        void modal.offsetWidth;
        modal.classList.remove('opacity-0');
        modalContent.classList.remove('opacity-0', 'scale-95');
        modalContent.classList.add('scale-100');
      }

      // Close return success modal
      function closeReturnSuccessModal() {
        const modal = document.getElementById('return-success-modal');
        const modalContent = document.getElementById('return-success-modal-content');
      
        modal.classList.add('opacity-0');
        modalContent.classList.remove('scale-100');
        modalContent.classList.add('scale-95', 'opacity-0');
      
        setTimeout(() => {
          modal.classList.add('hidden');
        }, 200);
      }

      // Show error modal
      function showErrorModal(message) {
        const modal = document.getElementById('error-modal');
        const modalContent = document.getElementById('error-modal-content');
        document.getElementById('error-message').textContent = message;
        
        modal.classList.remove('hidden');
        void modal.offsetWidth;
        modal.classList.remove('opacity-0');
        modalContent.classList.remove('opacity-0', 'scale-95');
        modalContent.classList.add('scale-100');
      }

      // Tutup error modal
      function closeErrorModal() {
        const modal = document.getElementById('error-modal');
        const modalContent = document.getElementById('error-modal-content');
      
        modal.classList.add('opacity-0');
        modalContent.classList.remove('scale-100');
        modalContent.classList.add('scale-95', 'opacity-0');
      
        setTimeout(() => {
          modal.classList.add('hidden');
        }, 200);
      }

      function cancelRental(rentalId) {
        if (confirm('Are you sure you want to cancel this rental? Cancellation fees may apply.')) {
          alert(`Rental ${rentalId} cancelled successfully.`);
          // In a real app, this would make an API call and update the UI
        }
      }

      function extendRental(rentalId) {
        alert(`Extend rental ${rentalId}\n(This would open an extension dialog)`);
      }

      function reorderRental(rentalId) {
        const rental = rentals.find(r => r.id === rentalId);
        if (rental) {
          alert(`Rent ${rental.product.name} again?\n(This would add the item to your cart)`);
        }
      }

      // Set active button based on current page and handle navigation
      function syncFloatingNavFooterState() {
        const floatingNav = document.querySelector('.floating-nav');
        const footer = document.querySelector('footer');
        if (!floatingNav || !footer) return;

        const footerRect = footer.getBoundingClientRect();
        const threshold = floatingNav.offsetHeight + 48;
        const isNearFooter = footerRect.top <= window.innerHeight - threshold;
        floatingNav.classList.toggle('footer-near', isNearFooter);
      }

      document.addEventListener('DOMContentLoaded', () => {
        const currentPage = window.location.pathname.split('/').pop() || 'index.html';
        const pageMap = {
          'index.html': 'home',
          'rentals.html': 'rentals',
          'products-floating.html': 'home',
          'settings.html': 'settings'
        };
        
        const activeNav = pageMap[currentPage];
        if (activeNav) {
          document.querySelectorAll('.floating-nav-btn').forEach(btn => {
            btn.classList.remove('active');
            if (btn.dataset.nav === activeNav) {
              btn.classList.add('active');
            }
          });
        }
        
        // Initialize rentals
        renderRentals();
        
        // Floating navigation functionality
        const floatingNavButtons = document.querySelectorAll('.floating-nav-btn');
        floatingNavButtons.forEach(btn => {
          btn.addEventListener('click', function() {
            // Remove active class from all buttons
            floatingNavButtons.forEach(b => b.classList.remove('active'));
            // Add active class to clicked button
            this.classList.add('active');
            
            // Navigate based on data-nav attribute
            const navType = this.dataset.nav;
            const pages = {
              'home': 'products-floating.html',
              'rentals': 'rentals.html',
              'settings': 'settings.html'
            };
            if (pages[navType]) {
              window.location.href = pages[navType];
            }
          });
        });

        syncFloatingNavFooterState();
        window.addEventListener('scroll', syncFloatingNavFooterState, { passive: true });
        window.addEventListener('resize', syncFloatingNavFooterState);
      });
    </script>
  </body>
</html>

HTML,
        'settings' => <<<'HTML'
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LensCraft - Pengaturan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap"
      rel="stylesheet"
    />
    <style>
      body { font-family: "Inter", sans-serif; }
      .font-serif { font-family: "Playfair Display", serif; }
      .nav-blur { background: rgba(5,5,5,0.86); backdrop-filter: blur(18px); }
      .sidebar-blur { background: rgba(5,5,5,0.94); backdrop-filter: blur(18px); }
      @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
      .animate-fade-in { opacity: 0; animation: fadeInUp 0.8s ease-out forwards; }
      .sidebar-scroll::-webkit-scrollbar { width: 6px; }
      .sidebar-scroll::-webkit-scrollbar-thumb { background-color: #333; border-radius: 3px; }
      .nav-item-active { background-color: rgba(199,166,90,0.18); border-left: 3px solid #c7a65a; color: #fff; }
      a[data-section="danger-zone"].nav-item-active { background-color: rgba(239,68,68,0.1); border-left-color: #f87171; color: #f87171; }
      .badge { display: inline-block; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 500; border: 1px solid; }
      .badge-success { background-color: rgba(34,197,94,0.15); color: #4ade80; border-color: rgba(34,197,94,0.3); }
      .badge-warning { background-color: rgba(251,191,36,0.15); color: #fbbf24; border-color: rgba(251,191,36,0.3); }
      .badge-danger { background-color: rgba(239,68,68,0.15); color: #f87171; border-color: rgba(239,68,68,0.3); }
      .input-focus:focus { border-color: #c7a65a; box-shadow: 0 0 0 3px rgba(199,166,90,0.18); }

      /* Light Theme Variables */
      :root {
        --light-bg-primary: #ffffff;
        --light-bg-secondary: #f9fafb;
        --light-bg-tertiary: #f3f4f6;
        --light-text-primary: #111827;
        --light-text-secondary: #4b5563;
        --light-text-tertiary: #9ca3af;
        --light-border: #e5e7eb;
        --light-border-hover: #d1d5db;
        --light-accent: #2563eb;
        --light-accent-hover: #1d4ed8;
        --light-input-bg: #ffffff;
        --light-card-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
        --light-card-hover-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
      }

      /* Light Theme Overrides */
      body.light-mode {
        background-color: var(--light-bg-secondary);
        color: var(--light-text-primary);
      }

      body.light-mode .nav-blur {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(12px);
        border-bottom-color: var(--light-border);
      }

      body.light-mode .sidebar-blur {
        background: rgba(255, 255, 255, 0.98);
        backdrop-filter: blur(12px);
        border-right-color: var(--light-border);
      }

      body.light-mode .font-serif {
        font-family: "Playfair Display", serif;
        color: var(--light-text-primary);
      }

      /* Text Colors */
      body.light-mode .text-neutral-100 { color: var(--light-text-primary); }
      body.light-mode .text-neutral-200 { color: #374151; }
      body.light-mode .text-neutral-300 { color: #6b7280; }
      body.light-mode .text-neutral-400 { color: var(--light-text-secondary); }
      body.light-mode .text-neutral-500 { color: var(--light-text-tertiary); }

      /* Background Colors */
      body.light-mode .bg-neutral-950 { background-color: var(--light-bg-secondary); }
      body.light-mode .bg-neutral-900 { background-color: var(--light-bg-primary); }
      body.light-mode .bg-neutral-800 { background-color: var(--light-bg-tertiary); }
      body.light-mode .bg-neutral-700 { background-color: #e5e7eb; }
      body.light-mode .bg-neutral-100 { background-color: var(--light-bg-secondary); }

      /* Border Colors */
      body.light-mode .border-neutral-800 { border-color: var(--light-border); }
      body.light-mode .border-neutral-700 { border-color: var(--light-border-hover); }
      body.light-mode .divide-neutral-800 > :not([hidden]) ~ :not([hidden]) {
        border-color: var(--light-border);
      }

      /* Card & Hover Effects */
      body.light-mode .card-hover:hover {
        transform: translateY(-4px);
        box-shadow: var(--light-card-hover-shadow);
      }

      body.light-mode .shadow-lg {
        box-shadow: var(--light-card-shadow);
      }

      /* Input Fields */
      body.light-mode input,
      body.light-mode textarea,
      body.light-mode select {
        background-color: var(--light-input-bg);
        border-color: var(--light-border);
        color: var(--light-text-primary);
      }

      body.light-mode input:focus,
      body.light-mode textarea:focus,
      body.light-mode select:focus {
        border-color: var(--light-accent);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
      }

      body.light-mode input::placeholder {
        color: var(--light-text-tertiary);
      }

      /* Buttons */
      body.light-mode button.bg-white {
        background-color: var(--light-text-primary) !important;
        color: white !important;
      }

      body.light-mode button.bg-white:hover {
        background-color: #374151 !important;
      }

      body.light-mode button.bg-neutral-800 {
        background-color: var(--light-bg-tertiary) !important;
        color: var(--light-text-primary) !important;
        border-color: var(--light-border);
      }

      body.light-mode button.bg-neutral-800:hover {
        background-color: var(--light-border) !important;
      }

      /* Badges in Mode Terang */
      body.light-mode .badge-success {
        background-color: rgba(34, 197, 94, 0.1);
        color: #16a34a;
        border-color: rgba(34, 197, 94, 0.2);
      }

      body.light-mode .badge-warning {
        background-color: rgba(251, 191, 36, 0.1);
        color: #d97706;
        border-color: rgba(251, 191, 36, 0.2);
      }

      body.light-mode .badge-danger {
        background-color: rgba(239, 68, 68, 0.1);
        color: #dc2626;
        border-color: rgba(239, 68, 68, 0.2);
      }

      body.light-mode .badge-info {
        background-color: rgba(59, 130, 246, 0.1);
        color: #2563eb;
        border-color: rgba(59, 130, 246, 0.2);
      }

      /* Nav Items */
      body.light-mode .nav-item {
        color: var(--light-text-secondary);
      }

      body.light-mode .nav-item:hover {
        background-color: rgba(0, 0, 0, 0.05);
        color: var(--light-text-primary);
      }

      body.light-mode .nav-item-active {
        background-color: rgba(37, 99, 235, 0.1);
        border-left-color: var(--light-accent);
        color: var(--light-accent);
      }

      /* Checkbox/Radio custom styles for light mode */
      body.light-mode input[type="checkbox"]:checked,
      body.light-mode input[type="radio"]:checked {
        background-color: var(--light-accent);
        border-color: var(--light-accent);
      }

      /* Toggle switch thumb - unchecked state (light track, dark thumb) */
      body.light-mode input.peer:not(:checked) + span::after {
        background-color: var(--light-text-primary) !important;
        border-color: var(--light-border) !important;
      }

      /* Toggle switch track when checked */
      body.light-mode input.peer:checked + span {
        background-color: var(--light-accent) !important;
      }

      /* Toggle switch thumb when checked - keep white for contrast on blue */
      body.light-mode input.peer:checked + span::after {
        background-color: white !important;
        border-color: white !important;
      }

      /* Hover states for cards in light mode */
      body.light-mode .bg-neutral-900 {
        background-color: var(--light-bg-primary);
        border-color: var(--light-border);
      }

      body.light-mode .bg-neutral-800 {
        background-color: var(--light-bg-tertiary);
        border-color: var(--light-border);
      }

      body.light-mode .bg-neutral-800.rounded-lg:hover {
        background-color: #e5e7eb;
      }

      /* Form labels in light mode */
      body.light-mode label.text-sm.font-medium.text-neutral-400 {
        color: var(--light-text-secondary);
      }

      /* Placeholder text */
      body.light-mode ::placeholder {
        color: var(--light-text-tertiary);
      }

      /* SVG icons in nav */
      body.light-mode .nav-item svg {
        color: var(--light-text-secondary);
      }

      body.light-mode .nav-item-active svg {
        color: var(--light-accent);
      }

      /* Footer section styling */
      body.light-mode .border-t.border-neutral-800 {
        border-top-color: var(--light-border) !important;
      }

      body.light-mode .text-xs.text-neutral-500 {
        color: var(--light-text-tertiary) !important;
      }

      /* Alert messages (if any) */
      body.light-mode .alert {
        background-color: rgba(37, 99, 235, 0.1);
        border-color: rgba(37, 99, 235, 0.2);
        color: var(--light-text-primary);
      }

      /* Form checkboxes & radios */
      body.light-mode input[type="checkbox"],
      body.light-mode input[type="radio"] {
        border-color: var(--light-border);
        background-color: var(--light-input-bg);
      }

      body.light-mode input[type="checkbox"]:checked,
      body.light-mode input[type="radio"]:checked {
        background-color: var(--light-accent);
        border-color: var(--light-accent);
      }

      /* Selection color */
      body.light-mode ::selection {
        background-color: rgba(37, 99, 235, 0.3);
      }

      /* Focus states */
      body.light-mode *:focus-visible {
        outline: 2px solid var(--light-accent);
        outline-offset: 2px;
      }

      /* Better button contrast */
      body.light-mode button.bg-neutral-800 {
        color: var(--light-text-primary);
      }

      /* Better icon contrast inside neutral-800 containers */
      body.light-mode .bg-neutral-800 .text-neutral-500,
      body.light-mode .bg-neutral-800 .text-neutral-400 {
        color: var(--light-text-secondary) !important;
      }

      /* Hover states for buttons */
      body.light-mode button.bg-neutral-800:hover {
        background-color: var(--light-border) !important;
      }

      /* Card shadows for depth */
      body.light-mode .bg-neutral-900,
      body.light-mode .bg-neutral-800 {
        box-shadow: var(--light-card-shadow);
      }

      body.light-mode .card-hover:hover {
        box-shadow: var(--light-card-hover-shadow);
      }

      /* Section titles - override text-white in light mode */
      body.light-mode .text-white.font-serif {
        color: var(--light-text-primary) !important;
      }

      body.light-mode .text-lg.font-semibold.text-white {
        color: var(--light-text-primary) !important;
      }

      /* Logo in navbar */
      body.light-mode .font-serif.text-white {
        color: var(--light-text-primary) !important;
      }

      /* Danger zone title kept red in light mode */
      body.light-mode .text-red-500 {
        color: #dc2626 !important;
      }

      body.light-mode .text-red-400 {
        color: #ef4444 !important;
      }

      /* Badge danger text stays red */
      body.light-mode .badge-danger {
        color: #dc2626 !important;
      }

      /* Notification type cards - title and subtitle text */
      body.light-mode label .font-medium.text-white {
        color: var(--light-text-primary) !important;
      }

      body.light-mode label .text-xs.text-neutral-500 {
        color: var(--light-text-tertiary) !important;
      }

      /* Description text under section headings */
      body.light-mode .text-sm.text-neutral-400 {
        color: var(--light-text-secondary) !important;
      }

      /* Card content text */
      body.light-mode .bg-neutral-800 .font-medium {
        color: var(--light-text-primary) !important;
      }

      body.light-mode .bg-neutral-800 .text-sm.text-neutral-400 {
        color: var(--light-text-secondary) !important;
      }

      /* Navbar user info - override text-white */
      body.light-mode .nav-blur .text-sm.font-medium.text-white {
        color: var(--light-text-primary) !important;
      }

      body.light-mode .nav-blur .text-xs.text-neutral-500 {
        color: var(--light-text-tertiary) !important;
      }

      /* Navbar logout icon */
      body.light-mode .nav-blur a[title="Logout"] {
        color: var(--light-text-secondary) !important;
      }

      body.light-mode .nav-blur a[title="Logout"]:hover {
        color: var(--light-text-primary) !important;
      }

      /* Privacy settings toggle labels */
      body.light-mode .flex.items-start.justify-between .font-medium.text-white {
        color: var(--light-text-primary) !important;
      }

      /* Metadata text (description under toggle labels) */
      body.light-mode .flex.items-start.justify-between .text-sm.text-neutral-400 {
        color: var(--light-text-secondary) !important;
      }

      /* Connected apps section titles */
      body.light-mode .bg-neutral-900 .text-lg.font-semibold.text-white {
        color: var(--light-text-primary) !important;
      }
body.light-mode .bg-neutral-900 .text-sm.text-neutral-400 {
  color: var(--light-text-secondary) !important;
}

/* Floating middle navigation */
.floating-nav {
  position: fixed;
  bottom: 1.5rem;
  left: 50%;
  transform: translateX(-50%);
  background: rgba(17, 17, 17, 0.6);
  backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 1.6rem;
  padding: 0.8rem 1.3rem;
  display: flex;
  align-items: center;
  gap: 0.75rem;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
  z-index: 40;
  transition:
    background 0.2s ease,
    opacity 0.2s ease,
    border-color 0.2s ease,
    box-shadow 0.2s ease;
}

.floating-nav:hover {
  background: rgba(17, 17, 17, 0.75);
}

.floating-nav.footer-near:not(:hover) {
  background: rgba(17, 17, 17, 0.2);
  border-color: rgba(255, 255, 255, 0.08);
  box-shadow: 0 8px 18px rgba(0, 0, 0, 0.22);
  opacity: 0.2;
}

.floating-nav-btn {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  min-width: 3.75rem;
  width: auto;
  height: 3.75rem;
  border-radius: 1.05rem;
  padding: 0 0.55rem;
  background: transparent;
  border: none;
  color: #9ca3af;
  cursor: pointer;
  transition: all 0.2s ease;
}

.floating-nav-btn:hover {
  background: rgba(255, 255, 255, 0.08);
  color: #f3f4f6;
}

.floating-nav-btn.active {
  background: linear-gradient(135deg, #c7a65a 0%, #8f6421 100%);
  color: white;
}

.floating-nav-btn svg {
  width: 1.5rem;
  height: 1.5rem;
}

.floating-nav-btn span {
  font-size: 0.58rem;
  font-weight: 500;
  text-transform: none;
  letter-spacing: 0.02em;
  white-space: nowrap;
}

/* Responsive adjustments */
@media (max-width: 640px) {
  .floating-nav {
    bottom: 1rem;
    padding: 0.6rem 1rem;
    gap: 0.55rem;
  }
  .floating-nav-btn {
    min-width: 3.1rem;
    width: auto;
    height: 3.1rem;
    padding: 0 0.45rem;
  }
  .floating-nav-btn svg {
    width: 1.18rem;
    height: 1.18rem;
  }
  .floating-nav-btn span {
    font-size: 0.49rem;
  }
}
</style>
    }
   </head>
  <body class="bg-neutral-950 text-neutral-100 min-h-screen">
    <nav class="fixed top-0 left-0 right-0 z-50 nav-blur border-b border-neutral-800 h-16">
      <div class="flex items-center justify-between h-full px-6">
        <div class="flex items-center gap-4">
          <button id="sidebar-toggle" class="lg:hidden text-neutral-400 hover:text-white transition-colors p-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
          </button>
          <a href="index.html" class="text-2xl font-bold font-serif text-white tracking-tight">LensCraft</a>
          <span class="hidden md:inline-block text-sm text-neutral-500 border-l border-neutral-800 pl-4">Pengaturan</span>
        </div>
        <div class="flex items-center gap-4">
          <div class="flex items-center gap-3 border-l border-neutral-800 pl-4">
            <div class="text-right hidden sm:block">
              <div class="text-sm font-medium text-white">User Name</div>
              <div class="text-xs text-neutral-500">Logged in</div>
            </div>
            <div class="w-10 h-10 bg-neutral-800 rounded-full flex items-center justify-center border border-neutral-700">
              <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </div>
            <a href="login.html" class="text-sm text-neutral-400 hover:text-white transition-colors" title="Logout">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
            </a>
          </div>
        </div>
      </div>
    </nav>
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>
    <aside id="sidebar" class="fixed left-0 top-16 bottom-0 w-64 sidebar-blur border-r border-neutral-800 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out overflow-y-auto sidebar-scroll">
      <div class="p-4 space-y-2">
        <a href="#profile" class="nav-item nav-item-active flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all hover:bg-white/5" data-section="profile">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
          <span>Profil</span>
        </a>
        <a href="#security" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-neutral-400 transition-all hover:bg-white/5 hover:text-white" data-section="security">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z" /></svg>
          <span>Keamanan</span>
        </a>
        <a href="#appearance" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-neutral-400 transition-all hover:bg-white/5 hover:text-white" data-section="appearance">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.586M7 21V7a2 2 0 012-2h.01M7 17l4-4 4 4 4-4" /></svg>
          <span>Tampilan</span>
        </a>

        <a href="#privacy" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-neutral-400 transition-all hover:bg-white/5 hover:text-white" data-section="privacy">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" /></svg>
          <span>Data</span>
        </a>

        <div class="border-t border-neutral-800 my-6"></div>
        <div class="px-4 py-2">
          <p class="text-xs font-semibold text-neutral-500 uppercase tracking-wider mb-3">Quick Links</p>
          <a href="products.html" class="flex items-center gap-3 px-4 py-2 rounded-lg text-sm text-neutral-400 hover:text-white transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
            <span>Inventory</span>
          </a>
        </div>
      </div>
    </aside>
    <main class="lg:ml-64 pt-16 min-h-screen">
      <div class="px-6 md:px-8 pt-4 pb-8">
        <div id="content-area">
          <section id="profile" class="settings-section animate-fade-in" style="display: block;">
            <div class="max-w-3xl">
              <h2 class="text-2xl font-bold text-white font-serif mb-2">Profil</h2>
              <p class="text-neutral-400 text-sm mb-8">Kelola informasi pribadi dan foto profil Anda.</p>
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 mb-6">
                <h3 class="text-lg font-semibold text-white mb-4">Profil Picture</h3>
                <div class="flex items-start gap-6">
                  <div class="w-24 h-24 bg-neutral-800 rounded-full flex items-center justify-center border border-neutral-700">
                    <svg class="w-12 h-12 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                  </div>
                  <div class="flex-1">
                    <div class="space-y-3">
                      <button type="button" class="px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-sm font-medium text-neutral-300 hover:bg-neutral-700 transition-colors">Upload New Picture</button>
                      <button type="button" class="px-4 py-2 bg-transparent border border-neutral-700 rounded-lg text-sm font-medium text-neutral-400 hover:text-white transition-colors">Remove</button>
                    </div>
                    <p class="text-xs text-neutral-500 mt-3">Recommended: Square image, at least 200x200px. Max 2MB.</p>
                  </div>
                </div>

                <form id="profile-form" class="space-y-5">
                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                  <h3 class="text-lg font-semibold text-white mb-4">Personal Information</h3>
                    <div class="grid md:grid-cols-2 gap-5">
                      <div>
                        <label for="first-name" class="block text-sm font-medium text-neutral-400 mb-2">First Name</label>
                        <input type="text" id="first-name" maxlength="50" required
                          class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 input-focus outline-none focus:border-neutral-600"
                          placeholder="Enter your first name">
                      </div>
                      <div>
                        <label for="last-name" class="block text-sm font-medium text-neutral-400 mb-2">Last Name</label>
                        <input type="text" id="last-name" maxlength="50" required
                          class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 input-focus outline-none focus:border-neutral-600"
                          placeholder="Enter your last name">
                      </div>
                    </div>
                    <div>
                      <label for="email" class="block text-sm font-medium text-neutral-400 mb-2">Email Address</label>
                      <input type="email" id="email" maxlength="100" required
                        class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 input-focus outline-none focus:border-neutral-600"
                        placeholder="you@example.com">
                    </div>
                    <div>
                      <label for="phone" class="block text-sm font-medium text-neutral-400 mb-2">Phone Number</label>
                      <input type="tel" id="phone" maxlength="20" required
                        class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 input-focus outline-none focus:border-neutral-600"
                        placeholder="+62 812-3456-7890">
                    </div>
                </div>
 
                <!-- Address Section - Separate from Personal Information -->
                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 mb-6">
                  <h3 class="text-lg font-semibold text-white mb-4">Delivery Address</h3>
                  <div class="space-y-4">
                    <div>
                      <label for="address-line1" class="block text-sm font-medium text-neutral-400 mb-2">Address Line 1</label>
                      <input type="text" id="address-line1" maxlength="100"
                        class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 input-focus outline-none focus:border-neutral-600"
                        placeholder="Street address, P.O. box">
                    </div>
                    
                    <div>
                      <label for="address-line2" class="block text-sm font-medium text-neutral-400 mb-2">Address Line 2 (Optional)</label>
                      <input type="text" id="address-line2" maxlength="100"
                        class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 input-focus outline-none focus:border-neutral-600"
                        placeholder="Apartment, suite, unit, building, floor, etc.">
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                      <div>
                        <label for="city" class="block text-sm font-medium text-neutral-400 mb-2">City</label>
                        <input type="text" id="city" maxlength="50"
                          class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 input-focus outline-none focus:border-neutral-600"
                          placeholder="City">
                      </div>
                      <div>
                        <label for="province" class="block text-sm font-medium text-neutral-400 mb-2">Province/State</label>
                        <input type="text" id="province" maxlength="50"
                          class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 input-focus outline-none focus:border-neutral-600"
                          placeholder="Province or state">
                      </div>
                      <div>
                        <label for="zip-code" class="block text-sm font-medium text-neutral-400 mb-2">Zip/Postal Code</label>
                        <input type="text" id="zip-code" maxlength="20"
                          class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 input-focus outline-none focus:border-neutral-600"
                          placeholder="12345">
                      </div>
                      <div>
                        <label for="country" class="block text-sm font-medium text-neutral-400 mb-2">Country</label>
                        <select id="country"
                          class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:border-neutral-600">
                          <option value="">Select country</option>
                          <option value="ID">Indonesia</option>
                          <option value="US">United States</option>
                          <option value="GB">United Kingdom</option>
                          <option value="CA">Canada</option>
                          <option value="AU">Australia</option>
                          <option value="DE">Germany</option>
                          <option value="FR">France</option>
                          <option value="JP">Japan</option>
                          <option value="KR">South Korea</option>
                          <option value="SG">Singapore</option>
                          <option value="MY">Malaysia</option>
                          <option value="TH">Thailand</option>
                          <option value="VN">Vietnam</option>
                          <option value="PH">Philippines</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>
 
                <!-- Bio Section -->
                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                  <h3 class="text-lg font-semibold text-white mb-4">About You</h3>
                  <div>
                    <label for="bio" class="block text-sm font-medium text-neutral-400 mb-2">Bio (Optional)</label>
                    <textarea id="bio" rows="3" maxlength="250"
                      class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 input-focus outline-none focus:border-neutral-600 resize-none"
                      placeholder="Tell us a bit about yourself..."></textarea>
                    <p class="text-xs text-neutral-500 mt-2 text-right"><span id="bio-count">0</span>/250 characters</p>
                  </div>
                </div>
                  <div class="flex items-center justify-end gap-3 pt-4 border-t border-neutral-800">
                    <button type="button" class="px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-sm font-medium text-neutral-300 hover:bg-neutral-700 transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-colors">Save Changes</button>
                  </div>
                </form>
              </div>
            </div>
          </section>
          <section id="security" class="settings-section" style="display: none;">
            <div class="max-w-3xl">
              <h2 class="text-2xl font-bold text-white font-serif mb-2">Keamanan</h2>
              <p class="text-neutral-400 text-sm mb-8">Manage your password, two-factor authentication, and active sessions.</p>

              <!-- Change Password -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                  <h3 class="text-lg font-semibold text-white">Change Password</h3>
                  <span class="badge badge-success" id="password-status">Up to date</span>
                </div>
                <form id="password-form" class="space-y-5">
                  <div>
                    <label for="current-password" class="block text-sm font-medium text-neutral-400 mb-2">Current Password</label>
                    <div class="relative">
                      <input type="password" id="current-password" maxlength="100" required
                        class="w-full px-4 py-3 pr-12 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 input-focus outline-none focus:border-neutral-600"
                        placeholder="Enter current password"
                        aria-describedby="current-password-hint"
                        autocomplete="current-password"
                      >
                      <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-500 hover:text-neutral-300 transition-colors toggle-password" tabindex="-1" aria-label="Toggle password visibility">
                        <svg class="w-5 h-5 eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                      </button>
                    </div>
                    <p id="current-password-hint" class="text-xs text-neutral-500 mt-2">Required to verify your identity.</p>
                  </div>

                  <div class="grid md:grid-cols-2 gap-5">
                    <div>
                      <label for="new-password" class="block text-sm font-medium text-neutral-400 mb-2">New Password</label>
                      <div class="relative">
                        <input type="password" id="new-password" maxlength="100" required
                          class="w-full px-4 py-3 pr-12 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 input-focus outline-none focus:border-neutral-600"
                          placeholder="Enter new password"
                          autocomplete="new-password"
                          aria-describedby="new-password-hint password-strength"
                        >
                        <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-500 hover:text-neutral-300 transition-colors toggle-password" tabindex="-1" aria-label="Toggle password visibility">
                          <svg class="w-5 h-5 eye-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                          </svg>
                        </button>
                      </div>
                      <p id="new-password-hint" class="text-xs text-neutral-500 mt-2">At least 8 characters, including uppercase, lowercase, number, and symbol.</p>
                      <div id="password-strength" class="mt-3 hidden">
                        <div class="flex items-center justify-between mb-2">
                          <span class="text-xs font-semibold text-neutral-500">Password strength</span>
                          <span class="text-xs font-semibold" id="strength-label">Weak</span>
                        </div>
                        <div class="w-full h-2 bg-neutral-800 rounded-full overflow-hidden">
                          <div id="strength-bar" class="h-full bg-red-500 transition-all duration-300" style="width: 0%"></div>
                        </div>
                        <ul id="strength-criteria" class="mt-2 space-y-1 text-xs text-neutral-500">
                          <li class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-neutral-700" data-criterion="length"></span> At least 8 characters</li>
                          <li class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-neutral-700" data-criterion="uppercase"></span> Contains uppercase letter</li>
                          <li class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-neutral-700" data-criterion="lowercase"></span> Contains lowercase letter</li>
                          <li class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-neutral-700" data-criterion="number"></span> Contains number</li>
                          <li class="flex items-center gap-2"><span class="w-2 h-2 rounded-full bg-neutral-700" data-criterion="special"></span> Contains special character</li>
                        </ul>
                      </div>
                    </div>

                    <div>
                      <label for="confirm-password" class="block text-sm font-medium text-neutral-400 mb-2">Confirm New Password</label>
                      <input type="password" id="confirm-password" maxlength="100" required
                        class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 input-focus outline-none focus:border-neutral-600"
                        placeholder="Re-enter new password"
                        autocomplete="new-password"
                        aria-describedby="confirm-password-hint"
                      >
                      <p id="confirm-password-hint" class="text-xs text-neutral-500 mt-2">Must match the new password above.</p>
                    </div>
                  </div>

                  <div class="flex items-center justify-end gap-3 pt-4 border-t border-neutral-800">
                    <button type="button" class="px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-sm font-medium text-neutral-300 hover:bg-neutral-700 transition-colors">
                      Cancel
                    </button>
                    <button type="submit" class="px-6 py-2 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-colors">
                      Update Password
                    </button>
                  </div>
                </form>
              </div>
            </div>
          </section>
          <section id="appearance" class="settings-section" style="display: none;">
            <div class="max-w-3xl">
              <h2 class="text-2xl font-bold text-white font-serif mb-2">Tampilan</h2>
              <p class="text-neutral-400 text-sm mb-8">Customize how LensCraft looks.</p>

              <!-- Application Preferences (now first) -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 mb-6">
                <h3 class="text-lg font-semibold text-white mb-4">Application Preferences</h3>
                <div class="space-y-5">
                  <div>
                    <label for="language" class="block text-sm font-medium text-neutral-400 mb-2">Language</label>
                    <select id="language"
                      class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:border-neutral-600 transition-colors">
                      <option value="en" selected>English</option>
                      <option value="id">Bahasa Indonesia</option>
                    </select>
                    <p class="text-xs text-neutral-500 mt-2">Choose your preferred language for the interface.</p>
                  </div>
                  <div>
                    <label for="timezone" class="block text-sm font-medium text-neutral-400 mb-2">Timezone</label>
                    <select id="timezone"
                      class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:border-neutral-600 transition-colons">
                      <option value="Asia/Jakarta" selected>(GMT+7) Asia/Jakarta</option>
                      <option value="Asia/Makassar">(GMT+8) Asia/Makassar</option>
                      <option value="Asia/Jayapura">(GMT+9) Asia/Jayapura</option>
                    </select>
                    <p class="text-xs text-neutral-500 mt-2">All dates and times will be shown in this timezone.</p>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-neutral-400 mb-2">Theme</label>
                    <label class="relative inline-flex items-center cursor-pointer">
                      <input type="checkbox" id="theme-toggle" class="sr-only peer">
                      <span class="w-11 h-6 bg-neutral-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-neutral-800 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-amber-600"></span>
                      <span class="ml-3 text-sm font-medium text-neutral-300">Mode Terang</span>
                    </label>
                    <p class="text-xs text-neutral-500 mt-2">Toggle between dark and light mode.</p>
                  </div>
                </div>
              </div>

               <!-- Save Button -->
               <div class="flex justify-end">
                 <button type="button" class="px-6 py-2 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-colors"
                   onclick="alert('Preferences saved!')">
                   Simpan Preferensi
                 </button>
               </div>
             </div>
           </section>

          <!-- Privacy Section -->
          <section id="privacy" class="settings-section" style="display: none;">
            <div class="max-w-3xl">
              <h2 class="text-2xl font-bold text-white font-serif mb-2">Data</h2>
              <p class="text-neutral-400 text-sm mb-8">Control your data and connected applications.</p>

              <!-- Data Export -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 mb-6">
                <h3 class="text-lg font-semibold text-white mb-2">Your Data</h3>
                <p class="text-sm text-neutral-400 mb-4">Download a copy of your personal data, bookings, and rental history.</p>
                <button type="button" class="px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-sm font-medium text-neutral-300 hover:bg-neutral-700 transition-colors"
                  onclick="alert('Data export requested. You will receive an email within 24 hours.')">
                  <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                  </svg>
                  Ekspor Data Saya
                </button>
              </div>

              <!-- Save Button -->
              <div class="flex justify-end">
                <button type="button" class="px-6 py-2 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-colors"
                  onclick="alert('Privacy settings saved!')">
                  Save Privacy Pengaturan
                </button>
              </div>
            </div>
          </section>

        </div>
      </div>
    </main>

    <!-- Floating Middle Navigation -->
    <!-- Floating Middle Navigation -->
    <nav class="floating-nav" role="navigation" aria-label="Quick navigation">
      <button class="floating-nav-btn" data-nav="home" aria-label="Home">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
        </svg>
        <span>Home</span>
      </button>
      <button class="floating-nav-btn" data-nav="rentals" aria-label="My Rentals">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
        </svg>
        <span>Rentals</span>
      </button>
      <button class="floating-nav-btn active" data-nav="settings" aria-label="Pengaturan">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
        <span>Pengaturan</span>
      </button>
    </nav>
    <script>
      const sidebarToggle = document.getElementById('sidebar-toggle');
      const sidebar = document.getElementById('sidebar');
      const sidebarOverlay = document.getElementById('sidebar-overlay');
      function toggleSidebar() {
        const isOpen = !sidebar.classList.contains('-translate-x-full');
        sidebar.classList.toggle('-translate-x-full');
        sidebarOverlay.classList.toggle('hidden');
      }
      sidebarToggle.addEventListener('click', toggleSidebar);
      sidebarOverlay.addEventListener('click', toggleSidebar);
      const navItems = document.querySelectorAll('.nav-item');
      const sections = document.querySelectorAll('.settings-section');
      navItems.forEach(item => {
        item.addEventListener('click', function(e) {
          e.preventDefault();
          const sectionId = this.getAttribute('data-section');
          navItems.forEach(nav => { nav.classList.remove('nav-item-active'); nav.classList.add('text-neutral-400'); });
          this.classList.add('nav-item-active');
          this.classList.remove('text-neutral-400');
          sections.forEach(section => { section.style.display = 'none'; });
          const targetSection = document.getElementById(sectionId);
          if (targetSection) targetSection.style.display = 'block';
          if (window.innerWidth < 1024 && !sidebar.classList.contains('-translate-x-full')) toggleSidebar();
        });
      });
      const bioTextarea = document.getElementById('bio');
      const bioCount = document.getElementById('bio-count');
      if (bioTextarea && bioCount) {
        bioTextarea.addEventListener('input', function() { bioCount.textContent = this.value.length; });
      }
       const profileForm = document.getElementById('profile-form');
       if (profileForm) {
         profileForm.addEventListener('submit', function(e) {
           e.preventDefault();
           alert('Profil saved successfully!');
         });
       }

       // Password visibility toggles
       document.querySelectorAll('.toggle-password').forEach(button => {
         button.addEventListener('click', function() {
           const input = this.parentElement.querySelector('input');
           const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
           input.setAttribute('type', type);
           // Toggle eye icon
           if (type === 'password') {
             this.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>`;
             this.setAttribute('aria-label', 'Show password');
           } else {
             this.innerHTML = `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.058 10.058 0 013.083-4.082M15 12a3 3 0 11-6 0 3 3 0 016 0zm-4.5 4.5l-1.5-1.5M19.5 12c0 2.755-2.245 5-5 5s-5-2.245-5-5 2.245-5 5-5 5 2.245 5 5z" /></svg>`;
             this.setAttribute('aria-label', 'Hide password');
           }
         });
       });

       // Password strength meter
       const newPassword = document.getElementById('new-password');
       const passwordStrength = document.getElementById('password-strength');
       const strengthBar = document.getElementById('strength-bar');
       const strengthLabel = document.getElementById('strength-label');
       const strengthCriteria = document.querySelectorAll('#strength-criteria span[data-criterion]');

       if (newPassword && passwordStrength) {
         newPassword.addEventListener('input', function() {
           const password = this.value;
           if (password.length === 0) {
             passwordStrength.classList.add('hidden');
             return;
           }
           passwordStrength.classList.remove('hidden');

           // Check criteria
           const criteria = {
             length: password.length >= 8,
             uppercase: /[A-Z]/.test(password),
             lowercase: /[a-z]/.test(password),
             number: /[0-9]/.test(password),
             special: /[^A-Za-z0-9]/.test(password)
           };

           // Update UI for each criterion
           strengthCriteria.forEach(span => {
             const criterion = span.getAttribute('data-criterion');
             const circle = span.parentElement.querySelector('span:first-child');
             if (criteria[criterion]) {
               circle.classList.remove('bg-neutral-700');
               circle.classList.add('bg-green-500');
             } else {
               circle.classList.remove('bg-green-500');
               circle.classList.add('bg-neutral-700');
             }
           });

           // Calculate strength score (0-5)
           const score = Object.values(criteria).filter(Boolean).length;
           let strength, color, width;

           if (score <= 2) {
             strength = 'Weak';
             color = '#ef4444'; // red-500
             width = (score / 5) * 100;
           } else if (score === 3) {
             strength = 'Fair';
             color = '#f97316'; // orange-500
             width = 60;
           } else if (score === 4) {
             strength = 'Good';
             color = '#eab308'; // yellow-500
             width = 80;
           } else {
             strength = 'Strong';
             color = '#22c55e'; // green-500
             width = 100;
           }

           strengthBar.style.width = width + '%';
           strengthBar.style.backgroundColor = color;
           strengthLabel.textContent = strength;
           strengthLabel.style.color = color;
         });
       }

       // Password confirmation validation
       const confirmPassword = document.getElementById('confirm-password');
       if (confirmPassword && newPassword) {
         confirmPassword.addEventListener('input', function() {
           if (this.value !== newPassword.value) {
             this.setCustomValidity('Passwords do not match');
           } else {
             this.setCustomValidity('');
           }
         });
       }
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !sidebar.classList.contains('-translate-x-full')) toggleSidebar();
      });
       window.addEventListener('resize', function() {
         if (window.innerWidth >= 1024) { sidebar.classList.remove('-translate-x-full'); sidebarOverlay.classList.add('hidden'); }
       });

        // Theme management
        const themeToggle = document.getElementById('theme-toggle');
        function setTheme(isLight) {
          if (isLight) {
            document.body.classList.add('light-mode');
          } else {
            document.body.classList.remove('light-mode');
          }
          localStorage.setItem('theme', isLight ? 'light' : 'dark');
        }

        // Load saved theme
        const savedTheme = localStorage.getItem('theme') || 'dark';
        setTheme(savedTheme === 'light');
        if (themeToggle) {
          themeToggle.checked = savedTheme === 'light';
        }

        // Listen for theme changes
        if (themeToggle) {
          themeToggle.addEventListener('change', function() {
            setTheme(this.checked);
          });
        }

       function syncFloatingNavFooterState() {
         const floatingNav = document.querySelector('.floating-nav');
         const footer = document.querySelector('footer');
         if (!floatingNav || !footer) return;

         const footerRect = footer.getBoundingClientRect();
         const threshold = floatingNav.offsetHeight + 48;
         const isNearFooter = footerRect.top <= window.innerHeight - threshold;
         floatingNav.classList.toggle('footer-near', isNearFooter);
       }

       // Floating navigation functionality
       const floatingNavButtons = document.querySelectorAll('.floating-nav-btn');
       floatingNavButtons.forEach(btn => {
         btn.addEventListener('click', function() {
           // Remove active class from all buttons
           floatingNavButtons.forEach(b => b.classList.remove('active'));
           // Add active class to clicked button
           this.classList.add('active');

           // Navigate based on data-nav attribute
           const navType = this.dataset.nav;
           switch(navType) {
             case 'home':
               window.location.href = 'products-floating.html';
               break;
             case 'rentals':
               window.location.href = 'rentals.html';
               break;
             case 'settings':
               window.location.href = 'settings.html';
               break;
           }
         });
       });

       syncFloatingNavFooterState();
       window.addEventListener('scroll', syncFloatingNavFooterState, { passive: true });
       window.addEventListener('resize', syncFloatingNavFooterState);
     </script>
  </body>
</html>

HTML,
        'admin' => <<<'HTML'
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LensCraft - Dashboard Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        --accent-brass: #c7a65a;
        --accent-brass-soft: rgba(199, 166, 90, 0.18);
      }
      body {
        font-family: "Inter", sans-serif;
      }
      .font-serif {
        font-family: "Playfair Display", serif;
      }
      .hero-gradient {
        background: linear-gradient(
          135deg,
          #000000 0%,
          #0a0a0a 50%,
          #050505 100%
        );
      }
      .neutral-accent {
        color: #666;
      }
      .card-hover {
        transition:
          transform 0.3s ease,
          box-shadow 0.3s ease;
      }
      .card-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(255, 255, 255, 0.08);
      }
      .nav-blur {
        background: rgba(5, 5, 5, 0.86);
        backdrop-filter: blur(18px);
      }
      .sidebar-blur {
        background: rgba(5, 5, 5, 0.94);
        backdrop-filter: blur(18px);
      }
      /* Animations */
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(30px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      .animate-fade-in {
        opacity: 0;
        animation: fadeInUp 0.8s ease-out forwards;
      }
      .delay-100 {
        animation-delay: 0.1s !important;
      }
      .delay-200 {
        animation-delay: 0.2s !important;
      }
      .delay-300 {
        animation-delay: 0.3s !important;
      }
      .delay-400 {
        animation-delay: 0.4s !important;
      }
      .delay-500 {
        animation-delay: 0.5s !important;
      }

      /* Custom scrollbar for sidebar */
      .sidebar-scroll::-webkit-scrollbar {
        width: 6px;
      }
      .sidebar-scroll::-webkit-scrollbar-track {
        background: transparent;
      }
      .sidebar-scroll::-webkit-scrollbar-thumb {
        background-color: #333;
        border-radius: 3px;
      }
      .sidebar-scroll::-webkit-scrollbar-thumb:hover {
        background-color: #444;
      }

      /* Active nav item */
      .nav-item-active {
        background-color: var(--accent-brass-soft);
        border-left: 3px solid var(--accent-brass);
        color: #fff;
      }

      /* Table styles */
      .table-row-hover:hover {
        background-color: rgba(255, 255, 255, 0.03);
      }

      /* Status badges */
      .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
        border: 1px solid;
      }
      .badge-success {
        background-color: rgba(34, 197, 94, 0.15);
        color: #4ade80;
        border-color: rgba(34, 197, 94, 0.3);
      }
      .badge-warning {
        background-color: rgba(251, 191, 36, 0.15);
        color: #fbbf24;
        border-color: rgba(251, 191, 36, 0.3);
      }
      .badge-danger {
        background-color: rgba(239, 68, 68, 0.15);
        color: #f87171;
        border-color: rgba(239, 68, 68, 0.3);
      }
      .badge-info {
        background-color: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
        border-color: rgba(59, 130, 246, 0.3);
      }
    </style>
  </head>

  <body class="bg-neutral-950 text-neutral-100 min-h-screen">
    <!-- Top Navigation Bar -->
    <nav class="fixed top-0 left-0 right-0 z-50 nav-blur border-b border-neutral-800 h-16">
      <div class="flex items-center justify-between h-full px-6">
        <!-- Logo and Toggle -->
        <div class="flex items-center gap-4">
          <button id="sidebar-toggle" class="lg:hidden text-neutral-400 hover:text-white transition-colors p-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
          <a href="index.html" class="text-2xl font-bold font-serif text-white tracking-tight">LensCraft</a>
          <span class="hidden md:inline-block text-sm text-neutral-500 border-l border-neutral-800 pl-4">Dashboard Admin</span>
        </div>

        <!-- Right Side Actions -->
        <div class="flex items-center gap-4">
          <div class="flex items-center gap-3 border-l border-neutral-800 pl-4">
            <div class="text-right hidden sm:block">
              <div class="text-sm font-medium text-white">Admin User</div>
              <div class="text-xs text-neutral-500">Super Admin</div>
            </div>
            <div class="w-10 h-10 bg-neutral-800 rounded-full flex items-center justify-center border border-neutral-700">
              <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </div>
            <a href="login.html" class="text-sm text-neutral-400 hover:text-white transition-colors" title="Logout">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
            </a>
          </div>
        </div>
      </div>
    </nav>

    <!-- Sidebar Overlay (mobile) -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed left-0 top-16 bottom-0 w-64 sidebar-blur border-r border-neutral-800 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out overflow-y-auto sidebar-scroll">
      <div class="p-4 space-y-2">
        <!-- Navigation Items -->
        <a href="#overview" class="nav-item nav-item-active flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all hover:bg-white/5" data-section="overview">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
          </svg>
          <span>Ringkasan</span>
        </a>

        <a href="#users" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-neutral-400 transition-all hover:bg-white/5 hover:text-white" data-section="users">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
          </svg>
          <span>Pengguna</span>
        </a>

        <a href="#categories" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-neutral-400 transition-all hover:bg-white/5 hover:text-white" data-section="categories">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
          </svg>
          <span>Kategori</span>
        </a>

        <a href="#tools-stock" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-neutral-400 transition-all hover:bg-white/5 hover:text-white" data-section="tools-stock">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
          </svg>
          <span>Peralatan & Stok</span>
        </a>

        <a href="#borrowings" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-neutral-400 transition-all hover:bg-white/5 hover:text-white" data-section="borrowings">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H8" />
          </svg>
          <span>Peminjaman</span>
        </a>

        <a href="#returns" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-neutral-400 transition-all hover:bg-white/5 hover:text-white" data-section="returns">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
          </svg>
          <span>Pengembalian</span>
        </a>

        <a href="#activity-log" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-neutral-400 transition-all hover:bg-white/5 hover:text-white" data-section="activity-log">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span>Aktivitas</span>
        </a>

        <!-- Divider -->
        <div class="border-t border-neutral-800 my-6"></div>

        <!-- Akses Cepat -->
        <div class="px-4 py-2">
          <p class="text-xs font-semibold text-neutral-500 uppercase tracking-wider mb-3">Akses Cepat</p>
          <a href="index.html" class="flex items-center gap-3 px-4 py-2 rounded-lg text-sm text-neutral-400 hover:text-white transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
            <span>Lihat Situs</span>
          </a>
          <a href="products.html" class="flex items-center gap-3 px-4 py-2 rounded-lg text-sm text-neutral-400 hover:text-white transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <span>Inventaris</span>
          </a>
        </div>
      </div>
    </aside>

    <!-- Main Content Area -->
    <main class="lg:ml-64 pt-16 min-h-screen">
      <div class="p-6 md:p-8">
        <!-- Content Sections (all hidden by default, shown via JS) -->
        <div id="content-area">
          
          <!-- User Modal -->
          <div id="user-modal" class="fixed inset-0 bg-black/80 z-50 hidden flex items-center justify-center p-4">
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
              <div class="p-6 border-b border-neutral-800 flex items-center justify-between">
                <h3 class="text-xl font-semibold text-white" id="user-modal-title">Add User</h3>
                <button onclick="closeUserModal()" class="text-neutral-400 hover:text-white transition-colors">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
              <form id="user-form" class="p-6 space-y-4">
                <input type="hidden" id="user-id">
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Full Name</label>
                  <input type="text" id="user-name" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                </div>
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Email Address</label>
                  <input type="email" id="user-email" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                </div>
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Role</label>
                  <select id="user-role" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                    <option value="user">User</option>
                    <option value="staff">Staff</option>
                    <option value="admin">Admin</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Status</label>
                  <select id="user-status" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="pending">Menunggu</option>
                  </select>
                </div>
                <div class="flex gap-3 pt-4">
                  <button type="button" onclick="closeUserModal()" class="flex-1 px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors">
                    Cancel
                  </button>
                  <button type="submit" class="flex-1 px-4 py-3 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-colors">
                    Save User
                  </button>
                </div>
              </form>
            </div>
          </div>

          <!-- Category Modal -->
          <div id="category-modal" class="fixed inset-0 bg-black/80 z-50 hidden flex items-center justify-center p-4">
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
              <div class="p-6 border-b border-neutral-800 flex items-center justify-between">
                <h3 class="text-xl font-semibold text-white" id="category-modal-title">Add Category</h3>
                <button onclick="closeCategoryModal()" class="text-neutral-400 hover:text-white transition-colors">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
              <form id="category-form" class="p-6 space-y-4">
                <input type="hidden" id="category-id">
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Category Name</label>
                  <input type="text" id="category-name" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                </div>
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Description</label>
                  <textarea id="category-description" rows="3" class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700"></textarea>
                </div>
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Icon</label>
                  <select id="category-icon" class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                    <option value="camera">Camera</option>
                    <option value="lens">Lens</option>
                    <option value="video">Video</option>
                    <option value="audio">Audio</option>
                    <option value="tripod">Tripod</option>
                    <option value="light">Light</option>
                    <option value="accessory">Accessory</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Color</label>
                  <select id="category-color" class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                    <option value="blue">Blue</option>
                    <option value="green">Green</option>
                    <option value="purple">Purple</option>
                    <option value="yellow">Yellow</option>
                    <option value="red">Red</option>
                    <option value="indigo">Indigo</option>
                    <option value="orange">Orange</option>
                    <option value="teal">Teal</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Status</label>
                  <select id="category-status" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                  </select>
                </div>
                <div class="flex gap-3 pt-4">
                  <button type="button" onclick="closeCategoryModal()" class="flex-1 px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors">
                    Cancel
                  </button>
                  <button type="submit" class="flex-1 px-4 py-3 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-colors">
                    Save Category
                  </button>
                </div>
              </form>
            </div>
          </div>

          <!-- Inventaris Modal -->
          <div id="inventory-modal" class="fixed inset-0 bg-black/80 z-50 hidden flex items-center justify-center p-4">
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
              <div class="p-6 border-b border-neutral-800 flex items-center justify-between">
                <h3 class="text-xl font-semibold text-white" id="inventory-modal-title">Add Equipment</h3>
                <button onclick="closeInventarisModal()" class="text-neutral-400 hover:text-white transition-colors">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
              <form id="inventory-form" class="p-6 space-y-4">
                <input type="hidden" id="inventory-id">
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Equipment Name</label>
                  <input type="text" id="inventory-name" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                </div>
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Brand</label>
                  <input type="text" id="inventory-brand" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-neutral-400 mb-2">Category</label>
                    <select id="inventory-category" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                      <option value="mirrorless">Mirrorless</option>
                      <option value="dslr">DSLR</option>
                      <option value="lens">Lenses</option>
                      <option value="video">Video</option>
                      <option value="audio">Audio</option>
                      <option value="accessory">Accessories</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-neutral-400 mb-2">Status</label>
                    <select id="inventory-status" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                      <option value="available">Available</option>
                      <option value="rented">Rented</option>
                      <option value="maintenance">Maintenance</option>
                    </select>
                  </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-neutral-400 mb-2">Daily Rate ($)</label>
                    <input type="number" id="inventory-price" required min="0" step="0.01" class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-neutral-400 mb-2">Total Stock</label>
                    <input type="number" id="inventory-total-stock" required min="0" class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                  </div>
                </div>
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Current Stock</label>
                  <input type="number" id="inventory-stock" required min="0" class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                </div>
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Discount (%)</label>
                  <input type="number" id="inventory-discount" min="0" max="100" value="0" class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                </div>
              <div class="flex gap-3 pt-4">
                  <button type="button" onclick="closeInventarisModal()" class="flex-1 px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors">
                    Cancel
                  </button>
                  <button type="submit" class="flex-1 px-4 py-3 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-colors">
                    Save Equipment
                  </button>
                </div>
              </form>
            </div>
          </div>

          <!-- Peminjaman Modal -->
          <div id="transaction-modal" class="fixed inset-0 bg-black/80 z-50 hidden flex items-center justify-center p-4">
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto">
              <div class="p-6 border-b border-neutral-800 flex items-center justify-between">
                <h3 class="text-xl font-semibold text-white" id="transaction-modal-title">Add Peminjaman</h3>
                <button onclick="closeTransactionModal()" class="text-neutral-400 hover:text-white transition-colors">
                  <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                </button>
              </div>
              <form id="transaction-form" class="p-6 space-y-4">
                <input type="hidden" id="transaction-id">
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Customer Name</label>
                  <input type="text" id="transaction-customer" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                </div>
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Equipment</label>
                  <select id="transaction-equipment" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                    <!-- Options populated by JS -->
                  </select>
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-neutral-400 mb-2">Start Date</label>
                    <input type="date" id="transaction-start-date" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                  </div>
                  <div>
                    <label class="block text-sm font-medium text-neutral-400 mb-2">End Date</label>
                    <input type="date" id="transaction-end-date" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                  </div>
                </div>
                <div>
                  <div>
                    <label class="block text-sm font-medium text-neutral-400 mb-2">Status</label>
                    <select id="transaction-status" required class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 focus:outline-none focus:ring-2 focus:ring-neutral-700">
                      <option value="pending">Menunggu</option>
                      <option value="approved">Approved</option>
                      <option value="rejected">Rejected</option>
                    </select>
                  </div>
                  <button type="button" onclick="closeTransactionModal()" class="flex-1 px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors">
                    Cancel
                  </button>
                  <button type="submit" class="flex-1 px-4 py-3 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-colors">
                    Save Peminjaman
                  </button>
                </div>
              </form>
            </div>
          </div>

          <!-- Content Sections -->
          <!-- Ringkasan Section -->
          <section id="overview" class="content-section animate-fade-in">
            <div class="mb-8">
              <h1 class="text-3xl md:text-4xl font-serif text-white mb-2">Ringkasan Dashboard</h1>
              <p class="text-neutral-400">Pantau aktivitas utama admin dan ringkasan operasional hari ini.</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
              <!-- Card 1 -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 card-hover">
                <div class="flex items-center justify-between mb-4">
                  <div class="w-12 h-12 bg-amber-900/30 rounded-xl flex items-center justify-center border border-amber-800/50">
                    <svg class="w-6 h-6 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                  </div>
                  <span class="text-xs font-medium text-green-400 bg-green-900/30 border border-green-800/50 px-2 py-1 rounded-full">+12%</span>
                </div>
                <div class="text-3xl font-bold text-white mb-1">1,248</div>
                <div class="text-sm text-neutral-400">Total Pengguna</div>
              </div>

              <!-- Card 2 -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 card-hover">
                <div class="flex items-center justify-between mb-4">
                  <div class="w-12 h-12 bg-green-900/30 rounded-xl flex items-center justify-center border border-green-800/50">
                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                  </div>
                  <span class="text-xs font-medium text-green-400 bg-green-900/30 border border-green-800/50 px-2 py-1 rounded-full">+8%</span>
                </div>
                <div class="text-3xl font-bold text-white mb-1">342</div>
                <div class="text-sm text-neutral-400">Total Peralatan</div>
              </div>

              <!-- Card 3 -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 card-hover">
                <div class="flex items-center justify-between mb-4">
                  <div class="w-12 h-12 bg-yellow-900/30 rounded-xl flex items-center justify-center border border-yellow-800/50">
                    <svg class="w-6 h-6 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                  </div>
                  <span class="text-xs font-medium text-yellow-400 bg-yellow-900/30 border border-yellow-800/50 px-2 py-1 rounded-full">+24%</span>
                </div>
                <div class="text-3xl font-bold text-white mb-1">567</div>
                <div class="text-sm text-neutral-400">Total Transaksi</div>
              </div>

              <!-- Card 4 -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 card-hover">
                <div class="flex items-center justify-between mb-4">
                  <div class="w-12 h-12 bg-purple-900/30 rounded-xl flex items-center justify-center border border-purple-800/50">
                    <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </div>
                  <span class="text-xs font-medium text-green-400 bg-green-900/30 border border-green-800/50 px-2 py-1 rounded-full">+15%</span>
                </div>
                <div class="text-3xl font-bold text-white mb-1">$45,280</div>
                <div class="text-sm text-neutral-400">Revenue (MTD)</div>
              </div>
            </div>

            <!-- Recent Activity & Statistik Singkat -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
              <!-- Transaksi Terbaru -->
              <div class="lg:col-span-2 bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                  <h2 class="text-xl font-semibold text-white">Transaksi Terbaru</h2>
                  <a href="#peminjaman" class="text-sm text-neutral-400 hover:text-white transition-colors">Lihat Semua</a>
                </div>
                <div class="space-y-4">
                  <!-- Transaction items will be populated by JS -->
                  <div class="flex items-center justify-between py-3 border-b border-neutral-800">
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 bg-neutral-800 rounded-lg flex items-center justify-center">
                        <span class="text-sm font-medium text-neutral-300">#TRX001</span>
                      </div>
                      <div>
                        <p class="text-sm font-medium text-white">Sony Alpha A7 IV</p>
                        <p class="text-xs text-neutral-500">John Doe • 3 days ago</p>
                      </div>
                    </div>
                    <div class="text-right">
                      <p class="text-sm font-semibold text-green-400">$297</p>
                      <span class="badge badge-success text-xs">Selesai</span>
                    </div>
                  </div>
                  <div class="flex items-center justify-between py-3 border-b border-neutral-800">
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 bg-neutral-800 rounded-lg flex items-center justify-center">
                        <span class="text-sm font-medium text-neutral-300">#TRX002</span>
                      </div>
                      <div>
                        <p class="text-sm font-medium text-white">Canon EOS R5</p>
                        <p class="text-xs text-neutral-500">Jane Smith • 5 hours ago</p>
                      </div>
                    </div>
                    <div class="text-right">
                      <p class="text-sm font-semibold text-white">$387</p>
                      <span class="badge badge-warning text-xs">Menunggu</span>
                    </div>
                  </div>
                  <div class="flex items-center justify-between py-3 border-b border-neutral-800">
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 bg-neutral-800 rounded-lg flex items-center justify-center">
                        <span class="text-sm font-medium text-neutral-300">#TRX003</span>
                      </div>
                      <div>
                        <p class="text-sm font-medium text-white">Fujifilm X-T5</p>
                        <p class="text-xs text-neutral-500">Mike Johnson • 1 day ago</p>
                      </div>
                    </div>
                    <div class="text-right">
                      <p class="text-sm font-semibold text-green-400">$237</p>
                      <span class="badge badge-success text-xs">Selesai</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Statistik Singkat -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                <h2 class="text-xl font-semibold text-white mb-6">Statistik Singkat</h2>
                <div class="space-y-6">
                  <div>
                    <div class="flex items-center justify-between mb-2">
                      <span class="text-sm text-neutral-400">Utilisasi Peralatan</span>
                      <span class="text-sm font-medium text-white">78%</span>
                    </div>
                    <div class="w-full bg-neutral-800 rounded-full h-2">
                      <div class="bg-amber-400 h-2 rounded-full" style="width: 78%"></div>
                    </div>
                  </div>
                  <div>
                    <div class="flex items-center justify-between mb-2">
                      <span class="text-sm text-neutral-400">Persetujuan Menunggu</span>
                      <span class="text-sm font-medium text-white">12</span>
                    </div>
                    <div class="w-full bg-neutral-800 rounded-full h-2">
                      <div class="bg-yellow-500 h-2 rounded-full" style="width: 45%"></div>
                    </div>
                  </div>
                  <div>
                    <div class="flex items-center justify-between mb-2">
                      <span class="text-sm text-neutral-400">User Pertumbuhan</span>
                      <span class="text-sm font-medium text-white">+12%</span>
                    </div>
                    <div class="w-full bg-neutral-800 rounded-full h-2">
                      <div class="bg-green-500 h-2 rounded-full" style="width: 62%"></div>
                    </div>
                  </div>
                  <div>
                    <div class="flex items-center justify-between mb-2">
                      <span class="text-sm text-neutral-400">Target Pendapatan</span>
                      <span class="text-sm font-medium text-white">84%</span>
                    </div>
                    <div class="w-full bg-neutral-800 rounded-full h-2">
                      <div class="bg-purple-500 h-2 rounded-full" style="width: 84%"></div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- Pengguna Section -->
          <section id="users" class="content-section hidden">
            <div class="mb-8">
              <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                  <h1 class="text-3xl md:text-4xl font-serif text-white mb-2">User Management</h1>
                  <p class="text-neutral-400">Manage system users, roles, and permissions.</p>
                </div>
                <button onclick="openUserModal()" class="px-6 py-3 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-all transform hover:scale-105 flex items-center gap-2 w-fit">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                  </svg>
                  Add User
                </button>
              </div>
            </div>

            <!-- Filters & Search -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 mb-6">
              <div class="flex flex-col md:flex-row gap-4 md:items-center">
                <!-- Filter Dropdown -->
                <div class="relative md:flex-shrink-0">
                  <button id="user-filter-btn" class="flex items-center justify-center w-10 h-10 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-400 hover:bg-neutral-700 hover:text-white transition-colors" aria-label="Toggle filters">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                  </button>
                  <div id="user-filter-dropdown" class="absolute left-0 top-full mt-2 w-80 bg-neutral-900 border border-neutral-800 rounded-xl shadow-xl z-20 hidden p-4">
                    <div class="space-y-4">
                      <div>
                        <label class="block text-xs font-medium text-neutral-300 mb-2">Role</label>
                        <select id="role-filter" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700">
                          <option value="">All Roles</option>
                          <option value="admin">Admin</option>
                          <option value="staff">Staff</option>
                          <option value="user">User</option>
                        </select>
                      </div>
                      <div>
                        <label class="block text-xs font-medium text-neutral-300 mb-2">Status</label>
                        <select id="status-filter" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700">
                          <option value="">All Status</option>
                          <option value="active">Active</option>
                          <option value="inactive">Inactive</option>
                          <option value="pending">Menunggu</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 relative">
                  <input type="text" id="user-search" placeholder="Search users by name or email..." class="w-full pl-4 pr-12 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-neutral-700 focus:border-neutral-600 transition-all" />
                  <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-white transition-colors" aria-label="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                  </button>
                </div>
              </div>
            </div>

            <!-- Pengguna Table -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">
              <div class="overflow-x-auto">
                <table class="w-full">
                  <thead>
                    <tr class="border-b border-neutral-800 bg-neutral-800/30">
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">User</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Role</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Joined</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Last Active</th>
                      <th class="px-6 py-4 text-right text-xs font-semibold text-neutral-400 uppercase tracking-wider">Actions</th>
                    </tr>
                  </thead>
                  <tbody id="users-table-body" class="divide-y divide-neutral-800">
                    <!-- Pengguna will be populated by JavaScript -->
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <div class="flex flex-col sm:flex-row items-center justify-between gap-4 p-6 border-t border-neutral-800">
                <div class="text-sm text-neutral-400">
                  Showing <span id="users-shown" class="font-medium text-white">0</span> of <span id="users-total" class="font-medium text-white">0</span> users
                </div>
                <div class="flex items-center gap-2">
                  <button id="users-prev" class="px-4 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors disabled:opacity-50" disabled>Sebelumnya</button>
                  <div id="users-page-numbers" class="flex items-center gap-1"></div>
                  <button id="users-next" class="px-4 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors">Berikutnya</button>
                </div>
              </div>
            </div>
          </section>

          <!-- Kategori Section -->
          <section id="categories" class="content-section hidden">
            <div class="mb-8">
              <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                  <h1 class="text-3xl md:text-4xl font-serif text-white mb-2">Kategori</h1>
                  <p class="text-neutral-400">Manage equipment categories and classifications.</p>
                </div>
                <button onclick="openCategoryModal()" class="px-6 py-3 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-all transform hover:scale-105 flex items-center gap-2 w-fit">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                  </svg>
                  Add Category
                </button>
              </div>
            </div>

            <!-- Kategori Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="categories-grid">
              <!-- Kategori will be populated by JavaScript -->
            </div>
          </section>

          <!-- Peralatan & Stok Section -->
          <section id="tools-stock" class="content-section hidden">
            <div class="mb-8">
              <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                  <h1 class="text-3xl md:text-4xl font-serif text-white mb-2">Peralatan & Stok</h1>
                  <p class="text-neutral-400">Manage inventory and stock levels.</p>
                </div>
                <button onclick="openInventarisModal()" class="px-6 py-3 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-all transform hover:scale-105 flex items-center gap-2 w-fit">
                  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                  </svg>
                  Add Equipment
                </button>
              </div>
            </div>

            <!-- Filters & Search -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 mb-6">
              <div class="flex flex-col md:flex-row gap-4 md:items-center">
                <!-- Filter Dropdown -->
                <div class="relative md:flex-shrink-0">
                  <button id="inventory-filter-btn" class="flex items-center justify-center w-10 h-10 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-400 hover:bg-neutral-700 hover:text-white transition-colors" aria-label="Toggle filters">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                  </button>
                  <div id="inventory-filter-dropdown" class="absolute left-0 top-full mt-2 w-80 bg-neutral-900 border border-neutral-800 rounded-xl shadow-xl z-20 hidden p-4">
                    <div class="space-y-4">
                      <div>
                        <label class="block text-xs font-medium text-neutral-300 mb-2">Category</label>
                        <select id="category-filter" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700">
                          <option value="">All Kategori</option>
                          <option value="mirrorless">Mirrorless</option>
                          <option value="dslr">DSLR</option>
                          <option value="lens">Lenses</option>
                          <option value="video">Video</option>
                          <option value="audio">Audio</option>
                          <option value="accessory">Accessories</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 relative">
                  <input type="text" id="inventory-search" placeholder="Search equipment by name or brand..." class="w-full pl-4 pr-12 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-neutral-700 focus:border-neutral-600 transition-all" />
                  <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-white transition-colors" aria-label="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                  </button>
                </div>
              </div>
            </div>

            <!-- Inventaris Table -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">
              <div class="overflow-x-auto">
                <table class="w-full">
                  <thead>
                    <tr class="border-b border-neutral-800 bg-neutral-800/30">
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Equipment</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Category</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Daily Rate</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Stock</th>
                      <th class="px-6 py-4 text-right text-xs font-semibold text-neutral-400 uppercase tracking-wider">Actions</th>
                    </tr>
                  </thead>
                  <tbody id="inventory-table-body" class="divide-y divide-neutral-800">
                    <!-- Inventaris items will be populated by JavaScript -->
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <div class="flex flex-col sm:flex-row items-center justify-between gap-4 p-6 border-t border-neutral-800">
                <div class="text-sm text-neutral-400">
                  Showing <span id="inventory-shown" class="font-medium text-white">0</span> of <span id="inventory-total" class="font-medium text-white">0</span> items
                </div>
                <div class="flex items-center gap-2">
                  <button id="inventory-prev" class="px-4 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors disabled:opacity-50" disabled>Sebelumnya</button>
                  <div id="inventory-page-numbers" class="flex items-center gap-1"></div>
                  <button id="inventory-next" class="px-4 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors">Berikutnya</button>
                </div>
              </div>
            </div>
          </section>

          <!-- Peminjaman Section -->
          <section id="borrowings" class="content-section hidden">
            <div class="mb-8">
              <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                  <h1 class="text-3xl md:text-4xl font-serif text-white mb-2">Peminjaman</h1>
                  <p class="text-neutral-400">Manage equipment borrowing requests and rentals.</p>
                </div>
                <div class="flex gap-3">
                  <button onclick="openTransactionModal()" class="px-6 py-3 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-all transform hover:scale-105 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Borrowing
                  </button>
                  <button class="px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-sm font-medium text-neutral-300 hover:bg-neutral-700 transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Ekspor
                  </button>
                </div>
              </div>
            </div>

            <!-- Filters & Search -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 mb-6">
              <div class="flex flex-col md:flex-row gap-4 md:items-center">
                <!-- Filter Dropdown -->
                <div class="relative md:flex-shrink-0">
                  <button id="borrowings-filter-btn" class="flex items-center justify-center w-10 h-10 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-400 hover:bg-neutral-700 hover:text-white transition-colors" aria-label="Toggle filters">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                  </button>
                  <div id="borrowings-filter-dropdown" class="absolute left-0 top-full mt-2 w-80 bg-neutral-900 border border-neutral-800 rounded-xl shadow-xl z-20 hidden p-4">
                    <div class="space-y-4">
                      <div>
                        <label class="block text-xs font-medium text-neutral-300 mb-2">Status</label>
                        <select id="borrowings-status-filter" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700">
                          <option value="">All Status</option>
                          <option value="pending">Menunggu</option>
                          <option value="approved">Approved</option>
                          <option value="rejected">Rejected</option>
                        </select>
                      </div>
                      <div>
                        <label class="block text-xs font-medium text-neutral-300 mb-2">Date</label>
                        <select id="borrowings-date-filter" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700">
                          <option value="">All Time</option>
                          <option value="today">Today</option>
                          <option value="week">This Week</option>
                          <option value="month">This Month</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 relative">
                  <input type="text" id="borrowings-search" placeholder="Search by request ID, customer name, or equipment..." class="w-full pl-4 pr-12 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-neutral-700 focus:border-neutral-600 transition-all" />
                  <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-white transition-colors" aria-label="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                  </button>
                </div>
              </div>
            </div>

            <!-- Peminjaman Table -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">
              <div class="overflow-x-auto">
                <table class="w-full">
                  <thead>
                    <tr class="border-b border-neutral-800 bg-neutral-800/30">
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Request ID</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Customer</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Equipment</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Borrowing Period</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Amount</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Status</th>
                      <th class="px-6 py-4 text-right text-xs font-semibold text-neutral-400 uppercase tracking-wider">Actions</th>
                    </tr>
                  </thead>
                  <tbody id="borrowings-table-body" class="divide-y divide-neutral-800">
                    <!-- Peminjaman requests will be populated by JavaScript -->
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <div class="flex flex-col sm:flex-row items-center justify-between gap-4 p-6 border-t border-neutral-800">
                <div class="text-sm text-neutral-400">
                  Showing <span id="borrowings-shown" class="font-medium text-white">0</span> of <span id="borrowings-total" class="font-medium text-white">0</span> requests
                </div>
                <div class="flex items-center gap-2">
                  <button id="borrowings-prev" class="px-4 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors disabled:opacity-50" disabled>Sebelumnya</button>
                  <div id="borrowings-page-numbers" class="flex items-center gap-1"></div>
                  <button id="borrowings-next" class="px-4 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors">Berikutnya</button>
                </div>
              </div>
            </div>
          </section>

          <!-- Pengembalian Section -->
          <section id="returns" class="content-section hidden">
            <div class="mb-8">
              <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                  <h1 class="text-3xl md:text-4xl font-serif text-white mb-2">Pengembalian</h1>
                  <p class="text-neutral-400">Manage equipment returns and return records.</p>
                </div>
                <div class="flex gap-3">
                  <button class="px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-sm font-medium text-neutral-300 hover:bg-neutral-700 transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Ekspor
                  </button>
                  <button class="px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-sm font-medium text-neutral-300 hover:bg-neutral-700 transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter
                  </button>
                </div>
              </div>
            </div>

            <!-- Filters & Search -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 mb-6">
              <div class="flex flex-col md:flex-row gap-4 md:items-center">
                <!-- Filter Dropdown -->
                <div class="relative md:flex-shrink-0">
                  <button id="returns-filter-btn" class="flex items-center justify-center w-10 h-10 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-400 hover:bg-neutral-700 hover:text-white transition-colors" aria-label="Toggle filters">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                  </button>
                  <div id="returns-filter-dropdown" class="absolute left-0 top-full mt-2 w-80 bg-neutral-900 border border-neutral-800 rounded-xl shadow-xl z-20 hidden p-4">
                    <div class="space-y-4">
                      <div>
                        <label class="block text-xs font-medium text-neutral-300 mb-2">Return Status</label>
                        <select id="returns-status-filter" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700">
                          <option value="">All Status</option>
                          <option value="pending">Menunggu Return</option>
                          <option value="returned">Returned</option>
                          <option value="overdue">Overdue</option>
                          <option value="damaged">Damaged</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 relative">
                  <input type="text" id="returns-search" placeholder="Search by return ID, customer name, or equipment..." class="w-full pl-4 pr-12 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-neutral-700 focus:border-neutral-600 transition-all" />
                  <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-white transition-colors" aria-label="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                  </button>
                </div>
              </div>
            </div>

            <!-- Pengembalian Table -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">
              <div class="overflow-x-auto">
                <table class="w-full">
                  <thead>
                    <tr class="border-b border-neutral-800 bg-neutral-800/30">
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Return ID</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Customer</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Equipment</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Return Date</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Status</th>
                      <th class="px-6 py-4 text-right text-xs font-semibold text-neutral-400 uppercase tracking-wider">Actions</th>
                    </tr>
                  </thead>
                  <tbody id="returns-table-body" class="divide-y divide-neutral-800">
                    <!-- Pengembalian will be populated by JavaScript -->
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <div class="flex flex-col sm:flex-row items-center justify-between gap-4 p-6 border-t border-neutral-800">
                <div class="text-sm text-neutral-400">
                  Showing <span id="returns-shown" class="font-medium text-white">0</span> of <span id="returns-total" class="font-medium text-white">0</span> returns
                </div>
                <div class="flex items-center gap-2">
                  <button id="returns-prev" class="px-4 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors disabled:opacity-50" disabled>Sebelumnya</button>
                  <div id="returns-page-numbers" class="flex items-center gap-1"></div>
                  <button id="returns-next" class="px-4 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors">Berikutnya</button>
                </div>
              </div>
            </div>
          </section>

          <!-- Aktivitas Section -->
          <section id="activity-log" class="content-section hidden">
            <div class="mb-8">
              <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                  <h1 class="text-3xl md:text-4xl font-serif text-white mb-2">Aktivitas</h1>
                  <p class="text-neutral-400">Track system activities and user actions.</p>
                </div>
                <button class="px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-sm font-medium text-neutral-300 hover:bg-neutral-700 transition-colors flex items-center gap-2">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                  </svg>
                  Ekspor Log
                </button>
              </div>
            </div>

            <!-- Filters -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 mb-6">
              <div class="flex flex-col md:flex-row gap-4 md:items-center">
                <!-- Filter Dropdown -->
                <div class="relative md:flex-shrink-0">
                  <button id="activity-filter-btn" class="flex items-center justify-center w-10 h-10 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-400 hover:bg-neutral-700 hover:text-white transition-colors" aria-label="Toggle filters">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                  </button>
                  <div id="activity-filter-dropdown" class="absolute left-0 top-full mt-2 w-80 bg-neutral-900 border border-neutral-800 rounded-xl shadow-xl z-20 hidden p-4">
                    <div class="space-y-4">
                      <div>
                        <label class="block text-xs font-medium text-neutral-300 mb-2">Type</label>
                        <select id="activity-type-filter" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700">
                          <option value="">All Types</option>
                          <option value="user">User</option>
                          <option value="transaction">Transaction</option>
                          <option value="inventory">Inventaris</option>
                          <option value="system">System</option>
                          <option value="security">Security</option>
                        </select>
                      </div>
                      <div>
                        <label class="block text-xs font-medium text-neutral-300 mb-2">Date</label>
                        <select id="activity-date-filter" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700">
                          <option value="">All Time</option>
                          <option value="today">Today</option>
                          <option value="week">This Week</option>
                          <option value="month">This Month</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 relative">
                  <input type="text" id="activity-search" placeholder="Search activities..." class="w-full pl-4 pr-12 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-neutral-700 focus:border-neutral-600 transition-all" />
                  <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-white transition-colors" aria-label="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                  </button>
                </div>
              </div>
            </div>

            <!-- Activity Timeline -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6" id="activity-timeline">
              <!-- Activities will be populated by JavaScript -->
            </div>

            <!-- Pagination -->
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-6 pt-6 border-t border-neutral-800">
              <div class="text-sm text-neutral-400">
                Showing <span id="activity-shown" class="font-medium text-white">0</span> of <span id="activity-total" class="font-medium text-white">0</span> activities
              </div>
              <div class="flex items-center gap-2">
                <button id="activity-prev" class="px-4 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors disabled:opacity-50" disabled>Sebelumnya</button>
                <div id="activity-page-numbers" class="flex items-center gap-1"></div>
                <button id="activity-next" class="px-4 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors">Berikutnya</button>
              </div>
            </div>
          </section>

        </div>
      </div>
    </main>

    <script>
      // Sidebar toggle for mobile
      const sidebar = document.getElementById('sidebar');
      const sidebarToggle = document.getElementById('sidebar-toggle');
      const sidebarOverlay = document.getElementById('sidebar-overlay');

      function toggleSidebar() {
        const isClosed = sidebar.classList.contains('-translate-x-full');
        if (isClosed) {
          sidebar.classList.remove('-translate-x-full');
          sidebarOverlay.classList.remove('hidden');
        } else {
          sidebar.classList.add('-translate-x-full');
          sidebarOverlay.classList.add('hidden');
        }
      }

      sidebarToggle.addEventListener('click', toggleSidebar);
      sidebarOverlay.addEventListener('click', toggleSidebar);

      // Navigation handling
      const navItems = document.querySelectorAll('.nav-item');
      const sections = document.querySelectorAll('.content-section');

      function showSection(sectionId) {
        // Update nav items
        navItems.forEach(item => {
          if (item.dataset.section === sectionId) {
            item.classList.add('nav-item-active');
            item.classList.remove('text-neutral-400', 'hover:text-white');
          } else {
            item.classList.remove('nav-item-active');
            item.classList.add('text-neutral-400', 'hover:text-white');
          }
        });

        // Show selected section, hide others
        sections.forEach(section => {
          if (section.id === sectionId) {
            section.classList.remove('hidden');
            // Re-trigger animation
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            setTimeout(() => {
              section.style.opacity = '1';
              section.style.transform = 'translateY(0)';
            }, 50);
          } else {
            section.classList.add('hidden');
          }
        });

        // Close mobile sidebar after selection
        if (window.innerWidth < 1024 && !sidebar.classList.contains('-translate-x-full')) {
          toggleSidebar();
        }
      }

      // Add click listeners to nav items
      navItems.forEach(item => {
        item.addEventListener('click', (e) => {
          e.preventDefault();
          const sectionId = item.dataset.section;
          showSection(sectionId);

          // Update URL hash without scrolling
          history.pushState(null, null, `#${sectionId}`);
        });
      });

      // Handle initial hash or default to overview
      function initializeSection() {
        const hash = window.location.hash.substring(1);
        if (hash && document.getElementById(hash)) {
          showSection(hash);
        } else {
          showSection('overview');
        }
      }

      // Handle browser back/forward
      window.addEventListener('popstate', initializeSection);

      // Initialize on load
      document.addEventListener('DOMContentLoaded', initializeSection);

      // ============================================
      // USERS MANAGEMENT
      // ============================================

      // Sample user data (30 users)
      const users = [
        { id: 1, name: "Admin User", email: "admin@lenscraft.com", role: "admin", status: "active", joined: "2026-01-15", lastActive: "2026-03-30 14:30" },
        { id: 2, name: "John Staff", email: "staff@lenscraft.com", role: "staff", status: "active", joined: "2026-02-01", lastActive: "2026-03-30 09:15" },
        { id: 3, name: "Jane Smith", email: "jane@example.com", role: "user", status: "active", joined: "2026-02-15", lastActive: "2026-03-29 16:45" },
        { id: 4, name: "Mike Johnson", email: "mike@example.com", role: "user", status: "active", joined: "2026-02-20", lastActive: "2026-03-28 11:20" },
        { id: 5, name: "Sarah Wilson", email: "sarah@example.com", role: "user", status: "pending", joined: "2026-03-01", lastActive: "Never" },
        { id: 6, name: "Tom Brown", email: "tom@example.com", role: "staff", status: "inactive", joined: "2026-01-10", lastActive: "2026-03-15 10:00" },
        { id: 7, name: "Emily Davis", email: "emily@example.com", role: "user", status: "active", joined: "2026-03-10", lastActive: "2026-03-30 08:30" },
        { id: 8, name: "Robert Miller", email: "robert@example.com", role: "user", status: "active", joined: "2026-03-12", lastActive: "2026-03-29 14:15" },
        { id: 9, name: "Lisa Anderson", email: "lisa@example.com", role: "user", status: "pending", joined: "2026-03-25", lastActive: "Never" },
        { id: 10, name: "David Taylor", email: "david@example.com", role: "user", status: "inactive", joined: "2026-02-05", lastActive: "2026-03-20 17:45" },
        { id: 11, name: "Maria Garcia", email: "maria@example.com", role: "staff", status: "active", joined: "2026-01-20", lastActive: "2026-03-30 12:00" },
        { id: 12, name: "James Wilson", email: "james@example.com", role: "user", status: "active", joined: "2026-03-05", lastActive: "2026-03-29 09:30" },
        { id: 13, name: "Jennifer White", email: "jennifer@example.com", role: "user", status: "active", joined: "2026-02-28", lastActive: "2026-03-30 07:45" },
        { id: 14, name: "Chris Martin", email: "chris@example.com", role: "user", status: "pending", joined: "2026-03-22", lastActive: "Never" },
        { id: 15, name: "Amanda Lee", email: "amanda@example.com", role: "user", status: "active", joined: "2026-03-08", lastActive: "2026-03-29 22:15" },
        { id: 16, name: "Kevin Chen", email: "kevin@example.com", role: "staff", status: "active", joined: "2026-01-25", lastActive: "2026-03-30 11:30" },
        { id: 17, name: "Stephanie Brown", email: "stephanie@example.com", role: "user", status: "active", joined: "2026-02-10", lastActive: "2026-03-28 15:20" },
        { id: 18, name: "Daniel Kim", email: "daniel@example.com", role: "user", status: "inactive", joined: "2026-01-30", lastActive: "2026-03-10 14:00" },
        { id: 19, name: "Michelle Rodriguez", email: "michelle@example.com", role: "user", status: "active", joined: "2026-03-15", lastActive: "2026-03-30 10:05" },
        { id: 20, name: "Andrew Taylor", email: "andrew@example.com", role: "user", status: "pending", joined: "2026-03-28", lastActive: "Never" },
        { id: 21, name: "Olivia Martinez", email: "olivia@example.com", role: "user", status: "active", joined: "2026-02-22", lastActive: "2026-03-29 18:40" },
        { id: 22, name: "Ryan Thomas", email: "ryan@example.com", role: "staff", status: "active", joined: "2026-01-08", lastActive: "2026-03-30 08:50" },
        { id: 23, name: "Sophia Jackson", email: "sophia@example.com", role: "user", status: "active", joined: "2026-03-03", lastActive: "2026-03-30 13:25" },
        { id: 24, name: "Matthew White", email: "matthew@example.com", role: "user", status: "inactive", joined: "2026-02-14", lastActive: "2026-03-18 16:30" },
        { id: 25, name: "Isabella Harris", email: "isabella@example.com", role: "user", status: "active", joined: "2026-03-12", lastActive: "2026-03-29 20:10" },
        { id: 26, name: "Joshua Clark", email: "joshua@example.com", role: "user", status: "pending", joined: "2026-03-29", lastActive: "Never" },
        { id: 27, name: "Mia Lewis", email: "mia@example.com", role: "user", status: "active", joined: "2026-02-05", lastActive: "2026-03-28 12:15" },
        { id: 28, name: "David Walker", email: "davidw@example.com", role: "staff", status: "active", joined: "2026-01-12", lastActive: "2026-03-30 09:45" },
        { id: 29, name: "Charlotte Hall", email: "charlotte@example.com", role: "user", status: "active", joined: "2026-03-18", lastActive: "2026-03-30 15:20" },
        { id: 30, name: "Joseph Young", email: "joseph@example.com", role: "user", status: "pending", joined: "2026-03-30", lastActive: "Never" }
      ];

      let filteredPengguna = [...users];
      let usersCurrentPage = 1;
      const usersPerPage = 5;

      // Render user table
      function renderPenggunaTable() {
        const tbody = document.getElementById('users-table-body');
        const start = (usersCurrentPage - 1) * usersPerPage;
        const end = start + usersPerPage;
        const pagePengguna = filteredPengguna.slice(start, end);

        tbody.innerHTML = pagePengguna.map(user => `
          <tr class="table-row-hover transition-colors">
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-neutral-800 rounded-full flex items-center justify-center border border-neutral-700">
                  <span class="text-sm font-medium text-neutral-300">${user.name.charAt(0)}</span>
                </div>
                <div>
                  <p class="text-sm font-medium text-white">${escapeHtml(user.name)}</p>
                  <p class="text-xs text-neutral-500">${escapeHtml(user.email)}</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4">
              <span class="badge ${getRoleBadgeClass(user.role)}">${capitalizeFirst(user.role)}</span>
            </td>
            <td class="px-6 py-4 text-sm text-neutral-400">${formatDate(user.joined)}</td>
            <td class="px-6 py-4 text-sm text-neutral-400">${user.lastActive === 'Never' ? 'Never' : formatDateTime(user.lastActive)}</td>
            <td class="px-6 py-4 text-right">
              <div class="flex items-center justify-end gap-2">
                <button onclick="editUser(${user.id})" class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="Edit">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button onclick="deleteUser(${user.id})" class="p-2 text-neutral-400 hover:text-red-400 hover:bg-neutral-800 rounded transition-colors" title="Delete">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </div>
            </td>
          </tr>
        `).join('');

        // Update pagination info
        document.getElementById('users-shown').textContent = pagePengguna.length;
        document.getElementById('users-total').textContent = filteredPengguna.length;

        renderPenggunaPagination();
      }

      // Get role badge class
      function getRoleBadgeClass(role) {
        switch(role) {
          case 'admin': return 'badge-danger';
          case 'staff': return 'badge-info';
          case 'user': return 'badge-success';
          default: return 'badge-info';
        }
      }

      // Get status badge class
      function getStatusBadgeClass(status) {
        switch(status) {
          case 'active': return 'badge-success';
          case 'inactive': return 'badge-danger';
          case 'pending': return 'badge-warning';
          default: return 'badge-info';
        }
      }

      // Format date
      function formatDate(dateStr) {
        if (!dateStr || dateStr === 'Never') return dateStr || 'N/A';
        const date = new Date(dateStr);
        if (isNaN(date.getTime())) return dateStr;
        return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
      }

      // Format date time
      function formatDateTime(dateStr) {
        if (!dateStr || dateStr === 'Never') return dateStr || 'N/A';
        const date = new Date(dateStr);
        if (isNaN(date.getTime())) return dateStr;
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
      }

      // Capitalize first letter
      function capitalizeFirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
      }

      // Escape HTML to prevent XSS
      function escapeHtml(text) {
        if (!text) return '';
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
      }

      // Render pagination
      function renderPenggunaPagination() {
        const totalPages = Math.ceil(filteredPengguna.length / usersPerPage);
        const container = document.getElementById('users-page-numbers');
        const prevBtn = document.getElementById('users-prev');
        const nextBtn = document.getElementById('users-next');

        container.innerHTML = '';

        // Simple pagination (show all page numbers for now)
        for (let i = 1; i <= totalPages; i++) {
          const btn = document.createElement('button');
          btn.className = `px-3 py-2 text-sm font-medium border rounded-lg transition-colors ${i === usersCurrentPage ? 'bg-white text-black border-neutral-700' : 'bg-neutral-800 border-neutral-700 text-neutral-300 hover:bg-neutral-700'}`;
          btn.textContent = i;
          btn.addEventListener('click', () => goToPenggunaPage(i));
          container.appendChild(btn);
        }

        prevBtn.disabled = usersCurrentPage === 1;
        nextBtn.disabled = usersCurrentPage === totalPages || totalPages === 0;
      }

      // Go to users page
      function goToPenggunaPage(page) {
        const totalPages = Math.ceil(filteredPengguna.length / usersPerPage);
        if (page < 1 || page > totalPages) return;
        usersCurrentPage = page;
        renderPenggunaTable();
      }

      // Filter users
      function filterPengguna() {
        const searchTerm = document.getElementById('user-search').value.toLowerCase();
        const roleFilter = document.getElementById('role-filter').value;
        const statusFilter = document.getElementById('status-filter').value;

        filteredPengguna = users.filter(user => {
          const matchesSearch = user.name.toLowerCase().includes(searchTerm) || user.email.toLowerCase().includes(searchTerm);
          const matchesRole = roleFilter === '' || user.role === roleFilter;
          const matchesStatus = statusFilter === '' || user.status === statusFilter;
          return matchesSearch && matchesRole && matchesStatus;
        });

        usersCurrentPage = 1;
        renderPenggunaTable();
      }

      // Event listeners for filters
      document.getElementById('user-search').addEventListener('input', filterPengguna);
      document.getElementById('role-filter').addEventListener('change', filterPengguna);
      document.getElementById('status-filter').addEventListener('change', filterPengguna);

      document.getElementById('users-prev').addEventListener('click', () => goToPenggunaPage(usersCurrentPage - 1));
      document.getElementById('users-next').addEventListener('click', () => goToPenggunaPage(usersCurrentPage + 1));

      // User modal (placeholder)
      function openUserModal(userId = null) {
        if (userId) {
          alert('Edit user functionality would open here (not implemented in demo)');
        } else {
          alert('Add user functionality would open here (not implemented in demo)');
        }
      }

      function editUser(userId) {
        openUserModal(userId);
      }

      function deleteUser(userId) {
        if (confirm('Are you sure you want to delete this user?')) {
          alert(`User ${userId} would be deleted (not implemented in demo)`);
        }
      }

      // Initialize users table when users section becomes visible
      const originalShowSection = showSection;
      showSection = function(sectionId) {
        originalShowSection(sectionId);
        if (sectionId === 'users') {
          renderPenggunaTable();
        }
      };

      // ============================================
      // CATEGORIES MANAGEMENT
      // ============================================

      // Sample categories data
      const categories = [
        { id: 1, name: "Mirrorless Cameras", description: "Full-frame and APS-C mirrorless camera bodies", icon: "camera", color: "blue", itemCount: 42, status: "active" },
        { id: 2, name: "DSLR Cameras", description: "Traditional digital SLR cameras", icon: "camera", color: "green", itemCount: 18, status: "active" },
        { id: 3, name: "Lenses", description: "Prime and zoom lenses for various mounts", icon: "lens", color: "purple", itemCount: 156, status: "active" },
        { id: 4, name: "Video Equipment", description: "Video cameras, lights, and accessories", icon: "video", color: "yellow", itemCount: 67, status: "active" },
        { id: 5, name: "Audio Gear", description: "Microphones, recorders, and audio accessories", icon: "audio", color: "red", itemCount: 34, status: "active" },
        { id: 6, name: "Tripods & Support", description: "Tripods, monopods, and stabilizers", icon: "tripod", color: "indigo", itemCount: 89, status: "active" },
        { id: 7, name: "Lighting", description: "Studio and on-location lighting equipment", icon: "light", color: "orange", itemCount: 45, status: "inactive" },
        { id: 8, name: "Accessories", description: "Batteries, grips, remotes, and more", icon: "accessory", color: "teal", itemCount: 203, status: "active" }
      ];

      // Icon SVGs
      const categoryIcons = {
        camera: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>',
        lens: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7" /></svg>',
        video: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" /></svg>',
        audio: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z" /></svg>',
        tripod: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>',
        light: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" /></svg>',
        accessory: '<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" /></svg>'
      };

      // Color classes
      const colorClasses = {
        blue: 'bg-amber-900/30 border-amber-800/50 text-amber-300',
        green: 'bg-green-900/30 border-green-800/50 text-green-400',
        purple: 'bg-purple-900/30 border-purple-800/50 text-purple-400',
        yellow: 'bg-yellow-900/30 border-yellow-800/50 text-yellow-400',
        red: 'bg-red-900/30 border-red-800/50 text-red-400',
        indigo: 'bg-indigo-900/30 border-indigo-800/50 text-indigo-400',
        orange: 'bg-orange-900/30 border-orange-800/50 text-orange-400',
        teal: 'bg-teal-900/30 border-teal-800/50 text-teal-400'
      };

      // Render categories grid
      function renderKategori() {
        const grid = document.getElementById('categories-grid');
        grid.innerHTML = categories.map(cat => `
          <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 card-hover animate-fade-in">
            <div class="flex items-start justify-between mb-4">
              <div class="w-14 h-14 ${colorClasses[cat.color]} rounded-xl flex items-center justify-center border">
                ${categoryIcons[cat.icon] || categoryIcons.accessory}
              </div>
              <div class="flex gap-2">
                <button onclick="editCategory(${cat.id})" class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="Edit">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button onclick="deleteCategory(${cat.id})" class="p-2 text-neutral-400 hover:text-red-400 hover:bg-neutral-800 rounded transition-colors" title="Delete">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                  </svg>
                </button>
              </div>
            </div>
            <h3 class="text-lg font-semibold text-white mb-2">${cat.name}</h3>
            <p class="text-sm text-neutral-400 mb-4 line-clamp-2">${cat.description}</p>
            <div class="flex items-center justify-between pt-4 border-t border-neutral-800">
              <div class="text-sm">
                <span class="text-neutral-500">Items: </span>
                <span class="font-medium text-white">${cat.itemCount}</span>
              </div>
              <span class="badge ${cat.status === 'active' ? 'badge-success' : 'badge-danger'}">${capitalizeFirst(cat.status)}</span>
            </div>
          </div>
        `).join('');
      }

      function openCategoryModal(categoryId = null) {
        if (categoryId) {
          alert(`Edit category ${categoryId} would open here (not implemented in demo)`);
        } else {
          alert('Add category functionality would open here (not implemented in demo)');
        }
      }

      function editCategory(categoryId) {
        openCategoryModal(categoryId);
      }

      function deleteCategory(categoryId) {
        if (confirm('Are you sure you want to delete this category?')) {
          alert(`Category ${categoryId} would be deleted (not implemented in demo)`);
        }
      }

      // Chain for categories section
      const originalShowSection2 = showSection;

      // Initialize categories when section becomes visible
      const originalShowSection3 = originalShowSection2;
      showSection = function(sectionId) {
        originalShowSection3(sectionId);
        if (sectionId === 'categories') {
          renderKategori();
        }
      };

      // ============================================
      // TOOLS & STOCK (INVENTORY) MANAGEMENT
      // ============================================

      // Sample inventory data (40 items)
      const inventory = [
        { id: 1, name: "Sony Alpha A7 IV", brand: "Sony", category: "mirrorless", price: 99, status: "available", stock: 5, totalStock: 10, image: "images/gear-placeholder.svg" },
        { id: 2, name: "Canon EOS R5", brand: "Canon", category: "mirrorless", price: 129, status: "available", stock: 3, totalStock: 8, image: "images/gear-placeholder.svg" },
        { id: 3, name: "Fujifilm X-T5", brand: "Fujifilm", category: "mirrorless", price: 79, status: "rented", stock: 0, totalStock: 6, image: "images/gear-placeholder.svg" },
        { id: 4, name: "Nikon Z8", brand: "Nikon", category: "mirrorless", price: 119, status: "maintenance", stock: 0, totalStock: 4, image: "images/gear-placeholder.svg" },
        { id: 5, name: "Sony FE 24-70mm f/2.8 GM", brand: "Sony", category: "lens", price: 49, status: "available", stock: 8, totalStock: 12, image: "images/gear-placeholder.svg" },
        { id: 6, name: "Canon RF 70-200mm f/2.8L IS", brand: "Canon", category: "lens", price: 59, status: "available", stock: 6, totalStock: 10, image: "images/gear-placeholder.svg" },
        { id: 7, name: "Panasonic GH6", brand: "Panasonic", category: "video", price: 89, status: "available", stock: 4, totalStock: 7, image: "images/gear-placeholder.svg" },
        { id: 8, name: "Sigma fp L", brand: "Sigma", category: "mirrorless", price: 69, status: "available", stock: 2, totalStock: 5, image: "images/gear-placeholder.svg" },
        { id: 9, name: "Sony A7 III", brand: "Sony", category: "mirrorless", price: 89, status: "rented", stock: 0, totalStock: 9, image: "images/gear-placeholder.svg" },
        { id: 10, name: "Canon EOS R6 Mark II", brand: "Canon", category: "mirrorless", price: 109, status: "available", stock: 7, totalStock: 11, image: "images/gear-placeholder.svg" },
        { id: 11, name: "Fujifilm X-S20", brand: "Fujifilm", category: "mirrorless", price: 79, status: "maintenance", stock: 0, totalStock: 5, image: "images/gear-placeholder.svg" },
        { id: 12, name: "Nikon Z6 II", brand: "Nikon", category: "mirrorless", price: 99, status: "available", stock: 3, totalStock: 6, image: "images/gear-placeholder.svg" },
        { id: 13, name: "Sony FE 50mm f/1.4 GM", brand: "Sony", category: "lens", price: 79, status: "available", stock: 10, totalStock: 15, image: "images/gear-placeholder.svg" },
        { id: 14, name: "Canon RF 85mm f/1.2L", brand: "Canon", category: "lens", price: 99, status: "available", stock: 5, totalStock: 8, image: "images/gear-placeholder.svg" },
        { id: 15, name: "Nikon Z 70-200mm f/2.8 VR S", brand: "Nikon", category: "lens", price: 89, status: "rented", stock: 0, totalStock: 6, image: "images/gear-placeholder.svg" },
        { id: 16, name: "Panasonic Lumix S5 II", brand: "Panasonic", category: "mirrorless", price: 99, status: "available", stock: 4, totalStock: 7, image: "images/gear-placeholder.svg" },
        { id: 17, name: "Sigma 18-35mm f/1.8 DC HSM", brand: "Sigma", category: "lens", price: 59, status: "available", stock: 7, totalStock: 11, image: "images/gear-placeholder.svg" },
        { id: 18, name: "Fujifilm GFX100 II", brand: "Fujifilm", category: "mirrorless", price: 199, status: "maintenance", stock: 0, totalStock: 3, image: "images/gear-placeholder.svg" },
        { id: 19, name: "Sony A7C", brand: "Sony", category: "mirrorless", price: 79, status: "available", stock: 6, totalStock: 9, image: "images/gear-placeholder.svg" },
        { id: 20, name: "Canon EOS R7", brand: "Canon", category: "mirrorless", price: 69, status: "available", stock: 8, totalStock: 12, image: "images/gear-placeholder.svg" },
        { id: 21, name: "Fujifilm X-H2S", brand: "Fujifilm", category: "mirrorless", price: 99, status: "rented", stock: 0, totalStock: 5, image: "images/gear-placeholder.svg" },
        { id: 22, name: "Nikon Z5", brand: "Nikon", category: "mirrorless", price: 69, status: "available", stock: 4, totalStock: 7, image: "images/gear-placeholder.svg" },
        { id: 23, name: "Sony FE 70-200mm f/2.8 GM OSS II", brand: "Sony", category: "lens", price: 99, status: "available", stock: 5, totalStock: 8, image: "images/gear-placeholder.svg" },
        { id: 24, name: "Canon RF 50mm f/1.2L", brand: "Canon", category: "lens", price: 89, status: "available", stock: 6, totalStock: 10, image: "images/gear-placeholder.svg" },
        { id: 25, name: "Sigma 35mm f/1.4 DG DN Art", brand: "Sigma", category: "lens", price: 49, status: "available", stock: 9, totalStock: 14, image: "images/gear-placeholder.svg" },
        { id: 26, name: "Tamron 28-75mm f/2.8 Di III VXD G2", brand: "Tamron", category: "lens", price: 59, status: "maintenance", stock: 0, totalStock: 6, image: "images/gear-placeholder.svg" },
        { id: 27, name: "Sony ZV-E10", brand: "Sony", category: "video", price: 59, status: "available", stock: 7, totalStock: 10, image: "images/gear-placeholder.svg" },
        { id: 28, name: "Canon EOS R50", brand: "Canon", category: "mirrorless", price: 49, status: "available", stock: 10, totalStock: 15, image: "images/gear-placeholder.svg" },
        { id: 29, name: "Fujifilm X-S10", brand: "Fujifilm", category: "mirrorless", price: 69, status: "rented", stock: 0, totalStock: 6, image: "images/gear-placeholder.svg" },
        { id: 30, name: "Nikon Z30", brand: "Nikon", category: "video", price: 59, status: "available", stock: 5, totalStock: 8, image: "images/gear-placeholder.svg" },
        { id: 31, name: "Panasonic GH5 II", brand: "Panasonic", category: "video", price: 79, status: "available", stock: 3, totalStock: 5, image: "images/gear-placeholder.svg" },
        { id: 32, name: "Sony FX3", brand: "Sony", category: "video", price: 129, status: "available", stock: 4, totalStock: 6, image: "images/gear-placeholder.svg" },
        { id: 33, name: "Canon EOS C70", brand: "Canon", category: "video", price: 199, status: "maintenance", stock: 0, totalStock: 3, image: "images/gear-placeholder.svg" },
        { id: 34, name: "Rode VideoMic Pro+", brand: "Rode", category: "audio", price: 29, status: "available", stock: 12, totalStock: 20, image: "images/gear-placeholder.svg" },
        { id: 35, name: "Zoom H1n", brand: "Zoom", category: "audio", price: 19, status: "available", stock: 8, totalStock: 12, image: "images/gear-placeholder.svg" },
        { id: 36, name: "Manfrotto 504X Head + 645 Tripod", brand: "Manfrotto", category: "tripod", price: 39, status: "available", stock: 6, totalStock: 9, image: "images/gear-placeholder.svg" },
        { id: 37, name: "DJI RS 3 Pro", brand: "DJI", category: "accessory", price: 79, status: "available", stock: 5, totalStock: 8, image: "images/gear-placeholder.svg" },
        { id: 38, name: "Godox AD600 Pro", brand: "Godox", category: "lighting", price: 89, status: "available", stock: 4, totalStock: 6, image: "images/gear-placeholder.svg" },
        { id: 39, name: "Sony ECM-B1M", brand: "Sony", category: "audio", price: 39, status: "available", stock: 7, totalStock: 11, image: "images/gear-placeholder.svg" },
        { id: 40, name: "Canon Speedlite EL-1", brand: "Canon", category: "lighting", price: 69, status: "available", stock: 3, totalStock: 5, image: "images/gear-placeholder.svg" }
      ];

      let filteredInventaris = [...inventory];
      let inventoryCurrentPage = 1;
      const inventoryPerPage = 8;

      // Render inventory table
      function renderInventarisTable() {
        const tbody = document.getElementById('inventory-table-body');
        const start = (inventoryCurrentPage - 1) * inventoryPerPage;
        const end = start + inventoryPerPage;
        const pageItems = filteredInventaris.slice(start, end);

        tbody.innerHTML = pageItems.map(item => `
          <tr class="table-row-hover transition-colors">
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-16 h-16 bg-neutral-800 rounded-lg overflow-hidden border border-neutral-700 flex-shrink-0">
                  <img src="${item.image}" alt="${escapeHtml(item.name)}" class="w-full h-full object-cover" onerror="this.src='images/gear-placeholder.svg'">
                </div>
                <div>
                  <p class="text-sm font-medium text-white">${escapeHtml(item.name)}</p>
                  <p class="text-xs text-neutral-500">${escapeHtml(item.brand)}</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4">
              <span class="badge badge-info">${capitalizeFirst(item.category)}</span>
            </td>
            <td class="px-6 py-4 text-sm font-medium text-white">$${item.price}<span class="text-xs text-neutral-500">/day</span></td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-2">
                <div class="text-sm text-right w-16">
                  <span class="font-medium text-white">${item.stock}</span>
                  <span class="text-neutral-500">/</span>
                  <span class="text-neutral-400">${item.totalStock}</span>
                </div>
                <div class="flex-1 bg-neutral-800 rounded-full h-2">
                  <div class="h-2 rounded-full ${item.stock === 0 ? 'bg-red-500' : item.stock <= item.totalStock * 0.3 ? 'bg-yellow-500' : 'bg-green-500'}" style="width: ${(item.stock / item.totalStock) * 100}%"></div>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 text-right">
              <div class="flex items-center justify-end gap-2">
                <button onclick="editInventaris(${item.id})" class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="Edit">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button onclick="viewInventaris(${item.id})" class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="View">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                </button>
              </div>
            </td>
          </tr>
        `).join('');

        document.getElementById('inventory-shown').textContent = pageItems.length;
        document.getElementById('inventory-total').textContent = filteredInventaris.length;

        renderInventarisPagination();
      }

      // Render pagination
      function renderInventarisPagination() {
        const totalPages = Math.ceil(filteredInventaris.length / inventoryPerPage);
        const container = document.getElementById('inventory-page-numbers');
        const prevBtn = document.getElementById('inventory-prev');
        const nextBtn = document.getElementById('inventory-next');

        container.innerHTML = '';

        for (let i = 1; i <= totalPages; i++) {
          const btn = document.createElement('button');
          btn.className = `px-3 py-2 text-sm font-medium border rounded-lg transition-colors ${i === inventoryCurrentPage ? 'bg-white text-black border-neutral-700' : 'bg-neutral-800 border-neutral-700 text-neutral-300 hover:bg-neutral-700'}`;
          btn.textContent = i;
          btn.addEventListener('click', () => goToInventarisPage(i));
          container.appendChild(btn);
        }

        prevBtn.disabled = inventoryCurrentPage === 1;
        nextBtn.disabled = inventoryCurrentPage === totalPages || totalPages === 0;
      }

      // Go to inventory page
      function goToInventarisPage(page) {
        const totalPages = Math.ceil(filteredInventaris.length / inventoryPerPage);
        if (page < 1 || page > totalPages) return;
        inventoryCurrentPage = page;
        renderInventarisTable();
      }

      // Filter inventory
      function filterInventaris() {
        const searchTerm = document.getElementById('inventory-search').value.toLowerCase();
        const categoryFilter = document.getElementById('category-filter').value;
        filteredInventaris = inventory.filter(item => {
          const matchesSearch = item.name.toLowerCase().includes(searchTerm) || item.brand.toLowerCase().includes(searchTerm);
          const matchesCategory = categoryFilter === '' || item.category === categoryFilter;
          return matchesSearch && matchesCategory;
        });

        inventoryCurrentPage = 1;
        renderInventarisTable();
      }

      // Event listeners for filters
      document.getElementById('inventory-search').addEventListener('input', filterInventaris);
      document.getElementById('category-filter').addEventListener('change', filterInventaris);

      document.getElementById('inventory-prev').addEventListener('click', () => goToInventarisPage(inventoryCurrentPage - 1));
      document.getElementById('inventory-next').addEventListener('click', () => goToInventarisPage(inventoryCurrentPage + 1));

      // Inventaris modal functions (placeholder)
      function openInventarisModal() {
        alert('Add equipment functionality would open here (not implemented in demo)');
      }

      function editInventaris(itemId) {
        alert(`Edit equipment ${itemId} would open here (not implemented in demo)`);
      }

      function viewInventaris(itemId) {
        alert(`View equipment ${itemId} details would open here (not implemented in demo)`);
      }

      // Initialize inventory when section becomes visible
      const originalShowSection4 = showSection;
      showSection = function(sectionId) {
        originalShowSection4(sectionId);
        if (sectionId === 'tools-stock') {
          renderInventarisTable();
        }
      };

      // ============================================
      // BORROWINGS MANAGEMENT
      // ============================================

      // Sample borrowings data (borrowing requests)
      const borrowingsData = [
        { id: "REQ001", customer: "John Doe", equipment: "Sony Alpha A7 IV", startDate: "2026-03-27", endDate: "2026-03-30", days: 3, amount: 297, status: "pending" },
        { id: "REQ002", customer: "Jane Smith", equipment: "Canon EOS R5", startDate: "2026-03-30", endDate: "2026-04-02", days: 3, amount: 387, status: "pending" },
        { id: "REQ003", customer: "Mike Johnson", equipment: "Fujifilm X-T5", startDate: "2026-03-28", endDate: "2026-03-31", days: 3, amount: 237, status: "approved" },
        { id: "REQ004", customer: "Sarah Wilson", equipment: "Sony FE 24-70mm f/2.8 GM", startDate: "2026-03-25", endDate: "2026-03-28", days: 3, amount: 147, status: "approved" },
        { id: "REQ005", customer: "Tom Brown", equipment: "Canon RF 70-200mm f/2.8L IS", startDate: "2026-03-29", endDate: "2026-04-05", days: 7, amount: 413, status: "pending" },
        { id: "REQ006", customer: "Emily Davis", equipment: "Panasonic GH6", startDate: "2026-03-20", endDate: "2026-03-23", days: 3, amount: 267, status: "approved" },
        { id: "REQ007", customer: "Robert Miller", equipment: "Sigma fp L", startDate: "2026-03-26", endDate: "2026-03-29", days: 3, amount: 207, status: "approved" },
        { id: "REQ008", customer: "Lisa Anderson", equipment: "Sony A7 III", startDate: "2026-03-30", endDate: "2026-04-06", days: 7, amount: 623, status: "pending" },
        { id: "REQ009", customer: "David Taylor", equipment: "Canon EOS R6 Mark II", startDate: "2026-03-15", endDate: "2026-03-18", days: 3, amount: 327, status: "approved" },
        { id: "REQ010", customer: "Maria Garcia", equipment: "Fujifilm X-S20", startDate: "2026-03-28", endDate: "2026-04-04", days: 7, amount: 553, status: "rejected" },
        { id: "REQ011", customer: "James Wilson", equipment: "Nikon Z6 II", startDate: "2026-03-22", endDate: "2026-03-25", days: 3, amount: 297, status: "approved" },
        { id: "REQ012", customer: "Jennifer White", equipment: "Sony FE 50mm f/1.4 GM", startDate: "2026-03-29", endDate: "2026-04-01", days: 3, amount: 237, status: "pending" },
        { id: "REQ013", customer: "Chris Martin", equipment: "Canon RF 85mm f/1.2L", startDate: "2026-03-25", endDate: "2026-03-28", days: 3, amount: 297, status: "rejected" },
        { id: "REQ014", customer: "Amanda Lee", equipment: "Nikon Z 70-200mm f/2.8 VR S", startDate: "2026-03-27", endDate: "2026-04-03", days: 7, amount: 623, status: "approved" },
        { id: "REQ015", customer: "Kevin Chen", equipment: "Panasonic Lumix S5 II", startDate: "2026-03-30", endDate: "2026-04-02", days: 3, amount: 297, status: "pending" },
        { id: "REQ016", customer: "Stephanie Brown", equipment: "Sony Alpha A7 IV", startDate: "2026-03-26", endDate: "2026-03-29", days: 3, amount: 297, status: "approved" },
        { id: "REQ017", customer: "Daniel Kim", equipment: "Canon EOS R5", startDate: "2026-03-24", endDate: "2026-03-27", days: 3, amount: 387, status: "approved" },
        { id: "REQ018", customer: "Michelle Rodriguez", equipment: "Fujifilm X-T5", startDate: "2026-03-23", endDate: "2026-03-26", days: 3, amount: 237, status: "approved" },
        { id: "REQ019", customer: "Andrew Taylor", equipment: "Sony FE 24-70mm f/2.8 GM", startDate: "2026-03-22", endDate: "2026-03-25", days: 3, amount: 147, status: "approved" },
        { id: "REQ020", customer: "Olivia Martinez", equipment: "Canon RF 70-200mm f/2.8L IS", startDate: "2026-03-21", endDate: "2026-03-28", days: 7, amount: 413, status: "approved" },
        { id: "REQ021", customer: "Ryan Thomas", equipment: "Panasonic GH6", startDate: "2026-03-20", endDate: "2026-03-23", days: 3, amount: 267, status: "approved" },
        { id: "REQ022", customer: "Sophia Jackson", equipment: "Sigma fp L", startDate: "2026-03-19", endDate: "2026-03-22", days: 3, amount: 207, status: "approved" },
        { id: "REQ023", customer: "Matthew White", equipment: "Sony A7 III", startDate: "2026-03-18", endDate: "2026-03-25", days: 7, amount: 623, status: "approved" },
        { id: "REQ024", customer: "Isabella Harris", equipment: "Canon EOS R6 Mark II", startDate: "2026-03-17", endDate: "2026-03-20", days: 3, amount: 327, status: "approved" },
        { id: "REQ025", customer: "Joshua Clark", equipment: "Fujifilm X-S20", startDate: "2026-03-16", endDate: "2026-03-23", days: 7, amount: 553, status: "rejected" },
        { id: "REQ026", customer: "Mia Lewis", equipment: "Nikon Z6 II", startDate: "2026-03-15", endDate: "2026-03-18", days: 3, amount: 297, status: "approved" },
        { id: "REQ027", customer: "David Walker", equipment: "Sony FE 50mm f/1.4 GM", startDate: "2026-03-14", endDate: "2026-03-17", days: 3, amount: 237, status: "approved" },
        { id: "REQ028", customer: "Charlotte Hall", equipment: "Canon RF 85mm f/1.2L", startDate: "2026-03-13", endDate: "2026-03-16", days: 3, amount: 297, status: "approved" },
        { id: "REQ029", customer: "Joseph Young", equipment: "Nikon Z 70-200mm f/2.8 VR S", startDate: "2026-03-12", endDate: "2026-03-19", days: 7, amount: 623, status: "approved" },
        { id: "REQ030", customer: "Jennifer White", equipment: "Panasonic Lumix S5 II", startDate: "2026-03-11", endDate: "2026-03-14", days: 3, amount: 297, status: "approved" },
        { id: "REQ031", customer: "Chris Martin", equipment: "Sony Alpha A7 IV", startDate: "2026-03-10", endDate: "2026-03-13", days: 3, amount: 297, status: "approved" },
        { id: "REQ032", customer: "Amanda Lee", equipment: "Canon EOS R5", startDate: "2026-03-09", endDate: "2026-03-12", days: 3, amount: 387, status: "approved" },
        { id: "REQ033", customer: "Kevin Chen", equipment: "Fujifilm X-T5", startDate: "2026-03-08", endDate: "2026-03-11", days: 3, amount: 237, status: "approved" },
        { id: "REQ034", customer: "Stephanie Brown", equipment: "Sony FE 24-70mm f/2.8 GM", startDate: "2026-03-07", endDate: "2026-03-10", days: 3, amount: 147, status: "approved" },
        { id: "REQ035", customer: "Daniel Kim", equipment: "Canon RF 70-200mm f/2.8L IS", startDate: "2026-03-06", endDate: "2026-03-13", days: 7, amount: 413, status: "approved" },
        { id: "REQ036", customer: "Michelle Rodriguez", equipment: "Panasonic GH6", startDate: "2026-03-05", endDate: "2026-03-08", days: 3, amount: 267, status: "approved" },
        { id: "REQ037", customer: "Andrew Taylor", equipment: "Sigma fp L", startDate: "2026-03-04", endDate: "2026-03-07", days: 3, amount: 207, status: "approved" },
        { id: "REQ038", customer: "Olivia Martinez", equipment: "Sony A7 III", startDate: "2026-03-03", endDate: "2026-03-10", days: 7, amount: 623, status: "approved" },
        { id: "REQ039", customer: "Ryan Thomas", equipment: "Canon EOS R6 Mark II", startDate: "2026-03-02", endDate: "2026-03-05", days: 3, amount: 327, status: "approved" },
        { id: "REQ040", customer: "Sophia Jackson", equipment: "Fujifilm X-S20", startDate: "2026-03-01", endDate: "2026-03-08", days: 7, amount: 553, status: "rejected" },
        { id: "REQ041", customer: "Matthew White", equipment: "Nikon Z6 II", startDate: "2026-02-28", endDate: "2026-03-02", days: 3, amount: 297, status: "approved" },
        { id: "REQ042", customer: "Isabella Harris", equipment: "Sony FE 50mm f/1.4 GM", startDate: "2026-02-27", endDate: "2026-03-01", days: 3, amount: 237, status: "approved" },
        { id: "REQ043", customer: "Joshua Clark", equipment: "Canon RF 85mm f/1.2L", startDate: "2026-02-26", endDate: "2026-02-29", days: 3, amount: 297, status: "approved" },
        { id: "REQ044", customer: "Mia Lewis", equipment: "Nikon Z 70-200mm f/2.8 VR S", startDate: "2026-02-25", endDate: "2026-03-03", days: 7, amount: 623, status: "approved" },
        { id: "REQ045", customer: "David Walker", equipment: "Panasonic Lumix S5 II", startDate: "2026-02-24", endDate: "2026-02-27", days: 3, amount: 297, status: "approved" },
        { id: "REQ046", customer: "Charlotte Hall", equipment: "Sony Alpha A7 IV", startDate: "2026-02-23", endDate: "2026-02-26", days: 3, amount: 297, status: "approved" },
        { id: "REQ047", customer: "Joseph Young", equipment: "Canon EOS R5", startDate: "2026-02-22", endDate: "2026-02-25", days: 3, amount: 387, status: "approved" },
        { id: "REQ048", customer: "Jennifer White", equipment: "Fujifilm X-T5", startDate: "2026-02-21", endDate: "2026-02-24", days: 3, amount: 237, status: "approved" },
        { id: "REQ049", customer: "Chris Martin", equipment: "Sony FE 24-70mm f/2.8 GM", startDate: "2026-02-20", endDate: "2026-02-23", days: 3, amount: 147, status: "approved" },
        { id: "REQ050", customer: "Amanda Lee", equipment: "Canon RF 70-200mm f/2.8L IS", startDate: "2026-02-19", endDate: "2026-02-26", days: 7, amount: 413, status: "approved" }
      ];

      let filteredPeminjaman = [...borrowingsData];
      let borrowingsCurrentPage = 1;
      const borrowingsPerPage = 8;

      // Render borrowings table
      function renderPeminjamanTable() {
        const tbody = document.getElementById('borrowings-table-body');
        const start = (borrowingsCurrentPage - 1) * borrowingsPerPage;
        const end = start + borrowingsPerPage;
        const pageItems = filteredPeminjaman.slice(start, end);

        tbody.innerHTML = pageItems.map(trx => `
          <tr class="table-row-hover transition-colors">
            <td class="px-6 py-4">
              <span class="text-sm font-mono font-medium text-white">${trx.id}</span>
            </td>
            <td class="px-6 py-4">
              <div>
                <p class="text-sm font-medium text-white">${trx.customer}</p>
              </div>
            </td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-neutral-800 rounded overflow-hidden flex-shrink-0">
                  <img src="images/gear-placeholder.svg" alt="${escapeHtml(trx.equipment)}" class="w-full h-full object-cover">
                </div>
                <span class="text-sm text-neutral-300 truncate max-w-[150px]">${trx.equipment}</span>
              </div>
            </td>
            <td class="px-6 py-4">
              <div class="text-sm">
                <p class="text-neutral-300">${formatDate(trx.startDate)} - ${formatDate(trx.endDate)}</p>
                <p class="text-xs text-neutral-500">${trx.days} day${trx.days > 1 ? 's' : ''}</p>
              </div>
            </td>
            <td class="px-6 py-4 text-sm font-semibold text-white">$${trx.amount}</td>
            <td class="px-6 py-4">
              <span class="badge ${getPeminjamanStatusBadgeClass(trx.status)}">${capitalizeFirst(trx.status)}</span>
            </td>
            <td class="px-6 py-4 text-right">
              <div class="flex items-center justify-end gap-2">
                <button onclick="viewPeminjaman('${trx.id}')" class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="Lihat Detail">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                </button>
                <button onclick="editPeminjaman('${trx.id}')" class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="Edit">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
                <button onclick="convertToPengembalian('${trx.id}')" class="p-2 text-neutral-400 hover:text-green-400 hover:bg-neutral-800 rounded transition-colors" title="Convert to Return">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                  </svg>
                </button>
              </div>
            </td>
          </tr>
        `).join('');

        document.getElementById('borrowings-shown').textContent = pageItems.length;
        document.getElementById('borrowings-total').textContent = filteredPeminjaman.length;

        renderPeminjamanPagination();
      }

      // Get borrowings status badge class
      function getPeminjamanStatusBadgeClass(status) {
        switch(status) {
          case 'approved': return 'badge-success';
          case 'pending': return 'badge-warning';
          case 'rejected': return 'badge-danger';
          default: return 'badge-info';
        }
      }

      // Render pagination
      function renderPeminjamanPagination() {
        const totalPages = Math.ceil(filteredPeminjaman.length / borrowingsPerPage);
        const container = document.getElementById('borrowings-page-numbers');
        const prevBtn = document.getElementById('borrowings-prev');
        const nextBtn = document.getElementById('borrowings-next');

        container.innerHTML = '';

        for (let i = 1; i <= totalPages; i++) {
          const btn = document.createElement('button');
          btn.className = `px-3 py-2 text-sm font-medium border rounded-lg transition-colors ${i === borrowingsCurrentPage ? 'bg-white text-black border-neutral-700' : 'bg-neutral-800 border-neutral-700 text-neutral-300 hover:bg-neutral-700'}`;
          btn.textContent = i;
          btn.addEventListener('click', () => goToPeminjamanPage(i));
          container.appendChild(btn);
        }

        prevBtn.disabled = borrowingsCurrentPage === 1;
        nextBtn.disabled = borrowingsCurrentPage === totalPages || totalPages === 0;
      }

      // Go to borrowings page
      function goToPeminjamanPage(page) {
        const totalPages = Math.ceil(filteredPeminjaman.length / borrowingsPerPage);
        if (page < 1 || page > totalPages) return;
        borrowingsCurrentPage = page;
        renderPeminjamanTable();
      }

      // Filter borrowings
      function filterPeminjaman() {
        const searchTerm = document.getElementById('borrowings-search').value.toLowerCase();
        const statusFilter = document.getElementById('borrowings-status-filter').value;
        const dateFilter = document.getElementById('borrowings-date-filter').value;

        filteredPeminjaman = borrowingsData.filter(trx => {
          const matchesSearch = trx.id.toLowerCase().includes(searchTerm) ||
                               trx.customer.toLowerCase().includes(searchTerm) ||
                               trx.equipment.toLowerCase().includes(searchTerm);
          const matchesStatus = statusFilter === '' || trx.status === statusFilter;
          
          // Date filtering
          let matchesDate = true;
          if (dateFilter) {
            const trxDate = new Date(trx.startDate);
            const now = new Date();
            const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            
            switch(dateFilter) {
              case 'today':
                matchesDate = trxDate >= today && trxDate < new Date(today.getTime() + 24 * 60 * 60 * 1000);
                break;
              case 'week':
                const weekFromNow = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000);
                matchesDate = trxDate >= today && trxDate < weekFromNow;
                break;
              case 'month':
                matchesDate = trxDate.getMonth() === now.getMonth() && trxDate.getFullYear() === now.getFullYear();
                break;
            }
          }
          
          return matchesSearch && matchesStatus && matchesDate;
        });

        borrowingsCurrentPage = 1;
        renderPeminjamanTable();
      }

      // Event listeners for borrowings filters
      document.getElementById('borrowings-search').addEventListener('input', filterPeminjaman);
      document.getElementById('borrowings-status-filter').addEventListener('change', filterPeminjaman);
      document.getElementById('borrowings-date-filter').addEventListener('change', filterPeminjaman);

      document.getElementById('borrowings-prev').addEventListener('click', () => goToPeminjamanPage(borrowingsCurrentPage - 1));
      document.getElementById('borrowings-next').addEventListener('click', () => goToPeminjamanPage(borrowingsCurrentPage + 1));

      // Peminjaman actions
      function viewPeminjaman(trxId) {
        const trx = borrowingsData.find(t => t.id === trxId);
        if (trx) {
          alert(`Borrowing Details:\n\nID: ${trx.id}\nCustomer: ${trx.customer}\nEquipment: ${trx.equipment}\nBorrowing Period: ${formatDate(trx.startDate)} - ${formatDate(trx.endDate)}\nDays: ${trx.days}\nAmount: $${trx.amount}\nStatus: ${capitalizeFirst(trx.status)}`);
        }
      }

      function editPeminjaman(trxId) {
        openTransactionModal(trxId);
      }

      function convertToPengembalian(trxId) {
        const trx = borrowingsData.find(t => t.id === trxId);
        if (trx && confirm(`Convert this borrowing to return for ${trx.customer}?`)) {
          // In a real app, this would create a return record
          alert(`Borrowing ${trxId} converted to return. Return ID would be generated.`);
        }
      }

      // ============================================
      // RETURNS MANAGEMENT
      // ============================================

      // Sample returns data
      const returnsData = [
        { id: "RET001", customer: "John Doe", equipment: "Sony Alpha A7 IV", returnDate: "2026-03-30", condition: "excellent", status: "returned", notes: "Equipment returned in excellent condition" },
        { id: "RET002", customer: "Jane Smith", equipment: "Canon EOS R5", returnDate: "2026-03-29", condition: "good", status: "returned", notes: "Minor wear on grip" },
        { id: "RET003", customer: "Mike Johnson", equipment: "Fujifilm X-T5", returnDate: "2026-03-31", condition: "excellent", status: "pending", notes: "Awaiting return" },
        { id: "RET004", customer: "Sarah Wilson", equipment: "Sony FE 24-70mm f/2.8 GM", returnDate: "2026-03-28", condition: "good", status: "returned", notes: "Lens in good condition" },
        { id: "RET005", customer: "Tom Brown", equipment: "Canon RF 70-200mm f/2.8L IS", returnDate: "2026-04-05", condition: "fair", status: "overdue", notes: "Overdue by 2 days" },
        { id: "RET006", customer: "Emily Davis", equipment: "Panasonic GH6", returnDate: "2026-03-23", condition: "excellent", status: "returned", notes: "Perfect condition" },
        { id: "RET007", customer: "Robert Miller", equipment: "Sigma fp L", returnDate: "2026-03-29", condition: "good", status: "returned", notes: "Normal wear" },
        { id: "RET008", customer: "Lisa Anderson", equipment: "Sony A7 III", returnDate: "2026-04-06", condition: "fair", status: "overdue", notes: "Overdue by 1 day" },
        { id: "RET009", customer: "David Taylor", equipment: "Canon EOS R6 Mark II", returnDate: "2026-03-18", condition: "excellent", status: "returned", notes: "Flawless" },
        { id: "RET010", customer: "Maria Garcia", equipment: "Fujifilm X-S20", returnDate: "2026-04-04", condition: "damaged", status: "damaged", notes: "Scratched on bottom plate" },
        { id: "RET011", customer: "James Wilson", equipment: "Nikon Z6 II", returnDate: "2026-03-25", condition: "excellent", status: "returned", notes: "Like new" },
        { id: "RET012", customer: "Jennifer White", equipment: "Sony FE 50mm f/1.4 GM", returnDate: "2026-04-01", condition: "good", status: "pending", notes: "Awaiting return" },
        { id: "RET013", customer: "Chris Martin", equipment: "Canon RF 85mm f/1.2L", returnDate: "2026-03-28", condition: "poor", status: "damaged", notes: "Front element scratch" },
        { id: "RET014", customer: "Amanda Lee", equipment: "Nikon Z 70-200mm f/2.8 VR S", returnDate: "2026-04-03", condition: "good", status: "returned", notes: "Some dust inside" },
        { id: "RET015", customer: "Kevin Chen", equipment: "Panasonic Lumix S5 II", returnDate: "2026-04-02", condition: "excellent", status: "returned", notes: "Perfect" },
        { id: "RET016", customer: "Stephanie Brown", equipment: "Sony Alpha A7 IV", returnDate: "2026-03-29", condition: "good", status: "returned", notes: "Battery door slightly loose" },
        { id: "RET017", customer: "Daniel Kim", equipment: "Canon EOS R5", returnDate: "2026-03-27", condition: "excellent", status: "returned", notes: "No issues" },
        { id: "RET018", customer: "Michelle Rodriguez", equipment: "Fujifilm X-T5", returnDate: "2026-03-26", condition: "fair", status: "returned", notes: "Paint worn on edges" },
        { id: "RET019", customer: "Andrew Taylor", equipment: "Sony FE 24-70mm f/2.8 GM", returnDate: "2026-03-25", condition: "excellent", status: "returned", notes: "Immaculate" },
        { id: "RET020", customer: "Olivia Martinez", equipment: "Canon RF 70-200mm f/2.8L IS", returnDate: "2026-03-28", condition: "good", status: "returned", notes: "Normal use" },
        { id: "RET021", customer: "Ryan Thomas", equipment: "Panasonic GH6", returnDate: "2026-03-23", condition: "excellent", status: "returned", notes: "All accessories included" },
        { id: "RET022", customer: "Sophia Jackson", equipment: "Sigma fp L", returnDate: "2026-03-22", condition: "good", status: "returned", notes: "Minor scuff on base" },
        { id: "RET023", customer: "Matthew White", equipment: "Sony A7 III", returnDate: "2026-03-25", condition: "fair", status: "returned", notes: "Sensor cleaning needed" },
        { id: "RET024", customer: "Isabella Harris", equipment: "Canon EOS R6 Mark II", returnDate: "2026-03-20", condition: "excellent", status: "returned", notes: "Perfect condition" },
        { id: "RET025", customer: "Joshua Clark", equipment: "Fujifilm X-S20", returnDate: "2026-03-23", condition: "damaged", status: "damaged", notes: "LCD screen cracked" },
        { id: "RET026", customer: "Mia Lewis", equipment: "Nikon Z6 II", returnDate: "2026-03-18", condition: "excellent", status: "returned", notes: "Flawless" },
        { id: "RET027", customer: "David Walker", equipment: "Sony FE 50mm f/1.4 GM", returnDate: "2026-03-17", condition: "good", status: "returned", notes: "Hood scratched" },
        { id: "RET028", customer: "Charlotte Hall", equipment: "Canon RF 85mm f/1.2L", returnDate: "2026-03-16", condition: "excellent", status: "returned", notes: "Pristine" },
        { id: "RET029", customer: "Joseph Young", equipment: "Nikon Z 70-200mm f/2.8 VR S", returnDate: "2026-03-19", condition: "good", status: "returned", notes: "Some dust on exterior" },
        { id: "RET030", customer: "Jennifer White", equipment: "Panasonic Lumix S5 II", returnDate: "2026-03-14", condition: "excellent", status: "returned", notes: "Perfect" },
        { id: "RET031", customer: "Chris Martin", equipment: "Sony Alpha A7 IV", returnDate: "2026-03-13", condition: "good", status: "returned", notes: "Normal wear" },
        { id: "RET032", customer: "Amanda Lee", equipment: "Canon EOS R5", returnDate: "2026-03-12", condition: "excellent", status: "returned", notes: "Like new" },
        { id: "RET033", customer: "Kevin Chen", equipment: "Fujifilm X-T5", returnDate: "2026-03-11", condition: "fair", status: "returned", notes: "Battery not holding charge" },
        { id: "RET034", customer: "Stephanie Brown", equipment: "Sony FE 24-70mm f/2.8 GM", returnDate: "2026-03-10", condition: "excellent", status: "returned", notes: "No issues" },
        { id: "RET035", customer: "Daniel Kim", equipment: "Canon RF 70-200mm f/2.8L IS", returnDate: "2026-03-13", condition: "good", status: "returned", notes: "Minor wear" },
        { id: "RET036", customer: "Michelle Rodriguez", equipment: "Panasonic GH6", returnDate: "2026-03-08", condition: "excellent", status: "returned", notes: "All good" },
        { id: "RET037", customer: "Andrew Taylor", equipment: "Sigma fp L", returnDate: "2026-03-07", condition: "good", status: "returned", notes: "Small dent on corner" },
        { id: "RET038", customer: "Olivia Martinez", equipment: "Sony A7 III", returnDate: "2026-03-10", condition: "excellent", status: "returned", notes: "Perfect" },
        { id: "RET039", customer: "Ryan Thomas", equipment: "Canon EOS R6 Mark II", returnDate: "2026-03-05", condition: "fair", status: "returned", notes: "Needs sensor cleaning" },
        { id: "RET040", customer: "Sophia Jackson", equipment: "Fujifilm X-S20", returnDate: "2026-03-08", condition: "damaged", status: "damaged", notes: "Broken LCD" },
        { id: "RET041", customer: "Matthew White", equipment: "Nikon Z6 II", returnDate: "2026-03-02", condition: "excellent", status: "returned", notes: "No issues" },
        { id: "RET042", customer: "Isabella Harris", equipment: "Sony FE 50mm f/1.4 GM", returnDate: "2026-03-01", condition: "good", status: "returned", notes: "Minor front element scratch" },
        { id: "RET043", customer: "Joshua Clark", equipment: "Canon RF 85mm f/1.2L", returnDate: "2026-02-29", condition: "excellent", status: "returned", notes: "Pristine" },
        { id: "RET044", customer: "Mia Lewis", equipment: "Nikon Z 70-200mm f/2.8 VR S", returnDate: "2026-03-03", condition: "good", status: "returned", notes: "Normal wear" },
        { id: "RET045", customer: "David Walker", equipment: "Panasonic Lumix S5 II", returnDate: "2026-02-27", condition: "excellent", status: "returned", notes: "Perfect" },
        { id: "RET046", customer: "Charlotte Hall", equipment: "Sony Alpha A7 IV", returnDate: "2026-02-26", condition: "good", status: "returned", notes: "Minor scuff" },
        { id: "RET047", customer: "Joseph Young", equipment: "Canon EOS R5", returnDate: "2026-02-25", condition: "excellent", status: "returned", notes: "Flawless" },
        { id: "RET048", customer: "Jennifer White", equipment: "Fujifilm X-T5", returnDate: "2026-02-24", condition: "fair", status: "returned", notes: "Needs cleaning" },
        { id: "RET049", customer: "Chris Martin", equipment: "Sony FE 24-70mm f/2.8 GM", returnDate: "2026-02-23", condition: "excellent", status: "returned", notes: "No issues" },
        { id: "RET050", customer: "Amanda Lee", equipment: "Canon RF 70-200mm f/2.8L IS", returnDate: "2026-02-26", condition: "good", status: "returned", notes: "Some dust inside" }
      ];

      let filteredPengembalian = [...returnsData];
      let returnsCurrentPage = 1;
      const returnsPerPage = 8;

      // Render returns table
      function renderPengembalianTable() {
        const tbody = document.getElementById('returns-table-body');
        const start = (returnsCurrentPage - 1) * returnsPerPage;
        const end = start + returnsPerPage;
        const pageItems = filteredPengembalian.slice(start, end);

        tbody.innerHTML = pageItems.map(trx => `
          <tr class="table-row-hover transition-colors">
            <td class="px-6 py-4">
              <span class="text-sm font-mono font-medium text-white">${trx.id}</span>
            </td>
            <td class="px-6 py-4">
              <div>
                <p class="text-sm font-medium text-white">${trx.customer}</p>
              </div>
            </td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-neutral-800 rounded overflow-hidden flex-shrink-0">
                  <img src="images/gear-placeholder.svg" alt="${escapeHtml(trx.equipment)}" class="w-full h-full object-cover">
                </div>
                <span class="text-sm text-neutral-300 truncate max-w-[150px]">${trx.equipment}</span>
              </div>
            </td>
            <td class="px-6 py-4 text-sm text-neutral-300">${formatDate(trx.returnDate)}</td>
            <td class="px-6 py-4">
              <span class="badge ${getPengembalianStatusBadgeClass(trx.status)}">${capitalizeFirst(trx.status)}</span>
            </td>
            <td class="px-6 py-4 text-right">
              <div class="flex items-center justify-end gap-2">
                <button onclick="viewPengembalian('${trx.id}')" class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="Lihat Detail">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                </button>
                <button onclick="editPengembalian('${trx.id}')" class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="Edit">
                  <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                  </svg>
                </button>
              </div>
            </td>
          </tr>
        `).join('');

        document.getElementById('returns-shown').textContent = pageItems.length;
        document.getElementById('returns-total').textContent = filteredPengembalian.length;

        renderPengembalianPagination();
      }

      // Get condition badge class
      function getConditionBadgeClass(condition) {
        switch(condition) {
          case 'excellent': return 'badge-success';
          case 'good': return 'badge-info';
          case 'fair': return 'badge-warning';
          case 'poor': return 'badge-danger';
          case 'damaged': return 'badge-danger';
          default: return 'badge-info';
        }
      }

      // Get returns status badge class
      function getPengembalianStatusBadgeClass(status) {
        switch(status) {
          case 'returned': return 'badge-success';
          case 'pending': return 'badge-warning';
          case 'overdue': return 'badge-danger';
          case 'damaged': return 'badge-danger';
          default: return 'badge-info';
        }
      }

      // Render pagination
      function renderPengembalianPagination() {
        const totalPages = Math.ceil(filteredPengembalian.length / returnsPerPage);
        const container = document.getElementById('returns-page-numbers');
        const prevBtn = document.getElementById('returns-prev');
        const nextBtn = document.getElementById('returns-next');

        container.innerHTML = '';

        for (let i = 1; i <= totalPages; i++) {
          const btn = document.createElement('button');
          btn.className = `px-3 py-2 text-sm font-medium border rounded-lg transition-colors ${i === returnsCurrentPage ? 'bg-white text-black border-neutral-700' : 'bg-neutral-800 border-neutral-700 text-neutral-300 hover:bg-neutral-700'}`;
          btn.textContent = i;
          btn.addEventListener('click', () => goToPengembalianPage(i));
          container.appendChild(btn);
        }

        prevBtn.disabled = returnsCurrentPage === 1;
        nextBtn.disabled = returnsCurrentPage === totalPages || totalPages === 0;
      }

      // Go to returns page
      function goToPengembalianPage(page) {
        const totalPages = Math.ceil(filteredPengembalian.length / returnsPerPage);
        if (page < 1 || page > totalPages) return;
        returnsCurrentPage = page;
        renderPengembalianTable();
      }

      // Filter returns
      function filterPengembalian() {
        const searchTerm = document.getElementById('returns-search').value.toLowerCase();
        const statusFilter = document.getElementById('returns-status-filter').value;

        filteredPengembalian = returnsData.filter(trx => {
          const matchesSearch = trx.id.toLowerCase().includes(searchTerm) ||
                               trx.customer.toLowerCase().includes(searchTerm) ||
                               trx.equipment.toLowerCase().includes(searchTerm);
          const matchesStatus = statusFilter === '' || trx.status === statusFilter;
          return matchesSearch && matchesStatus;
        });

        returnsCurrentPage = 1;
        renderPengembalianTable();
      }

      // Event listeners for returns filters
      document.getElementById('returns-search').addEventListener('input', filterPengembalian);
      document.getElementById('returns-status-filter').addEventListener('change', filterPengembalian);

      document.getElementById('returns-prev').addEventListener('click', () => goToPengembalianPage(returnsCurrentPage - 1));
      document.getElementById('returns-next').addEventListener('click', () => goToPengembalianPage(returnsCurrentPage + 1));

      // Pengembalian actions
      function viewPengembalian(trxId) {
        const trx = returnsData.find(t => t.id === trxId);
        if (trx) {
          alert(`Return Details:\n\nID: ${trx.id}\nCustomer: ${trx.customer}\nEquipment: ${trx.equipment}\nReturn Date: ${formatDate(trx.returnDate)}\nStatus: ${capitalizeFirst(trx.status)}\nNotes: ${trx.notes}`);
        }
      }

      function editPengembalian(trxId) {
        alert(`Edit return ${trxId} would open here (not implemented in demo)`);
      }

      // Initialize borrowings and returns when sections become visible
      const originalShowSection5 = showSection;
      showSection = function(sectionId) {
        originalShowSection5(sectionId);
        if (sectionId === 'borrowings') {
          renderPeminjamanTable();
        } else if (sectionId === 'returns') {
          renderPengembalianTable();
        }
      };

      // ============================================
      // ACTIVITY LOG
      // ============================================

      // Sample activity data (50 activities)
      const activities = [
        { id: 1, type: "transaction", user: "John Doe", action: "Created rental order", target: "Sony Alpha A7 IV", details: "3-day rental, $297", timestamp: "2026-03-30 14:30:00", icon: "shopping-cart", color: "blue" },
        { id: 2, type: "user", user: "Admin", action: "Created new user", target: "Sarah Wilson", details: "Role: User, Status: Menunggu", timestamp: "2026-03-30 13:15:00", icon: "user-plus", color: "green" },
        { id: 3, type: "inventory", user: "System", action: "Stock updated", target: "Canon EOS R5", details: "Quantity changed: 4 → 3", timestamp: "2026-03-30 12:00:00", icon: "package", color: "purple" },
        { id: 4, type: "transaction", user: "Jane Smith", action: "Selesai rental", target: "Fujifilm X-T5", details: "Returned in good condition", timestamp: "2026-03-30 10:45:00", icon: "check-circle", color: "green" },
        { id: 5, type: "security", user: "System", action: "Login detected", target: "Admin User", details: "IP: 192.168.1.100", timestamp: "2026-03-30 09:30:00", icon: "shield", color: "yellow" },
        { id: 6, type: "transaction", user: "Mike Johnson", action: "Created rental order", target: "Sony FE 24-70mm f/2.8 GM", details: "5-day rental, $245", timestamp: "2026-03-29 16:20:00", icon: "shopping-cart", color: "blue" },
        { id: 7, type: "inventory", user: "Staff", action: "Equipment maintenance", target: "Nikon Z8", details: "Status changed to maintenance", timestamp: "2026-03-29 14:10:00", icon: "wrench", color: "orange" },
        { id: 8, type: "user", user: "Admin", action: "Updated user role", target: "Tom Brown", details: "Role changed: staff → user", timestamp: "2026-03-29 11:00:00", icon: "user", color: "purple" },
        { id: 9, type: "transaction", user: "Emily Davis", action: "Cancelled rental", target: "Panasonic GH6", details: "Reason: Schedule conflict", timestamp: "2026-03-29 09:45:00", icon: "x-circle", color: "red" },
        { id: 10, type: "system", user: "System", action: "Backup completed", target: "Database", details: "Daily backup successful", timestamp: "2026-03-28 23:00:00", icon: "database", color: "indigo" },
        { id: 11, type: "transaction", user: "Robert Miller", action: "Created rental order", target: "Sigma fp L", details: "4-day rental, $276", timestamp: "2026-03-28 17:30:00", icon: "shopping-cart", color: "blue" },
        { id: 12, type: "inventory", user: "System", action: "Low stock alert", target: "Fujifilm GFX100 II", details: "Only 0/3 units available", timestamp: "2026-03-28 15:00:00", icon: "alert", color: "red" },
        { id: 13, type: "user", user: "Admin", action: "Approved user", target: "Lisa Anderson", details: "Account activated", timestamp: "2026-03-28 12:20:00", icon: "user-check", color: "green" },
        { id: 14, type: "security", user: "System", action: "Failed login attempt", target: "Unknown", details: "IP: 10.0.0.50 - Blocked", timestamp: "2026-03-28 10:15:00", icon: "shield", color: "red" },
        { id: 15, type: "transaction", user: "David Taylor", action: "Selesai rental", target: "Canon EOS R6 Mark II", details: "Returned with minor scratch", timestamp: "2026-03-27 18:00:00", icon: "check-circle", color: "green" },
        { id: 16, type: "transaction", user: "Maria Garcia", action: "Created rental order", target: "Sony Alpha A7 IV", details: "2-day rental, $198", timestamp: "2026-03-27 15:30:00", icon: "shopping-cart", color: "blue" },
        { id: 17, type: "inventory", user: "Staff", action: "Added new equipment", target: "Canon EOS R7", details: "5 units added to inventory", timestamp: "2026-03-27 13:00:00", icon: "package", color: "purple" },
        { id: 18, type: "user", user: "Admin", action: "Updated user status", target: "Jennifer White", details: "Status changed to active", timestamp: "2026-03-27 10:30:00", icon: "user", color: "purple" },
        { id: 19, type: "transaction", user: "James Wilson", action: "Selesai rental", target: "Nikon Z6 II", details: "Returned in excellent condition", timestamp: "2026-03-26 16:45:00", icon: "check-circle", color: "green" },
        { id: 20, type: "security", user: "System", action: "Login detected", target: "Staff User", details: "IP: 192.168.1.105", timestamp: "2026-03-26 09:15:00", icon: "shield", color: "yellow" },
        { id: 21, type: "transaction", user: "Chris Martin", action: "Created rental order", target: "Canon RF 85mm f/1.2L", details: "3-day rental, $297", timestamp: "2026-03-25 14:20:00", icon: "shopping-cart", color: "blue" },
        { id: 22, type: "inventory", user: "System", action: "Stock updated", target: "Sony FE 50mm f/1.4 GM", details: "Quantity changed: 12 → 10", timestamp: "2026-03-25 11:00:00", icon: "package", color: "purple" },
        { id: 23, type: "user", user: "Admin", action: "Created new user", target: "Amanda Lee", details: "Role: User, Status: Menunggu", timestamp: "2026-03-25 09:45:00", icon: "user-plus", color: "green" },
        { id: 24, type: "transaction", user: "Kevin Chen", action: "Cancelled rental", target: "Panasonic Lumix S5 II", details: "Reason: Equipment unavailable", timestamp: "2026-03-24 16:30:00", icon: "x-circle", color: "red" },
        { id: 25, type: "system", user: "System", action: "Backup completed", target: "Database", details: "Daily backup successful", timestamp: "2026-03-24 23:00:00", icon: "database", color: "indigo" },
        { id: 26, type: "transaction", user: "Stephanie Brown", action: "Selesai rental", target: "Sigma fp L", details: "Returned with accessories", timestamp: "2026-03-24 14:15:00", icon: "check-circle", color: "green" },
        { id: 27, type: "inventory", user: "Staff", action: "Equipment maintenance", target: "Fujifilm X-S20", details: "Sensor cleaning completed", timestamp: "2026-03-24 10:30:00", icon: "wrench", color: "orange" },
        { id: 28, type: "security", user: "System", action: "Failed login attempt", target: "Unknown", details: "IP: 10.0.0.62 - Blocked", timestamp: "2026-03-23 22:45:00", icon: "shield", color: "red" },
        { id: 29, type: "user", user: "Admin", action: "Updated user role", target: "Daniel Kim", details: "Role changed: user → staff", timestamp: "2026-03-23 15:20:00", icon: "user", color: "purple" },
        { id: 30, type: "transaction", user: "Michelle Rodriguez", action: "Created rental order", target: "Canon EOS R5", details: "5-day rental, $645", timestamp: "2026-03-23 12:00:00", icon: "shopping-cart", color: "blue" },
        { id: 31, type: "inventory", user: "System", action: "Low stock alert", target: "Nikon Z8", details: "Only 0/4 units available", timestamp: "2026-03-22 16:00:00", icon: "alert", color: "red" },
        { id: 32, type: "transaction", user: "Andrew Taylor", action: "Selesai rental", target: "Sony A7 III", details: "Returned with minor scuff", timestamp: "2026-03-22 13:30:00", icon: "check-circle", color: "green" },
        { id: 33, type: "user", user: "Admin", action: "Approved user", target: "Olivia Martinez", details: "Account activated", timestamp: "2026-03-22 10:15:00", icon: "user-check", color: "green" },
        { id: 34, type: "security", user: "System", action: "Login detected", target: "Admin User", details: "IP: 192.168.1.100", timestamp: "2026-03-21 08:30:00", icon: "shield", color: "yellow" },
        { id: 35, type: "transaction", user: "Ryan Thomas", action: "Created rental order", target: "Fujifilm X-T5", details: "4-day rental, $316", timestamp: "2026-03-20 17:45:00", icon: "shopping-cart", color: "blue" },
        { id: 36, type: "inventory", user: "Staff", action: "Added new equipment", target: "Sony ZV-E10", details: "8 units added to inventory", timestamp: "2026-03-20 14:00:00", icon: "package", color: "purple" },
        { id: 37, type: "transaction", user: "Sophia Jackson", action: "Cancelled rental", target: "Canon RF 70-200mm f/2.8L IS", details: "Reason: Change of plans", timestamp: "2026-03-20 09:20:00", icon: "x-circle", color: "red" },
        { id: 38, type: "system", user: "System", action: "Backup completed", target: "Database", details: "Daily backup successful", timestamp: "2026-03-19 23:00:00", icon: "database", color: "indigo" },
        { id: 39, type: "transaction", user: "Matthew White", action: "Selesai rental", target: "Panasonic GH6", details: "Returned in good condition", timestamp: "2026-03-19 16:00:00", icon: "check-circle", color: "green" },
        { id: 40, type: "inventory", user: "System", action: "Stock updated", target: "Sigma 18-35mm f/1.8", details: "Quantity changed: 9 → 7", timestamp: "2026-03-19 11:30:00", icon: "package", color: "purple" },
        { id: 41, type: "user", user: "Admin", action: "Created new user", target: "Isabella Harris", details: "Role: User, Status: Active", timestamp: "2026-03-19 09:00:00", icon: "user-plus", color: "green" },
        { id: 42, type: "security", user: "System", action: "Failed login attempt", target: "Unknown", details: "IP: 10.0.0.75 - Blocked", timestamp: "2026-03-18 21:15:00", icon: "shield", color: "red" },
        { id: 43, type: "transaction", user: "Joshua Clark", action: "Created rental order", target: "Nikon Z6 II", details: "3-day rental, $297", timestamp: "2026-03-18 15:45:00", icon: "shopping-cart", color: "blue" },
        { id: 44, type: "inventory", user: "Staff", action: "Equipment maintenance", target: "Canon EOS R6 Mark II", details: "Firmware update", timestamp: "2026-03-18 12:00:00", icon: "wrench", color: "orange" },
        { id: 45, type: "user", user: "Admin", action: "Updated user status", target: "Mia Lewis", details: "Status changed to inactive", timestamp: "2026-03-18 10:30:00", icon: "user", color: "purple" },
        { id: 46, type: "transaction", user: "David Walker", action: "Selesai rental", target: "Sony FE 50mm f/1.4 GM", details: "Returned with case", timestamp: "2026-03-17 18:00:00", icon: "check-circle", color: "green" },
        { id: 47, type: "transaction", user: "Charlotte Hall", action: "Created rental order", target: "Canon RF 85mm f/1.2L", details: "2-day rental, $198", timestamp: "2026-03-17 14:20:00", icon: "shopping-cart", color: "blue" },
        { id: 48, type: "inventory", user: "System", action: "Low stock alert", target: "Panasonic GH6", details: "Only 1/7 units available", timestamp: "2026-03-17 10:00:00", icon: "alert", color: "red" },
        { id: 49, type: "user", user: "Admin", action: "Approved user", target: "Joseph Young", details: "Account activated", timestamp: "2026-03-16 12:30:00", icon: "user-check", color: "green" },
        { id: 50, type: "transaction", user: "Jennifer White", action: "Selesai rental", target: "Sigma fp L", details: "Returned in perfect condition", timestamp: "2026-03-16 09:45:00", icon: "check-circle", color: "green" }
      ];

      let filteredActivities = [...activities];
      let activitiesCurrentPage = 1;
      const activitiesPerPage = 10;

      // Activity icons
      const activityIcons = {
        'shopping-cart': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg>',
        'user-plus': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" /></svg>',
        'package': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>',
        'check-circle': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>',
        'shield': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>',
        'wrench': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>',
        'user': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>',
        'x-circle': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>',
        'database': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4" /></svg>',
        'alert': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',
        'user-check': '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>'
      };

      // Color classes for icons
      const activityColorClasses = {
        blue: 'bg-amber-900/30 text-amber-300 border-amber-800/50',
        green: 'bg-green-900/30 text-green-400 border-green-800/50',
        purple: 'bg-purple-900/30 text-purple-400 border-purple-800/50',
        yellow: 'bg-yellow-900/30 text-yellow-400 border-yellow-800/50',
        orange: 'bg-orange-900/30 text-orange-400 border-orange-800/50',
        red: 'bg-red-900/30 text-red-400 border-red-800/50',
        indigo: 'bg-indigo-900/30 text-indigo-400 border-indigo-800/50'
      };

      // Render activity timeline
      function renderActivityTimeline() {
        const timeline = document.getElementById('activity-timeline');
        const start = (activitiesCurrentPage - 1) * activitiesPerPage;
        const end = start + activitiesPerPage;
        const pageActivities = filteredActivities.slice(start, end);

        timeline.innerHTML = pageActivities.map(activity => `
          <div class="flex gap-4 pb-6 border-b border-neutral-800 last:border-b-0 animate-fade-in">
            <!-- Icon -->
            <div class="flex-shrink-0">
              <div class="w-10 h-10 rounded-full ${activityColorClasses[activity.color]} flex items-center justify-center border">
                ${activityIcons[activity.icon] || activityIcons.alert}
              </div>
            </div>
            
            <!-- Content -->
            <div class="flex-1 min-w-0">
              <div class="flex items-start justify-between gap-2 mb-1">
                <div>
                  <p class="text-sm font-medium text-white">${activity.action}</p>
                  <p class="text-xs text-neutral-500">
                    by ${activity.user} • ${formatDateTime(activity.timestamp)}
                  </p>
                </div>
                <span class="badge badge-info text-xs capitalize">${activity.type}</span>
              </div>
              <div class="bg-neutral-800/50 rounded-lg p-3 mt-2">
                <p class="text-sm text-neutral-300">
                  <span class="font-medium">Target:</span> ${activity.target}
                </p>
                <p class="text-sm text-neutral-400 mt-1">
                  ${activity.details}
                </p>
              </div>
            </div>
          </div>
        `).join('');

        document.getElementById('activity-shown').textContent = pageActivities.length;
        document.getElementById('activity-total').textContent = filteredActivities.length;

        renderActivityPagination();
      }

      // Render pagination
      function renderActivityPagination() {
        const totalPages = Math.ceil(filteredActivities.length / activitiesPerPage);
        const container = document.getElementById('activity-page-numbers');
        const prevBtn = document.getElementById('activity-prev');
        const nextBtn = document.getElementById('activity-next');

        container.innerHTML = '';

        for (let i = 1; i <= totalPages; i++) {
          const btn = document.createElement('button');
          btn.className = `px-3 py-2 text-sm font-medium border rounded-lg transition-colors ${i === activitiesCurrentPage ? 'bg-white text-black border-neutral-700' : 'bg-neutral-800 border-neutral-700 text-neutral-300 hover:bg-neutral-700'}`;
          btn.textContent = i;
          btn.addEventListener('click', () => goToActivityPage(i));
          container.appendChild(btn);
        }

        prevBtn.disabled = activitiesCurrentPage === 1;
        nextBtn.disabled = activitiesCurrentPage === totalPages || totalPages === 0;
      }

      // Go to activity page
      function goToActivityPage(page) {
        const totalPages = Math.ceil(filteredActivities.length / activitiesPerPage);
        if (page < 1 || page > totalPages) return;
        activitiesCurrentPage = page;
        renderActivityTimeline();
      }

      // Filter activities
      function filterActivities() {
        const searchTerm = document.getElementById('activity-search').value.toLowerCase();
        const typeFilter = document.getElementById('activity-type-filter').value;
        const dateFilter = document.getElementById('activity-date-filter').value;

        filteredActivities = activities.filter(activity => {
          const matchesSearch = activity.action.toLowerCase().includes(searchTerm) ||
                               activity.user.toLowerCase().includes(searchTerm) ||
                               activity.target.toLowerCase().includes(searchTerm);
          const matchesType = typeFilter === '' || activity.type === typeFilter;
          
          // Date filtering
          let matchesDate = true;
          if (dateFilter) {
            const activityDate = new Date(activity.timestamp);
            const now = new Date();
            const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            
            switch(dateFilter) {
              case 'today':
                matchesDate = activityDate >= today && activityDate < new Date(today.getTime() + 24 * 60 * 60 * 1000);
                break;
              case 'week':
                const weekFromNow = new Date(today.getTime() + 7 * 24 * 60 * 60 * 1000);
                matchesDate = activityDate >= today && activityDate < weekFromNow;
                break;
              case 'month':
                matchesDate = activityDate.getMonth() === now.getMonth() && activityDate.getFullYear() === now.getFullYear();
                break;
            }
          }
          
          return matchesSearch && matchesType && matchesDate;
        });

        activitiesCurrentPage = 1;
        renderActivityTimeline();
      }

      // Event listeners for filters
      document.getElementById('activity-search').addEventListener('input', filterActivities);
      document.getElementById('activity-type-filter').addEventListener('change', filterActivities);
      document.getElementById('activity-date-filter').addEventListener('change', filterActivities);

      document.getElementById('activity-prev').addEventListener('click', () => goToActivityPage(activitiesCurrentPage - 1));
      document.getElementById('activity-next').addEventListener('click', () => goToActivityPage(activitiesCurrentPage + 1));

      // Initialize activity log when section becomes visible
      const originalShowSection6 = showSection;
      showSection = function(sectionId) {
        originalShowSection6(sectionId);
        if (sectionId === 'activity-log') {
          renderActivityTimeline();
        }
      };

      // ============================================
      // CRUD OPERATIONS & DATA PERSISTENCE
      // ============================================

      // Generate unique ID
      function generateId(array) {
        return array.length > 0 ? Math.max(...array.map(item => item.id)) + 1 : 1;
      }

      // Activity logging
      function logActivity(type, user, action, target, details) {
        const iconMap = {
          'transaction': 'shopping-cart',
          'user': 'user',
          'inventory': 'package',
          'system': 'database',
          'security': 'shield'
        };
        const colorMap = {
          'transaction': 'blue',
          'user': 'purple',
          'inventory': 'green',
          'system': 'indigo',
          'security': 'red'
        };

        activities.unshift({
          id: generateId(activities),
          type: type,
          user: user,
          action: action,
          target: target,
          details: details,
          timestamp: new Date().toISOString().replace('T', ' ').substring(0, 19),
          icon: iconMap[type] || 'alert',
          color: colorMap[type] || 'yellow'
        });

        // Keep only last 100 activities
        if (activities.length > 100) {
          activities.pop();
        }

        // Refresh activity log if visible
        if (document.getElementById('activity-log').classList.contains('hidden') === false) {
          renderActivityTimeline();
        }
      }

      // ============================================
      // USERS CRUD
      // ============================================

      // Open user modal
      function openUserModal(userId = null) {
        const modal = document.getElementById('user-modal');
        const form = document.getElementById('user-form');
        const title = document.getElementById('user-modal-title');
        
        form.reset();
        document.getElementById('user-id').value = '';

        if (userId) {
          const user = users.find(u => u.id === userId);
          if (user) {
            title.textContent = 'Edit User';
            document.getElementById('user-id').value = user.id;
            document.getElementById('user-name').value = user.name;
            document.getElementById('user-email').value = user.email;
            document.getElementById('user-role').value = user.role;
            document.getElementById('user-status').value = user.status;
          }
        } else {
          title.textContent = 'Add User';
        }

        modal.classList.remove('hidden');
      }

      // Close user modal
      function closeUserModal() {
        document.getElementById('user-modal').classList.add('hidden');
      }

      // Save user
      document.getElementById('user-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const id = document.getElementById('user-id').value;
        const name = document.getElementById('user-name').value;
        const email = document.getElementById('user-email').value;
        const role = document.getElementById('user-role').value;
        const status = document.getElementById('user-status').value;

        if (id) {
          // Edit existing user
          const user = users.find(u => u.id === parseInt(id));
          if (user) {
            user.name = name;
            user.email = email;
            user.role = role;
            user.status = status;
            logActivity('user', 'Admin', 'Updated user', name, `Role: ${role}, Status: ${status}`);
          }
        } else {
          // Add new user
          const newUser = {
            id: generateId(users),
            name: name,
            email: email,
            role: role,
            status: status,
            joined: new Date().toISOString().split('T')[0],
            lastActive: 'Never'
          };
          users.push(newUser);
          logActivity('user', 'Admin', 'Created user', name, `Role: ${role}, Status: ${status}`);
        }

        closeUserModal();
        renderPenggunaTable();
      });

      function editUser(userId) {
        openUserModal(userId);
      }

      function deleteUser(userId) {
        if (confirm('Are you sure you want to delete this user?')) {
          const user = users.find(u => u.id === userId);
          if (user) {
            const userIndex = users.findIndex(u => u.id === userId);
            if (userIndex !== -1) {
              users.splice(userIndex, 1);
              logActivity('user', 'Admin', 'Deleted user', user.name, 'User removed from system');
              renderPenggunaTable();
            }
          }
        }
      }

      // ============================================
      // CATEGORIES CRUD
      // ============================================

      // Open category modal
      function openCategoryModal(categoryId = null) {
        const modal = document.getElementById('category-modal');
        const form = document.getElementById('category-form');
        const title = document.getElementById('category-modal-title');
        
        form.reset();
        document.getElementById('category-id').value = '';

        if (categoryId) {
          const category = categories.find(c => c.id === categoryId);
          if (category) {
            title.textContent = 'Edit Category';
            document.getElementById('category-id').value = category.id;
            document.getElementById('category-name').value = category.name;
            document.getElementById('category-description').value = category.description;
            document.getElementById('category-icon').value = category.icon;
            document.getElementById('category-color').value = category.color;
            document.getElementById('category-status').value = category.status;
          }
        } else {
          title.textContent = 'Add Category';
        }

        modal.classList.remove('hidden');
      }

      // Close category modal
      function closeCategoryModal() {
        document.getElementById('category-modal').classList.add('hidden');
      }

      // Save category
      document.getElementById('category-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const id = document.getElementById('category-id').value;
        const name = document.getElementById('category-name').value;
        const description = document.getElementById('category-description').value;
        const icon = document.getElementById('category-icon').value;
        const color = document.getElementById('category-color').value;
        const status = document.getElementById('category-status').value;

        if (id) {
          // Edit existing category
          const category = categories.find(c => c.id === parseInt(id));
          if (category) {
            category.name = name;
            category.description = description;
            category.icon = icon;
            category.color = color;
            category.status = status;
            logActivity('inventory', 'Admin', 'Updated category', name, `Status: ${status}`);
          }
        } else {
          // Add new category
          const newCategory = {
            id: generateId(categories),
            name: name,
            description: description,
            icon: icon,
            color: color,
            itemCount: 0,
            status: status
          };
          categories.push(newCategory);
          logActivity('inventory', 'Admin', 'Created category', name, `Status: ${status}`);
        }

        closeCategoryModal();
        renderKategori();
      });

      function editCategory(categoryId) {
        openCategoryModal(categoryId);
      }

      function deleteCategory(categoryId) {
        if (confirm('Are you sure you want to delete this category?')) {
          const category = categories.find(c => c.id === categoryId);
          if (category) {
            const categoryIndex = categories.findIndex(c => c.id === categoryId);
            if (categoryIndex !== -1) {
              categories.splice(categoryIndex, 1);
              logActivity('inventory', 'Admin', 'Deleted category', category.name, 'Category removed');
              renderKategori();
            }
          }
        }
      }

      // ============================================
      // INVENTORY CRUD
      // ============================================

      // Populate equipment dropdown for peminjaman
      function populateEquipmentDropdown() {
        const select = document.getElementById('transaction-equipment');
        select.innerHTML = '<option value="">Select Equipment</option>' +
          inventory.map(item => `<option value="${item.id}">${item.name} (${item.brand})</option>`).join('');
      }

      // Open inventory modal
      function openInventarisModal(itemId = null) {
        const modal = document.getElementById('inventory-modal');
        const form = document.getElementById('inventory-form');
        const title = document.getElementById('inventory-modal-title');
        
        form.reset();
        document.getElementById('inventory-id').value = '';

        if (itemId) {
          const item = inventory.find(i => i.id === itemId);
          if (item) {
            title.textContent = 'Edit Equipment';
            document.getElementById('inventory-id').value = item.id;
            document.getElementById('inventory-name').value = item.name;
            document.getElementById('inventory-brand').value = item.brand;
            document.getElementById('inventory-category').value = item.category;
            document.getElementById('inventory-status').value = item.status;
            document.getElementById('inventory-price').value = item.price;
            document.getElementById('inventory-total-stock').value = item.totalStock;
            document.getElementById('inventory-stock').value = item.stock;
            document.getElementById('inventory-discount').value = item.discount || 0;
          }
        } else {
          title.textContent = 'Add Equipment';
        }

        modal.classList.remove('hidden');
      }

      // Close inventory modal
      function closeInventarisModal() {
        document.getElementById('inventory-modal').classList.add('hidden');
      }

      // Save inventory item
      document.getElementById('inventory-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const id = document.getElementById('inventory-id').value;
        const name = document.getElementById('inventory-name').value;
        const brand = document.getElementById('inventory-brand').value;
        const category = document.getElementById('inventory-category').value;
        const status = document.getElementById('inventory-status').value;
        const price = parseFloat(document.getElementById('inventory-price').value);
        const totalStock = parseInt(document.getElementById('inventory-total-stock').value);
        const stock = parseInt(document.getElementById('inventory-stock').value);

        if (id) {
          // Edit existing item
          const item = inventory.find(i => i.id === parseInt(id));
          if (item) {
            item.name = name;
            item.brand = brand;
            item.category = category;
            item.status = status;
            item.price = price;
            item.totalStock = totalStock;
            item.stock = stock;
            logActivity('inventory', 'Admin', 'Updated equipment', name, `Stock: ${stock}/${totalStock}, Status: ${status}`);
          }
        } else {
          // Add new item
          const newItem = {
            id: generateId(inventory),
            name: name,
            brand: brand,
            category: category,
            status: status,
            price: price,
            stock: stock,
            totalStock: totalStock,
            image: 'images/gear-placeholder.svg'
          };
          inventory.push(newItem);
          logActivity('inventory', 'Admin', 'Added equipment', name, `Stock: ${stock}/${totalStock}`);
        }

        closeInventarisModal();
        renderInventarisTable();
        populateEquipmentDropdown();
      });

      function editInventaris(itemId) {
        openInventarisModal(itemId);
      }

      function viewInventaris(itemId) {
        const item = inventory.find(i => i.id === itemId);
        if (item) {
          alert(`Equipment Details:\n\nName: ${item.name}\nBrand: ${item.brand}\nCategory: ${capitalizeFirst(item.category)}\nStatus: ${capitalizeFirst(item.status)}\nDaily Rate: $${item.price}\nStock: ${item.stock}/${item.totalStock}`);
        }
      }

      // ============================================
      // TRANSACTIONS CRUD
      // ============================================

      // Open transaction modal
      function openTransactionModal(trxId = null) {
        const modal = document.getElementById('transaction-modal');
        const form = document.getElementById('transaction-form');
        const title = document.getElementById('transaction-modal-title');
        
        form.reset();
        document.getElementById('transaction-id').value = '';
        populateEquipmentDropdown();

        if (trxId) {
          const trx = borrowingsData.find(t => t.id === trxId);
          if (trx) {
            title.textContent = 'Edit Borrowing';
            document.getElementById('transaction-id').value = trx.id;
            document.getElementById('transaction-customer').value = trx.customer;
            document.getElementById('transaction-equipment').value = inventory.find(i => i.name === trx.equipment)?.id || '';
            document.getElementById('transaction-start-date').value = trx.startDate;
            document.getElementById('transaction-end-date').value = trx.endDate;
            document.getElementById('transaction-status').value = trx.status;
          }
        } else {
          title.textContent = 'Add Peminjaman';
        }

        modal.classList.remove('hidden');
      }

      // Close transaction modal
      function closeTransactionModal() {
        document.getElementById('transaction-modal').classList.add('hidden');
      }

      // Save transaction
      document.getElementById('transaction-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const id = document.getElementById('transaction-id').value;
        const customer = document.getElementById('transaction-customer').value;
        const equipmentId = parseInt(document.getElementById('transaction-equipment').value);
        const startDate = document.getElementById('transaction-start-date').value;
        const endDate = document.getElementById('transaction-end-date').value;
        const status = document.getElementById('transaction-status').value;

        const equipmentItem = inventory.find(i => i.id === equipmentId);
        if (!equipmentItem) {
          alert('Please select valid equipment');
          return;
        }

        // Calculate days and amount
        const start = new Date(startDate);
        const end = new Date(endDate);
        const days = Math.ceil((end - start) / (1000 * 60 * 60 * 24)) + 1;
        const amount = days * equipmentItem.price;

        if (id) {
          // Edit existing peminjaman
          // Edit existing borrowing
          const trx = borrowingsData.find(t => t.id === id);
          if (trx) {
            trx.customer = customer;
            trx.equipment = equipmentItem.name;
            trx.startDate = startDate;
            trx.endDate = endDate;
            trx.days = days;
            trx.amount = amount;
            trx.status = status;
            logActivity('transaction', 'Admin', 'Updated borrowing', trx.id, `Customer: ${customer}, Status: ${status}`);
          }
        } else {
          // Add new borrowing
          const newTrx = {
            id: 'REQ' + String(borrowingsData.length + 1).padStart(3, '0'),
            customer: customer,
            equipment: equipmentItem.name,
            startDate: startDate,
            endDate: endDate,
            days: days,
            amount: amount,
            status: status
          };
          borrowingsData.push(newTrx);
          logActivity('transaction', 'Admin', 'Created borrowing', newTrx.id, `Customer: ${customer}, Amount: $${amount}`);
        }
        closeTransactionModal();
        renderPeminjamanTable();
      });

      function viewTransaction(trxId) {
        const trx = borrowingsData.find(t => t.id === trxId);
        if (trx) {
          alert(`Borrowing Details:\n\nID: ${trx.id}\nCustomer: ${trx.customer}\nEquipment: ${trx.equipment}\nBorrowing Period: ${formatDate(trx.startDate)} - ${formatDate(trx.endDate)}\nDays: ${trx.days}\nAmount: $${trx.amount}\nStatus: ${capitalizeFirst(trx.status)}`);
        }
      }

      function editTransaction(trxId) {
        openTransactionModal(trxId);
      }
      // Update "Add" buttons to open modals
      const originalOpenUserModal = openUserModal;
      const originalOpenCategoryModal = openCategoryModal;
      const originalOpenInventarisModal = openInventarisModal;

      // Override the alert-based modals with actual CRUD
      // (Already implemented above)

      // Initialize equipment dropdown when page loads
      document.addEventListener('DOMContentLoaded', function() {
        populateEquipmentDropdown();
      });

      // User filter dropdown toggle
      const userFilterBtn = document.getElementById('user-filter-btn');
      const userFilterDropdown = document.getElementById('user-filter-dropdown');
      if (userFilterBtn && userFilterDropdown) {
        userFilterBtn.addEventListener('click', () => {
          userFilterDropdown.classList.toggle('hidden');
        });
        document.addEventListener('click', (e) => {
          if (!userFilterDropdown.contains(e.target) && !userFilterBtn.contains(e.target)) {
            userFilterDropdown.classList.add('hidden');
          }
        });
      }

      // Inventaris filter dropdown toggle
      const inventoryFilterBtn = document.getElementById('inventory-filter-btn');
      const inventoryFilterDropdown = document.getElementById('inventory-filter-dropdown');
      if (inventoryFilterBtn && inventoryFilterDropdown) {
        inventoryFilterBtn.addEventListener('click', () => {
          inventoryFilterDropdown.classList.toggle('hidden');
        });
        document.addEventListener('click', (e) => {
          if (!inventoryFilterDropdown.contains(e.target) && !inventoryFilterBtn.contains(e.target)) {
            inventoryFilterDropdown.classList.add('hidden');
          }
        });
      }
      // Peminjaman filter dropdown toggle
      // Peminjaman filter dropdown toggle
      const borrowingsFilterBtn = document.getElementById('borrowings-filter-btn');
      const borrowingsFilterDropdown = document.getElementById('borrowings-filter-dropdown');
      if (borrowingsFilterBtn && borrowingsFilterDropdown) {
        borrowingsFilterBtn.addEventListener('click', () => {
          borrowingsFilterDropdown.classList.toggle('hidden');
        });
        document.addEventListener('click', (e) => {
          if (!borrowingsFilterDropdown.contains(e.target) && !borrowingsFilterBtn.contains(e.target)) {
            borrowingsFilterDropdown.classList.add('hidden');
          }
        });
      }

      // Pengembalian filter dropdown toggle
      const returnsFilterBtn = document.getElementById('returns-filter-btn');
      const returnsFilterDropdown = document.getElementById('returns-filter-dropdown');
      if (returnsFilterBtn && returnsFilterDropdown) {
        returnsFilterBtn.addEventListener('click', () => {
          returnsFilterDropdown.classList.toggle('hidden');
        });
        document.addEventListener('click', (e) => {
          if (!returnsFilterDropdown.contains(e.target) && !returnsFilterBtn.contains(e.target)) {
            returnsFilterDropdown.classList.add('hidden');
          }
        });
      }
      // Activity filter dropdown toggle
      const activityFilterBtn = document.getElementById('activity-filter-btn');
      const activityFilterDropdown = document.getElementById('activity-filter-dropdown');
      if (activityFilterBtn && activityFilterDropdown) {
        activityFilterBtn.addEventListener('click', () => {
          activityFilterDropdown.classList.toggle('hidden');
        });
        document.addEventListener('click', (e) => {
          if (!activityFilterDropdown.contains(e.target) && !activityFilterBtn.contains(e.target)) {
            activityFilterDropdown.classList.add('hidden');
          }
        });
      }

    </script>
  </body>
</html>

HTML,
        'staff' => <<<'HTML'
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LensCraft - Dashboard Petugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@700&display=swap"
      rel="stylesheet"
    />
    <style>
      :root {
        --accent-brass: #c7a65a;
        --accent-brass-soft: rgba(199, 166, 90, 0.18);
      }
      body {
        font-family: "Inter", sans-serif;
      }
      .font-serif {
        font-family: "Playfair Display", serif;
      }
      .hero-gradient {
        background: linear-gradient(
          135deg,
          #000000 0%,
          #0a0a0a 50%,
          #050505 100%
        );
      }
      .neutral-accent {
        color: #666;
      }
      .card-hover {
        transition:
          transform 0.3s ease,
          box-shadow 0.3s ease;
      }
      .card-hover:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(255, 255, 255, 0.08);
      }
      .nav-blur {
        background: rgba(5, 5, 5, 0.86);
        backdrop-filter: blur(18px);
      }
      .sidebar-blur {
        background: rgba(5, 5, 5, 0.94);
        backdrop-filter: blur(18px);
      }
      /* Animations */
      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(30px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
      .animate-fade-in {
        opacity: 0;
        animation: fadeInUp 0.8s ease-out forwards;
      }
      .delay-100 {
        animation-delay: 0.1s !important;
      }
      .delay-200 {
        animation-delay: 0.2s !important;
      }
      .delay-300 {
        animation-delay: 0.3s !important;
      }
      .delay-400 {
        animation-delay: 0.4s !important;
      }
      .delay-500 {
        animation-delay: 0.5s !important;
      }

      /* Custom scrollbar for sidebar */
      .sidebar-scroll::-webkit-scrollbar {
        width: 6px;
      }
      .sidebar-scroll::-webkit-scrollbar-track {
        background: transparent;
      }
      .sidebar-scroll::-webkit-scrollbar-thumb {
        background-color: #333;
        border-radius: 3px;
      }
      .sidebar-scroll::-webkit-scrollbar-thumb:hover {
        background-color: #444;
      }

      /* Aktif nav item */
      .nav-item-active {
        background-color: var(--accent-brass-soft);
        border-left: 3px solid var(--accent-brass);
        color: #fff;
      }

      /* Table styles */
      .table-row-hover:hover {
        background-color: rgba(255, 255, 255, 0.03);
      }

      /* Status badges */
      .badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 500;
        border: 1px solid;
      }
      .badge-success {
        background-color: rgba(34, 197, 94, 0.15);
        color: #4ade80;
        border-color: rgba(34, 197, 94, 0.3);
      }
      .badge-warning {
        background-color: rgba(251, 191, 36, 0.15);
        color: #fbbf24;
        border-color: rgba(251, 191, 36, 0.3);
      }
      .badge-danger {
        background-color: rgba(239, 68, 68, 0.15);
        color: #f87171;
        border-color: rgba(239, 68, 68, 0.3);
      }
      .badge-info {
        background-color: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
        border-color: rgba(59, 130, 246, 0.3);
      }
    </style>
  </head>

  <body class="bg-neutral-950 text-neutral-100 min-h-screen">
    <!-- Top Navigation Bar -->
    <nav class="fixed top-0 left-0 right-0 z-50 nav-blur border-b border-neutral-800 h-16">
      <div class="flex items-center justify-between h-full px-6">
        <!-- Logo and Toggle -->
        <div class="flex items-center gap-4">
          <button id="sidebar-toggle" class="lg:hidden text-neutral-400 hover:text-white transition-colors p-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
          </button>
          <a href="index.html" class="text-2xl font-bold font-serif text-white tracking-tight">LensCraft</a>
          <span class="hidden md:inline-block text-sm text-neutral-500 border-l border-neutral-800 pl-4">Dashboard Petugas</span>
        </div>

        <!-- Right Side Actions -->
        <div class="flex items-center gap-4">
          <div class="flex items-center gap-3 border-l border-neutral-800 pl-4">
            <div class="text-right hidden sm:block">
              <div class="text-sm font-medium text-white">Staff User</div>
              <div class="text-xs text-neutral-500">Staff Member</div>
            </div>
            <div class="w-10 h-10 bg-neutral-800 rounded-full flex items-center justify-center border border-neutral-700">
              <svg class="w-5 h-5 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
              </svg>
            </div>
            <a href="login.html" class="text-sm text-neutral-400 hover:text-white transition-colors" title="Logout">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
              </svg>
            </a>
          </div>
        </div>
      </div>
    </nav>

    <!-- Sidebar Overlay (mobile) -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed left-0 top-16 bottom-0 w-64 sidebar-blur border-r border-neutral-800 z-40 transform -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out overflow-y-auto sidebar-scroll">
      <div class="p-4 space-y-2">
        <!-- Navigation Items -->
        <a href="#overview" class="nav-item nav-item-active flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium transition-all hover:bg-white/5" data-section="overview">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
          </svg>
          <span>Ringkasan</span>
        </a>

        <a href="#approve-borrowings" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-neutral-400 transition-all hover:bg-white/5 hover:text-white" data-section="approve-borrowings">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span>Menyetujui Peminjaman</span>
        </a>

        <a href="#monitor-returns" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-neutral-400 transition-all hover:bg-white/5 hover:text-white" data-section="monitor-returns">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
          </svg>
          <span>Memantau Pengembalian</span>
        </a>
<a href="#reports" class="nav-item flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-medium text-neutral-400 transition-all hover:bg-white/5 hover:text-white" data-section="reports">
  <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
  </svg>
  <span>Laporan & Analitik</span>
</a>
       <!-- Divider -->
       <div class="border-t border-neutral-800 my-6"></div>

        <!-- Akses Cepat -->
        <div class="px-4 py-2">
          <p class="text-xs font-semibold text-neutral-500 uppercase tracking-wider mb-3">Akses Cepat</p>
          <a href="index.html" class="flex items-center gap-3 px-4 py-2 rounded-lg text-sm text-neutral-400 hover:text-white transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
            </svg>
            <span>Lihat Situs</span>
          </a>
          <a href="products.html" class="flex items-center gap-3 px-4 py-2 rounded-lg text-sm text-neutral-400 hover:text-white transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
            </svg>
            <span>Inventaris</span>
          </a>
        </div>
      </div>
    </aside>

    <!-- Main Content Area -->
    <main class="lg:ml-64 pt-16 min-h-screen">
      <div class="p-6 md:p-8">
        <!-- Content Sections -->
        <div id="content-area">

          <!-- Ringkasan Section -->
          <section id="overview" class="content-section animate-fade-in">
            <div class="mb-8">
              <h1 class="text-3xl md:text-4xl font-serif text-white mb-2">Dashboard Petugas Ringkasan</h1>
              <p class="text-neutral-400">Pantau ringkasan tugas petugas dan aktivitas harian dari satu tempat.</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
              <!-- Card 1 -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 card-hover">
                <div class="flex items-center justify-between mb-4">
                  <div class="w-12 h-12 bg-amber-900/30 rounded-xl flex items-center justify-center border border-amber-800/50">
                    <svg class="w-6 h-6 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                  </div>
                  <span class="text-xs font-medium text-yellow-400 bg-yellow-900/30 border border-yellow-800/50 px-2 py-1 rounded-full">Menunggu</span>
                </div>
                <div class="text-3xl font-bold text-white mb-1">23</div>
                <div class="text-sm text-neutral-400">Persetujuan Menunggu</div>
              </div>

              <!-- Card 2 -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 card-hover">
                <div class="flex items-center justify-between mb-4">
                  <div class="w-12 h-12 bg-green-900/30 rounded-xl flex items-center justify-center border border-green-800/50">
                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                  </div>
                  <span class="text-xs font-medium text-green-400 bg-green-900/30 border border-green-800/50 px-2 py-1 rounded-full">+5</span>
                </div>
                <div class="text-3xl font-bold text-white mb-1">15</div>
                <div class="text-sm text-neutral-400">Pengembalian Hari Ini</div>
              </div>

              <!-- Card 3 -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 card-hover">
                <div class="flex items-center justify-between mb-4">
                  <div class="w-12 h-12 bg-purple-900/30 rounded-xl flex items-center justify-center border border-purple-800/50">
                    <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </div>
                  <span class="text-xs font-medium text-green-400 bg-green-900/30 border border-green-800/50 px-2 py-1 rounded-full">+12%</span>
                </div>
                <div class="text-3xl font-bold text-white mb-1">$8,450</div>
                <div class="text-sm text-neutral-400">Pendapatan Hari Ini</div>
              </div>

              <!-- Card 4 -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 card-hover">
                <div class="flex items-center justify-between mb-4">
                  <div class="w-12 h-12 bg-orange-900/30 rounded-xl flex items-center justify-center border border-orange-800/50">
                    <svg class="w-6 h-6 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </div>
                  <span class="text-xs font-medium text-amber-300 bg-amber-900/30 border border-amber-800/50 px-2 py-1 rounded-full">Aktif</span>
                </div>
                <div class="text-3xl font-bold text-white mb-1">47</div>
                <div class="text-sm text-neutral-400">Rental Aktif</div>
              </div>
            </div>

            <!-- Quick Actions & Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
              <!-- Persetujuan Menunggu -->
              <div class="lg:col-span-2 bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                <div class="flex items-center justify-between mb-6">
                  <h2 class="text-xl font-semibold text-white">Persetujuan Menunggu</h2>
                  <a href="#approve-borrowings" class="text-sm text-neutral-400 hover:text-white transition-colors">Lihat Semua</a>
                </div>
                <div class="space-y-4" id="pending-approvals-list">
                  <!-- Will be populated by JS -->
                  <div class="flex items-center justify-between py-3 border-b border-neutral-800">
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 bg-neutral-800 rounded-lg flex items-center justify-center">
                        <span class="text-sm font-medium text-neutral-300">#BR001</span>
                      </div>
                      <div>
                        <p class="text-sm font-medium text-white">Sony Alpha A7 IV</p>
                        <p class="text-xs text-neutral-500"> Ahmad • 2 hours ago</p>
                      </div>
                    </div>
                    <div class="flex gap-2">
                      <button class="px-3 py-1 bg-green-900/30 border border-green-800/50 text-green-400 text-xs rounded-lg hover:bg-green-900/50 transition-colors">Setujui</button>
                      <button class="px-3 py-1 bg-red-900/30 border border-red-800/50 text-red-400 text-xs rounded-lg hover:bg-red-900/50 transition-colors">Tolak</button>
                    </div>
                  </div>
                  <div class="flex items-center justify-between py-3 border-b border-neutral-800">
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 bg-neutral-800 rounded-lg flex items-center justify-center">
                        <span class="text-sm font-medium text-neutral-300">#BR002</span>
                      </div>
                      <div>
                        <p class="text-sm font-medium text-white">Canon EOS R5</p>
                        <p class="text-xs text-neutral-500">Budi • 4 hours ago</p>
                      </div>
                    </div>
                    <div class="flex gap-2">
                      <button class="px-3 py-1 bg-green-900/30 border border-green-800/50 text-green-400 text-xs rounded-lg hover:bg-green-900/50 transition-colors">Setujui</button>
                      <button class="px-3 py-1 bg-red-900/30 border border-red-800/50 text-red-400 text-xs rounded-lg hover:bg-red-900/50 transition-colors">Tolak</button>
                    </div>
                  </div>
                  <div class="flex items-center justify-between py-3 border-b border-neutral-800">
                    <div class="flex items-center gap-3">
                      <div class="w-10 h-10 bg-neutral-800 rounded-lg flex items-center justify-center">
                        <span class="text-sm font-medium text-neutral-300">#BR003</span>
                      </div>
                      <div>
                        <p class="text-sm font-medium text-white">Fujifilm X-T5</p>
                        <p class="text-xs text-neutral-500">Citra • 6 hours ago</p>
                      </div>
                    </div>
                    <div class="flex gap-2">
                      <button class="px-3 py-1 bg-green-900/30 border border-green-800/50 text-green-400 text-xs rounded-lg hover:bg-green-900/50 transition-colors">Setujui</button>
                      <button class="px-3 py-1 bg-red-900/30 border border-red-800/50 text-red-400 text-xs rounded-lg hover:bg-red-900/50 transition-colors">Tolak</button>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Tugas Cepat -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                <h2 class="text-xl font-semibold text-white mb-6">Tugas Cepat</h2>
                <div class="space-y-3">
                  <button onclick="showSection('approve-borrowings')" class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-left text-sm font-medium text-neutral-300 hover:bg-neutral-700 hover:text-white transition-colors flex items-center gap-3">
                    <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Setujui Peminjaman
                  </button>
                  <button onclick="showSection('monitor-returns')" class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-left text-sm font-medium text-neutral-300 hover:bg-neutral-700 hover:text-white transition-colors flex items-center gap-3">
                    <svg class="w-5 h-5 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Pantau Pengembalian
                  </button>
                  <button onclick="showSection('reports')" class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-left text-sm font-medium text-neutral-300 hover:bg-neutral-700 hover:text-white transition-colors flex items-center gap-3">
                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    Cetak Laporan
                  </button>
                </div>

                <div class="mt-8">
                  <h3 class="text-sm font-semibold text-white mb-4">Progres Hari Ini</h3>
                  <div class="space-y-4">
                    <div>
                      <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-neutral-400">Persetujuan Selesai</span>
                        <span class="text-xs font-medium text-white">8/12</span>
                      </div>
                      <div class="w-full bg-neutral-800 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: 67%"></div>
                      </div>
                    </div>
                    <div>
                      <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-neutral-400">Pengembalian Diproses</span>
                        <span class="text-xs font-medium text-white">5/8</span>
                      </div>
                      <div class="w-full bg-neutral-800 rounded-full h-2">
                        <div class="bg-amber-400 h-2 rounded-full" style="width: 63%"></div>
                      </div>
                    </div>
                    <div>
                      <div class="flex items-center justify-between mb-2">
                        <span class="text-xs text-neutral-400">Laporan Dibuat</span>
                        <span class="text-xs font-medium text-white">2/3</span>
                      </div>
                      <div class="w-full bg-neutral-800 rounded-full h-2">
                        <div class="bg-purple-500 h-2 rounded-full" style="width: 66%"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- Menyetujui Peminjaman Section -->
          <section id="approve-borrowings" class="content-section hidden">
            <div class="mb-8">
              <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                  <h1 class="text-3xl md:text-4xl font-serif text-white mb-2">Menyetujui Peminjaman</h1>
                  <p class="text-neutral-400">Review and approve equipment borrowing requests.</p>
                </div>
                <div class="flex gap-3">
                  <button class="px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-sm font-medium text-neutral-300 hover:bg-neutral-700 transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Export
                  </button>
                  <button class="px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-sm font-medium text-neutral-300 hover:bg-neutral-700 transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter
                  </button>
                </div>
              </div>
            </div>

            <!-- Filters & Search -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 mb-6">
              <div class="flex flex-col md:flex-row gap-4 md:items-center">
                <!-- Filter Dropdown -->
                <div class="relative md:flex-shrink-0">
                  <button id="approve-filter-btn" class="flex items-center justify-center w-10 h-10 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-400 hover:bg-neutral-700 hover:text-white transition-colors" aria-label="Toggle filters">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                  </button>
                  <div id="approve-filter-dropdown" class="absolute left-0 top-full mt-2 w-80 bg-neutral-900 border border-neutral-800 rounded-xl shadow-xl z-20 hidden p-4">
                    <div class="space-y-4">
                      <div>
                        <label class="block text-xs font-medium text-neutral-300 mb-2">Status</label>
                        <select id="approve-status-filter" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700">
                          <option value="">All Status</option>
                          <option value="pending">Menunggu</option>
                          <option value="approved">Setujuid</option>
                          <option value="rejected">Tolaked</option>
                        </select>
                      </div>
                      <div>
                        <label class="block text-xs font-medium text-neutral-300 mb-2">Date Range</label>
                        <select id="approve-date-filter" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700">
                          <option value="">All Time</option>
                          <option value="today">Today</option>
                          <option value="week">This Week</option>
                          <option value="month">This Month</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 relative">
                  <input type="text" id="approve-search" placeholder="Search by request ID, customer name, or equipment..." class="w-full pl-4 pr-12 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-neutral-700 focus:border-neutral-600 transition-all" />
                  <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-white transition-colors" aria-label="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                  </button>
                </div>
              </div>
            </div>

            <!-- Borrowings Table -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">
              <div class="overflow-x-auto">
                <table class="w-full">
                  <thead>
                    <tr class="border-b border-neutral-800 bg-neutral-800/30">
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Request ID</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Customer</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Equipment</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Borrowing Period</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Amount</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Status</th>
                      <th class="px-6 py-4 text-right text-xs font-semibold text-neutral-400 uppercase tracking-wider">Actions</th>
                    </tr>
                  </thead>
                  <tbody id="borrowings-table-body" class="divide-y divide-neutral-800">
                    <!-- Borrowings will be populated by JavaScript -->
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <div class="flex flex-col sm:flex-row items-center justify-between gap-4 p-6 border-t border-neutral-800">
                <div class="text-sm text-neutral-400">
                  Showing <span id="borrowings-shown" class="font-medium text-white">0</span> of <span id="borrowings-total" class="font-medium text-white">0</span> requests
                </div>
                <div class="flex items-center gap-2">
                  <button id="borrowings-prev" class="px-4 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors disabled:opacity-50" disabled>Sebelumnya</button>
                  <div id="borrowings-page-numbers" class="flex items-center gap-1"></div>
                  <button id="borrowings-next" class="px-4 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors">Berikutnya</button>
                </div>
              </div>
            </div>
          </section>

          <!-- Memantau Pengembalian Section -->
          <section id="monitor-returns" class="content-section hidden">
            <div class="mb-8">
              <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                  <h1 class="text-3xl md:text-4xl font-serif text-white mb-2">Memantau Pengembalian</h1>
                  <p class="text-neutral-400">Track and manage equipment returns and return records.</p>
                </div>
                <div class="flex gap-3">
                  <button class="px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-sm font-medium text-neutral-300 hover:bg-neutral-700 transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Export
                  </button>
                  <button class="px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-sm font-medium text-neutral-300 hover:bg-neutral-700 transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                    </svg>
                    Filter
                  </button>
                </div>
              </div>
            </div>

            <!-- Filters & Search -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 mb-6">
              <div class="flex flex-col md:flex-row gap-4 md:items-center">
                <!-- Filter Dropdown -->
                <div class="relative md:flex-shrink-0">
                  <button id="returns-filter-btn" class="flex items-center justify-center w-10 h-10 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-400 hover:bg-neutral-700 hover:text-white transition-colors" aria-label="Toggle filters">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                  </button>
                  <div id="returns-filter-dropdown" class="absolute left-0 top-full mt-2 w-80 bg-neutral-900 border border-neutral-800 rounded-xl shadow-xl z-20 hidden p-4">
                    <div class="space-y-4">
                      <div>
                        <label class="block text-xs font-medium text-neutral-300 mb-2">Return Status</label>
                        <select id="returns-status-filter" class="w-full px-3 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700">
                          <option value="">All Status</option>
                          <option value="pending">Menunggu Return</option>
                          <option value="returned">Returned</option>
                          <option value="overdue">Overdue</option>
                          <option value="damaged">Damaged</option>
                        </select>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Search Bar -->
                <div class="flex-1 relative">
                  <input type="text" id="returns-search" placeholder="Search by return ID, customer name, or equipment..." class="w-full pl-4 pr-12 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 placeholder-neutral-500 focus:outline-none focus:ring-2 focus:ring-neutral-700 focus:border-neutral-600 transition-all" />
                  <button type="button" class="absolute right-3 top-1/2 -translate-y-1/2 text-neutral-400 hover:text-white transition-colors" aria-label="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                  </button>
                </div>
              </div>
            </div>

            <!-- Returns Table -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">
              <div class="overflow-x-auto">
                <table class="w-full">
                  <thead>
                    <tr class="border-b border-neutral-800 bg-neutral-800/30">
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Return ID</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Customer</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Equipment</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Return Date</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Status</th>
                      <th class="px-6 py-4 text-right text-xs font-semibold text-neutral-400 uppercase tracking-wider">Actions</th>
                    </tr>
                  </thead>
                  <tbody id="returns-table-body" class="divide-y divide-neutral-800">
                    <!-- Returns will be populated by JavaScript -->
                  </tbody>
                </table>
              </div>

              <!-- Pagination -->
              <div class="flex flex-col sm:flex-row items-center justify-between gap-4 p-6 border-t border-neutral-800">
                <div class="text-sm text-neutral-400">
                  Showing <span id="returns-shown" class="font-medium text-white">0</span> of <span id="returns-total" class="font-medium text-white">0</span> returns
                </div>
                <div class="flex items-center gap-2">
                  <button id="returns-prev" class="px-4 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors disabled:opacity-50" disabled>Sebelumnya</button>
                  <div id="returns-page-numbers" class="flex items-center gap-1"></div>
                  <button id="returns-next" class="px-4 py-2 text-sm font-medium bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-300 hover:bg-neutral-700 transition-colors">Berikutnya</button>
                </div>
              </div>
            </div>
          </section>

          <!-- Reports Section -->
          <section id="reports" class="content-section hidden">
            <div class="mb-8">
              <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                  <h1 class="text-3xl md:text-4xl font-serif text-white mb-2">Laporan & Analitik</h1>
                  <p class="text-neutral-400">Generate insights and export data for decision making.</p>
                </div>
                <div class="flex gap-3">
                  <button onclick="exportReport('csv')" class="px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-sm font-medium text-neutral-300 hover:bg-neutral-700 transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Export CSV
                  </button>
                  <button onclick="exportReport('pdf')" class="px-4 py-2 bg-neutral-800 border border-neutral-700 rounded-lg text-sm font-medium text-neutral-300 hover:bg-neutral-700 transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Export PDF
                  </button>
                </div>
              </div>
            </div>

            <!-- Report Controls -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 mb-6">
              <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Report Type -->
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Report Type</label>
                  <select id="report-type" class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700">
                    <option value="borrowings">Borrowing Requests</option>
                    <option value="returns">Equipment Returns</option>
                    <option value="revenue">Revenue Summary</option>
                    <option value="inventory">Inventaris Status</option>
                  </select>
                </div>
                <!-- Date Range -->
                <div>
                  <label class="block text-sm font-medium text-neutral-400 mb-2">Date Range</label>
                  <select id="report-date-range" class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700">
                    <option value="7">Last 7 days</option>
                    <option value="30" selected>Last 30 days</option>
                    <option value="90">Last 90 days</option>
                    <option value="365">Last year</option>
                    <option value="custom">Custom range</option>
                  </select>
                </div>
                <!-- Custom Date Range (hidden by default) -->
                <div id="custom-date-range" class="hidden flex items-end gap-2">
                  <div class="flex-1">
                    <label class="block text-sm font-medium text-neutral-400 mb-2">From</label>
                    <input type="date" id="custom-date-from" class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700" />
                  </div>
                  <div class="flex-1">
                    <label class="block text-sm font-medium text-neutral-400 mb-2">To</label>
                    <input type="date" id="custom-date-to" class="w-full px-4 py-3 bg-neutral-800 border border-neutral-700 rounded-lg text-neutral-100 text-sm focus:outline-none focus:ring-2 focus:ring-neutral-700" />
                  </div>
                </div>
              </div>
              <div class="mt-4 flex justify-end">
                <button onclick="generateReport()" class="px-6 py-2 bg-white text-black font-semibold rounded-lg hover:bg-neutral-200 transition-all transform hover:scale-105">
                  Generate Report
                </button>
              </div>
            </div>

            <!-- Summary Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                <div class="text-sm text-neutral-400 mb-2">Total Transactions</div>
                <div class="text-2xl font-bold text-white" id="report-total-transactions">0</div>
                <div class="text-xs text-green-400 mt-2">+0% from last period</div>
              </div>
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                <div class="text-sm text-neutral-400 mb-2">Total Revenue</div>
                <div class="text-2xl font-bold text-white" id="report-total-revenue">$0</div>
                <div class="text-xs text-green-400 mt-2">+0% from last period</div>
              </div>
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                <div class="text-sm text-neutral-400 mb-2">Approval Rate</div>
                <div class="text-2xl font-bold text-white" id="report-approval-rate">0%</div>
                <div class="text-xs text-neutral-400 mt-2">Average: 85%</div>
              </div>
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                <div class="text-sm text-neutral-400 mb-2">Return Rate</div>
                <div class="text-2xl font-bold text-white" id="report-return-rate">0%</div>
                <div class="text-xs text-green-400 mt-2">+5% from last period</div>
              </div>
            </div>

            <!-- Charts Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
              <!-- Main Chart -->
              <div class="lg:col-span-2 bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Revenue Trend</h3>
                <div class="h-80">
                  <canvas id="mainChart"></canvas>
                </div>
              </div>

              <!-- Pie Chart -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Category Distribution</h3>
                <div class="h-64">
                  <canvas id="categoryChart"></canvas>
                </div>
              </div>

              <!-- Bar Chart -->
              <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6">
                <h3 class="text-lg font-semibold text-white mb-4">Top Equipment</h3>
                <div class="h-64">
                  <canvas id="topEquipmentChart"></canvas>
                </div>
              </div>
            </div>

            <!-- Data Table -->
            <div class="bg-neutral-900 border border-neutral-800 rounded-2xl overflow-hidden">
              <div class="p-6 border-b border-neutral-800">
                <h3 class="text-lg font-semibold text-white">Report Data</h3>
              </div>
              <div class="overflow-x-auto">
                <table class="w-full">
                  <thead>
                    <tr class="border-b border-neutral-800 bg-neutral-800/30">
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Date</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Metric</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Value</th>
                      <th class="px-6 py-4 text-left text-xs font-semibold text-neutral-400 uppercase tracking-wider">Change</th>
                    </tr>
                  </thead>
                  <tbody id="report-table-body" class="divide-y divide-neutral-800">
                    <!-- Report data will be populated by JavaScript -->
                  </tbody>
                </table>
              </div>
            </div>
          </section>

        </div>
      </div>
    </main>

    <script>
      // Sidebar toggle for mobile
      const sidebar = document.getElementById('sidebar');
      const sidebarToggle = document.getElementById('sidebar-toggle');
      const sidebarOverlay = document.getElementById('sidebar-overlay');

      function toggleSidebar() {
        const isClosed = sidebar.classList.contains('-translate-x-full');
        if (isClosed) {
          sidebar.classList.remove('-translate-x-full');
          sidebarOverlay.classList.remove('hidden');
        } else {
          sidebar.classList.add('-translate-x-full');
          sidebarOverlay.classList.add('hidden');
        }
      }

      sidebarToggle.addEventListener('click', toggleSidebar);
      sidebarOverlay.addEventListener('click', toggleSidebar);

      // Navigation handling
      const navItems = document.querySelectorAll('.nav-item');
      const sections = document.querySelectorAll('.content-section');

      function showSection(sectionId) {
        // Update nav items
        navItems.forEach(item => {
          if (item.dataset.section === sectionId) {
            item.classList.add('nav-item-active');
            item.classList.remove('text-neutral-400', 'hover:text-white');
          } else {
            item.classList.remove('nav-item-active');
            item.classList.add('text-neutral-400', 'hover:text-white');
          }
        });

        // Show selected section, hide others
        sections.forEach(section => {
          if (section.id === sectionId) {
            section.classList.remove('hidden');
            // Re-trigger animation
            section.style.opacity = '0';
            section.style.transform = 'translateY(30px)';
            setTimeout(() => {
              section.style.opacity = '1';
              section.style.transform = 'translateY(0)';
            }, 50);
          } else {
            section.classList.add('hidden');
          }
        });
// Render tables when sections are shown
if (sectionId === 'approve-borrowings') {
  renderBorrowingsTable();
} else if (sectionId === 'monitor-returns') {
  renderReturnsTable();
} else if (sectionId === 'reports') {
  // Initialize charts with default data
  generateReport();
}

// Close mobile sidebar after selection
        if (window.innerWidth < 1024 && !sidebar.classList.contains('-translate-x-full')) {
          toggleSidebar();
        }
      }

      // Add click listeners to nav items
      navItems.forEach(item => {
        item.addEventListener('click', (e) => {
          e.preventDefault();
          const sectionId = item.dataset.section;
          showSection(sectionId);

          // Update URL hash without scrolling
          history.pushState(null, null, `#${sectionId}`);
        });
      });

      // Handle initial hash or default to overview
      function initializeSection() {
        const hash = window.location.hash.substring(1);
        if (hash && document.getElementById(hash)) {
          showSection(hash);
        } else {
          showSection('overview');
        }
      }

      // Handle browser back/forward
      window.addEventListener('popstate', initializeSection);

      // Initialize on load
      initializeSection();

      // ============================================
      // SAMPLE DATA
      // ============================================

      // Sample borrowings data
      const borrowings = [
        { id: 'BR001', customer: 'Ahmad Rizki', equipment: 'Sony Alpha A7 IV', startDate: '2026-03-28', endDate: '2026-04-04', amount: 297, status: 'pending' },
        { id: 'BR002', customer: 'Budi Santoso', equipment: 'Canon EOS R5', startDate: '2026-03-29', endDate: '2026-04-05', amount: 387, status: 'pending' },
        { id: 'BR003', customer: 'Citra Dewi', equipment: 'Fujifilm X-T5', startDate: '2026-03-30', endDate: '2026-04-06', amount: 237, status: 'pending' },
        { id: 'BR004', customer: 'Dwi Prasetyo', equipment: 'Nikon Z8', startDate: '2026-03-27', endDate: '2026-04-03', amount: 450, status: 'approved' },
        { id: 'BR005', customer: 'Eka Nurul', equipment: 'Canon EOS R6 Mark II', startDate: '2026-03-26', endDate: '2026-04-02', amount: 375, status: 'approved' },
        { id: 'BR006', customer: 'Fajar Aditya', equipment: 'Sony A7 III', startDate: '2026-03-25', endDate: '2026-04-01', amount: 225, status: 'rejected' },
        { id: 'BR007', customer: 'Gita Pertiwi', equipment: 'Panasonic GH6', startDate: '2026-03-24', endDate: '2026-03-31', amount: 275, status: 'approved' },
        { id: 'BR008', customer: 'Hadi Pranata', equipment: 'Sigma 18-35mm f/1.8', startDate: '2026-03-23', endDate: '2026-03-30', amount: 85, status: 'pending' },
        { id: 'BR009', customer: 'Indah Sari', equipment: 'Sony 24-70mm f/2.8', startDate: '2026-03-22', endDate: '2026-03-29', amount: 95, status: 'approved' },
        { id: 'BR010', customer: 'Joko Widodo', equipment: 'Canon 70-200mm f/2.8', startDate: '2026-03-21', endDate: '2026-03-28', amount: 125, status: 'pending' },
      ];

      let filteredBorrowings = [...borrowings];
      let borrowingsCurrentPage = 1;
      const borrowingsPerPage = 5;

      // Sample returns data
      const returns = [
        { id: 'RT001', customer: 'Ahmad Rizki', equipment: 'Sony Alpha A7 IV', returnDate: '2026-03-30', condition: 'excellent', status: 'pending' },
        { id: 'RT002', customer: 'Budi Santoso', equipment: 'Canon EOS R5', returnDate: '2026-03-30', condition: 'good', status: 'returned' },
        { id: 'RT003', customer: 'Citra Dewi', equipment: 'Fujifilm X-T5', returnDate: '2026-03-29', condition: 'fair', status: 'returned' },
        { id: 'RT004', customer: 'Dwi Prasetyo', equipment: 'Nikon Z8', returnDate: '2026-03-28', condition: 'excellent', status: 'returned' },
        { id: 'RT005', customer: 'Eka Nurul', equipment: 'Canon EOS R6 Mark II', returnDate: '2026-03-30', condition: 'good', status: 'pending' },
        { id: 'RT006', customer: 'Fajar Aditya', equipment: 'Sony A7 III', returnDate: '2026-03-27', condition: 'poor', status: 'damaged' },
        { id: 'RT007', customer: 'Gita Pertiwi', equipment: 'Panasonic GH6', returnDate: '2026-03-26', condition: 'good', status: 'returned' },
        { id: 'RT008', customer: 'Hadi Pranata', equipment: 'Sigma 18-35mm f/1.8', returnDate: '2026-03-30', condition: 'excellent', status: 'pending' },
        { id: 'RT009', customer: 'Indah Sari', equipment: 'Sony 24-70mm f/2.8', returnDate: '2026-03-25', condition: 'good', status: 'returned' },
        { id: 'RT010', customer: 'Joko Widodo', equipment: 'Canon 70-200mm f/2.8', returnDate: '2026-03-24', condition: 'fair', status: 'overdue' },
      ];

      let filteredReturns = [...returns];
      let returnsCurrentPage = 1;
      const returnsPerPage = 5;

      // Helper functions
      function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
      }

      function capitalizeFirst(str) {
        return str.charAt(0).toUpperCase() + str.slice(1);
      }

      function formatDate(dateStr) {
        const date = new Date(dateStr);
        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
      }

      function getStatusBadgeClass(status) {
        switch(status) {
          case 'pending': return 'badge-warning';
          case 'approved': return 'badge-success';
          case 'rejected': return 'badge-danger';
          case 'returned': return 'badge-success';
          case 'overdue': return 'badge-danger';
          case 'damaged': return 'badge-danger';
          default: return 'badge-info';
        }
      }

      function getConditionBadgeClass(condition) {
        switch(condition) {
          case 'excellent': return 'badge-success';
          case 'good': return 'badge-info';
          case 'fair': return 'badge-warning';
          case 'poor': return 'badge-danger';
          default: return 'badge-info';
        }
      }

      // ============================================
      // BORROWINGS TABLE
      // ============================================

      function renderBorrowingsTable() {
        const tbody = document.getElementById('borrowings-table-body');
        if (!tbody) return;

        const start = (borrowingsCurrentPage - 1) * borrowingsPerPage;
        const end = start + borrowingsPerPage;
        const pageBorrowings = filteredBorrowings.slice(start, end);

        tbody.innerHTML = pageBorrowings.map(borrowing => `
          <tr class="table-row-hover transition-colors">
            <td class="px-6 py-4">
              <span class="text-sm font-medium text-white">${escapeHtml(borrowing.id)}</span>
            </td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-neutral-800 rounded-full flex items-center justify-center">
                  <span class="text-xs font-medium text-neutral-300">${borrowing.customer.charAt(0)}</span>
                </div>
                <div>
                  <p class="text-sm font-medium text-white">${escapeHtml(borrowing.customer)}</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 text-sm text-neutral-300">${escapeHtml(borrowing.equipment)}</td>
            <td class="px-6 py-4 text-sm text-neutral-400">${formatDate(borrowing.startDate)} - ${formatDate(borrowing.endDate)}</td>
            <td class="px-6 py-4 text-sm font-semibold text-white">$${borrowing.amount}</td>
            <td class="px-6 py-4">
              <span class="badge ${getStatusBadgeClass(borrowing.status)}">${capitalizeFirst(borrowing.status)}</span>
            </td>
            <td class="px-6 py-4 text-right">
              <div class="flex items-center justify-end gap-2">
                ${borrowing.status === 'pending' ? `
                  <button onclick="approveBorrowing('${borrowing.id}')" class="p-2 text-neutral-400 hover:text-green-400 hover:bg-neutral-800 rounded transition-colors" title="Setujui">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                  </button>
                  <button onclick="rejectBorrowing('${borrowing.id}')" class="p-2 text-neutral-400 hover:text-red-400 hover:bg-neutral-800 rounded transition-colors" title="Tolak">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                  </button>
                ` : `
                  <button class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="View">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                  </button>
                `}
              </div>
            </td>
          </tr>
        `).join('');

        // Update pagination info
        document.getElementById('borrowings-shown').textContent = Math.min(filteredBorrowings.length, end - start);
        document.getElementById('borrowings-total').textContent = filteredBorrowings.length;

        // Render pagination buttons
        renderPagination('borrowings', filteredBorrowings.length, borrowingsPerPage, borrowingsCurrentPage);
      }

      function approveBorrowing(id) {
        const borrowing = borrowings.find(b => b.id === id);
        if (borrowing) {
          borrowing.status = 'approved';
          filterBorrowings();
          renderBorrowingsTable();
        }
      }

      function rejectBorrowing(id) {
        const borrowing = borrowings.find(b => b.id === id);
        if (borrowing) {
          borrowing.status = 'rejected';
          filterBorrowings();
          renderBorrowingsTable();
        }
      }

      // ============================================
      // RETURNS TABLE
      // ============================================

      function renderReturnsTable() {
        const tbody = document.getElementById('returns-table-body');
        if (!tbody) return;

        const start = (returnsCurrentPage - 1) * returnsPerPage;
        const end = start + returnsPerPage;
        const pageReturns = filteredReturns.slice(start, end);

        tbody.innerHTML = pageReturns.map(returnItem => `
          <tr class="table-row-hover transition-colors">
            <td class="px-6 py-4">
              <span class="text-sm font-medium text-white">${escapeHtml(returnItem.id)}</span>
            </td>
            <td class="px-6 py-4">
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 bg-neutral-800 rounded-full flex items-center justify-center">
                  <span class="text-xs font-medium text-neutral-300">${returnItem.customer.charAt(0)}</span>
                </div>
                <div>
                  <p class="text-sm font-medium text-white">${escapeHtml(returnItem.customer)}</p>
                </div>
              </div>
            </td>
            <td class="px-6 py-4 text-sm text-neutral-300">${escapeHtml(returnItem.equipment)}</td>
            <td class="px-6 py-4 text-sm text-neutral-400">${formatDate(returnItem.returnDate)}</td>
            <td class="px-6 py-4">
              <span class="badge ${getStatusBadgeClass(returnItem.status)}">${capitalizeFirst(returnItem.status)}</span>
            </td>
            <td class="px-6 py-4 text-right">
              <div class="flex items-center justify-end gap-2">
                ${returnItem.status === 'pending' ? `
                  <button onclick="markReturned('${returnItem.id}')" class="p-2 text-neutral-400 hover:text-green-400 hover:bg-neutral-800 rounded transition-colors" title="Mark as Returned">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                  </button>
                  <button onclick="markDamaged('${returnItem.id}')" class="p-2 text-neutral-400 hover:text-red-400 hover:bg-neutral-800 rounded transition-colors" title="Mark as Damaged">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                  </button>
                ` : `
                  <button class="p-2 text-neutral-400 hover:text-white hover:bg-neutral-800 rounded transition-colors" title="View Details">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                  </button>
                `}
              </div>
            </td>
          </tr>
        `).join('');

        // Update pagination info
        document.getElementById('returns-shown').textContent = Math.min(filteredReturns.length, end - start);
        document.getElementById('returns-total').textContent = filteredReturns.length;

        // Render pagination buttons
        renderPagination('returns', filteredReturns.length, returnsPerPage, returnsCurrentPage);
      }

      function markReturned(id) {
        const returnItem = returns.find(r => r.id === id);
        if (returnItem) {
          returnItem.status = 'returned';
          filterReturns();
          renderReturnsTable();
        }
      }

      function markDamaged(id) {
        const returnItem = returns.find(r => r.id === id);
        if (returnItem) {
          returnItem.status = 'damaged';
          filterReturns();
          renderReturnsTable();
        }
      }

      // ============================================
      // PAGINATION
      // ============================================

      function renderPagination(type, totalItems, itemsPerPage, currentPage) {
        const totalPages = Math.ceil(totalItems / itemsPerPage);
        const pageNumbersContainer = document.getElementById(`${type}-page-numbers`);
        const prevBtn = document.getElementById(`${type}-prev`);
        const nextBtn = document.getElementById(`${type}-next`);

        if (!pageNumbersContainer) return;

        pageNumbersContainer.innerHTML = '';

        for (let i = 1; i <= totalPages; i++) {
          const btn = document.createElement('button');
          btn.textContent = i;
          btn.className = `px-3 py-1 text-sm font-medium rounded-lg transition-colors ${
            i === currentPage
              ? 'bg-white text-black'
              : 'bg-neutral-800 border border-neutral-700 text-neutral-300 hover:bg-neutral-700'
          }`;
          btn.addEventListener('click', () => {
            if (type === 'borrowings') {
              borrowingsCurrentPage = i;
              renderBorrowingsTable();
            } else if (type === 'returns') {
              returnsCurrentPage = i;
              renderReturnsTable();
            }
          });
          pageNumbersContainer.appendChild(btn);
        }

        if (prevBtn) {
          prevBtn.disabled = currentPage === 1;
          prevBtn.onclick = () => {
            if (currentPage > 1) {
              if (type === 'borrowings') {
                borrowingsCurrentPage--;
                renderBorrowingsTable();
              } else if (type === 'returns') {
                returnsCurrentPage--;
                renderReturnsTable();
              }
            }
          };
        }

        if (nextBtn) {
          nextBtn.disabled = currentPage === totalPages;
          nextBtn.onclick = () => {
            if (currentPage < totalPages) {
              if (type === 'borrowings') {
                borrowingsCurrentPage++;
                renderBorrowingsTable();
              } else if (type === 'returns') {
                returnsCurrentPage++;
                renderReturnsTable();
              }
            }
          };
        }
      }

      // ============================================
      // FILTER & SEARCH
      // ============================================

      function filterBorrowings() {
        const statusFilter = document.getElementById('approve-status-filter')?.value || '';
        const dateFilter = document.getElementById('approve-date-filter')?.value || '';
        const searchFilter = document.getElementById('approve-search')?.value.toLowerCase() || '';

        filteredBorrowings = borrowings.filter(borrowing => {
          let match = true;

          if (statusFilter && borrowing.status !== statusFilter) match = false;

          if (dateFilter) {
            const borrowingDate = new Date(borrowing.startDate);
            const now = new Date();
            if (dateFilter === 'today') {
              match = match && borrowingDate.toDateString() === now.toDateString();
            } else if (dateFilter === 'week') {
              const weekAgo = new Date(now.getTime() - 7 * 24 * 60 * 60 * 1000);
              match = match && borrowingDate >= weekAgo;
            } else if (dateFilter === 'month') {
              match = match && borrowingDate.getMonth() === now.getMonth() && borrowingDate.getFullYear() === now.getFullYear();
            }
          }

          if (searchFilter) {
            const searchMatch = borrowing.id.toLowerCase().includes(searchFilter) ||
                              borrowing.customer.toLowerCase().includes(searchFilter) ||
                              borrowing.equipment.toLowerCase().includes(searchFilter);
            match = match && searchMatch;
          }

          return match;
        });

        borrowingsCurrentPage = 1;
        renderBorrowingsTable();
      }

      function filterReturns() {
        const statusFilter = document.getElementById('returns-status-filter')?.value || '';
        const searchFilter = document.getElementById('returns-search')?.value.toLowerCase() || '';

        filteredReturns = returns.filter(returnItem => {
          let match = true;

          if (statusFilter && returnItem.status !== statusFilter) match = false;

          if (searchFilter) {
            const searchMatch = returnItem.id.toLowerCase().includes(searchFilter) ||
                              returnItem.customer.toLowerCase().includes(searchFilter) ||
                              returnItem.equipment.toLowerCase().includes(searchFilter);
            match = match && searchMatch;
          }

          return match;
        });

        returnsCurrentPage = 1;
        renderReturnsTable();
      }

      // Add event listeners for filters
      document.addEventListener('DOMContentLoaded', () => {
        // Borrowings filters
        const approveStatusFilter = document.getElementById('approve-status-filter');
        const approveDateFilter = document.getElementById('approve-date-filter');
        const approveSearch = document.getElementById('approve-search');
        const approveFilterBtn = document.getElementById('approve-filter-btn');
        const approveFilterDropdown = document.getElementById('approve-filter-dropdown');

        if (approveStatusFilter) approveStatusFilter.addEventListener('change', filterBorrowings);
        if (approveDateFilter) approveDateFilter.addEventListener('change', filterBorrowings);
        if (approveSearch) approveSearch.addEventListener('input', filterBorrowings);

        if (approveFilterBtn && approveFilterDropdown) {
          approveFilterBtn.addEventListener('click', () => {
            approveFilterDropdown.classList.toggle('hidden');
          });
        }

        // Returns filters
        const returnsStatusFilter = document.getElementById('returns-status-filter');
        const returnsSearch = document.getElementById('returns-search');
        const returnsFilterBtn = document.getElementById('returns-filter-btn');
        const returnsFilterDropdown = document.getElementById('returns-filter-dropdown');

        if (returnsStatusFilter) returnsStatusFilter.addEventListener('change', filterReturns);
        if (returnsSearch) returnsSearch.addEventListener('input', filterReturns);

        if (returnsFilterBtn && returnsFilterDropdown) {
          returnsFilterBtn.addEventListener('click', () => {
            returnsFilterDropdown.classList.toggle('hidden');
          });
        }

        // Close filter dropdowns when clicking outside
        document.addEventListener('click', (e) => {
          if (approveFilterDropdown && !approveFilterBtn.contains(e.target) && !approveFilterDropdown.contains(e.target)) {
            approveFilterDropdown.classList.add('hidden');
          }
          if (returnsFilterDropdown && !returnsFilterBtn.contains(e.target) && !returnsFilterDropdown.contains(e.target)) {
            returnsFilterDropdown.classList.add('hidden');
          }
        });
      });

      // ============================================
      // REPORTS & ANALYTICS
      // ============================================

      let mainChart = null;
      let categoryChart = null;
      let topEquipmentChart = null;

      // Sample report data (30 days)
      const revenueData = {
        labels: ['Day 1', 'Day 5', 'Day 10', 'Day 15', 'Day 20', 'Day 25', 'Day 30'],
        values: [1200, 1900, 1500, 2200, 2800, 2400, 3200]
      };

      const userGrowthData = {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        values: [800, 950, 1100, 1250, 1400, 1600]
      };

      const inventoryData = {
        labels: ['Mirrorless', 'DSLR', 'Lenses', 'Video', 'Audio', 'Tripods', 'Lighting', 'Accessories'],
        values: [42, 18, 156, 67, 34, 89, 45, 203]
      };

      const transactionVolumeData = {
        labels: ['Day 1', 'Day 5', 'Day 10', 'Day 15', 'Day 20', 'Day 25', 'Day 30'],
        values: [15, 22, 18, 25, 30, 28, 35]
      };

      const topEquipmentData = {
        labels: ['Sony A7 IV', 'Canon R5', 'Fujifilm X-T5', 'Nikon Z8', 'Sigma fp L'],
        values: [45, 38, 32, 28, 25]
      };

      // Generate report based on type and date range
      function generateReport() {
        const reportType = document.getElementById('report-type').value;
        const dateRange = document.getElementById('report-date-range').value;
        
        // Update summary stats based on report type
        updateSummaryStats(reportType);
        
        // Update charts
        updateCharts(reportType);
        
        // Update data table
        updateReportTable(reportType);
        
        // Show success notification (could be enhanced with toast)
        console.log(`Report generated: ${reportType}, Date range: ${dateRange}`);
      }

      // Update summary statistics
      function updateSummaryStats(reportType) {
        const stats = {
          revenue: { total: '$8,450', change: '+15%', changeClass: 'text-green-400' },
          users: { total: '1,248', change: '+12%', changeClass: 'text-green-400' },
          inventory: { total: '654', change: '+8%', changeClass: 'text-green-400' },
          transactions: { total: '567', change: '+24%', changeClass: 'text-green-400' }
        };

        const selectedStats = stats[reportType] || stats.revenue;

        // Update based on report type
        if (reportType === 'revenue') {
          document.getElementById('report-total-revenue').textContent = selectedStats.total;
          document.getElementById('report-total-revenue').nextElementSibling.textContent = selectedStats.change;
          document.getElementById('report-total-revenue').nextElementSibling.className = `text-xs ${selectedStats.changeClass} mt-2`;
        } else if (reportType === 'users') {
          // For staff dashboard, we'll use the transactions card for users
          document.getElementById('report-total-transactions').textContent = selectedStats.total;
          document.getElementById('report-total-transactions').nextElementSibling.textContent = selectedStats.change;
          document.getElementById('report-total-transactions').nextElementSibling.className = `text-xs ${selectedStats.changeClass} mt-2`;
        } else if (reportType === 'inventory') {
          // Use transactions card for inventory too
          document.getElementById('report-total-transactions').textContent = selectedStats.total;
          document.getElementById('report-total-transactions').nextElementSibling.textContent = selectedStats.change;
          document.getElementById('report-total-transactions').nextElementSibling.className = `text-xs ${selectedStats.changeClass} mt-2`;
        } else if (reportType === 'transactions') {
          document.getElementById('report-total-transactions').textContent = selectedStats.total;
          document.getElementById('report-total-transactions').nextElementSibling.textContent = selectedStats.change;
          document.getElementById('report-total-transactions').nextElementSibling.className = `text-xs ${selectedStats.changeClass} mt-2`;
        }
      }

      // Update charts based on report type
      function updateCharts(reportType) {
        // Destroy existing charts if they exist
        if (mainChart) mainChart.destroy();
        if (categoryChart) categoryChart.destroy();
        if (topEquipmentChart) topEquipmentChart.destroy();

        // Main chart (line chart)
        const mainCtx = document.getElementById('mainChart');
        if (mainCtx) {
          let mainData, mainLabel;

          switch(reportType) {
            case 'revenue':
              mainData = revenueData.values;
              mainLabel = 'Revenue ($)';
              break;
            case 'users':
              mainData = userGrowthData.values;
              mainLabel = 'Users';
              break;
            case 'inventory':
              mainData = inventoryData.values;
              mainLabel = 'Items';
              break;
            case 'transactions':
              mainData = transactionVolumeData.values;
              mainLabel = 'Transactions';
              break;
            default:
              mainData = revenueData.values;
              mainLabel = 'Revenue ($)';
          }

          mainChart = new Chart(mainCtx, {
            type: 'line',
            data: {
              labels: reportType === 'inventory' ? inventoryData.labels : (reportType === 'users' ? userGrowthData.labels : revenueData.labels),
              datasets: [{
                label: mainLabel,
                data: mainData,
                borderColor: '#ffffff',
                backgroundColor: 'rgba(255, 255, 255, 0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#000000',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                legend: {
                  display: false
                }
              },
              scales: {
                x: {
                  grid: {
                    color: 'rgba(255, 255, 255, 0.1)'
                  },
                  ticks: {
                    color: '#9ca3af'
                  }
                },
                y: {
                  grid: {
                    color: 'rgba(255, 255, 255, 0.1)'
                  },
                  ticks: {
                    color: '#9ca3af'
                  }
                }
              }
            }
          });
        }

        // Category distribution chart (doughnut)
        const categoryCtx = document.getElementById('categoryChart');
        if (categoryCtx) {
          categoryChart = new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
              labels: inventoryData.labels,
              datasets: [{
                data: inventoryData.values,
                backgroundColor: [
                  'rgba(59, 130, 246, 0.8)',   // blue
                  'rgba(34, 197, 94, 0.8)',    // green
                  'rgba(168, 85, 247, 0.8)',   // purple
                  'rgba(251, 191, 36, 0.8)',   // yellow
                  'rgba(239, 68, 68, 0.8)',    // red
                  'rgba(99, 102, 241, 0.8)',   // indigo
                  'rgba(249, 115, 22, 0.8)',   // orange
                  'rgba(20, 184, 166, 0.8)'    // teal
                ],
                borderColor: '#000000',
                borderWidth: 2
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              plugins: {
                legend: {
                  position: 'right',
                  labels: {
                    color: '#9ca3af',
                    padding: 15,
                    font: {
                      size: 11
                    }
                  }
                }
              }
            }
          });
        }

        // Top equipment chart (horizontal bar)
        const topEquipmentCtx = document.getElementById('topEquipmentChart');
        if (topEquipmentCtx) {
          topEquipmentChart = new Chart(topEquipmentCtx, {
            type: 'bar',
            data: {
              labels: topEquipmentData.labels,
              datasets: [{
                label: 'Rentals',
                data: topEquipmentData.values,
                backgroundColor: 'rgba(59, 130, 246, 0.8)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 1
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: false,
              indexAxis: 'y',
              plugins: {
                legend: {
                  display: false
                }
              },
              scales: {
                x: {
                  grid: {
                    color: 'rgba(255, 255, 255, 0.1)'
                  },
                  ticks: {
                    color: '#9ca3af'
                  }
                },
                y: {
                  grid: {
                    display: false
                  },
                  ticks: {
                    color: '#9ca3af'
                  }
                }
              }
            }
          });
        }
      }

      // Update report data table
      function updateReportTable(reportType) {
        const tbody = document.getElementById('report-table-body');
        if (!tbody) return;
        
        // Generate sample data based on report type
        let tableData = [];
        
        if (reportType === 'revenue') {
          tableData = [
            { date: '2026-03-30', metric: 'Daily Revenue', value: '$3,200', change: '+8%', positive: true },
            { date: '2026-03-29', metric: 'Daily Revenue', value: '$2,400', change: '-3%', positive: false },
            { date: '2026-03-28', metric: 'Daily Revenue', value: '$2,800', change: '+12%', positive: true },
            { date: '2026-03-27', metric: 'Daily Revenue', value: '$2,200', change: '+5%', positive: true },
            { date: '2026-03-26', metric: 'Daily Revenue', value: '$1,500', change: '-2%', positive: false }
          ];
        } else if (reportType === 'users') {
          tableData = [
            { date: '2026-03-30', metric: 'New Registrations', value: '24', change: '+15%', positive: true },
            { date: '2026-03-29', metric: 'New Registrations', value: '18', change: '+8%', positive: true },
            { date: '2026-03-28', metric: 'New Registrations', value: '22', change: '+20%', positive: true },
            { date: '2026-03-27', metric: 'New Registrations', value: '15', change: '-5%', positive: false },
            { date: '2026-03-26', metric: 'New Registrations', value: '19', change: '+12%', positive: true }
          ];
        } else if (reportType === 'inventory') {
          tableData = [
            { date: '2026-03-30', metric: 'Items Added', value: '12', change: '+20%', positive: true },
            { date: '2026-03-29', metric: 'Items Removed', value: '5', change: '-10%', positive: false },
            { date: '2026-03-28', metric: 'Items Added', value: '8', change: '+5%', positive: true },
            { date: '2026-03-27', metric: 'Items Added', value: '15', change: '+25%', positive: true },
            { date: '2026-03-26', metric: 'Items Removed', value: '3', change: '-2%', positive: false }
          ];
        } else {
          tableData = [
            { date: '2026-03-30', metric: 'Completed', value: '35', change: '+18%', positive: true },
            { date: '2026-03-29', metric: 'Completed', value: '28', change: '+10%', positive: true },
            { date: '2026-03-28', metric: 'Completed', value: '25', change: '+8%', positive: true },
            { date: '2026-03-27', metric: 'Completed', value: '22', change: '-5%', positive: false },
            { date: '2026-03-26', metric: 'Completed', value: '18', change: '+3%', positive: true }
          ];
        }

        tbody.innerHTML = tableData.map(row => `
          <tr class="table-row-hover transition-colors">
            <td class="px-6 py-4 text-sm text-neutral-300">${row.date}</td>
            <td class="px-6 py-4 text-sm text-neutral-300">${row.metric}</td>
            <td class="px-6 py-4 text-sm font-semibold text-white">${row.value}</td>
            <td class="px-6 py-4">
              <span class="text-sm ${row.positive ? 'text-green-400' : 'text-red-400'}">
                ${row.change}
              </span>
            </td>
          </tr>
        `).join('');
      }

      // Export report functionality
      function exportReport(format) {
        const reportType = document.getElementById('report-type').value;
        const dateRange = document.getElementById('report-date-range').value;
        
        // In a real application, this would generate and download a file
        // For demo purposes, we'll show an alert
        alert(`Exporting ${reportType} report as ${format.toUpperCase()}...\n\nIn a production environment, this would:\n- Generate a ${format.toUpperCase()} file with the selected data\n- Include charts and tables\n- Trigger a download to the user's computer`);
        
        // Example implementation for CSV export:
        if (format === 'csv') {
          const csvContent = "data:text/csv;charset=utf-8,Date,Metric,Value,Change\n2026-03-30,Daily Revenue,3200,+8%\n2026-03-29,Daily Revenue,2400,-3%";
          const encodedUri = encodeURI(csvContent);
          const link = document.createElement("a");
          link.setAttribute("href", encodedUri);
          link.setAttribute("download", `report-${reportType}-${new Date().toISOString().split('T')[0]}.csv`);
          document.body.appendChild(link);
          link.click();
          document.body.removeChild(link);
        }
      }

      // Toggle custom date range visibility
      document.getElementById('report-date-range').addEventListener('change', function() {
        const customRange = document.getElementById('custom-date-range');
        if (this.value === 'custom') {
          customRange.classList.remove('hidden');
          customRange.classList.add('flex');
        } else {
          customRange.classList.add('hidden');
          customRange.classList.remove('flex');
        }
      });

      // Initialize reports when section becomes visible
      const originalShowSection8 = showSection;
      showSection = function(sectionId) {
        originalShowSection8(sectionId);
        if (sectionId === 'reports') {
          // Initialize charts with default data
          generateReport();
        }
      };
    </script>
  </body>
</html>

HTML,
    ];
}

function load_embedded_template($name)
{
    $templates = embedded_template_map();

    return $templates[$name] ?? "";
}
