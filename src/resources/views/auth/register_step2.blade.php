<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STEP2</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}">
    <link rel="stylesheet" href="{{ asset('css/auth/step2.css')}}">
</head>
<body>
<div class="app">
    <div class="register-form">

        <div class="register-form__inner">
            <form class="register-form__form" action="{{ route('register.step2.store') }}" method="post">
                @csrf
                <h1 class="register-form__title">PiGLy</h1>
                <h2 class="register-form__title-sub">新規会員登録</h2>
                <h3 class="register-form__title-sub">STEP2 体重データの入力</h3>


                {{-- ステップ1の情報を hidden で保持 --}}
                <input type="hidden" name="name" value="{{ old('name', session('register.name')) }}">
                <input type="hidden" name="email" value="{{ old('email', session('register.email')) }}">
                <input type="hidden" name="password" value="{{ old('password', session('register.password')) }}">

                <div class="register-form__group">
                    <label class="register-form__label" for="current_weight">現在の体重</label>
                    <input class="register-form__input" type="text" step="0.1" name="current_weight" id="current_weight"
                        placeholder="例：60.5" value="{{ old('current_weight') }}">kg
                    <p class="register-form__error-message">
                        @error('current_weight')
                        {{ $message }}
                        @enderror
                    </p>
                </div>

                <div class="register-form__group">
                    <label class="register-form__label" for="target_weight">目標体重</label>
                    <input class="register-form__input" type="text" step="0.1" name="target_weight" id="target_weight"
                        placeholder="例：55.0" value="{{ old('target_weight') }}">kg
                    <p class="register-form__error-message">
                        @error('target_weight')
                        {{ $message }}
                        @enderror
                    </p>
                </div>

                <input class="register-form__btn btn" type="submit" value="アカウント作成">

            </form>
        </div>
    </div>
</div>
</body>
</html>
