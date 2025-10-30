use App\Http\Controllers\EmployeeController;

Route::post('/employees', [EmployeeController::class, 'store']);
Route::get('/employees/{nomor}', [EmployeeController::class, 'show']);
Route::put('/employees/{nomor}', [EmployeeController::class, 'update']);
Route::delete('/employees/{nomor}', [EmployeeController::class, 'destroy']);
