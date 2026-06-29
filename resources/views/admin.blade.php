<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Админ-панель — Spelunky 2</title>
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
            <span class="badge badge-red" style="padding:6px 12px;">{{auth()->user()->nickname}}</span>
            <a href="/logout" class="btn btn-secondary btn-sm">Выйти</a>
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
            <span class="badge badge-red">{{auth()->user()->nickname}}</span>
            <a href="/logout" class="btn btn-secondary">Выйти</a>
        </div>
    </div>
</header>

<!-- Overlay -->
<div class="nav-overlay" aria-hidden="true"></div>


<div class="admin-wrap">


    <!-- CONTENT -->
    <main class="admin-content">

        <div class="admin-page-header">
            <div class="admin-page-title">📊 Дашборд</div>
            <span
                style="font-size:0.8rem;color:var(--text-dim);">Обновлено сегодня в {{\Carbon\Carbon::now()->timezone("Europe/Moscow")->format("H:i")}}</span>
        </div>

        <!-- KPI -->
        <div class="kpi-row" style="margin-bottom:24px;">
            <div class="kpi-card">
                <span class="kpi-icon">👥</span>
                <span class="kpi-val">{{\App\Models\User::where("role", "user")->count()}}</span>
                <span class="kpi-lbl">Всего игроков</span>
            </div>
            <div class="kpi-card">
                <span class="kpi-icon">🏆</span>
                <span class="kpi-val">{{\App\Models\Sticker::sum("total_downloads")}}</span>
                <span class="kpi-lbl">Достижений выдано</span>
            </div>
        </div>

        <!-- Users table -->
        <div class="data-table-wrap">
            <div class="data-table-head">
                <span class="data-table-label">👥 Пользователи</span>

            </div>
            <form action="/admin" class="data-search" method="get">
                <input type="text" value="{{request("search")}}" name="search" placeholder="🔍  Поиск по e-mail"/>
                <button class="btn btn-secondary btn-xs">Поиск</button>
            </form>
            <table class="data-table">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Никнейм</th>
                    <th>E-mail</th>
                    <th>Дата регистрации</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($users as $user)
                    <tr>
                        <td style="color:var(--text-dim);font-size:0.78rem;">{{$user->id}}</td>
                        <td class="td-name">{{$user->email}}</td>
                        <td>{{$user->email}}</td>
                        <td class="td-score">{{\Illuminate\Support\Carbon::make($user->created_at)->format("d-m-Y")}}</td>
                        <td>
                            @if($user->status === "active")
                                <span class="pill pill-green">Активен</span>
                            @else
                                <span class="pill pill-red">Забанен</span>
                            @endif
                        </td>
                        <td>
                            <form style="display:flex;gap:5px;" action="/users/{{$user->id}}/changeStatus"
                                  method="post">
                                @csrf
                                @method("PATCH")
                                @if($user->status === "active")
                                    <button class="btn btn-danger btn-xs">Забанить</button>
                                @else
                                    <button class="btn btn-primary btn-xs">Разбанить</button>
                                @endif
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            <div class="data-table-footer">
                <span>Показано {{$users->count()}} из {{$users->total()}} пользователей</span>
                <div style="display:flex;gap:6px;">
                    <a href="{{$users->previousPageUrl()}}" class="btn btn-secondary btn-xs">← Пред.</a>
                    <a href="{{$users->nextPageUrl()}}" class="btn btn-secondary btn-xs">След. →</a>
                </div>
            </div>
        </div>

        <!-- Achievements table -->
        <div class="data-table-wrap">
            <div class="data-table-head">
                <span class="data-table-label">🏆 Достижения</span>
                <a href="/admin/stickers/create" class="btn btn-primary btn-xs">+ Новое достижение</a>
            </div>
            <table class="data-table">
                <thead>
                <tr>
                    <th>Иконка</th>
                    <th>Название</th>
                    <th>Выдано раз</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
                </thead>
                <tbody>
                @foreach($stickers as $sticker)
                    <tr>
                        <td style="font-size:1.4rem;">
                            <img width="50px" src="{{$sticker->file_path}}" alt="{{$sticker->title}}">
                        </td>
                        <td class="td-name">{{$sticker->title}}</td>
                        <td>{{$sticker->total_downloads}}</td>
                        <td>
                            @if($sticker->is_published)
                                <span class="pill pill-green">Активно</span>
                            @else
                                <span class="pill pill-red">Удалено</span>

                            @endif
                        </td>
                        <td>
                            <form action="/stickers/{{$sticker->id}}" style="display:flex;gap:5px;"
                                  method="post">
                                @csrf
                                @method("DELETE")
                                <a href="/stickers/{{$sticker->id}}/edit" class="btn btn-secondary btn-xs">Редактировать️</a>
                                <button class="btn btn-danger btn-xs">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>


    </main>
</div>

<script src="{{asset("assets/js/nav.js")}}"></script>

@if(session("success"))
    <div class="btn btn-danger notify">
        {{session("success")}}
    </div>
@endif


</body>
</html>
