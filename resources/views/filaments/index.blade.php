<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/filamentsForm.css'])
    <title>Filaments</title>
</head>
<body>
    <h1 class="mb-2 font-bold text-3xl text-center">Filaments</h1>
    <div >
    <form class="flex flex-col gap-1 max-w-md mx-auto form" method="post" action="/filaments/create">
        @csrf
        <label for="brand">
            Brand
        </label>
        <input name="brand" type="text" value="{{old('brand')}}">
        <label for="material">Material</label>
        <select name="material" id="material" >
            <option selected='{{old()}}' value="PLA">PLA</option>
            <option value="PLA Speed">PLA Speed</option>
            <option value="PLA+">PLA+</option>
            <option value="PETG">PETG</option>
        </select>
        <label for="color">Color</label>
        <input name="color" type="text" id="color">
        <label for="spoolSize">Spool size</label>
        <select name="spoolSize" id="spoolSize">
            <option value="0.5">0.5Kg</option>
            <option value="1">1Kg</option>
            <option value="1.1">1.1Kg</option>
            <option value="2">2Kg</option>
            <option value="3">3Kg</option>
            <option value="5">5Kg</option>
        </select>
        <div>
            <label for="isUsed">Used?</label>
            <input name="isUsed" type="checkbox" id="isUsed">
        </div>
        <label for="quantity">Grams of filament</label>
        <input name="quantity" type="number" id="quantity">
        <label for="spoolsQuantity">Spools quantity</label>
        <input name="spoolsQuantity" type="number" id="spoolsQuantity">
        <button class="button primary" type="submit">Add filament</button>
    </form>
    </div>
</body>
</html>
