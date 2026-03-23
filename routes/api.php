<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/users/search', function (Request $request) {
    $email = $request->query('email');

    $user = User::where('email', $email)->first();

    Log::info('User search', [
        'email' => $email,
        'found' => (bool) $user,
        'user' => $user,
    ]);

    return response()->json($user);
});

Route::get('/fibonacci/{n}', function (int $n) {
    $startTime = microtime(true);

    $result = fibonacci($n);

    $elapsed = round(microtime(true) - $startTime, 4);

    Log::info('Fibonacci calculation', [
        'n' => $n,
        'result' => $result,
        'elapsed' => "{$elapsed}s",
    ]);

    return response()->json([
        'n' => $n,
        'result' => $result,
        'elapsed' => "{$elapsed}s",
    ]);
})->where('n', '[0-9]+');

function fibonacci(int $n): int
{
    if ($n <= 1) {
        return $n;
    }

    return fibonacci($n - 1) + fibonacci($n - 2);
}
