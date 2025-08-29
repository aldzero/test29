<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property int $model_id
 * @property int $brand_id
 * @property string $year
 * @property string $mileage
 * @property string $color
 */
class Car extends Model
{
    use HasFactory;

    protected $table = 'cars';
    protected $fillable = [
        'model_id',
        'brand_id',
        'user_id',
        'year',
        'mileage',
        'color'
    ];

    protected $hidden = [
        'user_id',
        'brand_id',
        'user_id',
        'created_at',
        'updated_at'
    ];

    public function brand(): BelongsTo
    {
        return $this->belongsTo(CarBrand::class, 'brand_id');
    }

    public function model(): BelongsTo
    {
        return $this->belongsTo(CarModel::class, 'model_id');
    }
}
