<?php

use App\Http\Controllers\API\FAQController;
use Illuminate\Support\Facades\Route;

// Public API routes
Route::get('/faqs', [FAQController::class, 'index']);
Route::get('/faqs/{faq}', [FAQController::class, 'show']);
