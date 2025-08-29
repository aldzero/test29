<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\CreateCarRequest;
use App\Http\Requests\UpdateCarRequest;
use App\Repositories\CarRepository;
use App\Support\DTO\Car\CreateCarDTO;
use App\Support\DTO\Car\UpdateCarDTO;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CarController extends Controller
{
    public function __construct(private readonly CarRepository $carRepository)
    {
    }

    public function list() : JsonResponse
    {
        $cars = $this->carRepository->getAllByUser(auth()->id());

        return response()->json($cars, Response::HTTP_OK);
    }

    public function create(CreateCarRequest $request) : JsonResponse
    {
        $carDto = new CreateCarDTO(
            $request->get('mileage'),
            auth()->id(),
            $request->get('model_id'),
            $request->get('brand_id'),
            $request->get('year'),
            $request->get('color')
        );

        $this->carRepository->create($carDto->toArray());

        return response()->json(['status' => 'success'],Response::HTTP_CREATED);
    }

    public function update(UpdateCarRequest $request, int $id) : JsonResponse
    {
        $carDto = new UpdateCarDTO(
            $request->get('mileage'),
            $request->get('model_id'),
            $request->get('brand_id'),
            $request->get('year'),
            $request->get('color')
        );
        $this->carRepository->updateForUserId(auth()->id(), $id, $carDto->toArray());

        return response()->json(['status' => 'success'], Response::HTTP_OK);
    }

    public function delete(int $id) : JsonResponse
    {
        $this->carRepository->deleteForUserId($id, auth()->id());
        return response()->json(['status' => 'success'],Response::HTTP_OK);
    }
}
