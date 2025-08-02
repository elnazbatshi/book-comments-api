<?php



use Illuminate\Support\Facades\Route;

Route::apiResource('/books', \App\Http\Controllers\Api\BookController::class);
Route::post('/setComment',[\App\Http\Controllers\Api\CommentController::class,'store'])->name('storeComment');
Route::post('/setSuggestBook',[\App\Http\Controllers\Api\BookSuggestionController::class,'store'])->name('storeSuggestBook');
Route::post('/reports', [\App\Http\Controllers\Api\ReportController::class, 'store'])->name('storeReport');
