<?php

namespace App\Models\Crypto;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// 軟刪除
use Illuminate\Database\Eloquent\SoftDeletes;
// 時間
use Carbon\Carbon;

class CryptoTargetTwo extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'crypto_target_two';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'symbol',
        'margintype',
        'leverage',
        'value_min',
        'value',
        'value_max',
        'strategy',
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
        'margintype' => 'ISOLATED',
        'leverage' => 10,
        'value_min' => 10,
        'value' => 10,
        'value_max' => 10,
        'profit' => 20,
        'stop' => 50,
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
        return $this->hasOne('App\Models\Crypto\CryptoTargetTwoLog', 'id', 'target_id');
    }

    /**
     * 反向關係
     */
}
