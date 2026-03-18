<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Portal</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&display=swap" rel="stylesheet"/>
<style>
  * { box-sizing: border-box; }

  body {
    font-family: 'DM Sans', sans-serif;
    -webkit-font-smoothing: antialiased;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    background-color: #fff;
    background-image: radial-gradient(#e8e8e8 1px, transparent 1px);
    background-size: 26px 26px;
    background-attachment: fixed;
    padding: 24px;
  }
  body::before {
    content: '';
    position: fixed; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,.70) 0%, rgba(255,255,255,.60) 100%);
    pointer-events: none; z-index: 0;
  }

  .font-serif { font-family: 'Playfair Display', serif; }

  /* ── Card — paper style ───────────── */
  .card {
    position: relative; z-index: 1;
    width: 100%; max-width: 360px;
    background: #fdfcfa;
    border: 1px solid #ddd;
    border-radius: 0;
    padding: 40px 36px 36px;
    /* notch the top-right corner */
    clip-path: polygon(0 0, calc(100% - 36px) 0, 100% 36px, 100% 100%, 0 100%);
    box-shadow:
      4px 4px 0 #e8e5e0,
      8px 8px 0 #d8d4ce,
      2px 2px 18px rgba(0,0,0,.08);
    animation: cardUp .7s cubic-bezier(.22,.68,0,1.2) both;
  }

  /* fold triangle — the visible crease */
  .card::before {
    content: '';
    position: absolute;
    top: 0; right: 0;
    width: 36px; height: 36px;
    background: linear-gradient(225deg, #b8b2aa 0%, #cec9c2 50%, #e8e4de 100%);
    clip-path: polygon(100% 0, 0 100%, 100% 100%);
    z-index: 2;
  }

  /* fold shadow — depth behind the flap */
  .card::after {
    content: '';
    position: absolute;
    top: 0; right: 0;
    width: 36px; height: 36px;
    background: linear-gradient(225deg, rgba(0,0,0,.18) 0%, transparent 70%);
    clip-path: polygon(0 0, 0 100%, 100% 100%);
    z-index: 3;
    pointer-events: none;
  }

  /* subtle paper lines */
  .card-inner {
    position: relative; z-index: 1;
  }

  /* ── Animations ───────────────────── */
  @keyframes cardUp {
    from { opacity:0; transform:translateY(28px) rotate(-0.5deg); }
    to   { opacity:1; transform:translateY(0) rotate(0deg); }
  }
  @keyframes fadeUp {
    from { opacity:0; transform:translateY(16px); }
    to   { opacity:1; transform:translateY(0); }
  }
  @keyframes fadeIn {
    from { opacity:0; }
    to   { opacity:1; }
  }
  @keyframes spin {
    to { transform: rotate(360deg); }
  }
  @keyframes glowPulse {
    0%   { box-shadow: 0 0 0 3px rgba(126,200,200,.20), 0 0 10px 2px rgba(126,200,200,.08); }
    50%  { box-shadow: 0 0 0 5px rgba(126,200,200,.28), 0 0 18px 4px rgba(126,200,200,.14); }
    100% { box-shadow: 0 0 0 3px rgba(126,200,200,.20), 0 0 10px 2px rgba(126,200,200,.08); }
  }
  @keyframes borderFlow {
    0%   { border-color: #a8dede; }
    40%  { border-color: #6ec4c4; }
    70%  { border-color: #9ddada; }
    100% { border-color: #7ec8c8; }
  }
  @keyframes iconPop {
    0%   { transform: translateY(-50%) scale(1); }
    40%  { transform: translateY(-50%) scale(1.22); }
    70%  { transform: translateY(-50%) scale(0.95); }
    100% { transform: translateY(-50%) scale(1); }
  }
  @keyframes btnShimmer {
    0%   { background-position: 200% center; }
    100% { background-position: -200% center; }
  }
  @keyframes btnFloat {
    0%,100% { transform: translateY(0); box-shadow: 0 4px 14px -4px rgba(107,127,127,.28); }
    50%      { transform: translateY(-2px); box-shadow: 0 8px 22px -4px rgba(107,127,127,.36); }
  }
  @keyframes shake {
    0%,100% { transform:translateX(0); }
    20%     { transform:translateX(-6px); }
    40%     { transform:translateX(6px); }
    60%     { transform:translateX(-4px); }
    80%     { transform:translateX(4px); }
  }

  .reveal { animation: fadeUp .6s cubic-bezier(.22,.68,0,1.2) both; }
  .d1 { animation-delay:.10s; }
  .d2 { animation-delay:.22s; }
  .d3 { animation-delay:.34s; }
  .d4 { animation-delay:.46s; }
  .d5 { animation-delay:.58s; }

  /* ── Inputs ───────────────────────── */
  .input-wrap { position: relative; }

  .field {
    width: 100%;
    padding: 11px 14px 11px 38px;
    border: 1.5px solid #E0DDD8;
    border-radius: 0;
    font-size: 14px;
    font-family: 'Inter', sans-serif;
    color: #111;
    background: #f8f6f2;
    outline: none;
    transition: border-color .2s ease, background .2s ease, box-shadow .2s ease;
    -webkit-appearance: none;
  }
  .field::placeholder { color: #C0BCB6; }
  .field:focus {
    border-color: #7ec8c8;
    background: #fff;
    animation: borderFlow .55s ease forwards, glowPulse 2.2s ease-in-out .55s infinite;
  }
  .field.error { border-color: #e55; }
  .field.error:focus { box-shadow: 0 0 0 3px rgba(220,60,60,.08); }
  .field.shake { animation: shake .38s ease; }

  .field-icon {
    position: absolute;
    left: 12px; top: 50%; transform: translateY(-50%);
    pointer-events: none; line-height: 0;
  }
  .field-icon svg { stroke: #C0BCB6; transition: stroke .2s ease; }
  .input-wrap:focus-within .field-icon svg { stroke: #7ec8c8; }
  .input-wrap:focus-within .field-icon { animation: iconPop .4s cubic-bezier(.34,1.56,.64,1) forwards; }

  .eye-btn {
    position: absolute;
    right: 12px; top: 50%; transform: translateY(-50%);
    background: none; border: none; cursor: pointer; padding: 2px;
    color: #C0BCB6; transition: color .15s ease;
    display: flex; align-items: center; line-height: 0;
  }
  .eye-btn:hover { color: #888; }

  /* ── Error label ──────────────────── */
  .err {
    font-size: 11px; color: #e55; font-weight: 500;
    margin-top: 5px; display: none;
    animation: fadeIn .18s ease;
  }
  .err.show { display: block; }

  /* ── Laravel error block ──────────── */
  .laravel-err {
    border: 1.5px solid #e8bfb5;
    background: #fdf6f4;
    border-radius: 0;
    padding: 12px 14px;
  }
  .laravel-err-inner { display: flex; align-items: flex-start; gap: 10px; }
  .laravel-err-body p {
    margin: 0 0 2px;
    font-size: 12px; color: #a0513f;
    font-family: 'Inter', sans-serif; line-height: 1.55;
  }
  .laravel-err-body p:last-child { margin-bottom: 0; }

  /* ── Primary button ───────────────── */
  .btn-primary {
    width: 100%; padding: 12px;
    background: #6b7f7f; color: #fff;
    font-size: 13px; font-weight: 600;
    font-family: 'Inter', sans-serif;
    border: none; border-radius: 0; cursor: pointer;
    transition: background .3s ease, box-shadow .3s ease, transform .2s cubic-bezier(.34,1.56,.64,1);
    display: flex; align-items: center; justify-content: center; gap: 8px;
    letter-spacing: .01em;
    position: relative; overflow: hidden;
    background-size: 300% auto;
  }
  .btn-primary::before {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(105deg,
      transparent 25%, rgba(255,255,255,.18) 50%, transparent 75%);
    background-size: 300% 100%;
    background-position: 200% center;
    border-radius: inherit; opacity: 0;
    transition: opacity .2s ease;
  }
  .btn-primary:hover:not(:disabled) {
    background: linear-gradient(135deg, #7ec8c8 0%, #5a8e8e 60%, #6b7f7f 100%);
    animation: btnFloat 1.8s ease-in-out infinite;
  }
  .btn-primary:hover:not(:disabled)::before {
    opacity: 1;
    animation: btnShimmer 1.4s ease infinite;
  }
  .btn-primary:active:not(:disabled) {
    animation: none; transform: scale(.97);
    box-shadow: 0 2px 8px -2px rgba(107,127,127,.22);
    transition-duration: .08s;
  }
  .btn-primary:disabled { background: #ccc; cursor: not-allowed; }

  /* Spinner */
  .spinner {
    width: 14px; height: 14px;
    border: 2px solid rgba(255,255,255,.3);
    border-top-color: #fff; border-radius: 50%;
    animation: spin .65s linear infinite;
    display: none; flex-shrink: 0;
  }
  .loading .spinner { display: block; }
  .loading .btn-label { display: none; }

  /* ── Checkbox ─────────────────────── */
  .chk {
    appearance: none; width: 15px; height: 15px;
    border: 1.5px solid #ddd; border-radius: 0;
    cursor: pointer; flex-shrink: 0; position: relative;
    transition: background .15s ease, border-color .15s ease;
  }
  .chk:checked { background: #7ec8c8; border-color: #7ec8c8; }
  .chk:checked::after {
    content: '';
    position: absolute; top: 1.5px; left: 4.5px;
    width: 4px; height: 7px;
    border: 1.5px solid #fff; border-top: none; border-left: none;
    transform: rotate(45deg);
  }

  /* ── Horizontal rule divider ──────── */
  .paper-rule {
    border: none;
    border-top: 1px dashed #E0DDD8;
    margin: 20px 0;
  }

  ::-webkit-scrollbar { width:5px; }
  ::-webkit-scrollbar-thumb { background:#ddd; border-radius:10px; }
</style>
</head>
<body>

<div class="card">
  <div class="card-inner">

    <div class="reveal d1 flex items-center gap-2.5 mb-8">
      <div style="width:30px;height:30px;background:#7ec8c8;border-radius:0;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M12 2L2 7l10 5 10-5-10-5z"/>
          <path d="M2 17l10 5 10-5"/>
          <path d="M2 12l10 5 10-5"/>
        </svg>
      </div>
      <span class="font-serif text-[17px] font-medium tracking-tight" style="color:#4a6e6e">Portal</span>
    </div>

    <div class="reveal d2 mb-7">
      <h1 class="font-serif text-[26px] font-medium leading-tight text-gray-900 mb-1.5">
        Welcome back.
      </h1>
      <p class="text-[13px] text-gray-400">Sign in to continue to your workspace.</p>
    </div>

    @if ($errors->any())
      <div class="reveal d2 laravel-err mb-5">
        <div class="laravel-err-inner">
          <div style="flex-shrink:0;margin-top:1px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#c0614d" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="10"/>
              <line x1="12" y1="8" x2="12" y2="12"/>
              <line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
          </div>
          <div class="laravel-err-body">
            @foreach ($errors->all() as $error)
              <p>{{ $error }}</p>
            @endforeach
          </div>
        </div>
      </div>
    @endif

    <form id="form" action="/login" method="POST" onsubmit="handleSubmit(event)" novalidate>
      @csrf

      <div class="reveal d3 mb-3">
        <div class="input-wrap">
          <span class="field-icon">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
              <polyline points="22,6 12,13 2,6"/>
            </svg>
          </span>
          <input id="email" type="email" name="email" value="{{ old('email') }}" class="field" placeholder="Email address" autocomplete="email"/>
        </div>
        <p class="err" id="email-err">Please enter a valid email address.</p>
      </div>

      <div class="reveal d3 mb-3">
        <div class="input-wrap">
          <span class="field-icon">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
          </span>
          <input id="password" type="password" name="password" class="field" placeholder="Password" autocomplete="current-password" style="padding-right:38px"/>
          <button type="button" class="eye-btn" onclick="togglePw()" tabindex="-1">
            <svg id="eye-icon" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
          </button>
        </div>
        <p class="err" id="pass-err">Password must be at least 6 characters.</p>
      </div>

      <hr class="paper-rule reveal d4"/>

      <div class="reveal d4 flex items-center mb-5">
        <label class="flex items-center gap-2 cursor-pointer select-none">
          <input type="checkbox" name="remember" class="chk"/>
          <span class="text-[12px] text-gray-500">Remember me</span>
        </label>
      </div>

      <div class="reveal d5">
        <button type="submit" id="submit-btn" class="btn-primary">
          <span class="spinner" id="spinner"></span>
          <span class="btn-label">Sign in</span>
        </button>
      </div>

    </form>

  </div>
</div>

<script>
  let pwShown = false;
  function togglePw() {
    pwShown = !pwShown;
    document.getElementById('password').type = pwShown ? 'text' : 'password';
    document.getElementById('eye-icon').innerHTML = pwShown
      ? `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>`
      : `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
  }

  function handleSubmit(e) {
    e.preventDefault();
    const emailEl  = document.getElementById('email');
    const passEl   = document.getElementById('password');
    const emailErr = document.getElementById('email-err');
    const passErr  = document.getElementById('pass-err');
    const btn      = document.getElementById('submit-btn');

    [emailEl, passEl].forEach(el => el.classList.remove('error', 'shake'));
    emailErr.classList.remove('show');
    passErr.classList.remove('show');

    let valid = true;

    const emailOk = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailEl.value.trim());
    if (!emailOk) {
      emailEl.classList.add('error');
      emailErr.classList.add('show');
      requestAnimationFrame(() => {
        emailEl.classList.add('shake');
        emailEl.addEventListener('animationend', () => emailEl.classList.remove('shake'), { once: true });
      });
      valid = false;
    }

    if (passEl.value.length < 6) {
      passEl.classList.add('error');
      passErr.classList.add('show');
      requestAnimationFrame(() => {
        passEl.classList.add('shake');
        passEl.addEventListener('animationend', () => passEl.classList.remove('shake'), { once: true });
      });
      valid = false;
    }

    if (!valid) return;

    btn.classList.add('loading');
    btn.style.pointerEvents = 'none';
    e.target.submit();
  }

  ['email','password'].forEach(id => {
    document.getElementById(id).addEventListener('input', function() {
      this.classList.remove('error');
      document.getElementById(id === 'email' ? 'email-err' : 'pass-err').classList.remove('show');
    });
  });
</script>
</body>
</html>