<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PizzaController;
use App\Http\Controllers\IngredienteController;

Route::get('/', [PizzaController::class, 'showAllPizzas'])
    ->name('pizzas.showAllPizzas');

Route::get('/pizza/{id}', [PizzaController::class, 'showOnePizza'])
    ->name('pizzas.showOnePizza');

Route::get('/crearpizza', [PizzaController::class, 'create'])
    ->name('pizzas.createPizza');

Route::post('/pizzas', [PizzaController::class, 'store'])
    ->name('pizzas.store');

Route::get('/pizzas/{id}/edit', [PizzaController::class, 'edit'])
    ->name('pizzas.edit');

Route::put('/pizzas/{id}', [PizzaController::class, 'update'])
    ->name('pizzas.update');

Route::get('/pizzas/confirm/{pizza}', [PizzaController::class, 'confirmDelete'])
    ->name('pizzas.confirmDelete');

Route::delete('/pizzas/destroy/{pizza}', [PizzaController::class, 'destroy'])
    ->name('pizzas.destroy');

Route::get('/ingredientes', [IngredienteController::class, 'showAllIngredientes'])
    ->name('ingredientes.showAllIngredientes');

Route::get('/crearingrediente', [IngredienteController::class, 'create'])
    ->name('ingredientes.create');

Route::post('/ingredientes', [IngredienteController::class, 'store'])
    ->name('ingredientes.store');


Route::get('/ingredientes/{ingrediente}/edit', [IngredienteController::class, 'edit'])
    ->name('ingredientes.edit');

Route::put('/ingredientes/{ingrediente}', [IngredienteController::class, 'update'])
    ->name('ingredientes.update');

Route::get('/ingredientes/{ingrediente}', [IngredienteController::class, 'showOneIngredientes'])
    ->name('ingredientes.showOneIngredientes');

Route::get('/ingredientes/confirm/{ingrediente}', [IngredienteController::class, 'confirmDelete'])
    ->name('ingredientes.confirmDelete');

Route::delete('/ingredientes/destroy/{ingrediente}', [IngredienteController::class, 'destroy'])
    ->name('ingredientes.destroy');
    