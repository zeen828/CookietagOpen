<?php

namespace App\Models\Users;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// 軟刪除
use Illuminate\Database\Eloquent\SoftDeletes;

class Artists extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'artists';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'last_name',    // 姓氏
        'name',         // 姓名
        'appearance',   // 外貿
        'birthday',     // 生日
        'age',          // 年齡
        'gender',       // 性別
        'hair_color',   // 髮色
        'hair_style',   // 髮型
        'eye_ball',     // 眼珠
        'race',         // 人種
        'height',       // 身高
        'weight',       // 體重
        'status',       // 狀態
    ];

    /**
     * 給定預設值
     */
    protected $attributes = [
        'height' => 165,
        'weight' => 54,
        'status' => false,
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'deleted_at',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [];

    /**
     * The other attributes that should be mutated to dates.
     *
     * @var array
     */
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * 關係
     */

    /**
     * 反向關係
     */
}
