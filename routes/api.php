<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;

// Prefijo automático: Todas estas rutas empezarán con tu-dominio/api/

// 1. Obtener la lista de todos los documentos
Route::get('/documents', [DocumentController::class, 'index']);

// 2. Subir un nuevo documento (libro)
Route::post('/documents', [DocumentController::class, 'store']);

// 3. Obtener el contenido de un documento específico para practicar
Route::get('/documents/{id}', [DocumentController::class, 'show']);

// 4. Eliminar un documento
Route::delete('/documents/{id}', [DocumentController::class, 'destroy']);