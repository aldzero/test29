<?php

namespace App\Support\DTO\Car;

readonly class UpdateCarDTO
{
    public function __construct(
        private string $mileage,
        private int $modelId,
        private int $brandId,
        private string $year,
        private string $color
    ) {}

    public function getMileage(): string
    {
        return $this->mileage;
    }

    public function getModelId(): int
    {
        return $this->modelId;
    }

    public function getBrandId(): int
    {
        return $this->brandId;
    }

    public function getYear(): string
    {
        return $this->year;
    }

    public function getColor(): string
    {
        return $this->color;
    }

    public function toArray(): array
    {
        return [
            'mileage' => $this->mileage,
            'model_id' => $this->modelId,
            'brand_id' => $this->brandId,
            'year' => $this->year,
            'color' => $this->color,
        ];
    }
}
