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
            <h1 class="auth-title">Редактировать достижения</h1>


            <form method="post" action="/stickers/{{$sticker->id}}/edit" enctype="multipart/form-data">
                @csrf
                @method("PATCH")
                <div class="form-group">
                    <label class="form-label" for="login-id">Изображение</label>
                    <img src="{{$sticker->file_path}}" alt="">
                </div>
                <div class="form-group">
                    <label class="form-label" for="login-id">Название</label>
                    <input class="form-input" name="title" type="text" id="login-id" value="{{$sticker->title}}" placeholder="Утонувший"/>
                    @error("title")
                    <div class="error-msg">{{$message}}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="login-pass">Описание</label>
                    <textarea class="form-input" name="description" id="login-pass"
                              placeholder="Введите описание..." >{{$sticker->description}}</textarea>
                    @error("description")
                    <div class="error-msg">{{$message}}</div>
                    @enderror
                </div>
                <div class="form-group">
                    <label class="form-label" for="login-pass">Фото</label>
                    <input  class="form-input" name="image" type="file" id="login-pass"/>
                    @error("image")
                    <div class="error-msg">{{$message}}</div>
                    @enderror
                </div>

                <button class="btn btn-primary" style="width:100%;">
                    Редактировать достижение
                </button>
            </form>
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
