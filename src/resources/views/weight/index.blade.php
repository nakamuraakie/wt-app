<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>体重管理</title>
    <link rel="stylesheet" href="{{ asset('css/weight/index.css') }}">
</head>
<body class="body">

<div class="container">

    {{-- ヘッダー --}}
    <header class="header">
        <h1 class="header__title">PiGLy</h1>
        <div class="header__actions">
            <a href="{{ route('weight.goal') }}" class="btn btn-goal">目標体重設定</a>
            <form action="{{ route('logout') }}" method="POST" class="form-logout">
                @csrf
                <button class="btn btn-logout">ログアウト</button>
            </form>
        </div>
    </header>

    {{-- メイン1 --}}
    <div class="main main-overview">
        <div class="main-overview__item">
            <p class="label">目標体重</p>
            <p class="value">{{ $target_weight ?? '未設定' }}kg</p>
        </div>
        <div class="main-overview__item">
            <p class="label">目標まで</p>
            <p class="value">{{ isset($diff_weight) ? number_format($diff_weight,1) : '-' }} kg</p>
        </div>
        <div class="main-overview__item">
            <p class="label">最新体重</p>
            <p class="value">{{ $current_weight ?? 'データなし' }} kg</p>
        </div>
    </div>

    {{-- メイン2 --}}
    <div class="main main-log">
        {{-- 日付検索 + データ追加ボタン --}}
        <div class="main-log__header">
            {{-- 日付検索 --}}
            <form action="{{ route('weight_logs.index') }}" method="GET" class="form-search">
                <label>期間：</label>
                <input type="date" name="start" class="form-search__input">
                <span>〜</span>
                <input type="date" name="end" class="form-search__input">
                <button class="btn btn-search">検索</button>
            </form>

            {{-- データ追加ボタン --}}
            <a href="{{ route('weight_logs.create') }}" class="btn btn-add">データ追加</a>
        </div>

        {{-- 記録一覧 --}}
        <table class="table-log">
            <thead>
                <tr>
                    <th>日付</th>
                    <th>体重(kg)</th>
                    <th>食事摂取カロリー(kcal)</th>
                    <th>運動時間(分)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($weight_logs as $log)
                <tr>
                    <td>{{ $log->date }}</td>
                    <td>{{ $log->weight }}</td>
                    <td>{{ $log->calories }}</td>
                    <td>{{ $log->exercise_time }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- ページネーション --}}
        <div class="pagination">
        {{ $weight_logs->links('pagination.custom') }}
        </div>
    </div>

</div>

</body>
</html>
