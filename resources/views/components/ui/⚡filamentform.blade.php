<?php

use Livewire\Component;
use Livewire\Validate;

new class extends Component {
    public $brand = '';
    public $material = 'PLA';
    public $color = '';
    public $spoolSize = '1000'; // Comes in grams 500,1000,2000
    public $quantity = '';
    public $price = '';
    public $spoolsQuantity = '';

    public function save()
    {
        $this->validate([
            'brand' => 'required|max:45',
            'material' => 'required|max:60',
            'color' => 'required|max:45',
            'spoolSize' => 'required|integer',
            'quantity' => 'nullable|integer',
            'price' => 'required|numeric|min:0',
            'spoolsQuantity' => 'required|integer|min:1'
        ]);

        dd($this->all());
    }
};
?>
<div >
    <h1 class="mb-2 font-bold text-3xl text-center">Filaments</h1>
    <form wire:submit="save" class="flex flex-col gap-1 max-w-md mx-auto form" method="post" action="/filaments/create">
        <label for="brand">
            Brand
        </label>
        <input wire:model="brand" type="text" >
        @error('brand')<span>{{$message}}</span>@enderror
        <label for="material">Material</label>
        <select wire:model="material" id="material" >
            <option value="PLA">PLA</option>
            <option value="PLA Speed">PLA Speed</option>
            <option value="PLA+">PLA+</option>
            <option value="PETG">PETG</option>
        </select>
        <label for="color">Color</label>
        <input wire:model="color" type="text" id="color">
        <label for="spoolSize">Spool size</label>
        <select wire:model="spoolSize" id="spoolSize">
            <option value="500">0.5Kg</option>
            <option selected value="1000">1Kg</option>
            <option value="1100">1.1Kg</option>
            <option value="2000">2Kg</option>
            <option value="3000">3Kg</option>
            <option value="5000">5Kg</option>
        </select>
        <div>
            <label for="isUsed">Used?</label>
            <input type="checkbox" id="isUsed">
        </div>
        <label for="quantity">Grams of filament</label>
        <input wire:model="quantity" type="number" id="quantity">
        <label for="price">Price per roll</label>
        <input wire:model="price" type="number" id="price">
        <label for="spoolsQuantity">Spools quantity</label>
        <input wire:model="spoolsQuantity" value="1" type="number" id="spoolsQuantity">
        <button class="button primary" type="submit">Add filament</button>
    </form>
</div>
