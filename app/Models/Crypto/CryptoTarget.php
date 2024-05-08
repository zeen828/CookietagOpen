<?php

namespace App\Models\Crypto;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// 軟刪除
use Illuminate\Database\Eloquent\SoftDeletes;
// 時間
use Carbon\Carbon;

class CryptoTarget extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'crypto_target';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        // 'crypto',
        // 'quantity',
        'side',
        'margintype',
        'leverage',
        'value',
        'value_min',
        'value_max',
        'strategy',
        'one',
        'two',
        'three',
        'four',
        'profit',
        'stop',
        'target_start_time',
        'target_end_time',
        'minutes_before',
        'start_time',
        'end_time',
        'status',
    ];

    /**
     * 給定預設值
     */
    protected $attributes = [
        'side' => 'SELL',
        'margintype' => 'ISOLATED',
        'leverage' => 10,
        'value' => 100,
        'value_min' => 100,
        'value_max' => 100,
        'one' => 40,
        'two' => 50,
        'three' => 90,
        'four' => 30,
        'profit' => 50,
        'stop' => 70,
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
    protected $casts = [
        'strategy' => 'json',
    ];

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

    public function getCreatedAtAttribute($value)
    {
        return Carbon::createFromTimestamp(strtotime($value))
                     ->timezone('Asia/Taipei');
    }

    public function getUpdatedAtAttribute($value)
    {
        return Carbon::createFromTimestamp(strtotime($value))
                     ->timezone('Asia/Taipei');
    }

    /**
     * 關係
     */
    public function rTargetLog()
    {
        return $this->hasOne('App\Models\Crypto\CryptoTargetLog', 'id', 'target_id');
    }

    /**
     * 反向關係
     */
}
