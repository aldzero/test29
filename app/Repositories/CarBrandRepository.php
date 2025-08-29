<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\CarBrand;
use Illuminate\Database\Eloquent\Builder;

class CarBrandRepository extends BaseRepository
{
    public function __construct()
    {
        $this->queryBuilder = CarBrand::query();
    }
}
