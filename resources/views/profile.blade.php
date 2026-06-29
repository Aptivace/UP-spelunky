<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Личный кабинет — Spelunky 2</title>
    <link rel="stylesheet" href="{{asset("assets/css/style.css")}}"/>

</head>
<body>
<header class="site-header">
    <nav class="nav-inner">
        <a href="/" class="nav-logo">🏺 Spelunky 2</a>
        <ul class="nav-links">
            <li><a href="/">Главная</a></li>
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
            <li><a href="/">Главная</a></li>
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

<div class="page-banner">
    <div class="page-banner-inner">
        <div class="page-banner-title">⛏️ Личный кабинет</div>

    </div>
</div>

<div class="section">
    <div class="profile-layout">
        <!-- SIDEBAR -->
        <div class="profile-sidebar">
            <div class="avatar-card">
                <div class="avatar-img">
                    <img src="{{auth()->user()->avatar}}" alt="avatar">
                </div>
                <div class="profile-name">{{auth()->user()->nickname}}</div>
                <div class="profile-rank">🏆 Легенда пещер</div>
                <div class="profile-stat-list">
                    <div class="profile-stat">
                        <span class="profile-stat-k">Очки</span>
                        <span class="profile-stat-v">{{random_int(0, 1337)}}</span>
                    </div>
                    <div class="profile-stat">
                        <span class="profile-stat-k">На портале с</span>
                        <span class="profile-stat-v">{{\Illuminate\Support\Carbon::make(auth()->user()->created_at)->format("d-m-Y")}}</span>
                    </div>
                </div>
                <button onclick="openModal()" type="button" id="editBtn" class="btn btn-secondary btn-sm" style="width: 100%"
                >✏️ Редактировать</button
                >
            </div>
        </div>

        <!-- MAIN -->
        <div class="profile-main">
            <!-- Achievements -->
            <div class="sp-panel">
                <div class="sp-panel-header">
                    <span class="sp-panel-title">🏆 Последние достижения</span>
                </div>
                <div class="sp-panel-body">
                    <div class="ach-grid">
                        @foreach($stickers as $sticker)
                            <div class="ach-card done">
                                <div class="ach-img">
                                    <img src="{{$sticker->file_path}}" alt="{{$sticker->title}}"/>
                                </div>
                                <div class="ach-body">
                                    <div class="ach-top">
                                        <div class="ach-name">{{$sticker->title}}</div>
                                    </div>
                                    <div class="ach-desc">
                                        {{$sticker->description}}
                                    </div>
                                    <div class="ach-progress-label">
                                        <span>Прогресс</span><span>100%</span>
                                    </div>
                                    <div class="ach-bar-wrap">
                                        <div class="ach-bar" style="width: 100%"></div>
                                    </div>
                                    <span class="badge badge-green">✓ Выполнено</span>
                                    <a href="/stickers/{{$sticker->id}}/download" class="btn btn-primary">Скачать</a>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>

            <!-- Edit profile -->
            <div class="mod-prof-edit">
                <form class="sp-panel" id="edit" action="/profile/edit" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')
                    <div class="sp-panel-header">
                        <span class="sp-panel-title">⚙️ Редактировать профиль</span>
                    </div>
                    <div class="sp-panel-body">
                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Никнейм</label>
                                <input class="form-input" type="text" name="nickname" value="{{auth()->user()->nickname}}"/>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Аватар</label>
                                <input class="form-input" name="image" type="file"/>
                            </div>
                        </div>
                        <div style="display: flex; gap: 12px; margin-top: 4px">
                            <button class="btn btn-primary">💾 Сохранить</button>
                            <button type="button" class="btn btn-secondary" onclick="closeModal()">Отмена</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<footer class="site-footer">
    <div class="footer-main">
        <div class="footer-brand">
            <div class="footer-logo">🏺 Spelunky 2</div>
            <p class="footer-tagline">Неофициальный фанатский портал.</p>
        </div>
        <div>
            <div class="footer-col-title">Навигация</div>
            <ul class="footer-links">
                <li><a href="/">Главная</a></li>
                <li><a href="#">Достижения</a></li>
                <li><a href="#">Рекорды</a></li>
            </ul>
        </div>
        <div>
            <div class="footer-col-title">Аккаунт</div>
            <ul class="footer-links">
                <li><a href="/profile">Профиль</a></li>
                <li><a href="/admin">Админ-панель</a></li>
                <li><a href="/logout">Выйти</a></li>
            </ul>
        </div>
        <div>
            <div class="footer-col-title">Помощь</div>
            <ul class="footer-links">
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Правила</a></li>
                <li><a href="#">Контакты</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <span class="footer-copy"
        >© 2025 Spelunky 2 Fan Portal. Не аффилирован с Mossmouth.</span
        >
    </div>
</footer>

<script src="{{asset("assets/js/nav.js")}}"></script>
<script src="{{asset("assets/js/profileEditModal.js")}}"></script>

</body>
</html>
