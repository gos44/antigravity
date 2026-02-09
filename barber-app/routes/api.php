use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarberController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;

Route::get('/user', function (Request $request) {
return $request->user();
})->middleware('auth:sanctum');

// Public API Routes
Route::get('/barbers', [BarberController::class, 'index']);
Route::get('/barbers/{id}', [BarberController::class, 'show']);

Route::get('/services', [ServiceController::class, 'index']);

Route::post('/appointments', [AppointmentController::class, 'store']);
// Protected or Admin Routes (can be public for MVP dashboard if no auth yet)
Route::get('/appointments', [AppointmentController::class, 'index']);