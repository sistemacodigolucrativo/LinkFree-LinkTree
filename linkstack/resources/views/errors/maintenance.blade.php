<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <title>{{ __('messages.lf_error_503_title') }}</title>
  @if(function_exists('findFile') && file_exists(base_path('assets/linkstack/images/'.findFile('favicon'))))
  <link rel="icon" type="image/png" href="{{ asset('assets/linkstack/images/'.findFile('favicon')) }}">
  @else
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/linkstack/images/favicon.svg') }}">
  @endif
  <style>
    :root { color-scheme: light dark; --bg:#f2f7f4; --surface:#fff; --fg:#18362b; --muted:#536b5e; --accent:#276641; --stroke:#d4e4da; }
    @media (prefers-color-scheme:dark) { :root { --bg:#101c17; --surface:#1a2b23; --fg:#e5f5e9; --muted:#c2d4c7; --accent:#b3ecbb; --stroke:#475a4e; } }
    * { box-sizing:border-box; } html,body { min-height:100%; margin:0; }
    body { display:grid; place-items:center; padding:clamp(20px,5vw,40px); background:var(--bg); color:var(--fg); font:1rem/1.55 system-ui,-apple-system,"Segoe UI",sans-serif; }
    main { width:min(100%,620px); padding:clamp(30px,7vw,64px); text-align:center; background:var(--surface); border:1px solid var(--stroke); border-radius:24px; box-shadow:0 14px 45px #0001; }
    .symbol { display:inline-grid; place-items:center; width:60px; height:60px; border-radius:18px; background:var(--bg); color:var(--accent); margin-bottom:1.4rem; }
    .code { display:block; margin:0 0 .5rem; color:var(--muted); font-size:.8rem; font-weight:700; letter-spacing:.08em; }
    .status { color:var(--muted); font-size:.95rem; margin:0 0 1rem; }
    h1 { margin:0; font-size:clamp(1.55rem,5vw,2.35rem); line-height:1.3; font-weight:750; }
  </style>
</head>
<body>
<main aria-labelledby="maintenance-message">
  <div class="symbol" aria-hidden="true"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div>
  <span class="code">HTTP 503</span>
  <p class="status">{{ __('messages.lf_error_503_title') }}</p>
  <h1 id="maintenance-message">{{ __('messages.lf_error_503_text') }}</h1>
</main>
</body>
</html>
