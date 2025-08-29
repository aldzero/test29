<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Repositories\CarModelRepository;
use Illuminate\Http\JsonResponse;

class CarModelController extends Controller
{
    public function __construct(private readonly CarModelRepository $carModelRepository)
    {
    }

    public function list(): JsonResponse
    {
        $carBrands = $this->carModelRepository->getAll();

        return response()->json($carBrands);
    }
}
