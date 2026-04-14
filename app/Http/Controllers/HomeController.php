<?php

namespace App\Http\Controllers;

use App\Models\FAQ;
use App\Models\Category;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $topFaqs = FAQ::with('category')
            ->inRandomOrder()
            ->limit(6)
            ->get();
            
        $categories = Category::withCount('faqs')->get();

        return Inertia::render('Home', [
            'topFaqs' => $topFaqs,
            'categories' => $categories,
        ]);
    }
}
