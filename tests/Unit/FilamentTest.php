<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;

use App\Http\Controllers\FilamentController;
use App\Http\Controllers\FilamentsDTO;
use Tests\TestCase;

class FilamentTest extends TestCase
{
    /**
     * Get filament test.
     */
    public function test_get_one_filament(): void
    {
        $controller = new FilamentController();
        $response = $controller->show(1);
        $this->assertSame($response->status, 200);
        $this->assertTrue($response->success);
        $this->assertEquals(
            new FilamentsDTO(1, "Bambu", "PLA Speed", "Green", 300, 1000, 9.99),$response->data);
    }
    // TODO Make bad path test
    public function test_create_one_filament(): void
    {
        $controller = new FilamentController();
        $response = $controller->create(
            new FilamentsDTO(9999, "Snapmaker", "PETG Translucent", "Blue", 995, 1000, 15.99));
    }
}
