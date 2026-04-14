<?php

namespace App\Http\Controllers;

use App\Models\FAQ;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Redirect;

class FAQController extends Controller
{
    public function index()
    {
        $faqs = FAQ::with('category')->get();
        $categories = Category::all();
        
        return Inertia::render('FAQs/Index', [
            'faqs' => $faqs,
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        $categories = Category::all();
        
        return Inertia::render('FAQs/Create', [
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        FAQ::create($validated);

        return Redirect::route('faqs.index')
            ->with('success', 'FAQ created successfully!');
    }

    public function edit(FAQ $faq)
    {
        $categories = Category::all();
        
        return Inertia::render('FAQs/Edit', [
            'faq' => $faq,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, FAQ $faq)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        $faq->update($validated);

        return Redirect::route('faqs.index')
            ->with('success', 'FAQ updated successfully!');
    }

    public function destroy(FAQ $faq)
    {
        $faq->delete();

        return Redirect::route('faqs.index')
            ->with('success', 'FAQ deleted successfully!');
    }
}
