<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/auth/login.css')}}" />
</head>

<body>
    <div class="app">
        <div class="login-form">

            <div class="login-form__inner">
                <form class="login-form__form" action="/login" method="post">
                @csrf
                <h1 class="register-form__title">PiGLy</h1>
                <h2 class="login-form__title_sub">Login</h2>

                <div class="login-form__group">
                    <label class="login-form__label" for="email">メールアドレス</label>
                    <input class="login-form__input" type="mail" name="email" id="email" placeholder="例: test@example.com">
                    <p class="register-form__error-message">
                    @error('email')
                    {{ $message }}
                    @enderror
                    </p>
                </div>

                <div class="login-form__group">
                    <label class="login-form__label" for="password">パスワード</label>
                    <input class="login-form__input" type="password" name="password" id="password" placeholder="例: coachtech1106">
                    <p class="register-form__error-message">
                    @error('password')
                    {{ $message }}
                    @enderror
                    </p>
                </div>
                <input class="login-form__btn btn" type="submit" value="ログイン">
                </form>
            </div>
        </div>
    </div>
</body>
</html>