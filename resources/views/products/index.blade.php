@extends('layouts.s7and8app')

@section('js')
    {{-- @vite はデフォルトで ES Modules が有効 --}}
    @vite(['resources/js/delete-confirm.js'])
@endsection

@section('title', '商品一覧画面')

@section('search_box')
    <form action = "{{ route('products.index') }}" method = "GET" id = "search_box">
        @csrf
        {{-- 検索キーワード入力用フォーム --}}
        <input type = "text" name = "keyword" value = "{{ request('keyword') }}" placeholder = "検索キーワード">

        {{-- メーカー名(id)入力用セレクトボックス --}}
        <select name = "company_id">
            <option value = "">メーカー名</option>
            @foreach($companies as $company)
                <option value = "{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : ''}}>
                    {{ $company->company_name }}
                </option>
            @endforeach
        </select>

        {{-- 検索ボタン --}}
        <button type = "submit" class = "btn btn-green">検索</button>
        {{-- リセットボタン --}}
        <a href = "{{ route('products.index') }}" class = "btn btn-purple">リセット</a>
    </form>
@endsection

@section('content')
    <table class = "table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>商品画像</th>
                <th>商品名</th>
                <th>価格</th>
                <th>在庫数</th>
                <th>メーカー名</th>
                {{-- URLのクエリパラメータを引き継いで検索条件を維持したままcreateページに移動 --}}
                <td colspan = "2"><a href = "{{ route('products.create', request()->query()) }}" class = "btn btn-orange">新規登録</a></td>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr>
                    {{-- ID --}}
                    <td>{{ $product->id }}.</td>

                    {{-- 商品画像 --}}
                    <td>
                        @if ($product->img_path)
                            <img src = "{{ Storage::disk('public')->url($product->img_path) }}" alt = "{{ $product->product_name }}">
                        @else
                            {{-- 画像がない場合の代替画像 --}}
                            <img src = "{{ asset('images/no_image_logo.png') }}" alt = "NO IMAGE">
                        @endif
                    </td>

                    {{-- 商品名 --}}
                    <td>{{ $product->product_name }}</td>

                    {{-- 価格 --}}
                    <td>￥{{ $product->price }}</td>

                    {{-- 在庫数 --}}
                    <td>{{ $product->stock }}</td>

                    {{-- メーカー名 --}}
                    <td>{{ $product->company->company_name }}</td>

                    {{-- 詳細ボタン --}}
                    <td>
                        {{-- URLのクエリパラメータを引き継いで検索条件を維持 --}}
                        {{-- 結合演算子で配列同士を結合 --}}
                        <a href = "{{ route('products.show', ['id' => $product->id] + request()->query()) }}" class = "btn btn-blue">詳細</a>
                    </td>

                    {{-- 削除ボタン --}}
                    <td>
                        <form action = "{{ route('products.destroy', ['id' => $product->id] + request()->query()) }}" method = "POST">
                            @method('DELETE')
                            @csrf
                            <button type = "submit" class = "btn btn-red btn-delete">削除</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $products->links() }}
@endsection