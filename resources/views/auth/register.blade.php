@extends('layouts.s7and8app')

@section('title', 'ユーザー新規登録画面')

@section('content')
    <form method="POST" action="{{ route('register') }}">
        @csrf
            <div>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="名前">

                @error('name')
                    <span role="alert">
                        <div class="error">{{ $message }}</div>
                    </span>
                @enderror

            <div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder = "アドレス">

                @error('email')
                    <span role="alert">
                        <div class="error">{{ $message }}</div>
                    </span>
                @enderror
            </div>

            <div>
                <input id="password" type="password" name="password" placeholder = "パスワード">

                @error('password')
                    <span role="alert">
                        <div class="error">{{ $message }}</div>
                    </span>
                @enderror
            </div>

            <div>
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder = "確認用パスワード">

                @error('password_confirmation')
                    <span role="alert">
                        <div class="error">{{ $message }}</div>
                    </span>
                @enderror
            </div>


            <div>
                <button type="submit" class = "btn btn-orange">新規登録</button>
                <a class="btn btn-blue" href="{{ route('login') }}">戻る</a>
            </div>
    </form>
@endsection
