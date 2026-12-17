@extends('layouts.s7and8app')

@section('js')
    @vite(['resources/js/create-confirm.js'])
@endsection

@section('title', '商品新規登録画面')

@section('content')
    <form action = "{{ route('products.store') }}" id = "create-form" method = "POST" enctype = "multipart/form-data">
        <table>
            @include('products.fields')
        </table>

        <!-- 新規登録ボタン -->
        <button type="submit" class = "btn btn-orange">新規登録</button>

        <!-- 戻るボタン -->
        <!-- URLのクエリパラメータを引き継いで検索条件を維持 -->
        <a href="{{ route('products.index', request()->query()) }}" class ="btn btn-blue">戻る</a>
    </form>
@endsection