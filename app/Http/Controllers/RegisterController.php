<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class RegisterController extends Controller
{
  public function create()
  {
    return view('register');
  }


  public function store(StoreUserRequest $request)
  {
    $request->validate([
      'name' => 'required|string|max:255',
      'email' => 'required|email|max:255',
    ]);


    $clientIp = $request->ip();

    $user = User::where('email', $request->input('email'))->first();

    $user = User::create([
      'name' => $request->input('name'),
      'email' => $request->input('email'),
    ]);


    $liberadosFile = storage_path('app/liberados.txt');
    if (!file_exists(dirname($liberadosFile))) {
      mkdir(dirname($liberadosFile), 0755, true);
    }
    file_put_contents($liberadosFile, $clientIp . PHP_EOL, FILE_APPEND | LOCK_EX);


    $script = base_path('scripts/liberar_internet.sh');
    if (file_exists($script) && is_executable($script)) {
      $cmd = sprintf('sudo %s %s 2>&1', escapeshellcmd($script), escapeshellarg($clientIp));
      exec($cmd, $output, $retval);
      Log::info('Executado liberar_internet.sh', ['cmd' => $cmd, 'output' => $output, 'return' => $retval]);
    } else {
      Log::warning('Script liberar_internet.sh não encontrado ou não executável.');
    }


    return view('success', ['ip' => $clientIp, 'name' => $user->name]);
  }
}
