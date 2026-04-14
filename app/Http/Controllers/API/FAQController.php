<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use App\Models\Category;
use Illuminate\Http\Request;

class FAQController extends Controller
{
    public function index(Request $request)
    {
        $query = FAQ::with('category');

        // Search functionality
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('question', 'like', "%{$search}%")
                  ->orWhere('answer', 'like', "%{$search}%");
        }

        // Filter by category
        if ($request->has('category_id')) {
            $categoryId = $request->get('category_id');
            $query->where('category_id', $categoryId);
        }

        $faqs = $query->get();

        return response()->json([
            'faqs' => $faqs,
            'categories' => Category::all(),
        ]);
    }

    public function show(FAQ $faq)
    {
        return response()->json($faq->load('category'));
    }
}
