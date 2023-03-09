<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
// 軟刪除
use Illuminate\Database\Eloquent\SoftDeletes;

class WebsiteArea extends Model
{
    use HasFactory;
    use SoftDeletes;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'website_area';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'country_id',
        'city_id',
        'area',
        'zip',
        'sort',
        'status',
    ];

    /**
     * 給定預設值
     */
    protected $attributes = [
        'sort' => 1,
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
    // 反向關係 - 國家
    public function rbCountry()
    {
        return $this->belongsTo('App\Models\Website\WebsiteCountry', 'country_id', 'id');
    }

    // 反向關係 - 城市
    public function rbCity()
    {
        return $this->belongsTo('App\Models\Website\WebsiteCity', 'city_id', 'id');
    }
}
