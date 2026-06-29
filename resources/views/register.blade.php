<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Регистрация — Spelunky 2</title>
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
            <span class="auth-icon">⛏️</span>
            <h1 class="auth-title">Создать аккаунт</h1>
            <p class="auth-subtitle">Присоединяйся к сообществу спеланкеров</p>

            <form action="/register" method="post">
                @csrf
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="reg-username">Никнейм</label>
                        <input class="form-input" type="text" name="nickname" id="reg-username" placeholder="CaveDiver_X"/>
                        <span class="form-hint">От 3 до 24 символов</span>
                        @error("nickname")
                        <div class="error-msg">{{$message}}</div>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="reg-email">E-mail</label>
                        <input class="form-input" name="email" type="email" id="reg-email" placeholder="you@spelunky.com"/>
                        @error("email")
                        <div class="error-msg">{{$message}}</div>
                        @enderror

                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="reg-pass">Пароль</label>
                        <input class="form-input" name="password" type="password" id="reg-pass" placeholder="••••••••"/>
                        <span class="form-hint">Минимум 8 символов</span>
                        @error("password")
                        <div class="error-msg">{{$message}}</div>
                        @enderror

                    </div>
                    <div class="form-group">
                        <label class="form-label" for="reg-pass2">Повторите пароль</label>
                        <input class="form-input" name="password_confirmation" type="password" id="reg-pass2" placeholder="••••••••"/>
                        @error("password_confirm")
                        <div class="error-msg">{{$message}}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-check">
                        <input type="checkbox" name="policy"/>
                        Принимаю <a href="#">Правила</a> и <a href="#">Политику конфиденциальности</a>
                    </label>
                    @error("policy")
                    <div class="error-msg">{{$message}}</div>
                    @enderror
                </div>

                <button class="btn btn-primary" style="width:100%;margin-top:8px;">
                    ⚔️ Начать приключение
                </button>
            </form>

            <div class="auth-divider">или</div>

            <div class="auth-footer">
                Уже есть аккаунт? <a href="/login">Войти</a>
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
