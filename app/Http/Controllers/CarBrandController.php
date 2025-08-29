<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Repositories\CarBrandRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CarBrandController extends Controller
{
    public function __construct(private readonly CarBrandRepository $carBrandRepository)
    {
    }

    public function list(): JsonResponse
    {
        $carBrands = $this->carBrandRepository->getAll();

        return response()->json($carBrands);
    }
}
