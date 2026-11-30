<?php

namespace App\Http\Controllers;

final readonly class ApiResponse {
    public function __construct(
    public bool $success,
    public mixed $data,
    public ?ApiError $error = null,
    public int $status = 200,
    )
    {
    }
}
