<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
        <title>Portal</title>
        <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap" rel="stylesheet"/>
        <script>
            tailwind.config = {
              theme: {
                extend: {
                  fontFamily: {
                    serif: ['"Playfair Display"', 'serif'],
                    sans: ['DM Sans', 'sans-serif'],
                  },
                  colors: {
                    'sidebar-gray': '#F7F7F7',
                    'border-light': '#EFEFEF',
                  }
                }
              }
            }
        </script>
        <style>
            body {
            font-family: 'DM Sans', sans-serif;
            -webkit-font-smoothing: antialiased;
            background-color: #fff;
            background-image: radial-gradient(#e8e8e8 1px, transparent 1px);
            background-size: 26px 26px;
            background-attachment: fixed;
            }
            body::before {
            content: '';
            position: fixed; inset: 0;
            background: linear-gradient(135deg,rgba(255,255,255,.95) 0%,rgba(255,255,255,.88) 100%);
            pointer-events: none; z-index: 0;
            }
            body > * { position: relative; z-index: 1; }
            .font-serif-header { font-family: 'Playfair Display', serif; }
            ::-webkit-scrollbar { width: 5px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: #ddd; border-radius: 10px; }
            /* ══════════════════════════════════════
            KEYFRAMES
            ══════════════════════════════════════ */
            @keyframes fadeUp {
            from { opacity:0; transform:translateY(32px); }
            to   { opacity:1; transform:translateY(0); }
            }
            @keyframes slideInLeft {
            from { opacity:0; transform:translateX(-20px); }
            to   { opacity:1; transform:translateX(0); }
            }
            @keyframes headerDrop {
            from { opacity:0; transform:translateY(-14px); }
            to   { opacity:1; transform:translateY(0); }
            }
            @keyframes fadeIn {
            from { opacity:0; }
            to   { opacity:1; }
            }
            @keyframes cursorBlink {
            0%,100% { opacity:1; }
            50%      { opacity:0; }
            }
            @keyframes rippleAnim {
            to { transform:scale(4.5); opacity:0; }
            }
            @keyframes pulseDot {
            0%,100% { box-shadow:0 0 0 0 rgba(34,197,94,.4); }
            50%      { box-shadow:0 0 0 5px rgba(34,197,94,0); }
            }
            /* ══════════════════════════════════════
            PAGE-LOAD STAGGER
            ══════════════════════════════════════ */
            #sidebar-header { animation: headerDrop .6s ease both; }
            .nav-group              { animation: slideInLeft .55s cubic-bezier(.22,.68,0,1.2) both; }
            .nav-group:nth-child(1) { animation-delay:.10s; }
            .nav-group:nth-child(2) { animation-delay:.28s; }
            .nav-group:nth-child(3) { animation-delay:.46s; }
            .nav-group:nth-child(4) { animation-delay:.64s; }
            .nav-group:nth-child(5) { animation-delay:.82s; }
            .nav-group:nth-child(6) { animation-delay:1.00s; }
            .nav-group:nth-child(7)  { animation-delay:1.18s; }
            .nav-group:nth-child(8)  { animation-delay:1.36s; }
            .nav-group:nth-child(9)  { animation-delay:1.54s; }
            .nav-group:nth-child(10) { animation-delay:1.72s; }
            .nav-group:nth-child(11) { animation-delay:1.90s; }
            .nav-group:nth-child(12) { animation-delay:2.08s; }
            .mobile-topbar { animation: headerDrop .55s ease both; }
            .reveal { animation: fadeUp .7s cubic-bezier(.22,.68,0,1.2) both; }
            .reveal-1 { animation-delay:.12s; }
            .reveal-2 { animation-delay:.26s; }
            .reveal-3 { animation-delay:.40s; }
            .reveal-4 { animation-delay:.54s; }
            .reveal-5 { animation-delay:.68s; }
            .reveal-6 { animation-delay:.82s; }
            .reveal-7 { animation-delay:1.18s; }
            .reveal-8 { animation-delay:1.36s; }
            .reveal-9 { animation-delay:1.54s; }
            .reveal-10 { animation-delay:1.72s; }
            .reveal-11 { animation-delay:1.90s; }
            .reveal-12 { animation-delay:2.08s; }
            /* ══════════════════════════════════════
            SIDEBAR NAV
            ══════════════════════════════════════ */
            .nav-sub {
            overflow: hidden;
            transition: max-height .28s cubic-bezier(.4,0,.2,1), opacity .2s ease;
            max-height: 200px;
            }
            .nav-sub.closed { max-height:0; opacity:0; pointer-events:none; }
            .nav-sub a { transition: padding-left .16s ease, color .14s ease, background .14s ease; }
            .nav-sub a:hover { padding-left:22px; }
            .nav-group-header {
            transition: background .18s ease;
            position: relative; overflow: hidden;
            }
            .nav-group-header::after {
            content:''; position:absolute; inset:0;
            background:linear-gradient(90deg,transparent,rgba(0,0,0,.03),transparent);
            transform:translateX(-100%); transition:transform .38s ease;
            }
            .nav-group-header:hover::after { transform:translateX(100%); }
            /* ══════════════════════════════════════
            DOCUMENT CARDS
            ══════════════════════════════════════ */
            .doc-card {
            transition: transform .24s cubic-bezier(.34,1.56,.64,1),
            box-shadow .22s ease, border-color .18s ease;
            position: relative; overflow: hidden;
            }
            .doc-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 28px -6px rgba(0,0,0,.09);
            border-color: #d0d0d0;
            }
            .doc-card:active { transform: scale(.98); transition-duration:.08s; }
            .pin-btn { transition: transform .2s cubic-bezier(.34,1.56,.64,1), opacity .15s ease; }
            .doc-card:hover .pin-btn { opacity:1; }
            /* ══════════════════════════════════════
            EDITOR AREA
            ══════════════════════════════════════ */
            .editor-area {
            outline: none;
            caret-color: #111;
            min-height: 180px;
            }
            .editor-area:empty::before {
            content: attr(data-placeholder);
            color: #ccc;
            pointer-events: none;
            }
            .cursor-line {
            display: inline-block; width: 1.5px; height: 1em;
            background: #111; margin-left: 1px; vertical-align: text-bottom;
            animation: cursorBlink 1.1s step-end infinite;
            }
            /* ══════════════════════════════════════
            TAG CHIPS
            ══════════════════════════════════════ */
            .tag {
            transition: background .15s ease, color .15s ease, transform .15s ease;
            cursor: default;
            }
            .tag:hover { background: #111; color: #fff; transform: translateY(-1px); }
            /* ══════════════════════════════════════
            TOOLBAR BUTTONS
            ══════════════════════════════════════ */
            .toolbar-btn {
            transition: background .15s ease, transform .15s cubic-bezier(.34,1.56,.64,1);
            }
            .toolbar-btn:hover { background: #f0f0f0; transform: scale(1.08); }
            .toolbar-btn:active { transform: scale(.94); }
            /* ══════════════════════════════════════
            PROGRESS BARS
            ══════════════════════════════════════ */
            .progress-bar {
            height: 3px; background: #EFEFEF; border-radius: 99px; overflow: hidden;
            }
            .progress-fill {
            height: 100%; border-radius: 99px; background: #111;
            transform: scaleX(0); transform-origin: left;
            transition: transform 1s cubic-bezier(.22,.68,0,1.2);
            }
            .progress-fill.animate { transform: scaleX(1); }
            /* ══════════════════════════════════════
            RIPPLE
            ══════════════════════════════════════ */
            .ripple {
            position:absolute; border-radius:50%;
            background:rgba(0,0,0,.055);
            transform:scale(0);
            animation: rippleAnim .55s linear;
            pointer-events:none;
            }
            /* ══════════════════════════════════════
            MOBILE DRAWER
            ══════════════════════════════════════ */
            #mobile-overlay {
            display:none; position:fixed; inset:0; z-index:40;
            background:rgba(0,0,0,.18); backdrop-filter:blur(2px);
            opacity:0; transition:opacity .25s ease;
            }
            #mobile-overlay.active { display:block; opacity:1; }
            #mobile-drawer {
            position:fixed; top:0; left:0; bottom:0;
            width:272px; z-index:50;
            transform:translateX(-100%);
            transition:transform .30s cubic-bezier(.4,0,.2,1);
            background:#F7F7F7; border-right:1px solid #EFEFEF;
            display:flex; flex-direction:column; overflow-y:auto;
            }
            #mobile-drawer.open { transform:translateX(0); }
            #mobile-drawer.open .mobile-nav-item {
            animation: slideInLeft .5s cubic-bezier(.22,.68,0,1.2) both;
            }
            #mobile-drawer.open .mobile-nav-item:nth-child(1){ animation-delay:.06s; }
            #mobile-drawer.open .mobile-nav-item:nth-child(2){ animation-delay:.18s; }
            #mobile-drawer.open .mobile-nav-item:nth-child(3){ animation-delay:.30s; }
            #mobile-drawer.open .mobile-nav-item:nth-child(4){ animation-delay:.42s; }
            #mobile-drawer.open .mobile-nav-item:nth-child(5){ animation-delay:.54s; }
            #mobile-drawer.open .mobile-nav-item:nth-child(6){ animation-delay:.66s; }
            /* ══════════════════════════════════════
            BOTTOM NAV
            ══════════════════════════════════════ */
            .bottom-nav-item svg  { stroke:#c0c0c0; transition:stroke .18s ease, transform .25s cubic-bezier(.34,1.56,.64,1); }
            .bottom-nav-item span { color:#c0c0c0; font-size:10px; transition:color .18s ease; }
            .bottom-nav-item.active svg  { stroke:#111; transform:translateY(-2px); }
            .bottom-nav-item.active span { color:#111; font-weight:600; }
            .bottom-nav-item:not(.active):hover svg { stroke:#666; transform:translateY(-2px) scale(1.08); }
            .active-dot {
            width:4px; height:4px; background:#111; border-radius:50%; margin:0 auto;
            opacity:0; transform:scale(0);
            transition:opacity .2s ease, transform .25s cubic-bezier(.34,1.56,.64,1);
            }
            .bottom-nav-item.active .active-dot { opacity:1; transform:scale(1); }
            .pb-safe { padding-bottom:env(safe-area-inset-bottom,16px); }
            /* ══════════════════════════════════════
            MISC
            ══════════════════════════════════════ */
            .status-pill { animation: pulseDot 2.6s ease-in-out infinite; }
            .section-label {
            font-size:10px; font-weight:600; letter-spacing:.12em;
            text-transform:uppercase; color:#aaa;
            }
            .task-check {
            appearance:none; width:16px; height:16px; border:1.5px solid #ddd;
            border-radius:4px; cursor:pointer; flex-shrink:0;
            transition:background .15s ease, border-color .15s ease;
            position:relative;
            }
            .task-check:checked { background:#111; border-color:#111; }
            .task-check:checked::after {
            content:'';
            position:absolute; top:2px; left:5px;
            width:4px; height:8px;
            border:1.5px solid white; border-top:none; border-left:none;
            transform:rotate(45deg);
            }
            .task-label { transition:color .15s ease, text-decoration .15s ease; }
            input[type=checkbox]:checked + .task-label {
            color:#bbb; text-decoration:line-through;
            }
        </style>
    </head>
    <body class="text-gray-800 flex min-h-screen">
    {{-- Mobile overlay --}}
    <div id="mobile-overlay" onclick="closeMobileDrawer()"></div>

    {{-- ══════════════════════════════════════
    SIGN OUT MODAL
    ══════════════════════════════════════ --}}
    <div id="logout-modal" class="fixed inset-0 z-[100] items-center justify-center hidden">
        <div class="absolute inset-0 bg-black/20 backdrop-blur-sm" onclick="toggleLogoutModal(false)"></div>
        <div id="logout-modal-box"
             class="relative bg-white w-full max-w-xs p-8 rounded-2xl shadow-2xl border border-border-light
                    transform scale-95 opacity-0 transition-all duration-200">
            <h3 class="font-serif-header text-2xl text-center mb-2">Sign out?</h3>
            <p class="text-xs text-gray-400 text-center mb-8 uppercase tracking-widest">End your current session</p>
            <div class="flex flex-col gap-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full py-3.5 text-xs font-bold text-white bg-gray-900 rounded-xl hover:bg-black transition-all active:scale-95">
                        Yes, sign me out
                    </button>
                </form>
                <button onclick="toggleLogoutModal(false)"
                        class="w-full py-3.5 text-xs font-bold text-gray-400 hover:text-gray-900 transition-colors">
                    Cancel
                </button>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════
    MOBILE DRAWER
    ══════════════════════════════════════ --}}
    <div id="mobile-drawer">
        <div class="p-7 flex items-center justify-between">
            <h1 class="text-2xl font-serif-header tracking-tight">Portal</h1>
            <button onclick="closeMobileDrawer()"
                    class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-200 transition-all active:scale-90">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M18 6L6 18M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                </svg>
            </button>
        </div>

        <nav class="flex-1 px-4 py-2 space-y-1 overflow-y-auto">
            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}" class="nav-group block">
                <div class="flex items-center justify-between px-4 py-2.5 text-xs font-semibold tracking-widest uppercase rounded-xl transition-all
                    {{ request()->routeIs('dashboard') ? 'bg-white shadow-sm text-black' : 'text-gray-500 hover:bg-gray-200/50 hover:text-black' }}">
                    <span>Dashboard</span>
                    @if(request()->routeIs('dashboard'))
                        <span class="w-1.5 h-1.5 rounded-full bg-gray-900"></span>
                    @endif
                </div>
            </a>

            @foreach(auth()->user()->role->modules as $module)
            @php $isActive = request()->is(ltrim($module->route, '/') . '*') || request()->is(ltrim($module->route, '/')); @endphp
            <a href="{{ url($module->route) }}" class="nav-group block">
                <div class="flex items-center justify-between px-4 py-2.5 text-xs font-semibold tracking-widest uppercase rounded-xl transition-all
                    {{ $isActive ? 'bg-white shadow-sm text-black' : 'text-gray-500 hover:bg-gray-200/50 hover:text-black' }}">
                    <span>{{ $module->name }}</span>
                    @if($isActive)
                        <span class="w-1.5 h-1.5 rounded-full bg-gray-900"></span>
                    @endif
                </div>
            </a>
            @endforeach
        </nav>

        {{-- Sign out --}}
        <div class="p-4 border-t border-border-light">
            <button onclick="toggleLogoutModal(true)"
                    class="nav-group w-full flex items-center gap-3 px-4 py-2.5 rounded-xl cursor-pointer hover:bg-red-50/70 group transition-colors">
                <svg class="w-4 h-4 shrink-0 text-gray-400 group-hover:text-red-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <polyline points="16 17 21 12 16 7" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="21" y1="12" x2="9" y2="12" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <span class="text-xs font-semibold tracking-widest text-gray-400 uppercase group-hover:text-red-400 transition-colors">Sign out</span>
            </button>
        </div>
    </div>

    {{-- ══════════════════════════════════════
    DESKTOP SIDEBAR
    ══════════════════════════════════════ --}}
    <aside class="hidden md:flex w-64 bg-sidebar-gray border-r border-border-light flex-col h-screen sticky top-0 overflow-hidden shrink-0">
        <div id="sidebar-header" class="p-6 pt-8 pr-6">
            <h1 class="text-3xl font-serif-header tracking-tight">Portal</h1>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto overflow-x-hidden">
            {{-- Dashboard --}}
            <a href="{{ route('dashboard') }}" class="nav-group block group">
                <div class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all
                    {{ request()->routeIs('dashboard') ? 'bg-white shadow-sm' : 'hover:bg-gray-200/60' }}">
                    <svg class="nav-icon w-4 h-4 shrink-0 transition-colors
                        {{ request()->routeIs('dashboard') ? 'text-gray-800' : 'text-gray-400 group-hover:text-gray-600' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" rx="1" stroke-width="1.8"/>
                        <rect x="14" y="3" width="7" height="7" rx="1" stroke-width="1.8"/>
                        <rect x="3" y="14" width="7" height="7" rx="1" stroke-width="1.8"/>
                        <rect x="14" y="14" width="7" height="7" rx="1" stroke-width="1.8"/>
                    </svg>
                    <span class="nav-label text-xs font-semibold tracking-widest uppercase transition-colors
                        {{ request()->routeIs('dashboard') ? 'text-black' : 'text-gray-400 group-hover:text-gray-600' }}">
                        Dashboard
                    </span>
                    @if(request()->routeIs('dashboard'))
                        <span class="ml-auto w-1.5 h-1.5 rounded-full bg-gray-900"></span>
                    @endif
                </div>
            </a>

            @foreach(auth()->user()->role->modules as $module)
            @php $isActive = request()->is(ltrim($module->route, '/') . '*') || request()->is(ltrim($module->route, '/')); @endphp
            <a href="{{ url($module->route) }}" class="nav-group block group">
                <div class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all
                    {{ $isActive ? 'bg-white shadow-sm' : 'hover:bg-gray-200/60' }}">
                    <svg class="nav-icon w-4 h-4 shrink-0 transition-colors
                        {{ $isActive ? 'text-gray-800' : 'text-gray-400 group-hover:text-gray-600' }}"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z" stroke-width="1.8"/>
                    </svg>
                    <span class="nav-label text-xs font-semibold tracking-widest uppercase transition-colors
                        {{ $isActive ? 'text-black' : 'text-gray-400 group-hover:text-gray-600' }}">
                        {{ $module->name }}
                    </span>
                    @if($isActive)
                        <span class="ml-auto w-1.5 h-1.5 rounded-full bg-gray-900"></span>
                    @endif
                </div>
            </a>
            @endforeach
        </nav>

        {{-- Sign out --}}
        <div class="p-3 border-t border-border-light">
            <button onclick="toggleLogoutModal(true)"
                    class="nav-group header w-full flex items-center gap-3 px-4 py-2.5 rounded-xl cursor-pointer hover:bg-red-50/70 group transition-colors">
                <svg class="w-4 h-4 shrink-0 text-gray-400 group-hover:text-red-400 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <polyline points="16 17 21 12 16 7" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="21" y1="12" x2="9" y2="12" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <span class="text-xs font-semibold tracking-widest text-gray-400 uppercase group-hover:text-red-400 transition-colors">Sign out</span>
            </button>
        </div>
    </aside>

    {{-- ══════════════════════════════════════
    MAIN CONTENT WRAPPER
    ══════════════════════════════════════ --}}
    <div class="flex-1 flex flex-col overflow-y-auto min-w-0">
        {{-- Mobile top bar --}}
        <header class="mobile-topbar md:hidden flex items-center gap-3 px-4 py-4 border-b border-border-light bg-white/90 backdrop-blur-sm sticky top-0 z-30">
            <button onclick="openMobileDrawer()"
                    class="w-9 h-9 flex items-center justify-center rounded-xl border border-border-light hover:bg-gray-100 transition-all active:scale-90">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <line x1="3" y1="6"  x2="21" y2="6"  stroke-width="2" stroke-linecap="round"/>
                    <line x1="3" y1="12" x2="21" y2="12" stroke-width="2" stroke-linecap="round"/>
                    <line x1="3" y1="18" x2="21" y2="18" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </button>
            <h1 class="text-xl font-serif-header tracking-tight">@yield('page-title', 'Portal')</h1>
        </header>

        {{-- Page content --}}
        @yield('content')
    </div>

    <script>
        /* ── Logout modal ───────────────────────── */
        function toggleLogoutModal(open) {
            const modal = document.getElementById('logout-modal');
            const box   = document.getElementById('logout-modal-box');
            if (open) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                requestAnimationFrame(() => {
                    box.classList.remove('scale-95', 'opacity-0');
                    box.classList.add('scale-100', 'opacity-100');
                });
            } else {
                box.classList.remove('scale-100', 'opacity-100');
                box.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');
                }, 200);
            }
        }
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') toggleLogoutModal(false);
        });

        /* ── Sidebar accordion ──────────────────── */
        function toggleNavGroup(el) {
            const group = el.closest ? el.closest('.nav-group') : el;
            const sub   = group.querySelector('.nav-sub');
            const chev  = group.querySelector('.nav-chevron');
            if (!sub) return;
            const open = group.classList.contains('is-open');
            document.querySelectorAll('.nav-group.is-open').forEach(g => {
                if (g === group) return;
                g.classList.remove('is-open');
                const s = g.querySelector('.nav-sub'); if (s) s.classList.add('closed');
                const c = g.querySelector('.nav-chevron'); if (c) c.classList.remove('rotate-90');
            });
            group.classList.toggle('is-open', !open);
            sub.classList.toggle('closed', open);
            chev && chev.classList.toggle('rotate-90', !open);
        }
        document.querySelectorAll('.nav-group:not(.is-open) .nav-sub').forEach(s => s.classList.add('closed'));

        /* ── Mobile drawer ──────────────────────── */
        function openMobileDrawer() {
            document.getElementById('mobile-drawer').classList.add('open');
            document.getElementById('mobile-overlay').classList.add('active');
        }
        function closeMobileDrawer() {
            document.getElementById('mobile-drawer').classList.remove('open');
            document.getElementById('mobile-overlay').classList.remove('active');
        }
        window.addEventListener('resize', () => { if (window.innerWidth >= 768) closeMobileDrawer(); });

        /* ── Ripple ─────────────────────────────── */
        function ripple(e, el) {
            const rect = el.getBoundingClientRect();
            const r = document.createElement('span');
            r.className = 'ripple';
            const size = Math.max(rect.width, rect.height);
            Object.assign(r.style, {
                width: size + 'px', height: size + 'px',
                left: (e.clientX - rect.left - size / 2) + 'px',
                top:  (e.clientY - rect.top  - size / 2) + 'px',
                position: 'absolute', zIndex: 0,
            });
            el.style.position = 'relative';
            el.style.overflow = 'hidden';
            el.appendChild(r);
            r.addEventListener('animationend', () => r.remove());
        }

        @yield('scripts')
    </script>
</body>
</html>
