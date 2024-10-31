<?php

namespace App\Models\Crypto;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CryptoSupervisionOne extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'crypto_supervision_one';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'symbol',
        'trend',
        'goal',
        'point',
        'scale',
        'scale_buy',
        'scale_sell',
        'k_refer',
        'k_target',
        'side',
        'leverage',
        'value',
        'profit',
        'stop',
        'strategy',
        'status',
    ];

    /**
     * 給定預設值
     */
    protected $attributes = [
        'trend' => true,
        'goal' => 'SCALE',
        'point' => 0,
        'scale' => 20,
        'scale_buy' => 20,
        'scale_sell' => 18,
        'k_refer' => '1m',
        'k_target' => 3,
        'side' => 'PAUSE',
        'leverage' => 10,
        'value' => 10,
        'profit' => 15,
        'stop' => 25,
        'status' => false,
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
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
    ];

    /**
     * 關係
     */

    /**
     * 反向關係
     */
}
