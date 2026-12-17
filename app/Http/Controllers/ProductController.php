<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Company;
use App\Http\Requests\Product\StoreRequest;
use App\Http\Requests\Product\UpdateRequest;

/*
    Model ではなく、単一責任の Service クラス群で処理させる場合

    use App\Services\Products\GetProductListWithCompaniesService;
    use App\Services\Products\StoreProductService;
    use App\Services\Products\UpdateProductService;
    use App\Services\Products\DeleteProductService;
*/

class ProductController extends Controller
{
    /**
     * 商品一覧・検索
     */
    public function index(Request $request) {

        $products = Product::getList($request->all());
        $companies = Company::getSelectBox();

        return view('products.index', [
            'products'  => $products,
            'companies' => $companies,
        ]);
    }

    /**
     * 商品新規登録(入力)
     */
    public function create() {
        // メーカー名のセレクトボックスのリスト用のデータを取得する
        $companies = Company::getSelectBox();

        return view('products.create', compact('companies'));
        // 上記と下記は同義
        // return view('products.create', ['companies' => $companies]);
    }

    /**
     * 商品新規登録(処理)
     */
    public function store(StoreRequest $request) {
        // FormRequest でバリデーション済みの「配列」(FormRequest そのものではない)を引数として渡す
        Product::storeProduct($request->validated());

        return redirect()->route('products.create');
    }

    /**
     * 商品情報詳細
     */
    public function show(int $id) {
        // web.phpで 「/products/{id}」 のように定義した場合、{id} の部分は自動的にコントローラメソッドの引数に割り当てられる

        // 指定されたIDで商品を検索。なれけば404ページを表示
        // Productモデルにcompany()というリレーションを用意し、with('company')を付けることで、companyの情報も1回のクエリで取得できる(Eger Loading)
        $product = Product::with('company')->findOrFail($id);

        return view('products.show', compact('product'));
    }

    /**
     * 商品情報編集(入力)
     */
    public function edit(int $id, Request $request) {
        // 指定されたIDで商品を検索。なれけば404ページを表示
        $product = Product::findOrFail($id);

        // メーカー名のセレクトボックスのリスト用のデータを取得する
        $companies = Company::getSelectBox();

        return view('products.edit', [
            'product'       => $product,
            'companies'     => $companies,
            // update()でPOST送信する際、隠しフィールドでリクエストボディとして送信し、リクエストURLをスッキリさせたい
            'query_params'  => $request->query(), // 検索条件の引き継ぎ用
        ]);
    }

    /**
     * 商品情報編集(処理)
     */
    public function update(int $id, UpdateRequest $request) {
        // $id と FormRequest でバリデーション済みの「配列」(FormRequest そのものではない)を渡す
        Product::updateProduct($id, $request->validated());

        // 商品の id をルートパラメータ、検索条件をクエリパラメータとして引き継いでリダイレクト
        // 検索条件の取得には$request->all()または$request->input()を使う。なければ空配列
        $params = $request->input('back_params', []);
        return redirect()->route('products.edit', array_merge(['id' => $id], $params));
    }

    /**
     * 商品削除
     */
    public function destroy(int $id, Request $request) {
        // $id を渡す
        Product::deleteProduct($id);

        // 前の検索条件を維持したindexページにリダイレクト
        return redirect()->route('products.index', $request->query());
    }
}