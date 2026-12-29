<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Store Owner Sign In — {{ $storeName }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,600;6..72,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; }
    body {
      margin: 0;
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 24px;
      background: #F7F9F8;
      color: #13201C;
      font-family: "Plus Jakarta Sans", system-ui, sans-serif;
    }
    .box {
      width: 100%;
      max-width: 420px;
      background: #FFFFFF;
      border: 1px solid #D2DDD8;
      border-radius: 14px;
      padding: 32px 28px;
    }
    .brand {
      width: 40px;
      height: 40px;
      border-radius: 10px;
      background: #0B4F3E;
      color: #FFFFFF;
      display: grid;
      place-items: center;
      margin-bottom: 16px;
    }
    h1 {
      font-family: "Newsreader", Georgia, serif;
      font-size: 1.7rem;
      margin: 0 0 6px;
    }
    p {
      margin: 0 0 22px;
      color: #4E625B;
      font-size: 0.92rem;
    }
    .field { margin-bottom: 16px; }
    label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 5px; }
    input[type="email"], input[type="password"] {
      width: 100%;
      padding: 11px 13px;
      border: 1px solid #D2DDD8;
      border-radius: 6px;
      font: inherit;
      background: #F7F9F8;
    }
    .btn {
      width: 100%;
      padding: 11px 16px;
      border: 0;
      border-radius: 6px;
      background: #0B4F3E;
      color: #FFFFFF;
      font: inherit;
      font-weight: 600;
      cursor: pointer;
    }
    .btn:hover { background: #146B55; }
    .alert {
      padding: 11px 13px;
      border-radius: 6px;
      font-size: 0.87rem;
      margin-bottom: 16px;
      background: #FBEEEC;
      border: 1px solid #E7BBB5;
      color: #A62C1E;
    }
    .status {
      background: #E6F1ED;
      border-color: #B4D3C6;
      color: #13201C;
    }
    .back {
      display: block;
      text-align: center;
      margin-top: 18px;
      font-size: 0.88rem;
      color: #0B4F3E;
      text-decoration: none;
    }
    .back:hover { text-decoration: underline; }
    .note {
      margin-top: 18px;
      padding: 12px;
      border-radius: 6px;
      background: #F7F9F8;
      border: 1px solid #E3EBE7;
      font-size: 0.82rem;
      color: #4E625B;
    }
  </style>
</head>
<body>
  <div class="box">
    <div class="brand" aria-hidden="true">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
    </div>
    <h1>Store Owner Sign In</h1>
    <p>Manage weekly medicine stock, CSV uploads, licences, and pharmacist details for {{ $storeName }}.</p>

    @if(session('status'))
      <div class="alert status">{{ session('status') }}</div>
    @endif

    @if(! $dbReady)
      <div class="alert">
        Database tables are not migrated yet. On Hostinger/cPanel or local PHP, run <code>php artisan migrate --seed</code> to enable the Admin Panel. (The public website still works normally.)
      </div>
    @endif

    @if($errors->any())
      <div class="alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.login.post') }}">
      @csrf
      <div class="field">
        <label for="email">Admin email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
      </div>
      <label style="display:flex;align-items:center;gap:8px;font-weight:500;margin-bottom:18px;cursor:pointer;">
        <input type="checkbox" name="remember" style="accent-color:#0B4F3E;"> Keep me signed in
      </label>
      <button type="submit" class="btn">Sign in to Admin Panel</button>
    </form>

    <div class="note">
      Default login after seeding:<br>
      Email: <strong>admin@arogyasevamedical.in</strong><br>
      Password: <strong>Admin@12345</strong> (change in Settings)
    </div>

    <a class="back" href="{{ url('/') }}">Return to public store website</a>
  </div>
</body>
</html>
