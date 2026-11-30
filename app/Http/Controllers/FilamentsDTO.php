<?php

namespace App\Http\Controllers;

readonly class FilamentsDTO {
    public function __construct(
    public int $id,
    public string $brand,
    public string $material,
    public string $color,
    public float $quantity,
    public float $maxQuantity,
    public float $price,
    public ?int $printerId = null,
    )
    {}
}
