<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Flovide API Documentation</title>
  
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet" />
  <script>
    window.fcWidgetMessengerConfig = {
      open: false,
    }
  </script>
  <script src='//fw-cdn.com/16096204/7073720.js' chat='true'></script>
  <style>
    :root {
      --ink: #10233f;
      --paper: #f4f7fb;
      --accent: #2773c7;
      --accent-2: #20b486;
      --slate: #63748b;
      --glow: rgba(49, 128, 207, 0.22);
    }

    body {
      font-family: "Space Grotesk", sans-serif;
      background: var(--paper);
      color: var(--ink);
    }

    code, pre {
      font-family: "IBM Plex Mono", monospace;
      font-size: 0.875rem;
    }

    .doc-nav {
      min-height: 76px;
      background: rgba(255, 255, 255, 0.94);
      border-color: #e6ebf2;
      box-shadow: 0 4px 20px rgba(16, 35, 63, 0.04);
    }

    .doc-nav-logo {
      display: block;
      width: 172px;
      height: 40px;
      object-fit: contain;
    }

    .doc-nav-link {
      color: #53657d;
      transition: color 160ms ease;
    }

    .doc-nav-link:hover {
      color: var(--accent);
    }

    .doc-button-primary {
      background: #173b70;
      box-shadow: 0 8px 18px rgba(23, 59, 112, 0.18);
    }

    .doc-button-primary:hover {
      background: #245c9e;
      transform: translateY(-1px);
    }

    .doc-hero {
      isolation: isolate;
      overflow: hidden;
      background:
        radial-gradient(circle at 78% 24%, rgba(70, 145, 224, 0.28), transparent 28rem),
        linear-gradient(118deg, #102746 0%, #173b70 58%, #1c568e 100%);
    }

    .doc-hero::before {
      position: absolute;
      z-index: -1;
      inset: 0;
      content: "";
      opacity: 0.13;
      background-image: linear-gradient(rgba(255,255,255,.22) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.22) 1px, transparent 1px);
      background-size: 44px 44px;
      mask-image: linear-gradient(90deg, black, transparent 75%);
    }

    .hero-code-card {
      border: 1px solid rgba(255, 255, 255, 0.16);
      background: rgba(10, 25, 45, 0.74);
      box-shadow: 0 28px 70px rgba(3, 17, 35, 0.3);
      backdrop-filter: blur(14px);
    }

    .hero-code-line {
      display: block;
      overflow-wrap: anywhere;
      color: #d6e5f7;
    }

    .api-sidebar {
      border-color: #e1e8f0;
    }

    .api-sidebar nav {
      padding: 14px;
      border: 1px solid #e4eaf2;
      border-radius: 16px;
      background: rgba(255, 255, 255, 0.76);
      box-shadow: 0 8px 28px rgba(16, 35, 63, 0.04);
    }

    .api-sidebar nav a {
      border-radius: 8px;
      border-left: 3px solid transparent;
    }

    .sidebar-active {
      color: #173b70;
      border-left-color: var(--accent) !important;
      background: #edf5fd;
    }

    #api-reference section > h2,
    #api-reference section > div > h2 {
      color: #10233f;
      letter-spacing: -0.035em;
    }

    #api-reference .bg-white.rounded-2xl.border,
    #api-reference .bg-white.border {
      border-color: #e1e8f0;
      box-shadow: 0 8px 26px rgba(16, 35, 63, 0.045);
      transition: border-color 180ms ease, box-shadow 180ms ease, transform 180ms ease;
    }

    #api-reference .bg-white.rounded-2xl.border:hover {
      border-color: #c9d8e9;
      box-shadow: 0 14px 34px rgba(16, 35, 63, 0.075);
      transform: translateY(-2px);
    }

    #api-reference details {
      border-color: #e3eaf2;
      background: #f7f9fc;
    }

    #api-reference summary {
      color: #29415e;
    }

    .api-block > div {
      border: 1px solid #1e2c43;
      border-radius: 14px;
      box-shadow: 0 10px 24px rgba(13, 27, 47, 0.12);
    }

    .api-block .code-tab {
      min-height: 44px;
    }

    .api-block pre,
    #quick-start-code {
      tab-size: 2;
      white-space: pre;
    }

    #quick-start > h2 {
      color: #10233f;
      letter-spacing: -0.03em;
    }

    #quick-start > div:first-of-type > div {
      border-color: #e2e9f1;
      border-radius: 16px;
      box-shadow: 0 8px 28px rgba(16, 35, 63, 0.045);
    }

    #quick-start > div:first-of-type > div > div:first-child {
      background: #edf5fd;
      color: #173b70;
    }

    #quick-start > div:first-of-type > div > div:first-child svg {
      color: #173b70;
    }

    #quick-start > div:last-of-type {
      border: 1px solid #22314a;
      border-radius: 16px;
      box-shadow: 0 20px 46px rgba(13, 27, 47, 0.18);
    }

    #quick-start > div:last-of-type > div:first-child {
      background: #142239;
    }

    #quick-start-code {
      color: #c5dcf4;
    }

    #envPill {
      background: #e8edf4;
    }

    #envPill .bg-black {
      background: #173b70;
    }

    .mobile-menu-panel {
      border-left: 1px solid #e5eaf1;
    }

    @media (max-width: 767px) {
      .doc-nav {
        min-height: 64px;
      }

      .doc-nav-logo {
        width: 138px;
        height: 34px;
      }

      .doc-hero {
        padding-top: 116px;
        padding-bottom: 48px;
      }

      #quick-start {
        margin-bottom: 4rem;
      }

      #quick-start > div:first-of-type > div {
        padding: 20px;
      }

      #quick-start > div:last-of-type > div:last-child {
        padding: 18px;
      }

      .api-block .code-panel {
        padding: 18px;
      }

      .api-block .code-tab {
        padding: 10px 12px;
      }
    }

    .hide-scrollbar::-webkit-scrollbar { display: none; }
    .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
  </style>
</head>
<body class="antialiased">


     <nav class="doc-nav fixed top-0 z-50 w-full border-b backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
        <div class="flex items-center gap-10">
            <a href="{{ route('personal') }}" class="flex items-center gap-2" aria-label="Flovide home">
            <img class="doc-nav-logo" src="{{ asset('asserts/homepage/Logo.png') }}" alt="Flovide" />
            </a>
            <div class="hidden md:flex items-center gap-7 text-sm font-medium">
            <a href="#overview" class="doc-nav-link">Overview</a>
            <a href="#quick-start" class="doc-nav-link">Quick start</a>
            <a href="#api-reference" class="doc-nav-link">API reference</a>
            </div>
        </div>
        <div class="flex items-center gap-4">
            <a href="{{ route('contactUs') }}" class="hidden sm:block text-sm font-medium text-slate-600 hover:text-blue-800">Contact</a>
            <a href="{{ route('login') }}" class="doc-button-primary rounded-full px-5 py-2.5 text-sm font-semibold text-white transition-all">
            Get API Keys
            </a>
            <button id="mobile-menu-btn" class="md:hidden rounded-lg p-2 text-slate-600 hover:bg-slate-100" aria-label="Open documentation menu" aria-expanded="false">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
            </svg>
            </button>
        </div>
        </div>
    </nav>

    <div id="mobile-menu" class="fixed inset-0 z-40 hidden bg-slate-950/40 backdrop-blur-sm">
        <div class="mobile-menu-panel absolute right-0 top-0 h-full w-80 max-w-[88vw] bg-white p-6 shadow-xl">
        <div class="flex items-center justify-between border-b border-slate-100 pb-5">
          <span class="font-bold text-slate-900">Documentation</span>
          <button type="button" id="mobile-menu-close" class="rounded-lg p-2 text-slate-500 hover:bg-slate-100" aria-label="Close documentation menu">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"/></svg>
          </button>
        </div>
        <div class="mt-5 flex flex-col gap-1">
            <a href="#overview" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-800">Overview</a>
            <a href="#quick-start" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-800">Quick start</a>
            <a href="#api-reference" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-800">API Reference</a>
            <a href="#balances" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-800">Balances</a>
            <a href="#beneficiaries" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-800">Beneficiaries</a>
            <a href="#transactions" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-800">Transactions</a>
            <a href="#swaps" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-800">Swaps</a>
            <a href="#collections" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-800">Collections</a>
            <a href="#rates" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-800">Rates</a>
            <a href="#reference-data" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-800">Reference Data</a>
            <a href="#webhooks" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-800">Webhooks</a>
            <a href="#sdks" class="rounded-lg px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-800">SDKs</a>
            <a href="{{ route('login') }}" class="doc-button-primary mt-4 rounded-lg py-3 text-center text-sm font-semibold text-white">Get API Keys</a>
        </div>
        </div>
    </div>

    <header class="doc-hero relative pt-32 pb-20" id="overview">
      <div class="absolute -right-32 top-20 h-80 w-80 rounded-full blur-3xl" style="background:var(--glow)"></div>
      <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-[1.05fr_.95fr] lg:px-8">
        <div class="max-w-2xl">
          <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-bold uppercase tracking-[0.16em] text-blue-100">
            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
            Developer documentation · v2.4
          </span>
          <h1 class="mt-6 text-4xl font-bold leading-[1.08] tracking-tight text-white sm:text-6xl">
            Build reliable money flows.
            <span class="mt-2 block text-blue-200">Ship with confidence.</span>
          </h1>
          <p class="mt-6 max-w-xl text-base leading-7 text-blue-100/85 sm:text-lg">
            Everything you need to connect Flovide: clear API references, working examples, and secure integration guidance.
          </p>
          <div class="mt-8 flex flex-col gap-3 sm:flex-row">
            <a href="#quick-start" class="inline-flex items-center justify-center rounded-lg bg-white px-6 py-3 font-semibold text-[#173b70] shadow-lg transition hover:-translate-y-0.5 hover:bg-blue-50">Start building <span class="ml-2" aria-hidden="true">→</span></a>
            <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-lg border border-white/25 bg-white/5 px-6 py-3 font-semibold text-white transition hover:bg-white/10">Get API keys</a>
          </div>
          <div class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm text-blue-100/75">
            <span>REST API</span><span>Live &amp; test modes</span><span>Webhook guides</span>
          </div>
        </div>

        <div class="hero-code-card overflow-hidden rounded-2xl">
          <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
            <div class="flex items-center gap-3">
              <span class="flex gap-1.5" aria-hidden="true"><i class="h-2.5 w-2.5 rounded-full bg-red-400"></i><i class="h-2.5 w-2.5 rounded-full bg-amber-300"></i><i class="h-2.5 w-2.5 rounded-full bg-emerald-400"></i></span>
              <span class="text-xs font-semibold tracking-wide text-blue-100">FIRST REQUEST</span>
            </div>
            <span class="rounded-full border border-emerald-300/25 bg-emerald-300/10 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-emerald-200">GET</span>
          </div>
          <div class="p-5 sm:p-7">
            <p class="mb-4 text-xs font-medium uppercase tracking-widest text-blue-200/60">Request</p>
            <code class="hero-code-line text-xs leading-6 sm:text-sm">curl https://flovide.com/api/v1/balances \<br>&nbsp; -H "Accept: application/json" \<br>&nbsp; -H "X-Public-Key: pk_live_..." \<br>&nbsp; -H "X-Secret-Key: sk_live_..."</code>
            <div class="my-6 border-t border-white/10"></div>
            <div class="flex items-center justify-between">
              <p class="text-xs font-medium uppercase tracking-widest text-blue-200/60">Built for integrations</p>
              <span class="inline-flex items-center gap-2 text-xs text-emerald-200"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>Test environment available</span>
            </div>
          </div>
        </div>
      </div>
    </header>

  <main class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12">

    <!-- ENVIRONMENT TOGGLE -->
    <div class="flex items-center justify-end gap-2 mb-6">
      <span class="text-xs font-bold text-slate-500 uppercase tracking-widest">Environment:</span>
      <div id="envPill" class="inline-flex items-center gap-1 rounded-full bg-slate-200 p-1">
        <button id="envLiveBtn" class="env-btn px-4 py-1.5 rounded-full text-xs font-bold transition-all bg-black text-white" data-env="live">
          Live
        </button>
        <button id="envTestBtn" class="env-btn px-4 py-1.5 rounded-full text-xs font-bold transition-all text-slate-600" data-env="test">
          Test
        </button>
      </div>
    </div>

    <section id="quick-start" class="mb-24">
      <h2 class="text-2xl font-bold mb-8 flex items-center gap-3">
        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-black text-white text-sm">1</span>
        Quick Start Guide
      </h2>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <div class="p-6 bg-white rounded-2xl shadow-sm border border-black/10">
          <div class="h-10 w-10 bg-black text-white rounded-lg flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
          </div>
          <h3 class="font-bold mb-2">Create Account</h3>
          <p class="text-[#5b6070] text-sm">Sign up for an account and access your developer settings.</p>
        </div>

        <div class="p-6 bg-white rounded-2xl shadow-sm border border-black/10">
          <div class="h-10 w-10 bg-black text-white rounded-lg flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
          </div>
          <h3 class="font-bold mb-2">Generate Keys</h3>
          <p class="text-[#5b6070] text-sm">Retrieve your Public Key and Secret Key from the developer dashboard.</p>
        </div>

        <div class="p-6 bg-white rounded-2xl shadow-sm border border-black/10">
          <div class="h-10 w-10 bg-black text-white rounded-lg flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
          </div>
          <h3 class="font-bold mb-2">Make Request</h3>
          <p class="text-[#5b6070] text-sm">Pass your keys in request headers and test balances and beneficiaries.</p>
        </div>
      </div>

      <div class="bg-[#0b0d12] rounded-2xl overflow-hidden shadow-2xl">
        <div class="flex items-center justify-between px-4 py-2 bg-[#111520] border-b border-white/10">
          <div class="flex gap-1.5">
            <div class="h-3 w-3 rounded-full bg-red-500"></div>
            <div class="h-3 w-3 rounded-full bg-amber-400"></div>
            <div class="h-3 w-3 rounded-full bg-emerald-500"></div>
          </div>
          <span class="text-xs text-white/60 font-medium uppercase tracking-widest">cURL Request</span>
          <button class="copy-single text-white/50 hover:text-white transition" data-target="quick-start-code">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
            </svg>
          </button>
        </div>
        <div class="p-6 overflow-x-auto hide-scrollbar">
          <pre id="quick-start-code" class="text-[#f4a261] text-sm leading-6">curl -X GET "https://flovide.com/api/v1/balances" ^
  -H "Accept: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx"</pre>
        </div>
      </div>
    </section>

    <div class="lg:flex lg:gap-16" id="api-reference">
      <aside class="api-sidebar hidden lg:block w-64 flex-shrink-0 sticky top-24 h-[calc(100vh-6rem)] overflow-y-auto pr-4 border-r">
        <nav class="flex flex-col gap-1" aria-label="API documentation sections">
          <p class="text-xs font-bold text-[#5b6070] uppercase tracking-widest mb-2 px-3">Basics</p>
          <a href="#auth" class="px-3 py-2 text-sm font-medium text-[#5b6070] hover:text-black hover:bg-white rounded-md transition-all">Authentication</a>
          <a href="#security" class="px-3 py-2 text-sm font-medium text-[#5b6070] hover:text-black hover:bg-white rounded-md transition-all">Security</a>

          <p class="text-xs font-bold text-[#5b6070] uppercase tracking-widest mt-8 mb-2 px-3">Core API</p>
          <a href="#balances" class="sidebar-active px-3 py-2 text-sm font-medium rounded-md transition-all">Balances</a>
          <a href="#beneficiaries" class="px-3 py-2 text-sm font-medium text-[#5b6070] hover:text-black hover:bg-white rounded-md transition-all">Beneficiaries</a>
          <a href="#transactions" class="px-3 py-2 text-sm font-medium text-[#5b6070] hover:text-black hover:bg-white rounded-md transition-all">Transactions</a>
          <a href="#swaps" class="px-3 py-2 text-sm font-medium text-[#5b6070] hover:text-black hover:bg-white rounded-md transition-all">Swaps</a>
          <a href="#collections" class="px-3 py-2 text-sm font-medium text-[#5b6070] hover:text-black hover:bg-white rounded-md transition-all">Collections</a>
          <a href="#rates" class="px-3 py-2 text-sm font-medium text-[#5b6070] hover:text-black hover:bg-white rounded-md transition-all">Rates</a>
          <a href="#reference-data" class="px-3 py-2 text-sm font-medium text-[#5b6070] hover:text-black hover:bg-white rounded-md transition-all">Reference Data</a>


          <a href="#webhooks" class="px-3 py-2 text-sm font-medium text-[#5b6070] hover:text-black hover:bg-white rounded-md transition-all">Webhooks</a>

          <p class="text-xs font-bold text-[#5b6070] uppercase tracking-widest mt-8 mb-2 px-3">Reference</p>
          <a href="#errors" class="px-3 py-2 text-sm font-medium text-[#5b6070] hover:text-black hover:bg-white rounded-md transition-all">Error Codes</a>
          <a href="#sdks" class="px-3 py-2 text-sm font-medium text-[#5b6070] hover:text-black hover:bg-white rounded-md transition-all">SDKs & Libraries</a>
        </nav>
      </aside>

            <div class="flex-1 min-w-0">
                <section id="auth" class="mb-20">
                    <h2 class="text-3xl font-bold text-slate-900 mb-6">Authentication</h2>
                    <p class="text-slate-600 mb-6 leading-relaxed">
                        The Flovide API uses your Public Key and Secret Key to authenticate requests. Include both keys in the request headers.
                        Your public key identifies your account, while your secret key authorizes access.
                    </p>

                    <div class="bg-amber-50 border-l-4 border-amber-400 p-4 mb-8">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-amber-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-amber-700">
                                    All API requests must be made over HTTPS. Never expose your secret key in frontend code or public repositories.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="security" class="mb-20">
                    <h2 class="text-3xl font-bold text-slate-900 mb-6">Security</h2>
                    <p class="text-slate-600 leading-relaxed">
                        Store your secret key only on the server side. Use your public key for identification and your secret key for authorization.
                    </p>
                </section>

                <section id="balances" class="mb-20">
                    <div class="flex items-center gap-4 mb-8">
                        <h2 class="text-3xl font-bold text-slate-900">Balances API</h2>
                        <span class="px-2 py-1 bg-slate-200 text-slate-600 rounded text-[10px] font-bold uppercase tracking-wider">Reference</span>
                    </div>

                    <div class="space-y-8">
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="p-6 md:p-8">
                                <div class="flex flex-wrap items-center gap-3 mb-4">
                                    <span class="px-3 py-1 bg-sky-100 text-sky-700 rounded-md font-bold text-xs">GET</span>
                                    <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/balances</code>
                                </div>
                                <h3 class="text-xl font-bold mb-3">List all balances</h3>
                                <p class="text-slate-600 mb-6">Returns all balances that belong to the matched account.</p>

                                <details class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4" open>
                                    <summary class="cursor-pointer font-semibold text-slate-800">Parameters</summary>
                                    <div class="mt-4 flex justify-between">
                                        <div>
                                            <span class="font-mono text-sm font-semibold text-slate-900">currency</span>
                                            <span class="text-xs text-slate-400 ml-2 italic">String</span>
                                        </div>
                                        <span class="text-xs text-slate-400 font-semibold uppercase">Optional</span>
                                    </div>
                                </details>

                                <div class="api-block" data-group="balances-get"></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="p-6 md:p-8">
                                <div class="flex flex-wrap items-center gap-3 mb-4">
                                    <span class="px-3 py-1 bg-sky-100 text-sky-700 rounded-md font-bold text-xs">GET</span>
                                    <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/balances/{id}</code>
                                </div>
                                <h3 class="text-xl font-bold mb-3">Fetch single balance</h3>
                                <p class="text-slate-600 mb-6">Returns one balance record for the matched account.</p>

                                <details class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4" open>
                                  <summary class="cursor-pointer font-semibold text-slate-800">Path Parameter</summary>
                                  <div class="mt-4 flex justify-between">
                                      <div>
                                          <span class="font-mono text-sm font-semibold text-slate-900">id</span>
                                          <span class="text-xs text-slate-400 ml-2 italic">Integer</span>
                                      </div>
                                      <span class="text-xs text-red-500 font-semibold uppercase">Required</span>
                                  </div>
                                </details>

                                <div class="api-block" data-group="balances-single"></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="p-6 md:p-8">
                                <div class="flex flex-wrap items-center gap-3 mb-4">
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-md font-bold text-xs">POST</span>
                                    <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/balances</code>
                                </div>
                                <h3 class="text-xl font-bold mb-3">Create a balance</h3>
                                <p class="text-slate-600 mb-6">Creates a new balance for the matched account.</p>

                                <details class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4" open>
                                    <summary class="cursor-pointer font-semibold text-slate-800">Body Parameters</summary>
                                    <div class="mt-4 space-y-3">
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">name</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">currency</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required</span></div>
                                    </div>
                                </details>

                                <div class="api-block" data-group="balances-post"></div>
                            </div>
                        </div>
                    </div>
                </section>

                <section id="beneficiaries" class="mb-20">
                    <div class="flex items-center gap-4 mb-8">
                        <h2 class="text-3xl font-bold text-slate-900">Beneficiaries API</h2>
                        <span class="px-2 py-1 bg-slate-200 text-slate-600 rounded text-[10px] font-bold uppercase tracking-wider">Reference</span>
                    </div>

                    <div class="space-y-8">
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="p-6 md:p-8">
                                <div class="flex flex-wrap items-center gap-3 mb-4">
                                    <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-md font-bold text-xs">POST</span>
                                    <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/beneficiaries/account-inquiry</code>
                                </div>
                                <h3 class="text-xl font-bold mb-3">Account Inquiry</h3>
                                <p class="text-slate-600 mb-6">Validate recipient details before creating a beneficiary.</p>

                                <details class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4" open>
                                    <summary class="cursor-pointer font-semibold text-slate-800">Body Parameters</summary>
                                    <div class="mt-4 space-y-3">
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">currency</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">bank_code</span><p class="mt-1 text-xs text-slate-500">Use the Flovide bank code. The provider-specific code is resolved internally.</p></div><span class="text-xs text-red-500 font-semibold uppercase">Required</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">account_number</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required</span></div>
                                    </div>
                                </details>

                                <div class="api-block" data-group="beneficiary-inquiry"></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="p-6 md:p-8">
                                <div class="flex flex-wrap items-center gap-3 mb-4">
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-md font-bold text-xs">POST</span>
                                    <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/beneficiaries</code>
                                </div>
                                <h3 class="text-xl font-bold mb-3">Create beneficiary</h3>
                                <p class="text-slate-600 mb-6">Creates a beneficiary for the matched account.</p>

                                <details class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4" open>
                                    <summary class="cursor-pointer font-semibold text-slate-800">Body Parameters</summary>
                                    <div class="mt-4 space-y-3">
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">type</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required (Individual or Corporate)</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">firstNames</span></div><span class="text-xs text-slate-400 font-semibold uppercase">Individual</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">lastName</span></div><span class="text-xs text-slate-400 font-semibold uppercase">Individual</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">name</span></div><span class="text-xs text-slate-400 font-semibold uppercase">Corporate</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">transfer_method</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required (bank or mobile)</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">bank.country</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">bank.currency</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">bank.accountHolder</span></div><span class="text-xs text-slate-400 font-semibold uppercase">Required (non-CAD)</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">bank.accountNumber</span></div><span class="text-xs text-slate-400 font-semibold uppercase">Required (Bank)</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">bank.bankCode</span></div><span class="text-xs text-slate-400 font-semibold uppercase">Required (Bank)</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">bank.mobileNumber</span></div><span class="text-xs text-slate-400 font-semibold uppercase">Required (Mobile, alt. to accountNumber)</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">bank.interac_first_name</span></div><span class="text-xs text-amber-600 font-semibold uppercase">Required (CAD)</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">bank.interac_last_name</span></div><span class="text-xs text-amber-600 font-semibold uppercase">Required (CAD)</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">bank.interac_email</span></div><span class="text-xs text-amber-600 font-semibold uppercase">Required (CAD)</span></div>
                                    </div>
                                </details>

                                <div class="api-block" data-group="beneficiary-create"></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="p-6 md:p-8">
                                <div class="flex flex-wrap items-center gap-3 mb-4">
                                    <span class="px-3 py-1 bg-sky-100 text-sky-700 rounded-md font-bold text-xs">GET</span>
                                    <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/beneficiaries</code>
                                </div>
                                <h3 class="text-xl font-bold mb-3">List beneficiaries</h3>
                                <p class="text-slate-600 mb-6">Returns all beneficiaries for the matched account.</p>

                                <div class="api-block" data-group="beneficiary-list"></div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="p-6 md:p-8">
                                <div class="flex flex-wrap items-center gap-3 mb-4">
                                <span class="px-3 py-1 bg-sky-100 text-sky-700 rounded-md font-bold text-xs">GET</span>
                                <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/beneficiaries/{id}</code>
                                </div>
                                <h3 class="text-xl font-bold mb-3">Fetch single beneficiary</h3>
                                <p class="text-slate-600 mb-6">Returns one beneficiary record for the matched account.</p>

                                <details class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4" open>
                                <summary class="cursor-pointer font-semibold text-slate-800">Path Parameter</summary>
                                <div class="mt-4 flex justify-between">
                                    <div>
                                    <span class="font-mono text-sm font-semibold text-slate-900">id</span>
                                    <span class="text-xs text-slate-400 ml-2 italic">Integer</span>
                                    </div>
                                    <span class="text-xs text-red-500 font-semibold uppercase">Required</span>
                                </div>
                                </details>

                                <div class="api-block" data-group="beneficiary-single"></div>
                            </div>
                        </div>


                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="p-6 md:p-8">
                                <div class="flex flex-wrap items-center gap-3 mb-4">
                                <span class="px-3 py-1 bg-rose-100 text-rose-700 rounded-md font-bold text-xs">DELETE</span>
                                <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/beneficiaries/{id}</code>
                                </div>
                                <h3 class="text-xl font-bold mb-3">Delete beneficiary</h3>
                                <p class="text-slate-600 mb-6">Deletes a beneficiary by ID for the matched account.</p>

                                <details class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4" open>
                                <summary class="cursor-pointer font-semibold text-slate-800">Path Parameter</summary>
                                <div class="mt-4 flex justify-between">
                                    <div>
                                    <span class="font-mono text-sm font-semibold text-slate-900">id</span>
                                    <span class="text-xs text-slate-400 ml-2 italic">Integer</span>
                                    </div>
                                    <span class="text-xs text-red-500 font-semibold uppercase">Required</span>
                                </div>
                                </details>

                                <div class="api-block" data-group="beneficiary-delete"></div>
                            </div>
                        </div>

                    </div>
                </section>

                <section id="transactions" class="mb-20">
                    <div class="flex items-center gap-4 mb-8">
                        <h2 class="text-3xl font-bold text-slate-900">Transactions API</h2>
                        <span class="px-2 py-1 bg-slate-200 text-slate-600 rounded text-[10px] font-bold uppercase tracking-wider">Reference</span>
                    </div>

                    <div class="space-y-8">
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                        <div class="p-6 md:p-8">
                            <div class="flex flex-wrap items-center gap-3 mb-4">
                            <span class="px-3 py-1 bg-sky-100 text-sky-700 rounded-md font-bold text-xs">GET</span>
                            <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/transactions</code>
                            </div>
                            <h3 class="text-xl font-bold mb-3">List transactions</h3>
                            <p class="text-slate-600 mb-6">Returns all transactions for the matched account.</p>

                            <div class="api-block" data-group="transactions-list"></div>
                        </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                        <div class="p-6 md:p-8">
                            <div class="flex flex-wrap items-center gap-3 mb-4">
                            <span class="px-3 py-1 bg-sky-100 text-sky-700 rounded-md font-bold text-xs">GET</span>
                            <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/transactions/{id}</code>
                            </div>
                            <h3 class="text-xl font-bold mb-3">Fetch single transaction</h3>
                            <p class="text-slate-600 mb-6">Returns one transaction record for the matched account.</p>

                            <details class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4" open>
                            <summary class="cursor-pointer font-semibold text-slate-800">Path Parameter</summary>
                            <div class="mt-4 flex justify-between">
                                <div>
                                <span class="font-mono text-sm font-semibold text-slate-900">id</span>
                                <span class="text-xs text-slate-400 ml-2 italic">Integer</span>
                                </div>
                                <span class="text-xs text-red-500 font-semibold uppercase">Required</span>
                            </div>
                            </details>

                            <div class="api-block" data-group="transactions-single"></div>
                        </div>
                        </div>

                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                        <div class="p-6 md:p-8">
                            <div class="flex flex-wrap items-center gap-3 mb-4">
                            <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-md font-bold text-xs">POST</span>
                            <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/transactions</code>
                            </div>
                            <h3 class="text-xl font-bold mb-3">Initiate transaction</h3>
                            <p class="text-slate-600 mb-6">Creates a new transaction for the matched account.</p>
                            <details class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4" open>
                              <summary class="cursor-pointer font-semibold text-slate-800">Path Parameter</summary>
                              <div class="mt-4 flex justify-between">
                                  <div>
                                    <span class="font-mono text-sm font-semibold text-slate-900">order_id</span>
                                    <span class="text-xs text-slate-400 ml-2 italic">Random UUID generate by you</span>
                                  </div>
                                  <span class="text-xs text-red-500 font-semibold uppercase">Required</span>
                              </div>
                              <div class="mt-4 flex justify-between">
                                  <div>
                                    <span class="font-mono text-sm font-semibold text-slate-900">reference</span>
                                    <span class="text-xs text-slate-400 ml-2 italic">Random UUID generate by you</span>
                                  </div>
                                  <span class="text-xs text-red-500 font-semibold uppercase">Required</span>
                              </div>
                            </details>

                            <div class="api-block" data-group="transactions-post"></div>
                        </div>
                        </div>
                    </div>
                </section>

                <section id="swaps" class="mb-20">
                    <div class="flex items-center gap-4 mb-8">
                        <h2 class="text-3xl font-bold text-slate-900">Swaps API</h2>
                        <span class="px-2 py-1 bg-slate-200 text-slate-600 rounded text-[10px] font-bold uppercase tracking-wider">Reference</span>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                        <div class="p-6 md:p-8">
                            <div class="flex flex-wrap items-center gap-3 mb-4">
                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-md font-bold text-xs">POST</span>
                                <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/swap</code>
                            </div>
                            <h3 class="text-xl font-bold mb-3">Swap between business balances</h3>
                            <p class="text-slate-600 mb-6">Converts funds from one of your business currency balances to another using Flovide's configured exchange rate. Both currency balances must exist in the active API environment. The test endpoint is <code>/api/test/v1/swap</code>.</p>

                            <details class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4" open>
                                <summary class="cursor-pointer font-semibold text-slate-800">Request Body</summary>
                                <div class="mt-4 space-y-3">
                                    <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">from_currency</span><span class="text-xs text-slate-400 ml-2 italic">Three-letter currency code</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required</span></div>
                                    <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">to_currency</span><span class="text-xs text-slate-400 ml-2 italic">Three-letter currency code; must differ from source</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required</span></div>
                                    <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">amount</span><span class="text-xs text-slate-400 ml-2 italic">Amount to debit from the source balance; minimum 1, up to 2 decimal places</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required</span></div>
                                </div>
                            </details>

                            <div class="api-block" data-group="swap-post"></div>
                        </div>
                    </div>
                </section>


                <section id="collections" class="mb-20">
                    <div class="flex items-center gap-4 mb-8">
                        <h2 class="text-3xl font-bold text-slate-900">Collections API</h2>
                        <span class="px-2 py-1 bg-slate-200 text-slate-600 rounded text-[10px] font-bold uppercase tracking-wider">Reference</span>
                    </div>

                    <div class="space-y-8">
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="p-6 md:p-8">
                                <div class="flex flex-wrap items-center gap-3 mb-4">
                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 rounded-md font-bold text-xs">POST</span>
                                    <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/collections/interac</code>
                                </div>
                                <h3 class="text-xl font-bold mb-3">Interac collection (top-up)</h3>
                                <p class="text-slate-600 mb-6">Create a Flovide CAD collection with one API request. Flovide returns the payment instructions and credits the matching CAD wallet after the payment is confirmed. Track the final result with your collection webhook.</p>

                                <details class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4" open>
                                    <summary class="cursor-pointer font-semibold text-slate-800">Body Parameters</summary>
                                    <div class="mt-4 space-y-3">
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">amount</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required</span></div>
                                        <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">email</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required (payer's email)</span></div>
                                    </div>
                                </details>

                                <div class="api-block" data-group="collection-interac"></div>
                            </div>
                        </div>

                    </div>
                </section>

                <section id="rates" class="mb-20">
                    <div class="flex items-center gap-4 mb-8">
                        <h2 class="text-3xl font-bold text-slate-900">Rates API</h2>
                        <span class="px-2 py-1 bg-slate-200 text-slate-600 rounded text-[10px] font-bold uppercase tracking-wider">Reference</span>
                    </div>

                    <div class="space-y-8">
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                        <div class="p-6 md:p-8">
                            <div class="flex flex-wrap items-center gap-3 mb-4">
                            <span class="px-3 py-1 bg-sky-100 text-sky-700 rounded-md font-bold text-xs">GET</span>
                            <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/rates</code>
                            </div>
                            <h3 class="text-xl font-bold mb-3">Get exchange rate</h3>
                            <p class="text-slate-600 mb-6">Returns exchange rate and transfer fee for a currency pair.</p>

                            <details class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4" open>
                            <summary class="cursor-pointer font-semibold text-slate-800">Query Params</summary>
                            <div class="mt-4 space-y-3">
                                <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">from_currency</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required</span></div>
                                <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">to_currency</span></div><span class="text-xs text-red-500 font-semibold uppercase">Required</span></div>
                                <div class="flex justify-between"><div><span class="font-mono text-sm font-semibold">amount</span></div><span class="text-xs text-slate-400 font-semibold uppercase">Optional</span></div>
                            </div>
                            </details>

                            <div class="api-block" data-group="rates-get"></div>
                        </div>
                        </div>
                    </div>
                </section>


                <!-- Reference Data Section -->
                <section id="reference-data" class="mb-20">
                  <div class="flex items-center gap-4 mb-8">
                    <h2 class="text-3xl font-bold text-slate-900">Reference Data API</h2>
                    <span class="px-2 py-1 bg-slate-200 text-slate-600 rounded text-[10px] font-bold uppercase tracking-wider">Reference</span>
                  </div>

                  <div class="space-y-8">
                    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                      <div class="p-6 md:p-8">
                        <div class="flex flex-wrap items-center gap-3 mb-4">
                          <span class="px-3 py-1 bg-sky-100 text-sky-700 rounded-md font-bold text-xs">GET</span>
                          <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/reference-data/currencies</code>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Currencies only</h3>
                        <p class="text-slate-600 mb-6">Returns all supported currencies.</p>
                        <div class="api-block" data-group="reference-data-currencies"></div>
                      </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                      <div class="p-6 md:p-8">
                        <div class="flex flex-wrap items-center gap-3 mb-4">
                          <span class="px-3 py-1 bg-sky-100 text-sky-700 rounded-md font-bold text-xs">GET</span>
                          <code class="text-sm font-semibold text-slate-700 bg-slate-50 px-2 py-1 rounded">/api/v1/reference-data/banks</code>
                        </div>
                        <h3 class="text-xl font-bold mb-3">Banks only</h3>
                        <p class="text-slate-600 mb-6">Returns banks, optionally filtered by <code>country_iso</code> and <code>currency</code>.</p>

                        <details class="mb-6 rounded-xl border border-slate-200 bg-slate-50 p-4" open>
                          <summary class="cursor-pointer font-semibold text-slate-800">Query Params</summary>
                          <div class="mt-4 space-y-3">
                            <div class="flex justify-between">
                              <div><span class="font-mono text-sm font-semibold">country_iso</span></div>
                              <span class="text-xs text-slate-400 font-semibold uppercase">Optional</span>
                            </div>
                            <div class="flex justify-between">
                              <div><span class="font-mono text-sm font-semibold">currency</span></div>
                              <span class="text-xs text-slate-400 font-semibold uppercase">Optional</span>
                            </div>
                          </div>
                        </details>

                        <div class="api-block" data-group="reference-data-banks"></div>
                      </div>
                    </div>
                  </div>
                </section>


                <section id="webhooks" class="mb-20">
                    <h2 class="text-3xl font-bold text-slate-900 mb-6">Webhooks</h2>
                    <p class="text-slate-600 mb-6 leading-relaxed">
                        Flovide sends a signed webhook to the configured Collection URL or Payout URL when an API transaction is created and whenever its status changes.
                        Configure separate live and test endpoints from the Webhooks settings panel. Status changes such as pending, processing, successful, or failed are reported as separate events.
                    </p>

                    <div class="bg-amber-50 border-l-4 border-amber-400 p-4 mb-8">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-amber-400" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm text-amber-700">
                                    Always verify the <code>X-Flovide-Signature</code> header before trusting a webhook payload. Never process a webhook you haven't verified.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Event types -->
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Event Types</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-10">
                        <div class="p-4 bg-white border border-slate-200 rounded-lg">
                            <h4 class="font-bold text-slate-900 mb-2 font-mono text-sm">collection.created</h4>
                            <p class="text-sm text-slate-500">Sent to the configured Collection URL when the API creates a collection request, including its initial status.</p>
                        </div>
                        <div class="p-4 bg-white border border-slate-200 rounded-lg">
                            <h4 class="font-bold text-slate-900 mb-2 font-mono text-sm">payout.created</h4>
                            <p class="text-sm text-slate-500">Sent to the configured Payout URL when the API creates a payout request, including its initial status.</p>
                        </div>
                        <div class="p-4 bg-white border border-slate-200 rounded-lg">
                            <h4 class="font-bold text-slate-900 mb-2 font-mono text-sm">transaction.success</h4>
                            <p class="text-sm text-slate-500">Sent when an API transaction status changes to successful.</p>
                        </div>
                        <div class="p-4 bg-white border border-slate-200 rounded-lg">
                            <h4 class="font-bold text-slate-900 mb-2 font-mono text-sm">transaction.failed</h4>
                            <p class="text-sm text-slate-500">Sent when an API transaction status changes to failed.</p>
                        </div>
                        <div class="p-4 bg-white border border-slate-200 rounded-lg">
                            <h4 class="font-bold text-slate-900 mb-2 font-mono text-sm">transaction.pending</h4>
                            <p class="text-sm text-slate-500">Sent when an API transaction status changes to pending.</p>
                        </div>
                        <div class="p-4 bg-white border border-slate-200 rounded-lg">
                            <h4 class="font-bold text-slate-900 mb-2 font-mono text-sm">transaction.status_updated</h4>
                            <p class="text-sm text-slate-500">Sent when an API transaction changes to a status not covered by the success, failed, or pending events.</p>
                        </div>
                    </div>

                    <!-- Payload shape -->
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Payloads</h3>
                    <p class="text-slate-600 mb-4">Every webhook request is a <code>POST</code> with a JSON body. Collection events are sent to the Collection URL and payout events to the Payout URL. Both use the common transaction fields; payout events also include recipient details.</p>

                    <div class="mb-10 bg-slate-900 rounded-xl overflow-hidden">
                        <div class="px-4 py-3 text-xs font-bold text-white border-b border-slate-800">Payout webhook payload</div>
                        <div class="p-6 overflow-x-auto hide-scrollbar">
                <pre class="text-slate-300 text-sm leading-6">{
                  "message": "Transaction initiated",
                  "event_id": "01a1b1bc-6bf6-7142-a835-1cd2cf714d94",
                  "event": "payout.created",
                  "type": "payout",
                  "transaction_id": "019f6bb5-7f5f-724d-8999-8a86b98c0f2a",
                  "transaction_reference": "CAyAHe1XxpDs",
                  "transaction_status": "PENDING",
                  "transaction_fee": 1.50,
                  "transaction_amount_without_fee": 98.50,
                  "transaction_amount": 100.00,
                  "transaction_currency": "NGN",
                  "customer_id": null,
                  "recipient": {
                    "account_number": "0123456789",
                    "account_name": "Example Recipient",
                    "bank_name": "Example Bank",
                    "amount": 98.50
                  }
                }</pre>
                        </div>
                    </div>

                    <div class="mb-6 bg-slate-900 rounded-xl overflow-hidden">
                        <div class="px-4 py-3 text-xs font-bold text-white border-b border-slate-800">Collection webhook payload</div>
                        <div class="p-6 overflow-x-auto hide-scrollbar">
                <pre class="text-slate-300 text-sm leading-6">{
                  "message": "Transaction initiated",
                  "event_id": "01a1b1bc-6bf6-7142-a835-1cd2cf714d94",
                  "event": "collection.created",
                  "type": "collection",
                  "transaction_id": "019f6bb5-7f5f-724d-8999-8a86b98c0f2a",
                  "transaction_reference": "CA1MRs5KvbNb",
                  "transaction_status": "PENDING",
                  "transaction_fee": 1.30,
                  "transaction_amount_without_fee": 198.70,
                  "transaction_amount": 200.00,
                  "transaction_currency": "CAD",
                  "payer_email": "payer@example.com",
                  "customer_id": null
                }</pre>
                        </div>
                    </div>
                    <p class="text-slate-600 mb-10">
                        For a collection, <code>payer_email</code> is the payer's email address when supplied with the collection request. It is separate from <code>customer_id</code>, which is an optional Flovide customer identifier and may be <code>null</code>. <code>transaction_amount</code> is the gross amount and <code>transaction_amount_without_fee</code> is the amount after the Flovide fee. Collection payloads do not include a <code>recipient</code> object. Subsequent status changes are delivered as separate events, such as <code>transaction.success</code> or <code>transaction.failed</code>.
                    </p>

                    <h3 class="text-lg font-bold text-slate-900 mb-4">Acknowledge a webhook</h3>
                    <p class="text-slate-600 mb-4">After verifying and handling the request, respond with an HTTP <code>2xx</code> status. The response body may be JSON; Flovide records the HTTP status and response for delivery logs.</p>
                    <div class="mb-10 bg-slate-900 rounded-xl overflow-hidden">
                        <div class="px-4 py-3 text-xs font-bold text-white border-b border-slate-800">Example collection endpoint response</div>
                        <div class="p-6 overflow-x-auto hide-scrollbar">
                <pre class="text-slate-300 text-sm leading-6">HTTP/1.1 200 OK
Content-Type: application/json

{
  "message": "Webhook processed"
}</pre>
                        </div>
                    </div>

                    <!-- Headers -->
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Headers</h3>
                    <div class="overflow-x-auto bg-white border border-slate-200 rounded-xl shadow-sm mb-10">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Header</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Description</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                <tr>
                                    <td class="px-6 py-4 font-mono text-sm text-indigo-600">X-Flovide-Signature</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">HMAC-SHA256 hex digest of the raw request body, signed with your webhook <code>secret_key</code>.</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-mono text-sm text-indigo-600">X-Flovide-Event</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">The event type, matching the <code>event</code> field in the body (e.g. <code>payout.created</code>).</td>
                                </tr>
                                <tr>
                                    <td class="px-6 py-4 font-mono text-sm text-indigo-600">X-Flovide-Event-Id</td>
                                    <td class="px-6 py-4 text-sm text-slate-600">Unique ID for this event; use it to prevent processing duplicate deliveries.</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <h3 class="text-lg font-bold text-slate-900 mb-4">Webhook logs</h3>
                    <p class="text-slate-600 mb-4">
                        Fetch recent webhook events for the environment associated with your API keys:
                        <code>GET /api/v1/webhooks/logs</code> or <code>GET /api/test/v1/webhooks/logs</code>.
                        Optionally filter with <code>?type=COLLECTION</code> or <code>?type=PAYOUT</code>.
                    </p>

                    <!-- Signature verification -->
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Verifying the Signature</h3>
                    <p class="text-slate-600 mb-4">
                        Compute an HMAC-SHA256 digest of the raw request body using your secret key, then compare it to the <code>X-Flovide-Signature</code> header using a constant-time comparison.
                    </p>

                    <div class="bg-slate-900 rounded-xl overflow-hidden mb-10">
                        <div class="flex flex-wrap border-b border-slate-800">
                            <button class="webhook-verify-tab px-4 py-3 text-xs font-bold text-white border-b-2 border-indigo-500 bg-slate-800/50" data-target="php">PHP</button>
                            <button class="webhook-verify-tab px-4 py-3 text-xs font-bold text-slate-400 hover:text-white" data-target="node">Node.js</button>
                            <button class="webhook-verify-tab px-4 py-3 text-xs font-bold text-slate-400 hover:text-white" data-target="python">Python</button>
                        </div>
                        <div class="relative">
                            <button class="copy-single absolute right-4 top-4 z-10 text-slate-400 hover:text-white transition" data-target="webhook-verify-php">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                            </button>
                            <div class="webhook-verify-panel p-6 overflow-x-auto hide-scrollbar" data-panel="php">
                <pre id="webhook-verify-php" class="text-slate-300 text-sm leading-6">$payload = file_get_contents('php://input');
                $signature = $_SERVER['HTTP_X_FLOVIDE_SIGNATURE'] ?? '';
                $secret = 'your_webhook_secret_key';

                $expected = hash_hmac('sha256', $payload, $secret);

                if (!hash_equals($expected, $signature)) {
                    http_response_code(401);
                    exit('Invalid signature');
                }

                $event = json_decode($payload, true);
                // process $event['event'] / $event['data'] ...</pre>
                            </div>
                            <div class="webhook-verify-panel hidden p-6 overflow-x-auto hide-scrollbar" data-panel="node">
                <pre id="webhook-verify-node" class="text-slate-300 text-sm leading-6">const crypto = require('crypto');

                function verifyWebhook(rawBody, signature, secret) {
                  const expected = crypto
                    .createHmac('sha256', secret)
                    .update(rawBody)
                    .digest('hex');

                  return crypto.timingSafeEqual(
                    Buffer.from(expected),
                    Buffer.from(signature)
                  );
                }

                // Express example
                app.post('/webhooks/flovide', express.raw({ type: 'application/json' }), (req, res) => {
                  const signature = req.headers['x-flovide-signature'];
                  const valid = verifyWebhook(req.body, signature, process.env.FLOVIDE_WEBHOOK_SECRET);

                  if (!valid) return res.status(401).send('Invalid signature');

                  const event = JSON.parse(req.body);
                  // process event.event / event.data ...
                  res.sendStatus(200);
                });</pre>
                            </div>
                            <div class="webhook-verify-panel hidden p-6 overflow-x-auto hide-scrollbar" data-panel="python">
                <pre id="webhook-verify-python" class="text-slate-300 text-sm leading-6">import hmac
                import hashlib
                import json

                def verify_webhook(raw_body: bytes, signature: str, secret: str) -> bool:
                    expected = hmac.new(
                        secret.encode(),
                        raw_body,
                        hashlib.sha256
                    ).hexdigest()
                    return hmac.compare_digest(expected, signature)

                # Flask example
                @app.route('/webhooks/flovide', methods=['POST'])
                def flovide_webhook():
                    signature = request.headers.get('X-Flovide-Signature', '')
                    if not verify_webhook(request.data, signature, WEBHOOK_SECRET):
                        return 'Invalid signature', 401

                    event = request.get_json()
                    # process event['event'] / event['data'] ...
                    return '', 200</pre>
                            </div>
                        </div>
                    </div>

                    <!-- Retry policy -->
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Retry Policy</h3>
                    <p class="text-slate-600 mb-4">
                        If your endpoint doesn't respond with a <code>2xx</code> status, Flovide retries delivery up to 5 times with increasing backoff:
                    </p>
                    <div class="overflow-x-auto bg-white border border-slate-200 rounded-xl shadow-sm mb-6">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Attempt</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Delay After Previous Failure</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200">
                                <tr><td class="px-6 py-4 font-mono text-sm text-indigo-600">1</td><td class="px-6 py-4 text-sm text-slate-600">10 seconds</td></tr>
                                <tr><td class="px-6 py-4 font-mono text-sm text-indigo-600">2</td><td class="px-6 py-4 text-sm text-slate-600">30 seconds</td></tr>
                                <tr><td class="px-6 py-4 font-mono text-sm text-indigo-600">3</td><td class="px-6 py-4 text-sm text-slate-600">2 minutes</td></tr>
                                <tr><td class="px-6 py-4 font-mono text-sm text-indigo-600">4</td><td class="px-6 py-4 text-sm text-slate-600">10 minutes</td></tr>
                                <tr><td class="px-6 py-4 font-mono text-sm text-indigo-600">5</td><td class="px-6 py-4 text-sm text-slate-600">30 minutes</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <p class="text-slate-600">
                        Respond quickly — return a <code>200</code> immediately, then process the event asynchronously if it requires heavier work. Your endpoint should be idempotent, since the same event may be delivered more than once.
                    </p>
                </section>

                <section id="errors" class="mb-20">
                  <h2 class="text-3xl font-bold text-slate-900 mb-6">Error Handling</h2>
                  <p class="text-slate-600 mb-6">
                    All errors return a consistent structure: <code>success</code>, <code>message</code>, <code>code</code>, and optional <code>errors</code>/<code>data</code>.
                  </p>

                  <div class="mb-6 bg-slate-900 rounded-xl overflow-hidden">
                    <div class="px-4 py-3 text-xs font-bold text-white border-b border-slate-800">Error Response Example</div>
                    <div class="p-6 overflow-x-auto hide-scrollbar">
                      <pre class="text-slate-300 text-sm leading-6">{
                  "success": false,
                  "message": "Validation failed",
                  "code": "VALIDATION_ERROR",
                  "errors": {
                    "amount": ["The amount field is required."]
                  },
                  "data": null
                }</pre>
                    </div>
                  </div>

                  <div class="overflow-x-auto bg-white border border-slate-200 rounded-xl shadow-sm">
                    <table class="min-w-full divide-y divide-slate-200">
                      <thead class="bg-slate-50">
                        <tr>
                          <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Status</th>
                          <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Error Code</th>
                          <th class="px-6 py-3 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Meaning</th>
                        </tr>
                      </thead>
                      <tbody class="divide-y divide-slate-200">
                        <tr>
                          <td class="px-6 py-4 font-mono text-sm text-indigo-600">400</td>
                          <td class="px-6 py-4 font-mono text-sm text-slate-800">BAD_REQUEST</td>
                          <td class="px-6 py-4 text-sm text-slate-600">Malformed or invalid request payload.</td>
                        </tr>
                        <tr>
                          <td class="px-6 py-4 font-mono text-sm text-indigo-600">401</td>
                          <td class="px-6 py-4 font-mono text-sm text-slate-800">UNAUTHORIZED</td>
                          <td class="px-6 py-4 text-sm text-slate-600">Missing or invalid authentication credentials/API keys.</td>
                        </tr>
                        <tr>
                          <td class="px-6 py-4 font-mono text-sm text-indigo-600">403</td>
                          <td class="px-6 py-4 font-mono text-sm text-slate-800">FORBIDDEN</td>
                          <td class="px-6 py-4 text-sm text-slate-600">Authenticated but not allowed to perform this action.</td>
                        </tr>
                        <tr>
                          <td class="px-6 py-4 font-mono text-sm text-indigo-600">403</td>
                          <td class="px-6 py-4 font-mono text-sm text-slate-800">INVALID_KEY_MODE</td>
                          <td class="px-6 py-4 text-sm text-slate-600">The API key environment does not match the endpoint (live or test).</td>
                        </tr>
                        <tr>
                          <td class="px-6 py-4 font-mono text-sm text-indigo-600">403</td>
                          <td class="px-6 py-4 font-mono text-sm text-slate-800">WALLET_LOCKED</td>
                          <td class="px-6 py-4 text-sm text-slate-600">A wallet involved in the requested swap is locked.</td>
                        </tr>
                        <tr>
                          <td class="px-6 py-4 font-mono text-sm text-indigo-600">404</td>
                          <td class="px-6 py-4 font-mono text-sm text-slate-800">NOT_FOUND</td>
                          <td class="px-6 py-4 text-sm text-slate-600">Requested resource was not found.</td>
                        </tr>
                        <tr>
                          <td class="px-6 py-4 font-mono text-sm text-indigo-600">404</td>
                          <td class="px-6 py-4 font-mono text-sm text-slate-800">RATE_NOT_FOUND</td>
                          <td class="px-6 py-4 text-sm text-slate-600">No configured exchange rate is available for the requested currency pair.</td>
                        </tr>
                        <tr>
                          <td class="px-6 py-4 font-mono text-sm text-indigo-600">422</td>
                          <td class="px-6 py-4 font-mono text-sm text-slate-800">VALIDATION_ERROR</td>
                          <td class="px-6 py-4 text-sm text-slate-600">Validation failed for one or more request fields.</td>
                        </tr>
                        <tr>
                          <td class="px-6 py-4 font-mono text-sm text-indigo-600">422</td>
                          <td class="px-6 py-4 font-mono text-sm text-slate-800">SAME_CURRENCY</td>
                          <td class="px-6 py-4 text-sm text-slate-600">The source and destination currencies must be different.</td>
                        </tr>
                        <tr>
                          <td class="px-6 py-4 font-mono text-sm text-indigo-600">422</td>
                          <td class="px-6 py-4 font-mono text-sm text-slate-800">INVALID_WALLET</td>
                          <td class="px-6 py-4 text-sm text-slate-600">A required wallet is missing for the account or API environment.</td>
                        </tr>
                        <tr>
                          <td class="px-6 py-4 font-mono text-sm text-indigo-600">422</td>
                          <td class="px-6 py-4 font-mono text-sm text-slate-800">INSUFFICIENT_FUNDS</td>
                          <td class="px-6 py-4 text-sm text-slate-600">Wallet balance is not enough to complete the transaction.</td>
                        </tr>
                        <tr>
                          <td class="px-6 py-4 font-mono text-sm text-indigo-600">422</td>
                          <td class="px-6 py-4 font-mono text-sm text-slate-800">INSUFFICIENT_BALANCE</td>
                          <td class="px-6 py-4 text-sm text-slate-600">The source wallet does not have enough funds for the requested swap.</td>
                        </tr>
                        <tr>
                          <td class="px-6 py-4 font-mono text-sm text-indigo-600">500</td>
                          <td class="px-6 py-4 font-mono text-sm text-slate-800">SERVER_ERROR</td>
                          <td class="px-6 py-4 text-sm text-slate-600">Unexpected internal server error occurred.</td>
                        </tr>
                        <tr>
                          <td class="px-6 py-4 font-mono text-sm text-indigo-600">500</td>
                          <td class="px-6 py-4 font-mono text-sm text-slate-800">TXN_FAILED</td>
                          <td class="px-6 py-4 text-sm text-slate-600">Transaction processing failed on the server/provider side.</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </section>


                <section id="sdks" class="mb-20">
                    <h2 class="text-3xl font-bold text-slate-900 mb-8">Official SDKs</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <a href="#" class="group p-6 bg-white border border-slate-200 rounded-xl hover:border-indigo-300 hover:shadow-md transition-all text-center"><div class="text-2xl mb-2">🟨</div><span class="font-bold text-slate-900 group-hover:text-indigo-600">NodeJS</span></a>
                        <a href="#" class="group p-6 bg-white border border-slate-200 rounded-xl hover:border-indigo-300 hover:shadow-md transition-all text-center"><div class="text-2xl mb-2">🐘</div><span class="font-bold text-slate-900 group-hover:text-indigo-600">PHP</span></a>
                        <a href="#" class="group p-6 bg-white border border-slate-200 rounded-xl hover:border-indigo-300 hover:shadow-md transition-all text-center"><div class="text-2xl mb-2">🐍</div><span class="font-bold text-slate-900 group-hover:text-indigo-600">Python</span></a>
                        <a href="#" class="group p-6 bg-white border border-slate-200 rounded-xl hover:border-indigo-300 hover:shadow-md transition-all text-center"><div class="text-2xl mb-2">☕</div><span class="font-bold text-slate-900 group-hover:text-indigo-600">Java</span></a>
                    </div>
                </section>
            </div>
        </div>
    </main>

    @include('mainpage.footer')
    @include('mainpage.script')

    <script>
        const codeExamples = {
            'balances-get': {
                curl: `curl -X GET "https://flovide.com/api/v1/balances" ^
  -H "Accept: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx"`,
                javascript: `fetch('https://flovide.com/api/v1/balances', {
  method: 'GET',
  headers: {
    'Accept': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  }
})
  .then(res => res.json())
  .then(data => console.log(data));`,
                go: `package main

import (
  "fmt"
  "io"
  "net/http"
)

func main() {
  req, _ := http.NewRequest("GET", "https://flovide.com/api/v1/balances", nil)
  req.Header.Set("Accept", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  client := &http.Client{}
  resp, _ := client.Do(req)
  defer resp.Body.Close()

  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))
}`,
                python: `import requests

response = requests.get(
    "https://flovide.com/api/v1/balances",
    headers={
        "Accept": "application/json",
        "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
        "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
    },
)

print(response.json())`,
                java: `HttpRequest request = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/balances"))
    .header("Accept", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .GET()
    .build();

HttpResponse<String> response = HttpClient.newHttpClient()
    .send(request, HttpResponse.BodyHandlers.ofString());

System.out.println(response.body());`,
                csharp: `using var client = new HttpClient();

client.DefaultRequestHeaders.Add("Accept", "application/json");
client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

var response = await client.GetAsync("https://flovide.com/api/v1/balances");
var body = await response.Content.ReadAsStringAsync();

Console.WriteLine(body);`,
                response: `[
  {
    "id": "019d0a58-ac0f-70de-9b54-b280179a2598",
    "name": "Main Wallet",
    "currency": "GBP",
    "balance": 0,
    "created": "2026-03-19T12:11:21+00:00"
  }
]`
            },
            'balances-single': {
                curl: `curl -X GET "https://flovide.com/api/v1/balances/019f8060-f9e1-71a5-a15d-beb4880cd5ca" ^
  -H "Accept: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx"`,
                javascript: `fetch('https://flovide.com/api/v1/balances/019f8060-f9e1-71a5-a15d-beb4880cd5ca', {
  method: 'GET',
  headers: {
    'Accept': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  }
})
  .then(res => res.json())
  .then(data => console.log(data));`,
                go: `package main

import (
  "fmt"
  "io"
  "net/http"
)

func main() {
  req, _ := http.NewRequest("GET", "https://flovide.com/api/v1/balances/019f8060-f9e1-71a5-a15d-beb4880cd5ca", nil)
  req.Header.Set("Accept", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  client := &http.Client{}
  resp, _ := client.Do(req)
  defer resp.Body.Close()

  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))
}`,
                python: `import requests

response = requests.get(
    "https://flovide.com/api/v1/balances/019f8060-f9e1-71a5-a15d-beb4880cd5ca",
    headers={
        "Accept": "application/json",
        "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
        "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
    },
)

print(response.json())`,
                java: `HttpRequest request = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/balances/019f8060-f9e1-71a5-a15d-beb4880cd5ca"))
    .header("Accept", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .GET()
    .build();

HttpResponse<String> response = HttpClient.newHttpClient()
    .send(request, HttpResponse.BodyHandlers.ofString());

System.out.println(response.body());`,
                csharp: `using var client = new HttpClient();

client.DefaultRequestHeaders.Add("Accept", "application/json");
client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

var response = await client.GetAsync("https://flovide.com/api/v1/balances/019f8060-f9e1-71a5-a15d-beb4880cd5ca");
var body = await response.Content.ReadAsStringAsync();

Console.WriteLine(body);`,
                response: `{
  "id": "019d0a58-ac0f-70de-9b54-b280179a2598",
  "name": "Main Wallet",
  "currency": "GBP",
  "balance": 0,
  "created": "2026-03-19T12:11:21+00:00"
}`
            },
            'balances-post': {
                curl: `curl -X POST "https://flovide.com/api/v1/balances" ^
  -H "Accept: application/json" ^
  -H "Content-Type: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx"`,
                javascript: `fetch('https://flovide.com/api/v1/balances', {
  method: 'POST',
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  },
  body: JSON.stringify({
    name: 'Main Wallet',
    currency: 'GBP'
  })
})
  .then(res => res.json())
  .then(data => console.log(data));`,
                go: `package main

import (
  "bytes"
  "fmt"
  "io"
  "net/http"
)

func main() {
  jsonData := []byte(\`{
    "name":"Main Wallet",
    "currency":"GBP"
  }\`)

  req, _ := http.NewRequest("POST", "https://flovide.com/api/v1/balances", bytes.NewBuffer(jsonData))
  req.Header.Set("Accept", "application/json")
  req.Header.Set("Content-Type", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  client := &http.Client{}
  resp, _ := client.Do(req)
  defer resp.Body.Close()

  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))
}`,
                python: `import requests

response = requests.post(
    "https://flovide.com/api/v1/balances",
    headers={
        "Accept": "application/json",
        "Content-Type": "application/json",
        "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
        "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
    },
    json={
        "name": "Main Wallet",
        "currency": "GBP"
    },
)

print(response.json())`,
                java: `String json = """
{
  "name": "Main Wallet",
  "currency": "GBP",
  "amount": 0
}
""";

HttpRequest request = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/balances"))
    .header("Accept", "application/json")
    .header("Content-Type", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .POST(HttpRequest.BodyPublishers.ofString(json))
    .build();

HttpResponse<String> response = HttpClient.newHttpClient()
    .send(request, HttpResponse.BodyHandlers.ofString());

System.out.println(response.body());`,
                csharp: `using System.Text;

using var client = new HttpClient();

client.DefaultRequestHeaders.Add("Accept", "application/json");
client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

var json = """
{
  "name": "Main Wallet",
  "currency": "GBP"
}
""";

var content = new StringContent(json, Encoding.UTF8, "application/json");
var response = await client.PostAsync("https://flovide.com/api/v1/balances", content);
var body = await response.Content.ReadAsStringAsync();

Console.WriteLine(body);`,
                response: `{
  "id": "019d0a58-ac0f-70de-9b54-b280179a2598",
  "name": "Main Wallet",
  "currency": "GBP",
  "balance": 0,
  "created": "2026-03-19T12:11:21+00:00"
}`
            },

            'beneficiary-inquiry': {
                curl: `curl -X POST "https://flovide.com/api/v1/beneficiaries/account-inquiry" ^
  -H "Accept: application/json" ^
  -H "Content-Type: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx"`,
                javascript: `fetch('https://flovide.com/api/v1/beneficiaries/account-inquiry', {
  method: 'POST',
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  },
  body: JSON.stringify({
    currency: 'NGN',
    bank_code: '003',
    account_number: '6322069407'
  })
})
  .then(res => res.json())
  .then(data => console.log(data));`,
                go: `package main

import (
  "bytes"
  "fmt"
  "io"
  "net/http"
)

func main() {
  jsonData := []byte(\`{
    "currency":"NGN",
    "bank_code":"003",
    "account_number":"6322069407"
  }\`)

  req, _ := http.NewRequest("POST", "https://flovide.com/api/v1/beneficiaries/account-inquiry", bytes.NewBuffer(jsonData))
  req.Header.Set("Accept", "application/json")
  req.Header.Set("Content-Type", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  client := &http.Client{}
  resp, _ := client.Do(req)
  defer resp.Body.Close()

  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))
}`,
                python: `import requests

response = requests.post(
    "https://flovide.com/api/v1/beneficiaries/account-inquiry",
    headers={
        "Accept": "application/json",
        "Content-Type": "application/json",
        "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
        "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
    },
    json={
        "currency": "NGN",
        "bank_code": "003",
        "account_number": "6322069407",
    },
)

print(response.json())`,
                java: `String json = """
{
  "currency": "NGN",
  "bank_code": "003",
  "account_number": "6322069407"
}
""";

HttpRequest request = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/beneficiaries/account-inquiry"))
    .header("Accept", "application/json")
    .header("Content-Type", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .POST(HttpRequest.BodyPublishers.ofString(json))
    .build();

HttpResponse<String> response = HttpClient.newHttpClient()
    .send(request, HttpResponse.BodyHandlers.ofString());

System.out.println(response.body());`,
                csharp: `using System.Text;

using var client = new HttpClient();

client.DefaultRequestHeaders.Add("Accept", "application/json");
client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

var json = """
{
  "currency": "NGN",
  "bank_code": "003",
  "account_number": "6322069407"
}
""";

var content = new StringContent(json, Encoding.UTF8, "application/json");
var response = await client.PostAsync("https://flovide.com/api/v1/beneficiaries/account-inquiry", content);
var body = await response.Content.ReadAsStringAsync();

Console.WriteLine(body);`,
                response: `{
  "success": true,
  "provider": "payaza",
  "data": {
    "success": true,
    "data": {
      "response_code": 200,
      "response_message": "Approved or completely successful",
      "response_content": {
        "account_number": "6322069407",
        "bank_code": "003",
        "account_name": "ECHEZONA ERNEST MBAH",
        "account_status": "ACTIVE",
        "transaction_reference": 9
      }
    }
  }
}`
            },
'beneficiary-create': {
  curl: `# NGN (bank) example
curl -X POST "https://flovide.com/api/v1/beneficiaries" ^
  -H "Accept: application/json" ^
  -H "Content-Type: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx" ^
  -d "{\\"type\\":\\"individual\\",\\"firstNames\\":\\"ECHEZONA\\",\\"lastName\\":\\"MBAH\\",\\"transfer_method\\":\\"bank\\",\\"bank\\":{\\"country\\":\\"NG\\",\\"currency\\":\\"NGN\\",\\"accountHolder\\":\\"ECHEZONA ERNEST MBAH\\",\\"accountNumber\\":\\"6322069407\\",\\"bankCode\\":\\"000007\\"}}"

# CAD (Interac) example
curl -X POST "https://flovide.com/api/v1/beneficiaries" ^
  -H "Accept: application/json" ^
  -H "Content-Type: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx" ^
  -d "{\\"type\\":\\"individual\\",\\"firstNames\\":\\"John\\",\\"lastName\\":\\"Doe\\",\\"transfer_method\\":\\"bank\\",\\"bank\\":{\\"country\\":\\"CA\\",\\"currency\\":\\"CAD\\",\\"interac_first_name\\":\\"John\\",\\"interac_last_name\\":\\"Doe\\",\\"interac_email\\":\\"john.doe@example.com\\"}}"

# KES (mobile) example
curl -X POST "https://flovide.com/api/v1/beneficiaries" ^
  -H "Accept: application/json" ^
  -H "Content-Type: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx" ^
  -d "{\\"type\\":\\"individual\\",\\"firstNames\\":\\"John\\",\\"lastName\\":\\"Doe\\",\\"transfer_method\\":\\"mobile\\",\\"bank\\":{\\"country\\":\\"KE\\",\\"currency\\":\\"KES\\",\\"accountHolder\\":\\"Taramay tumwa\\",\\"accountNumber\\":\\"254720636762\\",\\"bankCode\\":\\"SAFKEN\\"}}"`,

  javascript: `// NGN (bank) example
fetch('https://flovide.com/api/v1/beneficiaries', {
  method: 'POST',
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  },
  body: JSON.stringify({
    type: 'individual',
    firstNames: 'ECHEZONA',
    lastName: 'MBAH',
    transfer_method: 'bank',
    bank: {
      country: 'NG',
      currency: 'NGN',
      accountHolder: 'ECHEZONA ERNEST MBAH',
      accountNumber: '6322069407',
      bankCode: '000007'
    }
  })
})
  .then(res => res.json())
  .then(data => console.log(data));

// CAD (Interac) example
fetch('https://flovide.com/api/v1/beneficiaries', {
  method: 'POST',
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  },
  body: JSON.stringify({
    type: 'individual',
    firstNames: 'John',
    lastName: 'Doe',
    transfer_method: 'bank',
    bank: {
      country: 'CA',
      currency: 'CAD',
      interac_first_name: 'John',
      interac_last_name: 'Doe',
      interac_email: 'john.doe@example.com'
    }
  })
})
  .then(res => res.json())
  .then(data => console.log(data));

// KES (mobile) example
fetch('https://flovide.com/api/v1/beneficiaries', {
  method: 'POST',
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  },
  body: JSON.stringify({
    type: 'individual',
    firstNames: 'John',
    lastName: 'Doe',
    transfer_method: 'mobile',
    bank: {
      country: 'KE',
      currency: 'KES',
      accountHolder: 'Taramay tumwa',
      accountNumber: '254720636762',
      bankCode: 'SAFKEN'
    }
  })
})
  .then(res => res.json())
  .then(data => console.log(data));`,

  go: `package main

import (
  "bytes"
  "fmt"
  "io"
  "net/http"
)

func main() {
  client := &http.Client{}

  // NGN (bank) example
  ngnData := []byte(\`{
    "type":"individual",
    "firstNames":"ECHEZONA",
    "lastName":"MBAH",
    "transfer_method":"bank",
    "bank":{
      "country":"NG",
      "currency":"NGN",
      "accountHolder":"ECHEZONA ERNEST MBAH",
      "accountNumber":"6322069407",
      "bankCode":"000007"
    }
  }\`)

  req, _ := http.NewRequest("POST", "https://flovide.com/api/v1/beneficiaries", bytes.NewBuffer(ngnData))
  req.Header.Set("Accept", "application/json")
  req.Header.Set("Content-Type", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  resp, _ := client.Do(req)
  defer resp.Body.Close()
  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))

  // CAD (Interac) example
  cadData := []byte(\`{
    "type":"individual",
    "firstNames":"John",
    "lastName":"Doe",
    "transfer_method":"bank",
    "bank":{
      "country":"CA",
      "currency":"CAD",
      "interac_first_name":"John",
      "interac_last_name":"Doe",
      "interac_email":"john.doe@example.com"
    }
  }\`)

  req2, _ := http.NewRequest("POST", "https://flovide.com/api/v1/beneficiaries", bytes.NewBuffer(cadData))
  req2.Header.Set("Accept", "application/json")
  req2.Header.Set("Content-Type", "application/json")
  req2.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req2.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  resp2, _ := client.Do(req2)
  defer resp2.Body.Close()
  body2, _ := io.ReadAll(resp2.Body)
  fmt.Println(string(body2))

  // KES (mobile) example
  kesData := []byte(\`{
    "type":"individual",
    "firstNames":"John",
    "lastName":"Doe",
    "transfer_method":"mobile",
    "bank":{
      "country":"KE",
      "currency":"KES",
      "accountHolder":"Taramay tumwa",
      "accountNumber":"254720636762",
      "bankCode":"SAFKEN"
    }
  }\`)

  req3, _ := http.NewRequest("POST", "https://flovide.com/api/v1/beneficiaries", bytes.NewBuffer(kesData))
  req3.Header.Set("Accept", "application/json")
  req3.Header.Set("Content-Type", "application/json")
  req3.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req3.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  resp3, _ := client.Do(req3)
  defer resp3.Body.Close()
  body3, _ := io.ReadAll(resp3.Body)
  fmt.Println(string(body3))
}`,

  python: `import requests

headers = {
    "Accept": "application/json",
    "Content-Type": "application/json",
    "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
    "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
}

# NGN (bank) example
ngn_response = requests.post(
    "https://flovide.com/api/v1/beneficiaries",
    headers=headers,
    json={
        "type": "individual",
        "firstNames": "ECHEZONA",
        "lastName": "MBAH",
        "transfer_method": "bank",
        "bank": {
            "country": "NG",
            "currency": "NGN",
            "accountHolder": "ECHEZONA ERNEST MBAH",
            "accountNumber": "6322069407",
            "bankCode": "000007"
        }
    },
)

print(ngn_response.json())

# CAD (Interac) example
cad_response = requests.post(
    "https://flovide.com/api/v1/beneficiaries",
    headers=headers,
    json={
        "type": "individual",
        "firstNames": "John",
        "lastName": "Doe",
        "transfer_method": "bank",
        "bank": {
            "country": "CA",
            "currency": "CAD",
            "interac_first_name": "John",
            "interac_last_name": "Doe",
            "interac_email": "john.doe@example.com"
        }
    },
)

print(cad_response.json())

# KES (mobile) example
kes_response = requests.post(
    "https://flovide.com/api/v1/beneficiaries",
    headers=headers,
    json={
        "type": "individual",
        "firstNames": "John",
        "lastName": "Doe",
        "transfer_method": "mobile",
        "bank": {
            "country": "KE",
            "currency": "KES",
            "accountHolder": "Taramay tumwa",
            "accountNumber": "254720636762",
            "bankCode": "SAFKEN"
        }
    },
)

print(kes_response.json())`,

  java: `// NGN (bank) example
String ngnJson = """
{
  "type": "individual",
  "firstNames": "ECHEZONA",
  "lastName": "MBAH",
  "transfer_method": "bank",
  "bank": {
    "country": "NG",
    "currency": "NGN",
    "accountHolder": "ECHEZONA ERNEST MBAH",
    "accountNumber": "6322069407",
    "bankCode": "000007"
  }
}
""";

HttpRequest ngnRequest = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/beneficiaries"))
    .header("Accept", "application/json")
    .header("Content-Type", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .POST(HttpRequest.BodyPublishers.ofString(ngnJson))
    .build();

HttpResponse<String> ngnResponse = HttpClient.newHttpClient()
    .send(ngnRequest, HttpResponse.BodyHandlers.ofString());

System.out.println(ngnResponse.body());

// CAD (Interac) example
String cadJson = """
{
  "type": "individual",
  "firstNames": "John",
  "lastName": "Doe",
  "transfer_method": "bank",
  "bank": {
    "country": "CA",
    "currency": "CAD",
    "interac_first_name": "John",
    "interac_last_name": "Doe",
    "interac_email": "john.doe@example.com"
  }
}
""";

HttpRequest cadRequest = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/beneficiaries"))
    .header("Accept", "application/json")
    .header("Content-Type", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .POST(HttpRequest.BodyPublishers.ofString(cadJson))
    .build();

HttpResponse<String> cadResponse = HttpClient.newHttpClient()
    .send(cadRequest, HttpResponse.BodyHandlers.ofString());

System.out.println(cadResponse.body());

// KES (mobile) example
String kesJson = """
{
  "type": "individual",
  "firstNames": "John",
  "lastName": "Doe",
  "transfer_method": "mobile",
  "bank": {
    "country": "KE",
    "currency": "KES",
    "accountHolder": "Taramay tumwa",
    "accountNumber": "254720636762",
    "bankCode": "SAFKEN"
  }
}
""";

HttpRequest kesRequest = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/beneficiaries"))
    .header("Accept", "application/json")
    .header("Content-Type", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .POST(HttpRequest.BodyPublishers.ofString(kesJson))
    .build();

HttpResponse<String> kesResponse = HttpClient.newHttpClient()
    .send(kesRequest, HttpResponse.BodyHandlers.ofString());

System.out.println(kesResponse.body());`,

  csharp: `using System.Text;

using var client = new HttpClient();

client.DefaultRequestHeaders.Add("Accept", "application/json");
client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

// NGN (bank) example
var ngnJson = """
{
  "type": "individual",
  "firstNames": "ECHEZONA",
  "lastName": "MBAH",
  "transfer_method": "bank",
  "bank": {
    "country": "NG",
    "currency": "NGN",
    "accountHolder": "ECHEZONA ERNEST MBAH",
    "accountNumber": "6322069407",
    "bankCode": "000007"
  }
}
""";

var ngnContent = new StringContent(ngnJson, Encoding.UTF8, "application/json");
var ngnResponse = await client.PostAsync("https://flovide.com/api/v1/beneficiaries", ngnContent);
Console.WriteLine(await ngnResponse.Content.ReadAsStringAsync());

// CAD (Interac) example
var cadJson = """
{
  "type": "individual",
  "firstNames": "John",
  "lastName": "Doe",
  "transfer_method": "bank",
  "bank": {
    "country": "CA",
    "currency": "CAD",
    "interac_first_name": "John",
    "interac_last_name": "Doe",
    "interac_email": "john.doe@example.com"
  }
}
""";

var cadContent = new StringContent(cadJson, Encoding.UTF8, "application/json");
var cadResponse = await client.PostAsync("https://flovide.com/api/v1/beneficiaries", cadContent);
Console.WriteLine(await cadResponse.Content.ReadAsStringAsync());

// KES (mobile) example
var kesJson = """
{
  "type": "individual",
  "firstNames": "John",
  "lastName": "Doe",
  "transfer_method": "mobile",
  "bank": {
    "country": "KE",
    "currency": "KES",
    "accountHolder": "Taramay tumwa",
    "accountNumber": "254720636762",
    "bankCode": "SAFKEN"
  }
}
""";

var kesContent = new StringContent(kesJson, Encoding.UTF8, "application/json");
var kesResponse = await client.PostAsync("https://flovide.com/api/v1/beneficiaries", kesContent);
Console.WriteLine(await kesResponse.Content.ReadAsStringAsync());`,

  response: `// NGN (bank) response
{
  "success": true,
  "message": "Beneficiary created successfully",
  "data": {
    "id": "019e5ef7-0f62-72eb-8202-bfdf33e4c9fc",
    "recipient_id": "a1c02694-2ef8-4b2b-84cb-63bb4312b6c7",
    "country": "NG",
    "default_reference": null,
    "alias": null,
    "type": "individual",
    "created": "2026-05-25T11:48:30+00:00",
    "bank_account": {
      "account_name": "ECHEZONA ERNEST MBAH",
      "sort_code": null,
      "bank_code": "000007",
      "account_number": "6322069407",
      "bank_name": "FIDELITY BANK",
      "currency": "NGN"
    }
  }
}

// CAD (Interac) response
{
  "success": true,
  "message": "Beneficiary created successfully",
  "data": {
    "id": "019f5d4f-103a-7033-9dbf-ddcb643e3147",
    "recipient_id": "4bc01583-1de7-4c1a-93ba-52aa3201a5b6",
    "country": "CA",
    "default_reference": null,
    "alias": null,
    "type": "individual",
    "created": "2026-07-13T21:08:10+00:00",
    "bank_account": {
      "account_name": "John Doe",
      "sort_code": null,
      "bank_code": null,
      "account_number": "john.doe@example.com",
      "bank_name": "Interac",
      "currency": "CAD"
    }
  }
}

// KES (mobile) response
{
  "success": true,
  "message": "Beneficiary created successfully",
  "mode": "test",
  "data": {
    "id": "019f5d62-ab08-73cf-beaa-f663b2d4f63c",
    "recipient_id": "7e2f9a10-6c3d-4f8b-9a1e-2d5c8b0f4e91",
    "country": "KE",
    "default_reference": null,
    "alias": null,
    "type": "individual",
    "created": "2026-07-13T21:29:35+00:00",
    "bank_account": {
      "account_name": "Taramay tumwa",
      "sort_code": null,
      "bank_code": "SAFKEN",
      "account_number": "254720636762",
      "bank_name": "MPESA",
      "currency": "KES"
    }
  }
}`
},








        'beneficiary-list': {
  curl: `curl -X GET "https://flovide.com/api/v1/beneficiaries" ^
  -H "Accept: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx"`,

  javascript: `fetch('https://flovide.com/api/v1/beneficiaries', {
  method: 'GET',
  headers: {
    'Accept': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  }
})
  .then(res => res.json())
  .then(data => console.log(data));`,

  go: `package main

import (
  "fmt"
  "io"
  "net/http"
)

func main() {
  req, _ := http.NewRequest("GET", "https://flovide.com/api/v1/beneficiaries", nil)
  req.Header.Set("Accept", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  client := &http.Client{}
  resp, _ := client.Do(req)
  defer resp.Body.Close()

  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))
}`,

  python: `import requests

response = requests.get(
    "https://flovide.com/api/v1/beneficiaries",
    headers={
        "Accept": "application/json",
        "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
        "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
    },
)

print(response.json())`,

  java: `import java.net.URI;
import java.net.http.HttpClient;
import java.net.http.HttpRequest;
import java.net.http.HttpResponse;

public class Main {
  public static void main(String[] args) throws Exception {
    HttpRequest request = HttpRequest.newBuilder()
        .uri(URI.create("https://flovide.com/api/v1/beneficiaries"))
        .header("Accept", "application/json")
        .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
        .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
        .GET()
        .build();

    HttpResponse<String> response = HttpClient.newHttpClient()
        .send(request, HttpResponse.BodyHandlers.ofString());

    System.out.println(response.body());
  }
}`,

  csharp: `using System;
using System.Net.Http;
using System.Threading.Tasks;

class Program
{
  static async Task Main()
  {
    using var client = new HttpClient();

    client.DefaultRequestHeaders.Add("Accept", "application/json");
    client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
    client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

    var response = await client.GetAsync("https://flovide.com/api/v1/beneficiaries");
    var body = await response.Content.ReadAsStringAsync();

    Console.WriteLine(body);
  }
}`,

  response: `{
  "message": "Beneficiaries retrieved successfully",
  "success": true,
  "data": [
    {
      "id": "88fe6e8a-cd7b-11e9-821e-4180c1a9232a",
      "recipient_id": "7e2f9a10-6c3d-4f8b-9a1e-2d5c8b0f4e91",
      "country": "GB",
      "default_reference": "Invoice",
      "alias": "John's Savings",
      "type": "personal",
      "created": "2019-09-02T13:16:47+01:00",
      "bank_account": {
        "account_name": "John Doe",
        "sort_code": "040004",
        "bank_code": "058",
        "account_number": "12345678",
        "bank_name": "Monzo Bank Limited",
        "currency": "GBP"
      }
    }
  ]
}`
},

           'beneficiary-single': {
  curl: `curl -X GET "https://flovide.com/api/v1/beneficiaries/88fe6e8a-cd7b-11e9-821e-4180c1a9232a" ^
  -H "Accept: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx"`,

  javascript: `fetch('https://flovide.com/api/v1/beneficiaries/88fe6e8a-cd7b-11e9-821e-4180c1a9232a', {
  method: 'GET',
  headers: {
    'Accept': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  }
})
  .then(res => res.json())
  .then(data => console.log(data));`,

  go: `package main

import (
  "fmt"
  "io"
  "net/http"
)

func main() {
  req, _ := http.NewRequest("GET", "https://flovide.com/api/v1/beneficiaries/88fe6e8a-cd7b-11e9-821e-4180c1a9232a", nil)
  req.Header.Set("Accept", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  client := &http.Client{}
  resp, _ := client.Do(req)
  defer resp.Body.Close()

  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))
}`,

  python: `import requests

response = requests.get(
    "https://flovide.com/api/v1/beneficiaries/88fe6e8a-cd7b-11e9-821e-4180c1a9232a",
    headers={
        "Accept": "application/json",
        "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
        "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
    },
)

print(response.json())`,

  java: `import java.net.URI;
import java.net.http.HttpClient;
import java.net.http.HttpRequest;
import java.net.http.HttpResponse;

public class Main {
  public static void main(String[] args) throws Exception {
    HttpRequest request = HttpRequest.newBuilder()
        .uri(URI.create("https://flovide.com/api/v1/beneficiaries/88fe6e8a-cd7b-11e9-821e-4180c1a9232a"))
        .header("Accept", "application/json")
        .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
        .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
        .GET()
        .build();

    HttpResponse<String> response = HttpClient.newHttpClient()
        .send(request, HttpResponse.BodyHandlers.ofString());

    System.out.println(response.body());
  }
}`,

  csharp: `using System;
using System.Net.Http;
using System.Threading.Tasks;

class Program
{
  static async Task Main()
  {
    using var client = new HttpClient();

    client.DefaultRequestHeaders.Add("Accept", "application/json");
    client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
    client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

    var response = await client.GetAsync("https://flovide.com/api/v1/beneficiaries/88fe6e8a-cd7b-11e9-821e-4180c1a9232a");
    var body = await response.Content.ReadAsStringAsync();

    Console.WriteLine(body);
  }
}`,

  response: `{
  "success": true,
  "message": "Beneficiary retrieved successfully",
  "data": {
    "id": "88fe6e8a-cd7b-11e9-821e-4180c1a9232a",
    "recipient_id": "7e2f9a10-6c3d-4f8b-9a1e-2d5c8b0f4e91",
    "country": "GB",
    "default_reference": "Invoice",
    "alias": "John's Savings",
    "type": "personal",
    "created": "2019-09-02T13:16:47+01:00",
    "bank_account": {
      "account_name": "John Doe",
      "sort_code": "040004",
      "bank_code": "058",
      "account_number": "12345678",
      "bank_name": "Monzo Bank Limited",
      "currency": "GBP"
    }
  }
}`
},

            'beneficiary-delete': {
  curl: `curl -X DELETE "https://flovide.com/api/v1/beneficiaries/88fe6e8a-cd7b-11e9-821e-4180c1a9232a" ^
  -H "Accept: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx"`,
  javascript: `fetch('https://flovide.com/api/v1/beneficiaries/88fe6e8a-cd7b-11e9-821e-4180c1a9232a', {
  method: 'DELETE',
  headers: {
    'Accept': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  }
})
  .then(res => res.json())
  .then(data => console.log(data));`,
  go: `package main

import (
  "fmt"
  "io"
  "net/http"
)

func main() {
  req, _ := http.NewRequest("DELETE", "https://flovide.com/api/v1/beneficiaries/88fe6e8a-cd7b-11e9-821e-4180c1a9232a", nil)
  req.Header.Set("Accept", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  client := &http.Client{}
  resp, _ := client.Do(req)
  defer resp.Body.Close()

  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))
}`,
  python: `import requests

response = requests.delete(
    "https://flovide.com/api/v1/beneficiaries/88fe6e8a-cd7b-11e9-821e-4180c1a9232a",
    headers={
        "Accept": "application/json",
        "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
        "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
    },
)

print(response.json())`,
  java: `HttpRequest request = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/beneficiaries/88fe6e8a-cd7b-11e9-821e-4180c1a9232a"))
    .header("Accept", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .DELETE()
    .build();

HttpResponse<String> response = HttpClient.newHttpClient()
    .send(request, HttpResponse.BodyHandlers.ofString());

System.out.println(response.body());`,
  csharp: `using var client = new HttpClient();

client.DefaultRequestHeaders.Add("Accept", "application/json");
client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

var response = await client.DeleteAsync("https://flovide.com/api/v1/beneficiaries/88fe6e8a-cd7b-11e9-821e-4180c1a9232a");
var body = await response.Content.ReadAsStringAsync();

Console.WriteLine(body);`,
  response: `{
  "success": true,
  "message": "Beneficiary deleted successfully"
}`
},
'transactions-list': {
  curl: `curl -X GET "https://flovide.com/api/v1/transactions" ^
  -H "Accept: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx"`,
  javascript: `fetch('https://flovide.com/api/v1/transactions', {
  method: 'GET',
  headers: {
    'Accept': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  }
})
  .then(res => res.json())
  .then(data => console.log(data));`,
  go: `package main

import (
  "fmt"
  "io"
  "net/http"
)

func main() {
  req, _ := http.NewRequest("GET", "https://flovide.com/api/v1/transactions", nil)
  req.Header.Set("Accept", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  client := &http.Client{}
  resp, _ := client.Do(req)
  defer resp.Body.Close()

  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))
}`,
  python: `import requests

response = requests.get(
    "https://flovide.com/api/v1/transactions",
    headers={
        "Accept": "application/json",
        "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
        "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
    },
)

print(response.json())`,
  java: `HttpRequest request = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/transactions"))
    .header("Accept", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .GET()
    .build();

HttpResponse<String> response = HttpClient.newHttpClient()
    .send(request, HttpResponse.BodyHandlers.ofString());

System.out.println(response.body());`,
  csharp: `using var client = new HttpClient();

client.DefaultRequestHeaders.Add("Accept", "application/json");
client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

var response = await client.GetAsync("https://flovide.com/api/v1/transactions");
var body = await response.Content.ReadAsStringAsync();

Console.WriteLine(body);`,
  response: `{
  "success": true,
  "message": "Transactions retrieved successfully",
  "data": [
    {
      "id": "019e3d04-4d27-7034-aa43-5a5e939cd6b2",
      "amount": 100,
      "fees": 0,
      "currency": "NGN",
      "to_currency": null,
      "balance_id": "b6820b8a-2434-11f1-a9fd-84a93e49c6d5",
      "status": "success",
      "transaction_type": "exchange",
      "recipient": {
        "id": null,
        "country": "GH",
        "bank_account": {
          "account_name": "Echezona Mbah",
          "account_number": "NGN",
          "bank_name": null,
          "currency": null
        }
      }
    },
    {
      "id": "019e0261-9d94-7343-abb7-70a7de3a02bf",
      "amount": 50,
      "fees": 55,
      "currency": "GBP",
      "to_currency": "NGN",
      "balance_id": "b6821788-2434-11f1-a9fd-84a93e49c6d5",
      "status": "pending",
      "transaction_type": "withdrawal",
      "recipient": {
        "id": null,
        "country": "NG",
        "bank_account": {
          "account_name": "ALPHA  MPANGO",
          "account_number": "256755289333",
          "bank_name": null,
          "currency": "NGN"
        }
      }
    }
  ]
}`
},

'transactions-single': {
  curl: `curl -X GET "https://flovide.com/api/v1/transactions/1" ^
  -H "Accept: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx"`,
  javascript: `fetch('https://flovide.com/api/v1/transactions/1', {
  method: 'GET',
  headers: {
    'Accept': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  }
})
  .then(res => res.json())
  .then(data => console.log(data));`,
  go: `package main

import (
  "fmt"
  "io"
  "net/http"
)

func main() {
  req, _ := http.NewRequest("GET", "https://flovide.com/api/v1/transactions/1", nil)
  req.Header.Set("Accept", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  client := &http.Client{}
  resp, _ := client.Do(req)
  defer resp.Body.Close()

  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))
}`,
  python: `import requests

response = requests.get(
    "https://flovide.com/api/v1/transactions/1",
    headers={
        "Accept": "application/json",
        "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
        "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
    },
)

print(response.json())`,
  java: `HttpRequest request = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/transactions/1"))
    .header("Accept", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .GET()
    .build();

HttpResponse<String> response = HttpClient.newHttpClient()
    .send(request, HttpResponse.BodyHandlers.ofString());

System.out.println(response.body());`,
  csharp: `using var client = new HttpClient();

client.DefaultRequestHeaders.Add("Accept", "application/json");
client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

var response = await client.GetAsync("https://flovide.com/api/v1/transactions/1");
var body = await response.Content.ReadAsStringAsync();

Console.WriteLine(body);`,
  response: `{
  "success": true,
  "message": "Transaction retrieved successfully",
  "data": {
    "id": "019e0261-9d94-7343-abb7-70a7de3a02bf",
    "amount": 50,
    "fees": 55,
    "currency": "GBP",
    "to_currency": "NGN",
    "balance_id": "b6821788-2434-11f1-a9fd-84a93e49c6d5",
    "status": "pending",
    "transaction_type": "withdrawal",
    "recipient": {
      "id": null,
      "country": "NG",
      "created": null,
      "bank_account": {
        "account_name": "ALPHA  MPANGO",
        "account_number": "256755289333",
        "bank_name": null,
        "currency": "NGN"
      }
    }
  },
  "method": "GET",
  "url": "https://flovide.com/api/v1/transactions/1"
}`
},

'transactions-post': {
  curl: `curl -X POST "https://flovide.com/api/v1/transactions" ^
  -H "Accept: application/json" ^
  -H "Content-Type: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx" ^
  -d "{\"transaction_type\":\"payment\",\"amount\":1,\"recipient_id\":\"eb3a39c0-97f7-403a-8bc6-1e57a443cdeb\",\"balance_id\":\"019d86e0-1afb-733f-ac4b-4af1a8a224ee\",\"order_id\":\"9d4b15224c4e11e9900f2d9954c22966\",\"reference\":\"019e83ba-f543-7359-9a07-81685f147ba5\"}"`,

  javascript: `fetch('https://flovide.com/api/v1/transactions', {
  method: 'POST',
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  },
  body: JSON.stringify({
    transaction_type: 'payment',
    amount: 1,
    recipient_id: 'eb3a39c0-97f7-403a-8bc6-1e57a443cdeb',
    balance_id: '019d86e0-1afb-733f-ac4b-4af1a8a224ee',
    order_id: '9d4b15224c4e11e9900f2d9954c22966',
    reference: '019e83ba-f543-7359-9a07-81685f147ba5'
  })
})
  .then(res => res.json())
  .then(data => console.log(data));`,

  go: `package main

import (
  "bytes"
  "fmt"
  "io"
  "net/http"
)

func main() {
  jsonData := []byte(\`{
    "transaction_type":"payment",
    "amount":1,
    "recipient_id":"eb3a39c0-97f7-403a-8bc6-1e57a443cdeb",
    "balance_id":"019d86e0-1afb-733f-ac4b-4af1a8a224ee",
    "order_id":"9d4b15224c4e11e9900f2d9954c22966",
    "reference":"019e83ba-f543-7359-9a07-81685f147ba5"
  }\`)

  req, _ := http.NewRequest("POST", "https://flovide.com/api/v1/transactions", bytes.NewBuffer(jsonData))
  req.Header.Set("Accept", "application/json")
  req.Header.Set("Content-Type", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  client := &http.Client{}
  resp, _ := client.Do(req)
  defer resp.Body.Close()

  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))
}`,

  python: `import requests

response = requests.post(
    "https://flovide.com/api/v1/transactions",
    headers={
        "Accept": "application/json",
        "Content-Type": "application/json",
        "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
        "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
    },
    json={
        "transaction_type": "payment",
        "amount": 1,
        "recipient_id": "eb3a39c0-97f7-403a-8bc6-1e57a443cdeb",
        "balance_id": "019d86e0-1afb-733f-ac4b-4af1a8a224ee",
        "order_id": "9d4b15224c4e11e9900f2d9954c22966",
        "reference": "019e83ba-f543-7359-9a07-81685f147ba5"
    },
)

print(response.json())`,

  java: `String json = """
{
  "transaction_type": "payment",
  "amount": 1,
  "recipient_id": "eb3a39c0-97f7-403a-8bc6-1e57a443cdeb",
  "balance_id": "019d86e0-1afb-733f-ac4b-4af1a8a224ee",
  "order_id": "9d4b15224c4e11e9900f2d9954c22966",
  "reference": "019e83ba-f543-7359-9a07-81685f147ba5"
}
""";

HttpRequest request = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/transactions"))
    .header("Accept", "application/json")
    .header("Content-Type", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .POST(HttpRequest.BodyPublishers.ofString(json))
    .build();

HttpResponse<String> response = HttpClient.newHttpClient()
    .send(request, HttpResponse.BodyHandlers.ofString());

System.out.println(response.body());`,

  csharp: `using System.Text;

using var client = new HttpClient();

client.DefaultRequestHeaders.Add("Accept", "application/json");
client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

var json = """
{
  "transaction_type": "payment",
  "amount": 1,
  "recipient_id": "eb3a39c0-97f7-403a-8bc6-1e57a443cdeb",
  "balance_id": "019d86e0-1afb-733f-ac4b-4af1a8a224ee",
  "order_id": "9d4b15224c4e11e9900f2d9954c22966",
  "reference": "019e83ba-f543-7359-9a07-81685f147ba5"
}
""";

var content = new StringContent(json, Encoding.UTF8, "application/json");
var response = await client.PostAsync("https://flovide.com/api/v1/transactions", content);
var body = await response.Content.ReadAsStringAsync();

Console.WriteLine(body);`,

  response: `{
  "success": true,
  "message": "Transaction transaction successful",
  "code": "FLOVIDE_SUCCESS",
  "data": {
    "id": "019f6bb5-7f5f-724d-8999-8a86b98c0f2a",
    "reference": "CAyAHe1XxpDs",
    "order_id": "TEST_ae8cda30-f4a8-4c0f-a873-40e3d9436d70",
    "created_at": "2026-07-16T16:14:44+00:00"
  }
}`
},

'swap-post': {
curl: `curl -X POST "https://flovide.com/api/v1/swap" ^
-H "Accept: application/json" ^
-H "Content-Type: application/json" ^
-H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
-H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx" ^
-d "{\"from_currency\":\"CAD\",\"to_currency\":\"NGN\",\"amount\":10}"`,

javascript: `fetch('https://flovide.com/api/v1/swap', {
method: 'POST',
headers: {
  'Accept': 'application/json',
  'Content-Type': 'application/json',
  'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
  'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
},
body: JSON.stringify({
  from_currency: 'CAD',
  to_currency: 'NGN',
  amount: 10
})
})
.then(res => res.json())
.then(data => console.log(data));`,

go: `package main

import (
"bytes"
"fmt"
"io"
"net/http"
)

func main() {
jsonData := []byte(\`{"from_currency":"CAD","to_currency":"NGN","amount":10}\`)
req, _ := http.NewRequest("POST", "https://flovide.com/api/v1/swap", bytes.NewBuffer(jsonData))
req.Header.Set("Accept", "application/json")
req.Header.Set("Content-Type", "application/json")
req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

resp, _ := (&http.Client{}).Do(req)
defer resp.Body.Close()
body, _ := io.ReadAll(resp.Body)
fmt.Println(string(body))
}`,

python: `import requests

response = requests.post(
  "https://flovide.com/api/v1/swap",
  headers={
      "Accept": "application/json",
      "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
      "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
  },
  json={
      "from_currency": "CAD",
      "to_currency": "NGN",
      "amount": 10,
  },
)

print(response.json())`,

java: `String json = """
{
"from_currency": "CAD",
"to_currency": "NGN",
"amount": 10
}
""";

HttpRequest request = HttpRequest.newBuilder()
  .uri(URI.create("https://flovide.com/api/v1/swap"))
  .header("Accept", "application/json")
  .header("Content-Type", "application/json")
  .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
  .POST(HttpRequest.BodyPublishers.ofString(json))
  .build();

HttpResponse<String> response = HttpClient.newHttpClient()
  .send(request, HttpResponse.BodyHandlers.ofString());
System.out.println(response.body());`,

csharp: `using var client = new HttpClient();
client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

var payload = new
{
  from_currency = "CAD",
  to_currency = "NGN",
  amount = 10
};
var response = await client.PostAsJsonAsync("https://flovide.com/api/v1/swap", payload);
Console.WriteLine(await response.Content.ReadAsStringAsync());`,

response: `{
"success": true,
"message": "Exchange completed successfully!",
"code": "EXCHANGE_SUCCESS",
"mode": "live",
"data": {
  "from_currency": "CAD",
  "to_currency": "NGN",
  "amount": 10,
  "converted": 7500,
  "rate": 750,
  "reference": "ref-019f5e8a-7e9c-7c50-bc36-76a27caa2c1f",
  "balances": [
    { "id": "source-balance-id", "currency": "CAD", "amount": 90 },
    { "id": "destination-balance-id", "currency": "NGN", "amount": 7500 }
  ],
  "transaction": {
    "id": "019f5e8a-7e9c-7c50-bc36-76a27caa2c1f",
    "reference": "ref-019f5e8a-7e9c-7c50-bc36-76a27caa2c1f",
    "status": "success",
    "type": "Swap",
    "amount": 10,
    "currency": "CAD",
    "to_currency": "NGN",
    "recipient_amount": 7500,
    "exchange_rate": 750
  }
}
}`
},

'collection-interac': {
  curl: `curl -X POST "https://flovide.com/api/v1/collections/interac" ^
  -H "Accept: application/json" ^
  -H "Content-Type: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx" ^
  -d "{\"amount\":100,\"email\":\"payer@example.com\"}"`,

  javascript: `fetch('https://flovide.com/api/v1/collections/interac', {
  method: 'POST',
  headers: {
    'Accept': 'application/json',
    'Content-Type': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  },
  body: JSON.stringify({
    amount: 100,
    email: 'payer@example.com'
  })
})
  .then(res => res.json())
  .then(data => console.log(data));`,

  go: `package main

import (
  "bytes"
  "fmt"
  "io"
  "net/http"
)

func main() {
  jsonData := []byte(\`{"amount":100,"email":"payer@example.com"}\`)

  req, _ := http.NewRequest("POST", "https://flovide.com/api/v1/collections/interac", bytes.NewBuffer(jsonData))
  req.Header.Set("Accept", "application/json")
  req.Header.Set("Content-Type", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  client := &http.Client{}
  resp, _ := client.Do(req)
  defer resp.Body.Close()

  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))
}`,

  python: `import requests

response = requests.post(
    "https://flovide.com/api/v1/collections/interac",
    headers={
        "Accept": "application/json",
        "Content-Type": "application/json",
        "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
        "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
    },
    json={
        "amount": 100,
        "email": "payer@example.com"
    },
)

print(response.json())`,

  java: `String json = """
{
  "amount": 100,
  "email": "payer@example.com"
}
""";

HttpRequest request = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/collections/interac"))
    .header("Accept", "application/json")
    .header("Content-Type", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .POST(HttpRequest.BodyPublishers.ofString(json))
    .build();

HttpResponse<String> response = HttpClient.newHttpClient()
    .send(request, HttpResponse.BodyHandlers.ofString());

System.out.println(response.body());`,

  csharp: `using System.Text;

using var client = new HttpClient();

client.DefaultRequestHeaders.Add("Accept", "application/json");
client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

var json = """
{
  "amount": 100,
  "email": "payer@example.com"
}
""";

var content = new StringContent(json, Encoding.UTF8, "application/json");
var response = await client.PostAsync("https://flovide.com/api/v1/collections/interac", content);
var body = await response.Content.ReadAsStringAsync();

Console.WriteLine(body);`,

  response: `{
  "success": true,
  "message": "Flovide collection request created. Payment will be credited after confirmation.",
  "code": "INTERAC_COLLECTION_INITIATED",
  "mode": "live",
  "data": {
    "transaction_id": "019f6bb5-7f5f-724d-8999-8a86b98c0f2a",
    "reference": "CAyAHe1XxpDs",
    "expires_at": "2026-11-20T16:14:44+00:00",
    "amount": 100,
    "fee": 1.30,
    "net_amount": 98.70,
    "currency": "CAD",
    "email": "payer@example.com"
  }
}`
},


'rates-get': {
  curl: `curl -X GET "https://flovide.com/api/v1/rates?from_currency=GBP&to_currency=EUR&amount=100&to_amount=112" ^
  -H "Accept: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx"`,

  javascript: `fetch('https://flovide.com/api/v1/rates?from_currency=GBP&to_currency=EUR&amount=100&to_amount=112', {
  method: 'GET',
  headers: {
    'Accept': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  }
})
  .then(res => res.json())
  .then(data => console.log(data));`,

  go: `package main

import (
  "fmt"
  "io"
  "net/http"
)

func main() {
  req, _ := http.NewRequest("GET", "https://flovide.com/api/v1/rates?from_currency=GBP&to_currency=EUR&amount=100&to_amount=112", nil)
  req.Header.Set("Accept", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  client := &http.Client{}
  resp, _ := client.Do(req)
  defer resp.Body.Close()

  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))
}`,

  python: `import requests

response = requests.get(
    "https://flovide.com/api/v1/rates",
    params={
        "from_currency": "GBP",
        "to_currency": "EUR",
        "amount": 100,
        "to_amount": 112
    },
    headers={
        "Accept": "application/json",
        "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
        "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
    },
)

print(response.json())`,

  java: `HttpRequest request = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/rates?from_currency=GBP&to_currency=EUR&amount=100&to_amount=112"))
    .header("Accept", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .GET()
    .build();

HttpResponse<String> response = HttpClient.newHttpClient()
    .send(request, HttpResponse.BodyHandlers.ofString());

System.out.println(response.body());`,

  csharp: `using var client = new HttpClient();

client.DefaultRequestHeaders.Add("Accept", "application/json");
client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

var response = await client.GetAsync("https://flovide.com/api/v1/rates?from_currency=GBP&to_currency=EUR&amount=100&to_amount=112");
var body = await response.Content.ReadAsStringAsync();
Console.WriteLine(body);`,

  response: `{
  "rate": {
    "from_currency": {
      "currency_code": "GBP",
      "amount": 1
    },
    "to_currency": {
      "currency_code": "EUR",
      "amount": "1.127"
    },
    "last_updated": "2026-05-05T10:30:00+00:00",
    "outside_market_hours": false
  },
  "sender": {
    "currency_code": "GBP",
    "amount": 100
  },
  "recipient": {
    "currency_code": "EUR",
    "amount": 112
  },
  "reversed": false
}`
},

'reference-data-currencies': {
  curl: `curl -X GET "https://flovide.com/api/v1/reference-data/currencies" ^
  -H "Accept: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx"`,

  javascript: `fetch('https://flovide.com/api/v1/reference-data/currencies', {
  method: 'GET',
  headers: {
    'Accept': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  }
})
  .then(res => res.json())
  .then(data => console.log(data));`,

  go: `package main

import (
  "fmt"
  "io"
  "net/http"
)

func main() {
  req, _ := http.NewRequest("GET", "https://flovide.com/api/v1/reference-data/currencies", nil)
  req.Header.Set("Accept", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  client := &http.Client{}
  resp, _ := client.Do(req)
  defer resp.Body.Close()

  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))
}`,

  python: `import requests

response = requests.get(
    "https://flovide.com/api/v1/reference-data/currencies",
    headers={
        "Accept": "application/json",
        "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
        "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
    },
)

print(response.json())`,

  java: `HttpRequest request = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/reference-data/currencies"))
    .header("Accept", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .GET()
    .build();

HttpResponse<String> response = HttpClient.newHttpClient()
    .send(request, HttpResponse.BodyHandlers.ofString());

System.out.println(response.body());`,

  csharp: `using var client = new HttpClient();

client.DefaultRequestHeaders.Add("Accept", "application/json");
client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

var response = await client.GetAsync("https://flovide.com/api/v1/reference-data/currencies");
var body = await response.Content.ReadAsStringAsync();

Console.WriteLine(body);`,

  response: `{
  "success": true,
  "message": "Currencies fetched successfully",
  "code": "CURRENCIES_FETCHED",
  "data": [
    {
      "code": "NGN",
      "country_code": "NG",
      "name": "Nigerian Naira"
    },
    {
      "code": "GBP",
      "country_code": "GB",
      "name": "British Pound"
    },
    {
      "code": "EGP",
      "country_code": "EG",
      "name": "Egyptian Pound"
    },
  ]
}`
},

'reference-data-banks': {
  curl: `curl -X GET "https://flovide.com/api/v1/reference-data/banks?country_iso=NG&currency=NGN" ^
  -H "Accept: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx"`,

  javascript: `fetch('https://flovide.com/api/v1/reference-data/banks?country_iso=NG&currency=NGN', {
  method: 'GET',
  headers: {
    'Accept': 'application/json',
    'X-Public-Key': 'pk_live_xxxxxxxxxxxxxxxxx',
    'X-Secret-Key': 'sk_live_xxxxxxxxxxxxxxxxx'
  }
})
  .then(res => res.json())
  .then(data => console.log(data));`,

  go: `package main

import (
  "fmt"
  "io"
  "net/http"
)

func main() {
  req, _ := http.NewRequest("GET", "https://flovide.com/api/v1/reference-data/banks?country_iso=NG&currency=NGN", nil)
  req.Header.Set("Accept", "application/json")
  req.Header.Set("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
  req.Header.Set("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")

  client := &http.Client{}
  resp, _ := client.Do(req)
  defer resp.Body.Close()

  body, _ := io.ReadAll(resp.Body)
  fmt.Println(string(body))
}`,

  python: `import requests

response = requests.get(
    "https://flovide.com/api/v1/reference-data/banks",
    params={
        "country_iso": "NG",
        "currency": "NGN",
    },
    headers={
        "Accept": "application/json",
        "X-Public-Key": "pk_live_xxxxxxxxxxxxxxxxx",
        "X-Secret-Key": "sk_live_xxxxxxxxxxxxxxxxx",
    },
)

print(response.json())`,

  java: `HttpRequest request = HttpRequest.newBuilder()
    .uri(URI.create("https://flovide.com/api/v1/reference-data/banks?country_iso=NG&currency=NGN"))
    .header("Accept", "application/json")
    .header("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx")
    .header("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx")
    .GET()
    .build();

HttpResponse<String> response = HttpClient.newHttpClient()
    .send(request, HttpResponse.BodyHandlers.ofString());

System.out.println(response.body());`,

  csharp: `using var client = new HttpClient();

client.DefaultRequestHeaders.Add("Accept", "application/json");
client.DefaultRequestHeaders.Add("X-Public-Key", "pk_live_xxxxxxxxxxxxxxxxx");
client.DefaultRequestHeaders.Add("X-Secret-Key", "sk_live_xxxxxxxxxxxxxxxxx");

var response = await client.GetAsync("https://flovide.com/api/v1/reference-data/banks?country_iso=NG&currency=NGN");
var body = await response.Content.ReadAsStringAsync();

Console.WriteLine(body);`,

  response: `{
  "success": true,
  "message": "Banks fetched successfully",
  "code": "BANKS_FETCHED",
  "data": [
    {
      "name": "FIDELITY BANK",
      "country_iso": "NG",
      "currency": "NGN",
      "bank_code": "000007",
      "sort_code": null,
      "type": "bank"
    }
  ]
}`
},

        };

        // ── Environment state ────────────────────────────────────────────
        let currentEnv = 'live'; // 'live' | 'test'

        function applyEnv(str, env) {
            if (env === 'live') return str;
            return str
                .replace(/https:\/\/flovide\.com\/api\/v1/g, 'https://flovide.com/api/test/v1')
                .replace(/pk_live_/g, 'pk_test_')
                .replace(/sk_live_/g, 'sk_test_');
        }

        function escapeHtml(str) {
            return str.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        }

        function buildApiBlock(group) {
            const labels = {
                curl: 'cURL',
                javascript: 'JavaScript',
                go: 'Go',
                python: 'Python',
                java: 'Java',
                csharp: 'C#'
            };

            const tabs = ['curl', 'javascript', 'go', 'python', 'java', 'csharp'];

            return `
                <div class="bg-slate-900 rounded-xl overflow-hidden">
                    <div class="flex flex-wrap border-b border-slate-800">
                        ${tabs.map((tab, index) => `
                            <button class="code-tab px-4 py-3 text-xs font-bold ${index === 0 ? 'text-white border-b-2 border-indigo-500 bg-slate-800/50' : 'text-slate-400 hover:text-white'}" data-group="${group}" data-target="${tab}">
                                ${labels[tab]}
                            </button>
                        `).join('')}
                    </div>
                    <div class="relative">
                        <button class="copy-visible-btn absolute right-4 top-4 z-10 text-slate-400 hover:text-white transition" data-group="${group}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </button>
                        <div class="code-panels" data-group="${group}">
                            ${tabs.map((tab, index) => `
                                <div class="code-panel ${index === 0 ? '' : 'hidden'} p-6 overflow-x-auto hide-scrollbar" data-panel="${tab}">
                                    <pre class="text-slate-300 text-sm leading-6">${escapeHtml(applyEnv(codeExamples[group][tab], currentEnv))}</pre>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                </div>
                <div class="mt-6 bg-slate-900 rounded-xl overflow-hidden">
                    <div class="flex border-b border-slate-800">
                        <div class="px-4 py-3 text-xs font-bold text-white border-b-2 border-indigo-500 bg-slate-800/50">Response Object</div>
                    </div>
                    <div class="p-6 overflow-x-auto hide-scrollbar">
                        <pre class="text-slate-300 text-sm leading-6">${escapeHtml(applyEnv(codeExamples[group].response, currentEnv))}</pre>
                    </div>
                </div>
            `;
        }

        function renderAllBlocks() {
            document.querySelectorAll('.api-block').forEach((el) => {
                el.innerHTML = buildApiBlock(el.dataset.group);
            });
        }

        function setEnv(env) {
            currentEnv = env;

            const liveBtn = document.getElementById('envLiveBtn');
            const testBtn = document.getElementById('envTestBtn');

            if (env === 'live') {
                liveBtn.classList.add('bg-black', 'text-white');
                liveBtn.classList.remove('text-slate-600');
                testBtn.classList.remove('bg-black', 'text-white');
                testBtn.classList.add('text-slate-600');
            } else {
                testBtn.classList.add('bg-black', 'text-white');
                testBtn.classList.remove('text-slate-600');
                liveBtn.classList.remove('bg-black', 'text-white');
                liveBtn.classList.add('text-slate-600');
            }

            const quickStart = document.getElementById('quick-start-code');
            if (quickStart) {
                quickStart.textContent = applyEnv(
                    `curl -X GET "https://flovide.com/api/v1/balances" ^
  -H "Accept: application/json" ^
  -H "X-Public-Key: pk_live_xxxxxxxxxxxxxxxxx" ^
  -H "X-Secret-Key: sk_live_xxxxxxxxxxxxxxxxx"`,
                    env
                );
            }

            const activeTabs = {};
            document.querySelectorAll('.code-tab.text-white').forEach(tab => {
                activeTabs[tab.dataset.group] = tab.dataset.target;
            });

            renderAllBlocks();

            Object.entries(activeTabs).forEach(([group, target]) => {
                const tab = document.querySelector(`.code-tab[data-group="${group}"][data-target="${target}"]`);
                if (tab) tab.click();
            });
        }

        document.getElementById('envLiveBtn').addEventListener('click', () => setEnv('live'));
        document.getElementById('envTestBtn').addEventListener('click', () => setEnv('test'));

        renderAllBlocks();

        document.addEventListener('click', (e) => {
            const tab = e.target.closest('.code-tab');
            if (tab) {
                const group = tab.dataset.group;
                const target = tab.dataset.target;
                const container = tab.closest('.bg-slate-900');

                container.querySelectorAll('.code-tab').forEach(item => {
                    item.classList.remove('text-white', 'border-b-2', 'border-indigo-500', 'bg-slate-800/50');
                    item.classList.add('text-slate-400');
                });

                tab.classList.add('text-white', 'border-b-2', 'border-indigo-500', 'bg-slate-800/50');
                tab.classList.remove('text-slate-400');

                document.querySelectorAll(`.code-panels[data-group="${group}"] .code-panel`).forEach(panel => {
                    panel.classList.toggle('hidden', panel.dataset.panel !== target);
                });
            }

            const copyBtn = e.target.closest('.copy-visible-btn');
            if (copyBtn) {
                const group = copyBtn.dataset.group;
                const visible = document.querySelector(`.code-panels[data-group="${group}"] .code-panel:not(.hidden) pre`);
                navigator.clipboard.writeText(visible.innerText);
                const originalIcon = copyBtn.innerHTML;
                copyBtn.innerHTML = `<svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`;
                setTimeout(() => { copyBtn.innerHTML = originalIcon; }, 2000);
            }

            const copySingle = e.target.closest('.copy-single');
            if (copySingle) {
                const target = document.getElementById(copySingle.dataset.target);
                navigator.clipboard.writeText(target.innerText);
                const originalIcon = copySingle.innerHTML;
                copySingle.innerHTML = `<svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>`;
                setTimeout(() => { copySingle.innerHTML = originalIcon; }, 2000);
            }
        });

        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const mobileMenuClose = document.getElementById('mobile-menu-close');

        function setMobileMenuOpen(isOpen) {
            mobileMenu.classList.toggle('hidden', !isOpen);
            mobileMenuBtn.setAttribute('aria-expanded', String(isOpen));
        }

        mobileMenuBtn.addEventListener('click', () => {
            setMobileMenuOpen(mobileMenu.classList.contains('hidden'));
        });
        mobileMenuClose.addEventListener('click', () => setMobileMenuOpen(false));
        mobileMenu.addEventListener('click', (e) => {
            if (e.target === mobileMenu || e.target.closest('a')) setMobileMenuOpen(false);
        });

        window.addEventListener('scroll', () => {
            const sections = document.querySelectorAll('section');
            const navLinks = document.querySelectorAll('aside nav a');
            let current = "";

            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                if (pageYOffset >= sectionTop - 120) current = section.getAttribute('id');
            });

            navLinks.forEach(link => {
                link.classList.remove('sidebar-active');
                if (link.getAttribute('href').includes(current)) link.classList.add('sidebar-active');
            });
        });
    </script>
</body>
</html>
