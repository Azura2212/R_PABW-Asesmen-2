    <?php

    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\Api\AuthController;
    use App\Http\Controllers\Api\LaporanApiController;

    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
    Route::get('/laporan', [LaporanApiController::class, 'index']);
    Route::post('/laporan', [LaporanApiController::class, 'store']);
    Route::delete('/laporan/{laporan}', [LaporanApiController::class, 'destroy']);
});

