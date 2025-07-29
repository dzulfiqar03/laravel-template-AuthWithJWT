    <?php

    use App\Http\Controllers\Api\UserController;
    use App\Http\Controllers\Api\AuthController;
    use App\Http\Controllers\Coba2Model2Controller;
    use Illuminate\Support\Facades\Route;

    Route::get('/user', function () {
        return ['message' => 'Hello from API'];
    });

    Route::apiResource('Auth', AuthController::class);

    // Public accessible API
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Authenticated only API
    // We use auth api here as a middleware so only authenticated user who can access the endpoint
    // We use group so we can apply middleware auth api to all the routes within the group

    Route::middleware('auth:api')->group(function () {
        Route::get('/allUser', [AuthController::class, 'index']);
        Route::get('/me', [UserController::class, 'me']);
        Route::get('/dashboard', [AuthController::class, 'dashboard']);

        Route::post('/logout', [AuthController::class, 'logout']);
    });
