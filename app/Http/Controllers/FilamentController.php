<?php

namespace App\Http\Controllers;

use App\Http\Controllers\FilamentsDTO;

class FilamentController {
    public function __construct()
    {
    }

    public function index() {

    }
    public function show(int $id) {
        return new ApiResponse(true,new FilamentsDTO(1,"Bambu","PLA Speed", "Green",300,1000,9.99));
    }
    public function create(FilamentsDTO $filamentData) {
        // TODO validate filamentData
    }

}
