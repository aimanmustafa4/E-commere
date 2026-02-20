<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Register — E‑Commerce Store</title>
    <style>
        :root{--bg:#f7f7f9;--card:#ffffff;--muted:#6b7280;--accent:#0f172a;--primary:#0ea5a4}
        html,body{height:100%}
        body{margin:0;font-family:Inter,ui-sans-serif,system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial; background:var(--bg);color:var(--accent);-webkit-font-smoothing:antialiased}
        .container{max-width:900px;margin:0 auto;padding:32px}
        .nav{display:flex;align-items:center;justify-content:space-between;padding:18px 0}
        .brand{font-weight:700;font-size:1.15rem;color:var(--primary)}
        .nav-links{display:flex;gap:18px;align-items:center}
        .nav-links a{color:var(--muted);text-decoration:none;font-weight:600}

        .panel-wrap{display:grid;grid-template-columns:1fr 420px;gap:28px;align-items:start;padding:28px 0}
        .hero-title{font-size:1.6rem;line-height:1.05;margin:0 0 12px}
        .hero-sub{color:var(--muted);margin:0 0 18px}

        .card{background:var(--card);border-radius:10px;overflow:hidden;border:1px solid #eef2f6;display:flex;flex-direction:column}
        .card-body{padding:22px}

        form{display:flex;flex-direction:column;gap:12px}
        label{font-weight:700;font-size:0.9rem;color:var(--accent)}
        input[type="text"],input[type="email"],input[type="password"]{width:100%;padding:12px;border:1px solid #e6e6e9;border-radius:8px;background:#fff;font-size:0.95rem}
        .help{font-size:0.88rem;color:var(--muted)}
        .submit{background:var(--primary);color:#fff;padding:12px 14px;border-radius:10px;border:none;font-weight:800;cursor:pointer}
        .muted-link{color:var(--muted);font-size:0.95rem;text-decoration:none}

        footer{background:#0b6b66;color:rgba(255,255,255,0.9);padding:28px 24px;border-top-left-radius:20px;border-top-right-radius:20px;margin-top:40px}
        .small{font-size:13px;color:rgba(255,255,255,0.6)}

        @media (max-width:880px){.panel-wrap{grid-template-columns:1fr}.nav-links{display:none}}
    </style>
</head>
<body>
    <div class="container">
        <header class="nav">
            <div class="brand">Elm & Oak</div>
            <nav class="nav-links">
                <a href="{{ route("index-page") }}">Home</a>
                <a href="{{ route("show-page") }}">View Card</a>
                <a href="#">About</a>
                <a href="{{ route("contact-page") }}">Contact</a>
            </nav>
        </header>

        <main class="panel-wrap">
            <section>
                <h1 class="hero-title">Create your account</h1>
                <p class="hero-sub">Join Elm & Oak to save your selections, track orders, and get early access to new arrivals.</p>

                <div class="card" style="margin-top:18px">
                    <div class="card-body">
                        <form method="POST" action="{{ route('contact-page') }}">
                            @csrf

                            <div>
                                <label for="name">Full name</label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
                                @error('name')<div class="help" style="color:#c2410c">{{ $message }}</div>@enderror
                            </div>

                            <div>
                                <label for="email">Email address</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                                @error('email')<div class="help" style="color:#c2410c">{{ $message }}</div>@enderror
                            </div>

                            <div>
                                <label for="password">Password</label>
                                <input id="password" type="password" name="password" required>
                                <div class="help">Use at least 8 characters.</div>
                                @error('password')<div class="help" style="color:#c2410c">{{ $message }}</div>@enderror
                            </div>

                            <div>
                                <label for="password_confirmation">Confirm password</label>
                                <input id="password_confirmation" type="password" name="password_confirmation" required>
                            </div>

                            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:6px">
                                <div class="help">By creating an account you agree to our terms.</div>
                                <button class="submit" type="submit">Create account</button>
                            </div>
                        </form>
                    </div>
                </div>
            </section>

            <aside>
                <div class="card hero-card" style="padding:18px">
                    <strong style="display:block;margin-bottom:8px">Why create an account?</strong>
                    <p class="help" style="margin:0 0 12px">Faster checkout, order history, and personalized recommendations. We respect your privacy.</p>
                    <ul class="help" style="margin:12px 0 0;padding-left:18px;color:var(--muted)">
                        <li>Save favorites</li>
                        <li>Track orders</li>
                        <li>Exclusive offers</li>
                    </ul>
                </div>

                <div style="margin-top:16px;text-align:center">
                    <a class="muted-link" href="#">Already have an account? Sign in</a>
                </div>
            </aside>
        </main>

        <footer>
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap">
                <div class="small">© 2026 Ecommerce Store — All rights reserved</div>
                <div style="display:flex;gap:12px;align-items:center">
                    <div class="small">Privacy</div>
                    <div class="small">Terms</div>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
