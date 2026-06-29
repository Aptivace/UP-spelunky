<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Вход — Spelunky 2</title>
    <link rel="stylesheet" href="{{asset("assets/css/style.css")}}"/>

</head>
<body>

<header class="site-header">
    <nav class="nav-inner">
        <a href="/" class="nav-logo">🏺 Spelunky 2</a>
        <ul class="nav-links">
            <li><a href="/" class="active">Главная</a></li>
            <li><a href="#">Достижения</a></li>
            <li><a href="#">Рекорды</a></li>
            <li><a href="#">Гайды</a></li>
            <li><a href="#">Сообщество</a></li>
        </ul>
        <div class="nav-actions">
            @if(auth()->user())
                <a href="/profile" class="btn btn-primary btn-sm">{{auth()->user()->nickname}}</a>
                <a href="/logout" class="btn btn-secondary btn-sm">Выйти</a>
            @else
                <a href="/login" class="btn btn-secondary btn-sm">Войти</a>
                <a href="/register" class="btn btn-primary btn-sm">Регистрация</a>
            @endif
        </div>
        <button class="burger" aria-label="Открыть меню" aria-expanded="false">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <!-- Mobile drawer -->
    <div class="mobile-nav" aria-hidden="true">
        <ul class="mobile-nav-links">
            <li><a href="/" class="active">Главная</a></li>
            <li><a href="#">Достижения</a></li>
            <li><a href="#">Рекорды</a></li>
            <li><a href="#">Гайды</a></li>
            <li><a href="#">Сообщество</a></li>
        </ul>
        <div class="mobile-nav-actions">
            @if(auth()->user())
                <a href="/profile" class="btn btn-primary btn-sm">{{auth()->user()->nickname}}</a>
                <a href="/logout" class="btn btn-secondary btn-sm">Выйти</a>
            @else
                <a href="/login" class="btn btn-secondary btn-sm">Войти</a>
                <a href="/register" class="btn btn-primary btn-sm">Регистрация</a>
            @endif
        </div>
    </div>
</header>

<!-- Overlay -->
<div class="nav-overlay" aria-hidden="true"></div>


<div class="auth-page">
    <div class="auth-bg">
        <div class="auth-card">
            <span class="auth-icon">🔑</span>
            <h1 class="auth-title">Вход в портал</h1>
            <p class="auth-subtitle">Привет, спеланкер! Рады тебя видеть снова.</p>


            <form method="post" action="/login">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="login-id">Никнейм или E-mail</label>
                    <input class="form-input" name="email" type="text" id="login-id" placeholder="you@spelunky.com"/>
                    @error("email")
                    <div class="error-msg">{{$message}}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="login-pass">Пароль</label>
                    <input class="form-input" name="password" type="password" id="login-pass" placeholder="••••••••"/>
                    @error("password")
                    <div class="error-msg">{{$message}}</div>
                    @enderror
                    @error("error")
                    <div class="error-msg">{{$message}}</div>
                    @enderror
                </div>

                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
                    <a href="#" style="font-size:0.8rem;color:var(--text-dim);">Забыл пароль?</a>
                </div>

                <button class="btn btn-primary" style="width:100%;">
                    🔦 Войти в подземелье
                </button>
            </form>

            <div class="auth-footer" style="margin-top:20px;">
                Ещё нет аккаунта? <a href="/register">Зарегистрироваться</a>
            </div>
        </div>
    </div>
</div>

<footer class="site-footer">
    <div class="footer-bottom">
        <span class="footer-copy">© 2025 Spelunky 2 Fan Portal. Не аффилирован с Mossmouth.</span>
    </div>
</footer>

<script src="{{asset("assets/js/nav.js")}}"></script>

</body>
</html>
