@extends('layouts.s7and8app')

@section('title', 'ユーザーログイン画面')

@section('content')
    <form method="POST" action="{{ route('login') }}">
        @csrf
            <div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder = "アドレス" required autocomplete="email" autofocus>

                @error('email')
                    <span role="alert">
                        <p class="error">{{ $message }}</p>
                    </span>
                @enderror
            </div>

            <div>
                <input id="password" type="password" name="password" placeholder = "パスワード" required autocomplete="current-password">

                @error('password')
                    <span role="alert">
                        <p class="error">{{ $message }}</p>
                    </span>
                @enderror
            </div>

            <div>
                <a class="btn btn-orange" href="{{ route('register') }}">新規登録</a>

                <button type="submit" class = "btn btn-blue">ログイン</button>

                @if (Route::has('password.request'))
                    <a class="btn" href="{{ route('password.request') }}">パスワードを忘れた</a>
                @endif
            </div>
    </form>
@endsection
