<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;

/**
 * Companyモデル
 *
 * Company : Product = 1 : 多
 */
class Company extends Model
{
    // HasFactory トレイト をインポート
    use HasFactory;

    /**
     * hasMany結合
     *
     * Company : Product = 1 : 多
     */
    public function products() {
        return $this->hasMany('App\Models\Product');
    }

    /**
     *  メーカー名のセレクトボックスのリスト用のデータを取得する
     */
    public static function getSelectBox(): Collection {
        return static::query()->select(['id', 'company_name'])->orderBy('id', 'asc')->get();
    }
}
