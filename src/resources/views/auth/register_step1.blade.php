<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STEP1</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/auth/step1.css')}}" />
</head>
<body>
<main class="app">

        <div class="register-form__inner">
            <h1 class="register-form__title">PiGLy</h1>
            <h2 class="register-form__title-sub">新規会員登録</h2>
            <h3 class="register-form__title-subsub">STEP1 アカウント情報の登録</h3>

            <form class="register-form__form" action="/register/step1" method="post">
                @csrf

                <div class="register-form__group">
                    <label class="register-form__label" for="name">お名前</label>
                    <input class="register-form__input" type="text" name="name" id="name" placeholder="例：名前を入力">
                    <p class="register-form__error-message">
                        @error('name')
                        {{ $message }}
                        @enderror
                    </p>
                </div>

                <div class="register-form__group">
                    <label class="register-form__label" for="email">メールアドレス</label>
                    <input class="register-form__input" type="mail" name="email" id="email" placeholder="例：test@example.com">
                    <p class="register-form__error-message">
                        @error('email')
                        {{ $message }}
                        @enderror
                    </p>
                </div>

                <div class="register-form__group">
                    <label class="register-form__label" for="password">パスワード</label>
                    <input class="register-form__input" type="password" name="password" id="password" placeholder="例：coachtech1106">
                    <p class="register-form__error-message">
                        @error('password')
                        {{ $message }}
                        @enderror
                    </p>
                </div>

                <input class="register-form__btn btn" type="submit" value="次に進む">
            </form>

            <p class="register-form__login-link">
                <a href="/login">ログインはこちら</a>
            </p>
        </div>

</main>
</body>
</html>
