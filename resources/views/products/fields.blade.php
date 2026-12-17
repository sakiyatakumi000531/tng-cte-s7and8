{{--
    old('変数', 変数 ?? '')について

        if (直前の入力がある) {
            第1引数の値を表示
        } else if (第2引数の左辺の値がnullでない) {
            左辺の値を表示
        } else {
            右辺の値(空文字)を表示
        }

    これにより、1つのファイルで「登録(直前の入力なし)」と「編集(controllerから渡される値あり)」の両方に対応できる
--}}

@csrf

<table>
    {{-- 商品新規登録画面では非表示 --}}
    @unless(request()->routeIs('products.create'))
        <tr>
            <th>
                ID.
            </th>
            <td>
                {{ $product->id }}.
            </td>
        </tr>
    @endunless

    {{-- 商品名 --}}
    <tr>
        <th>
            <label for = "product_name" class = "required">商品名</label>
        </th>
        <td>
            <input type = "text" name = "product_name" id = "product_name" value = "{{ old('product_name', $product->product_name ?? '') }}">

            @error('product_name')
                <div class = "error">
                    {{ $message }}
                </div>
            @enderror
        </td>
    </tr>


    {{-- メーカー名 --}}
    <tr>
        <th>
            <label for = "company_id" class = "required">メーカー名</label>
        </th>
        <td>
            <select name = "company_id" id = "company_id">
                <option value = "">選択してください</option>
                @foreach($companies as $company)
                    {{-- value属性以後はselectedを判定するための条件判定 --}}
                    <option value = "{{ $company->id }}" {{ old('company_id', $product->company_id ?? '') == $company->id ? 'selected' : ''}}>
                        {{ $company->company_name }}
                    </option>
                @endforeach
            </select>

            @error('company_id')
                <div class = "error">
                    {{ $message }}
                </div>
            @enderror
        </td>
    </tr>


    {{-- 価格 --}}
    <tr>
        <th>
            <label for = "price" class = "required">価格</label>
        </th>
        <td>
            <input type = "number" name = "price" id = "price" value = "{{ old('price', $product->price ?? '') }}">

            @error('price')
                <div class = "error">
                    {{ $message }}
                </div>
            @enderror
        </td>
    </tr>


    {{-- 在庫数 --}}
    <tr>
        <th>
            <label for = "stock" class = "required">在庫数</label>
        </th>
        <td>
            <input type = "number" name = "stock" id = "stock" value = "{{ old('stock', $product->stock ?? '') }}">

            @error('stock')
                <div class = "error">
                    {{ $message }}
                </div>
            @enderror
        </td>
    </tr>


    {{-- コメント --}}
    <tr>
        <th>
            <label for = "comment">コメント</label>
        </th>
        <td>
            <textarea name = "comment" id = "comment">{{ old('comment', $product->comment ?? '') }}</textarea>

            @error('comment')
                <div class = "error">
                    {{ $message }}
                </div>
            @enderror
        </td>
    </tr>


    {{-- 商品画像 --}}
    <tr>
        <th>
            <label for = "img">商品画像</label>
        </th>
        {{-- プレビュー --}}
        <td>
            <div>
                {{-- 画像がある場合にのみプレビュー表示 --}}
                @if (!empty($product->img_path))
                    <img src = "{{ Storage::disk('public')->url($product->img_path) }}" alt = "{{ $product->product_name }}">
                @endif
            </div>

            <input type = "file" name = "img" id = "img" accept = "image/*">

            @error('img')
                <div class = "error">
                    {{ $message }}
                </div>
            @enderror
        </td>
    </tr>
</table>
