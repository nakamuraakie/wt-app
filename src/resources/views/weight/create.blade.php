<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Weight Log 登録</title>
    <link rel="stylesheet" href="{{ asset('css/weight/create.css') }}">
</head>
<body>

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

<div class="container">


    <form action="{{ route('weight_logs.store') }}" method="POST" class="form-weight-log">
        @csrf
        <h1 class="page-title">Weight Log 登録</h1>
        <!-- 日付 -->
        <div class="form-group">
            <label for="date">日付<span class="required"></span></label>
            <input type="text" name="date" id="date" value="{{ old('date') }}" required>
            @error('date')
                <p class="error-message">
                {{ $message }}</p>
            @enderror
        </div>

        <!-- 体重 -->
        <div class="form-group">
            <label for="weight">体重<span class="required"></span></label>
            <input type="text" name="weight" id="weight" step="0.1" value="{{ old('weight') }}" required>
            @error('weight')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <!-- 摂取カロリー -->
        <div class="form-group">
            <label for="calories">摂取カロリー<span class="required"></span></label>
            <input type="text" name="calories" id="calories" value="{{ old('calories') }}" required>
            @error('calories')
                <p class="error-message">{{ $message }}</p>
            @enderror

        </div>

        <!-- 運動時間 -->
        <div class="form-group">
            <label for="exercise_time">運動時間<span class="required"></span></label>
            <input type="text" name="exercise_time" id="exercise_time" value="{{ old('exercise_time') }}" required>
            @error('exercise_time')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <!-- 運動内容 -->
        <div class="form-group">
            <label for="exercise_detail">運動内容</label>
            <textarea name="exercise_detail" id="exercise_detail">{{ old('exercise_detail') }}</textarea>
            @error('exercise_detail')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <!-- ボタン -->
        <div class="form-actions">
            <a href="{{ route('weight_logs.index') }}" class="btn btn-back">戻る</a>
            <button type="submit" class="btn btn-submit">登録</button>
        </div>
    </form>

</div>

</body>
</html>
