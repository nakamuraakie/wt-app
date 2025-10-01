<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>目標体重設定</title>
    <link rel="stylesheet" href="{{ asset('css/weight/goal.css') }}">
</head>
<body>

<header class="site-header">
    <div class="site-header__logo">
        <h1>PiGLy</h1>
    </div>
    <div class="site-header__actions">
        <a href="{{ route('weight.goal') }}" class="button-goal">目標体重設定</a>
        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="button-logout">ログアウト</button>
        </form>
    </div>
</header>

<main class="goal-page">

    <form action="{{ route('weight.goal.update') }}" method="POST" class="goal-form">
        @csrf
        @method('PUT')
        
        <div class="goal-form__group">
            <label for="target_weight" class="goal-form__label">目標体重設定</label>
            <input type="text" name="target_weight" id="target_weight"
                value="{{ old('target_weight', $targetWeight ?? '') }}"
                step="0.1" required class="goal-form__input">
            @error('target_weight')
                <p class="goal-form__error">{{ $message }}</p>
            @enderror
        </div>

        <div class="goal-form__actions">
            <a href="{{ route('weight_logs.index') }}" class="goal-form__back">戻る</a>
            <button type="submit" class="goal-form__submit">更新</button>
        </div>
    </form>
</main>

</body>
</html>

