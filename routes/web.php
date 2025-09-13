<?php

use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

Route::get('/', function () {
  return redirect()->route('register.form');
});


Route::get('/register', [RegisterController::class, 'create'])->name('register.form');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');


Route::get('/test-connection', function (Request $request) {
  $clientIp = $request->ip();
  $liberadosFile = storage_path('app/liberados.txt');


  if (! file_exists($liberadosFile)) {
    return response('Acesso negado. (Nenhum IP liberado)', 403);
  }


  $ips = array_filter(array_map('trim', file($liberadosFile)));


  if (in_array($clientIp, $ips)) {
    return response('Conectado — IP liberado: ' . $clientIp, 200);
  }


  return response('Acesso negado para IP: ' . $clientIp, 403);
});
