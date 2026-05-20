<?php
require_once 'db.php';

try {
    $totalInnovations = $pdo->query("SELECT COUNT(*) FROM innovation")->fetchColumn();
} catch (PDOException $e) {
    $totalInnovations = 0;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Community of Practice — AI Innovators</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Plus Jakarta Sans', 'sans-serif'] },
          colors: {
            brand: {
              50: '#eef5ff', 100: '#daeaff', 200: '#bcd7ff',
              700: '#1340eb', 800: '#1535be', 900: '#162f95', 950: '#111f5c',
            },
            accent: { 400: '#34d399', 500: '#10b981', 600: '#059669' }
          }
        }
      }
    }
  </script>
  <style>
    [class*="animate-fade"] { opacity: 0; }
    .delay-100 { animation-delay: .1s; }
    .delay-200 { animation-delay: .2s; }
    .delay-300 { animation-delay: .3s; }
    .delay-400 { animation-delay: .4s; }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(28px); }
      to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeIn {
      from { opacity: 0; } to { opacity: 1; }
    }
    @keyframes statPop {
      from { opacity: 0; transform: scale(.6); }
      to   { opacity: 1; transform: scale(1); }
    }

    .animate-fade-up  { animation: fadeUp  .8s ease forwards; }
    .animate-fade-in  { animation: fadeIn  1s  ease forwards; }
    .stat-pop         { animation: statPop .7s cubic-bezier(.34,1.56,.64,1) .4s both; }

    .glass {
      background: rgba(255,255,255,.12);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255,255,255,.22);
    }
    .hero-overlay {
      background: linear-gradient(135deg,
        rgba(17,31,92,.80) 0%,
        rgba(21,53,190,.55) 55%,
        rgba(5,150,105,.30) 100%);
    }
    .card-lift {
      transition: transform .25s ease, box-shadow .25s ease;
    }
    .card-lift:hover {
      transform: translateY(-6px);
      box-shadow: 0 20px 40px rgba(0,0,0,.10);
    }
    .nav-link { position: relative; }
    .nav-link::after {
      content: ''; position: absolute; bottom: -3px; left: 0;
      width: 0; height: 2px; background: #10b981;
      transition: width .25s ease;
    }
    .nav-link:hover::after { width: 100%; }
    .gradient-text {
      background: linear-gradient(135deg, #fff 0%, #6ee7b7 100%);
      -webkit-background-clip: text; -webkit-text-fill-color: transparent;
      background-clip: text;
    }
  </style>
</head>

<body class="font-sans bg-slate-50 min-h-screen flex flex-col">

<!-- ── Header ── -->
<header class="fixed top-0 left-0 w-full z-50 bg-white/95 backdrop-blur-md border-b border-slate-100 shadow-sm">
  <div class="max-w-7xl mx-auto px-6">
    <div class="flex items-center justify-between h-20">

      <!-- Left logo -->
      <img src="pictures/AI4D.png" alt="AI4D" class="h-11 w-auto object-contain">

      <!-- Centre title -->
      <div class="hidden md:flex flex-col items-center select-none">
        <span class="text-xl lg:text-2xl font-extrabold text-brand-950 tracking-tight leading-none">
          Community of Practice
        </span>
        <span class="text-[10px] font-bold tracking-[.18em] uppercase text-accent-600 mt-1">
          AI Innovators Network
        </span>
      </div>

      <!-- Right: nav + CTA + logo -->
      <div class="flex items-center gap-5">
        <nav class="hidden lg:flex items-center gap-6 text-sm font-semibold text-slate-600">
          <a href="register_innovation.php" class="nav-link hover:text-brand-800 transition">Register</a>
          <a href="dashboards.php"          class="nav-link hover:text-brand-800 transition">Dashboard</a>
          <a href="contact.php"             class="nav-link hover:text-brand-800 transition">Contact</a>
        </nav>

        <a href="register_innovation.php"
           class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 bg-accent-500
                  text-white text-sm font-bold rounded-lg hover:bg-accent-600 transition shadow-sm">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
          </svg>
          Add Innovation
        </a>

        <img src="pictures/Logo.png" alt="Logo" class="h-14 w-auto object-contain">
      </div>
    </div>
  </div>
</header>

<!-- ── Hero ── -->
<section class="relative flex flex-col justify-center items-center text-center w-full"
         style="min-height:680px; padding-top:80px;">

  <img src="pictures/many.jpg" alt="African community"
       class="absolute inset-0 w-full h-full object-cover object-top">
  <div class="absolute inset-0 hero-overlay"></div>

  <!-- subtle dot grid -->
  <div class="absolute inset-0 opacity-[.07]"
       style="background-image:radial-gradient(circle,#fff 1px,transparent 1px);background-size:28px 28px;"></div>

  <div class="relative z-10 max-w-4xl text-white px-6 py-16">

    <!-- Badge -->
    <div class="inline-flex items-center gap-2 glass rounded-full px-4 py-1.5
                text-xs font-bold text-white/90 mb-7 animate-fade-in">
      <span class="w-2 h-2 rounded-full bg-accent-400 animate-pulse"></span>
      Africa's Premier AI Innovation Network
    </div>

    <h2 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold mb-5
               animate-fade-up leading-[1.08] tracking-tight">
      Where African AI<br>
      <span class="gradient-text">Innovators Thrive</span>
    </h2>

    <p class="text-base sm:text-lg text-white/75 mb-10 animate-fade-up delay-200
              max-w-2xl mx-auto leading-relaxed">
      Connect, collaborate, and showcase your AI innovations across Africa.
      Share your projects, learn from peers, and amplify your impact continent-wide.
    </p>

    <div class="flex flex-wrap justify-center gap-4 animate-fade-up delay-400">
      <a href="register_innovation.php"
         class="group inline-flex items-center gap-2 px-8 py-3.5 bg-accent-500 text-white
                font-bold rounded-xl hover:bg-accent-600 transition-all duration-200
                shadow-lg shadow-accent-500/30 hover:shadow-accent-500/50 hover:-translate-y-0.5 text-base">
        <svg class="h-5 w-5 group-hover:rotate-90 transition-transform duration-300"
             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Register Your Innovation
      </a>
      <a href="dashboards.php"
         class="inline-flex items-center gap-2 px-8 py-3.5 glass text-white font-bold
                rounded-xl hover:bg-white/20 transition-all duration-200
                border border-white/30 hover:-translate-y-0.5 text-base">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round"
                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
        </svg>
        View Dashboard
      </a>
    </div>
  </div>

  <!-- scroll hint -->
  <div class="absolute bottom-6 left-1/2 -translate-x-1/2 animate-bounce text-white/50 z-10">
    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
      <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
    </svg>
  </div>
</section>

<!-- ── Stats Bar ── -->
<div class="bg-brand-950 text-white">
  <div class="max-w-4xl mx-auto px-6 py-10">
    <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-white/10 text-center">

      <div class="py-4 sm:py-0 stat-pop">
        <div class="text-4xl font-extrabold text-accent-400"><?= number_format($totalInnovations) ?></div>
        <div class="text-xs font-bold uppercase tracking-widest text-white/40 mt-1">Innovations Registered</div>
      </div>

      <div class="py-4 sm:py-0 sm:px-8 stat-pop" style="animation-delay:.55s">
        <div class="text-4xl font-extrabold text-accent-400">20+</div>
        <div class="text-xs font-bold uppercase tracking-widest text-white/40 mt-1">African Countries</div>
      </div>

      <div class="py-4 sm:py-0 sm:px-8 stat-pop" style="animation-delay:.7s">
        <div class="text-4xl font-extrabold text-accent-400">Growing</div>
        <div class="text-xs font-bold uppercase tracking-widest text-white/40 mt-1">Community Network</div>
      </div>

    </div>
  </div>
</div>

<!-- ── Features ── -->
<section class="bg-slate-50 py-20">
  <div class="max-w-6xl mx-auto px-6">

    <div class="text-center mb-14">
      <span class="inline-block px-3 py-1 bg-brand-100 text-brand-700
                   text-xs font-bold rounded-full uppercase tracking-widest mb-3">
        Why Join Us
      </span>
      <h3 class="text-3xl sm:text-4xl font-extrabold text-brand-950 mb-3">
        Built for African Innovators
      </h3>
      <p class="text-slate-500 max-w-md mx-auto text-sm leading-relaxed">
        A platform purpose-built to amplify AI innovation across the continent.
      </p>
    </div>

    <div class="grid md:grid-cols-3 gap-6">

      <!-- Showcase -->
      <a href="register_innovation.php" data-analytics="showcase_click" class="group block">
        <div class="card-lift bg-white rounded-2xl p-8 h-full flex flex-col border border-slate-100 shadow-sm">
          <div class="w-14 h-14 bg-brand-50 rounded-xl flex items-center justify-center
                      text-2xl mb-6 group-hover:bg-brand-100 transition">🚀</div>
          <h4 class="text-lg font-bold text-brand-950 mb-2">Showcase Your Work</h4>
          <p class="text-slate-500 text-sm leading-relaxed flex-1">
            Register your innovations to increase visibility, drive meaningful connections,
            and expand your reach across Africa and the global innovation ecosystem.
          </p>
          <div class="mt-6 inline-flex items-center gap-1 text-sm font-bold text-accent-600 group-hover:gap-2 transition-all">
            Get started <span>→</span>
          </div>
        </div>
      </a>

      <!-- Collaborate -->
      <div class="card-lift bg-white rounded-2xl p-8 h-full flex flex-col border border-slate-100 shadow-sm">
        <div class="w-14 h-14 bg-amber-50 rounded-xl flex items-center justify-center text-2xl mb-6">🤝</div>
        <div class="flex items-center gap-2 mb-2">
          <h4 class="text-lg font-bold text-brand-950">Collaborate</h4>
          <span class="text-xs bg-amber-100 text-amber-700 font-bold px-2 py-0.5 rounded-full">Coming Soon</span>
        </div>
        <p class="text-slate-500 text-sm leading-relaxed flex-1">
          Work with fellow innovators to share ideas and solve real-world challenges,
          supported by mentorship in responsible AI and ethics.
        </p>
      </div>

      <!-- Track Progress -->
      <a href="dashboards.php" data-analytics="track_progress_click" class="group block">
        <div class="card-lift bg-white rounded-2xl p-8 h-full flex flex-col border border-slate-100 shadow-sm">
          <div class="w-14 h-14 bg-green-50 rounded-xl flex items-center justify-center
                      text-2xl mb-6 group-hover:bg-green-100 transition">📊</div>
          <h4 class="text-lg font-bold text-brand-950 mb-2">Track Progress</h4>
          <p class="text-slate-500 text-sm leading-relaxed flex-1">
            Monitor your projects' growth and sector impact toward responsible scaling —
            guided by Africa's needs and the communities you serve.
          </p>
          <div class="mt-6 inline-flex items-center gap-1 text-sm font-bold text-accent-600 group-hover:gap-2 transition-all">
            View dashboard <span>→</span>
          </div>
        </div>
      </a>

    </div>
  </div>
</section>

<!-- ── CTA Banner ── -->
<section class="bg-gradient-to-r from-brand-950 via-brand-900 to-brand-700 py-16">
  <div class="max-w-3xl mx-auto px-6 text-center">
    <h3 class="text-2xl sm:text-3xl font-extrabold text-white mb-3">
      Ready to share your innovation with Africa?
    </h3>
    <p class="text-white/60 mb-8 text-sm">
      Join innovators already building Africa's AI future on our platform.
    </p>
    <a href="register_innovation.php"
       class="inline-flex items-center gap-2 px-8 py-3.5 bg-white text-brand-900
              font-bold rounded-xl hover:bg-slate-100 transition shadow-lg text-base">
      Register Your Innovation Today
      <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
        <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
      </svg>
    </a>
  </div>
</section>

<!-- ── Footer ── -->
<footer class="bg-brand-950 text-white">
  <div class="max-w-7xl mx-auto px-6 pt-14 pb-8">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">

      <!-- About -->
      <div class="sm:col-span-2 lg:col-span-1">
        <img src="pictures/AI4D.png" alt="AI4D" class="h-8 w-auto object-contain brightness-0 invert opacity-60 mb-4">
        <p class="text-slate-400 text-sm leading-relaxed mb-5">
          A continental community of innovators, project builders, and change-makers
          collaborating to drive AI impact across Africa.
        </p>
        <a href="https://acts-net.org/programme/acaii/" target="_blank" rel="noopener noreferrer"
           class="text-sm font-bold text-accent-400 hover:text-accent-300 transition">
          Learn more about us →
        </a>
      </div>

      <!-- Platform -->
      <div>
        <h4 class="text-xs font-bold uppercase tracking-widest text-slate-500 mb-4">Platform</h4>
        <ul class="space-y-2.5 text-sm">
          <li><a href="register_innovation.php" class="text-slate-300 hover:text-white transition">Register Innovation</a></li>
          <li><a href="dashboards.php"          class="text-slate-300 hover:text-white transition">Dashboard</a></li>
          <li><a href="contact.php"             class="text-slate-300 hover:text-white transition">Contact Us</a></li>
        </ul>
      </div>

      <!-- Resources -->
      <div>
        <h4 class="text-xs font-bold uppercase tracking-widest text-slate-500 mb-4">Resources</h4>
        <ul class="space-y-2.5 text-sm">
          <li><a href="#" class="text-slate-300 hover:text-white transition">Programs</a></li>
          <li><a href="#" class="text-slate-300 hover:text-white transition">Research</a></li>
          <li><a href="#" class="text-slate-300 hover:text-white transition">Events</a></li>
          <li><a href="#" class="text-slate-300 hover:text-white transition">Blog</a></li>
        </ul>
      </div>

      <!-- Funders -->
      <div>
        <h4 class="text-xs font-bold uppercase tracking-widest text-slate-500 mb-4">Supported By</h4>
        <div class="flex flex-wrap gap-3">
          <div class="h-14 w-24 flex items-center justify-center bg-white/10 hover:bg-white/20 transition p-2 rounded-lg">
            <img src="pictures/idrc.jpg" alt="IDRC" class="max-h-full max-w-full object-contain">
          </div>
          <div class="h-14 w-24 flex items-center justify-center bg-white/10 hover:bg-white/20 transition p-2 rounded-lg">
            <img src="pictures/fcdouk.jpg" alt="FCDO UK" class="max-h-full max-w-full object-contain">
          </div>
        </div>
      </div>

    </div>

    <div class="border-t border-white/10 pt-6 flex flex-col sm:flex-row items-center
                justify-between gap-3 text-xs text-slate-500">
      <span>&copy; <?= date('Y') ?> Community of Practice. All rights reserved.</span>
      <div class="flex gap-4">
        <a href="#" class="hover:text-slate-300 transition">Privacy Policy</a>
        <a href="#" class="hover:text-slate-300 transition">Terms of Use</a>
      </div>
    </div>
  </div>
</footer>

<script>
document.querySelectorAll('[data-analytics]').forEach(el => {
  el.addEventListener('click', function () {
    if (typeof gtag === 'function') {
      gtag('event', 'card_click', {
        event_category: 'homepage_cards',
        event_label: this.dataset.analytics
      });
    }
  });
});
</script>
</body>
</html>