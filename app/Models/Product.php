<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder as EloquentBuilder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;

/**
 * Productモデル
 *
 * Product : Sale = 1 : 多,
 * Product : Company = 多 : 1
 */
class Product extends Model
{
    // HasFactory トレイト をインポート
    use HasFactory;

    // fillable 項目
    protected $fillable = [
        'product_name',
        'company_id', // ここを追加するためにオーバーライト
        'price',
        'stock',
        'comment',
        'img_path',
    ];

    /**
     * hasMany結合
     *
     * Product : Sale = 1 : 多
     */
    public function sales() {
        return $this->hasMany('App\Models\Sale');
    }

    /**
     * belongsTo結合
     *
     * Product : Company = 多 : 1
     */
    public function company() {
        return $this->belongsTo('App\Models\Company');
    }

    /**
     * 検索条件を適用するローカルスコープ
     * Product::search($params) のように呼び出せる
     */
    public function scopeSearch(EloquentBuilder $query, array $searchParams): EloquentBuilder {

        // 検索キーワードが入力されているか未入力であるかを判定, 値が存在しない場合のエラーを null 合体演算子で防ぐ
        if (filled($searchParams['keyword'] ?? null)) {
            // 入力値があれば where 句 内 LIKE 検索 の部分一致検索の条件に追加
            $query->where('product_name', 'LIKE', '%' . $searchParams['keyword'] . '%');
        }

        // メーカー名(id) が入力されているか未入力であるかを判定, 値が存在しない場合のエラーを null 合体演算子で防ぐ
        if (filled($searchParams['company_id'] ?? null)) {
            // 入力値があれば where 句 内 LIKE 検索 の部分一致検索の条件に追加
            $query->where('company_id', $searchParams['company_id']);
        }

        // Illuminate\Database\Eloquent\Builder クラスのインスタンスを返す
        return $query;
    }

    /**
     * 商品一覧を取得
     */
    public static function getList(array $searchParams, int $perPage = 10): LengthAwarePaginator {
        // search ローカスコープで検索したものを返す
        return static::query()->search($searchParams)->paginate($perPage)->withQueryString();
    }

    /**
     * 新規登録
     */
    public static function storeProduct(array $data): static {

        // 1. リクエストに<input name = "img">が含まれているかチェック
        if (isset($data['img']) && $data['img'] instanceof UploadedFile) {
            // storage/app/public/products/ に保存し、相対パスを取得する
            // 例: 'products/abc123xyz.jpg'
            $path = $data['img']->store('products', 'public');

            // 2. データベースのカラム名に合わせてパスを格納
            $data['img_path'] = $path;

            // 3. アップロードされたファイルオブジェクト自体はDBのカラムに合わないため削除
            unset($data['img']);
        }

        // 4. パスが含まれた配列でレコードを作成し、インスタンスを返す
        return static::create($data);
        }

    /**
     * 更新
     */
    public static function updateProduct(int $id, array $data): static {

        // 1. idが一致する商品を取得。存在しなければ404エラーを投げる
        $product = static::findOrFail($id);

        // 2. リクエストに<input name = "img">が含まれているかチェック
        if (isset($data['img']) && $data['img'] instanceof UploadedFile) {

            // A. 既に古い画像が登録されている場合はストレージから削除する
            // 条件分岐 (データベースにパスが登録されている && publicディスク === ./storage/app/public/ 内に実際のファイルが存在するとき)
            if ($product->img_path && Storage::disk('public')->exists($product->img_path)) {

                // publicディスク/products/古い画像ファイル を削除
                Storage::disk('public')->delete($product->img_path);
            }

            // B. 新しい画像を publicディスク/products/ に保存し、パスを取得
            $path = $data['img']->store('products', 'public');

            // C. データベースのカラム名に合わせてパスを格納
            $data['img_path'] = $path;

            // D. アップロードされたファイルオブジェクト自体はデータベースのカラムに合わないため削除
            unset($data['img']);
        }

        // 3. バリデーション済みのデータで更新
        $product->update($data);

        return $product;
        }

    /**
     * 削除
     */
    public static function deleteProduct($id): void {
        // idが一致する商品を削除。存在しなければ404エラーを投げる
        static::findOrFail($id)->delete();
    }
}