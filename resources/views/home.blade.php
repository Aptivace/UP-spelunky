<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Spelunky 2 — Фанатский Портал</title>
    <link rel="stylesheet" href="{{asset("assets/css/style.css")}}"/>
</head>
<body>
<!-- HEADER -->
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

<!-- HERO -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-content">
        <div class="hero-label">Глубже. Опаснее. Богаче.</div>

        <h1 class="hero-title">
            Покори подземелья<br/><span class="accent">Spelunky 2</span>
        </h1>

        <p class="hero-sub">
            Отслеживай достижения, сражайся за место в таблице рекордов и докажи
            всему сообществу, что ты — настоящий Спеланкер.
        </p>

        <div class="hero-cta">
            <a href="/register" class="btn btn-primary btn-lg"
            >Начать приключение</a
            >
            <a href="#achievements" class="btn btn-secondary btn-lg"
            >Достижения</a
            >
        </div>
    </div>
</section>

<!-- STATS BAR -->
<div class="stats-bar">
    <div class="stats-inner">
        <div class="stat-item">
            <span class="stat-value">12 847</span>
            <span class="stat-label">Игроков зарегистрировано</span>
        </div>
        <div class="stat-item">
            <span class="stat-value">4 193</span>
            <span class="stat-label">Достижений разблокировано</span>
        </div>
        <div class="stat-item">
            <span class="stat-value">98</span>
            <span class="stat-label">Уровней пройдено сегодня</span>
        </div>
        <div class="stat-item">
            <span class="stat-value">$2.4M</span>
            <span class="stat-label">Золота собрано</span>
        </div>
        <div class="stat-item">
            <span class="stat-value">1 337</span>
            <span class="stat-label">Смертей от пауков</span>
        </div>
    </div>
</div>

<div class="strip"></div>

<!-- ACHIEVEMENTS -->
<section class="section" id="achievements">
    <div class="section-header">
        <div class="section-eyebrow">🏆 Достижения</div>
        <h2 class="section-title">Собери их все</h2>
        <p class="section-sub">
            Докажи, что ты — настоящий исследователь подземелий
        </p>
    </div>

    <div class="slider-container">
        <div class="slider-wrapper">
            <div class="slider-track" id="sliderTrack">
                @foreach($stickers as $sticker)
                    <div class="ach-card done">
                        <div class="ach-img">
                            <img src="{{$sticker->file_path}}" alt="{{$sticker->title}}"/>
                        </div>
                        <div class="ach-body">
                            <div class="ach-top">
                                <div class="ach-name">{{$sticker->title}}</div>
                            </div>
                            <div class="ach-desc">{{$sticker->description}}</div>
                            <a href="/stickers/{{$sticker->id}}/download" class="btn btn-primary">Скачать</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="slider-controls">
            <button class="slider-btn" id="prevSlide" disabled>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </button>
            <button class="slider-btn" id="nextSlide">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </button>
        </div>
    </div>
</section>

<div class="strip"></div>

<!-- LORE / HOW TO PLAY -->
<section class="section lore-section" id="lore">
    <div class="section-header">
        <div class="section-eyebrow">📖 Сюжет и механика</div>
        <h2 class="section-title">Как устроен мир Spelunky 2</h2>
        <p class="section-sub">
            Ана отправляется на Луну в поисках пропавших родителей. Каждый спуск —
            новая история.
        </p>
    </div>

    <div class="lore-intro sp-panel">
        <div class="sp-panel-body lore-intro-body">
            <div class="lore-text">
                <p>
                    Spelunky 2 — это процедурно-генерируемый платформер с элементами
                    рогалика. Каждое прохождение уникально: уровни, враги и предметы
                    генерируются заново при каждом старте. Смерть означает начало
                    сначала — но с накопленными знаниями.
                </p>
                <p>
                    Вы играете за <strong>Ану Паласон</strong> — дочь легендарного
                    спеланкера из первой части. Её родители исчезли на Луне во время
                    экспедиции. Чтобы найти их, придётся пройти через шахты, джунгли,
                    ледяные пещеры, храмы и добраться до загадочного Космического
                    моря.
                </p>
            </div>
        </div>
    </div>

    <div class="lore-cards">
        <div class="lore-card">
            <div class="lore-card-icon">
                <img src="{{asset("assets/images/dice.png")}}" alt="dice"/>
            </div>
            <div class="lore-card-content">
                <h3 class="lore-card-title">Процедурная генерация</h3>
                <p class="lore-card-desc">
                    Каждый уровень строится заново при каждом старте. Никаких
                    повторений — только непредсказуемые подземелья, расставленные
                    случайно ловушки и враги.
                </p>
            </div>
        </div>

        <div class="lore-card">
            <div class="lore-card-icon">
                <img src="{{asset("assets/images/skull.png")}}" alt="skull"/>
            </div>
            <div class="lore-card-content">
                <h3 class="lore-card-title">Смерть — это урок</h3>
                <p class="lore-card-desc">
                    Погибнув, вы теряете весь прогресс и начинаете заново. Но каждая
                    смерть учит чему-то новому. Настоящий спеланкер не сдаётся после
                    сотой попытки.
                </p>
            </div>
        </div>

        <div class="lore-card">
            <div class="lore-card-icon">
                <img src="{{asset("assets/images/ushabti.png")}}" alt="ushabti"/>
            </div>
            <div class="lore-card-content">
                <h3 class="lore-card-title">Исследование и секреты</h3>
                <p class="lore-card-desc">
                    Скрытые уровни, тайные проходы, редкие предметы и загадочные NPC.
                    Чем глубже копаешь — тем больше открываешь. База лагеря хранит
                    множество тайн.
                </p>
            </div>
        </div>

        <div class="lore-card">
            <div class="lore-card-icon">
                <img src="{{asset("assets/images/ankh.png")}}" alt="ankh"/>
            </div>
            <div class="lore-card-content">
                <h3 class="lore-card-title">Кооператив до 4 игроков</h3>
                <p class="lore-card-desc">
                    Проходи подземелья вместе с друзьями — или без. Онлайн и локальный
                    кооператив, PvP-режим Deathmatch и совместные рекорды на портале.
                </p>
            </div>
        </div>

        <div class="lore-card">
            <div class="lore-card-icon">
                <img src="{{asset("assets/images/bomb.png")}}" alt="bomb"/>
            </div>
            <div class="lore-card-content">
                <h3 class="lore-card-title">Инвентарь и предметы</h3>
                <p class="lore-card-desc">
                    Бомбы, верёвки, джетпак, телепорт, капля Анка — десятки предметов
                    меняют стиль игры. Правильно используй снаряжение и забирайся всё
                    глубже.
                </p>
            </div>
        </div>

        <div class="lore-card">
            <div class="lore-card-icon">
                <img src="{{asset("assets/images/orb.png")}}" alt="orb"/>
            </div>
            <div class="lore-card-content">
                <h3 class="lore-card-title">Лунные миры</h3>
                <p class="lore-card-desc">
                    Добравшись до Луны, ты откроешь совершенно новые биомы с
                    уникальными врагами и механиками. Это только начало настоящего
                    приключения.
                </p>
            </div>
        </div>
    </div>
</section>

<div class="strip"></div>

<!-- FAQ -->
<section class="section" id="faq">
    <div class="section-header">
        <div class="section-eyebrow">❓ Вопрос / Ответ</div>
        <h2 class="section-title">Частые вопросы</h2>
        <p class="section-sub">Всё, что нужно знать перед первым спуском</p>
    </div>

    <div class="faq-list">
        <div class="faq-item">
            <button class="faq-q" aria-expanded="false">
            <span
            >Нужно ли иметь игру, чтобы зарегистрироваться на портале?</span
            >
                <span class="faq-icon">＋</span>
            </button>
            <div class="faq-a">
                <div class="faq-a-inner">
                    <p>
                        Нет! Портал открыт для всех желающих. Вы можете
                        зарегистрироваться, изучать достижения и следить за таблицей
                        рекордов без покупки игры. Однако для синхронизации прогресса с
                        вашим игровым аккаунтом потребуется привязка через Steam или PS
                        Network.
                    </p>
                </div>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-q" aria-expanded="false">
                <span>Как работает система достижений на портале?</span>
                <span class="faq-icon">＋</span>
            </button>
            <div class="faq-a">
                <div class="faq-a-inner">
                    <p>
                        Достижения делятся на три категории:
                        <strong>игровые</strong> (синхронизируются автоматически через
                        Steam/PS Network), <strong>общественные</strong> (участие в
                        турнирах и событиях портала) и
                        <strong>социальные</strong> (активность в сообществе). За каждое
                        выполненное достижение начисляются очки, влияющие на ваш ранг.
                    </p>
                </div>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-q" aria-expanded="false">
                <span>Что такое ранги и как их повысить?</span>
                <span class="faq-icon">＋</span>
            </button>
            <div class="faq-a">
                <div class="faq-a-inner">
                    <p>
                        Ранг отражает ваш суммарный прогресс на портале. Всего
                        существует 8 рангов — от «Новичок» до «Мастер Бездны». Для
                        повышения нужно набирать очки: за достижения, участие в
                        турнирах, установку рекордов и активность в сообществе. Ранг
                        отображается в профиле и таблице лидеров.
                    </p>
                </div>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-q" aria-expanded="false">
                <span>Как участвовать в турнирах?</span>
                <span class="faq-icon">＋</span>
            </button>
            <div class="faq-a">
                <div class="faq-a-inner">
                    <p>
                        Турниры проводятся каждые две недели. Для участия достаточно
                        быть зарегистрированным пользователем — запись открывается за
                        три дня до старта в разделе «Сообщество». Результаты
                        синхронизируются автоматически через игровой клиент. Победители
                        получают эксклюзивные бейджи и очки рейтинга.
                    </p>
                </div>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-q" aria-expanded="false">
                <span>Можно ли потерять ранг или достижения?</span>
                <span class="faq-icon">＋</span>
            </button>
            <div class="faq-a">
                <div class="faq-a-inner">
                    <p>
                        Разблокированные достижения — навсегда ваши, они не
                        сбрасываются. Ранг можно потерять только в случае нарушения
                        правил сообщества и применения административных санкций.
                        Сезонный рейтинг в таблице лидеров сбрасывается каждый сезон
                        (раз в 3 месяца), но общий ранг и достижения сохраняются.
                    </p>
                </div>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-q" aria-expanded="false">
                <span>Поддерживается ли мобильная версия портала?</span>
                <span class="faq-icon">＋</span>
            </button>
            <div class="faq-a">
                <div class="faq-a-inner">
                    <p>
                        Да, портал полностью адаптирован для мобильных устройств. Все
                        функции доступны со смартфона или планшета: просмотр достижений,
                        профиль, таблица рекордов и FAQ. Синхронизация игрового
                        прогресса работает только через настольный браузер с
                        установленным клиентом Steam.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    // FAQ Accordion
    document.querySelectorAll(".faq-q").forEach((btn) => {
        btn.addEventListener("click", () => {
            const item = btn.closest(".faq-item");
            const isOpen = item.classList.contains("open");

            // Close all
            document.querySelectorAll(".faq-item.open").forEach((el) => {
                el.classList.remove("open");
                el.querySelector(".faq-q").setAttribute("aria-expanded", "false");
            });

            // Open clicked if it was closed
            if (!isOpen) {
                item.classList.add("open");
                btn.setAttribute("aria-expanded", "true");
            }
        });
    });
</script>

<!-- FOOTER -->
<footer class="site-footer">
    <div class="footer-main">
        <div class="footer-brand">
            <div class="footer-logo">🏺 Spelunky 2</div>
            <p class="footer-tagline">
                Неофициальный фанатский портал.<br/><span class="torch-flicker"
                >🔥</span
                >
                Исследуй. Собирай. Выживай.
            </p>
        </div>
        <div>
            <div class="footer-col-title">Навигация</div>
            <ul class="footer-links">
                <li><a href="/">Главная</a></li>
                <li><a href="#">Достижения</a></li>
                <li><a href="#">Рекорды</a></li>
                <li><a href="#">Гайды</a></li>
            </ul>
        </div>
        <div>
            <div class="footer-col-title">Аккаунт</div>
            <ul class="footer-links">
                <li><a href="/register">Регистрация</a></li>
                <li><a href="/login">Войти</a></li>
                <li><a href="/profile">Профиль</a></li>
                <li><a href="/admin">Админ-панель</a></li>
            </ul>
        </div>
        <div>
            <div class="footer-col-title">Сообщество</div>
            <ul class="footer-links">
                <li><a href="#">Reddit</a></li>
                <li><a href="#">Twitch</a></li>
                <li><a href="#">YouTube</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <span class="footer-copy"
        >© 2025 Spelunky 2 Fan Portal. Не аффилирован с Mossmouth.</span
        >
        <div class="footer-socials">
            <div class="social-icon">🐦</div>
            <div class="social-icon">💬</div>
            <div class="social-icon">📺</div>
        </div>
    </div>
</footer>

<script src="{{asset("assets/js/nav.js")}}"></script>
<script src="{{asset("assets/js/slider.js")}}"></script>
</body>
</html>
