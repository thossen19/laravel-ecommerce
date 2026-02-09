<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of all categories.
     */
    public function index(Request $request)
    {
        $query = Category::where('is_active', true)
            ->withCount('products');
            
        // Apply filters
        if ($request->has('sort')) {
            switch ($request->sort) {
                case 'name_asc':
                    $query->orderBy('name', 'asc');
                    break;
                case 'name_desc':
                    $query->orderBy('name', 'desc');
                    break;
                case 'products_asc':
                    $query->orderBy('products_count', 'asc');
                    break;
                case 'products_desc':
                    $query->orderBy('products_count', 'desc');
                    break;
                case 'created_asc':
                    $query->orderBy('created_at', 'asc');
                    break;
                case 'created_desc':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                    $query->orderBy('name', 'asc');
            }
        } else {
            $query->orderBy('name', 'asc');
        }
        
        // Filter by product count
        if ($request->has('product_filter')) {
            switch ($request->product_filter) {
                case 'has_products':
                    $query->having('products_count', '>', 0);
                    break;
                case 'no_products':
                    $query->having('products_count', '=', 0);
                    break;
            }
        }
        
        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where('name', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('description', 'LIKE', '%' . $searchTerm . '%');
        }
        
        $categories = $query->get();
        
        return view('categories.index', compact('categories'));
    }
    
    /**
     * Display products for a specific category.
     */
    public function show(Category $category)
    {
        if (!$category->is_active) {
            abort(404);
        }
        
        $products = $category->products()
            ->where('is_active', true)
            ->with(['categories', 'shop'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);
            
        return view('categories.show', compact('category', 'products'));
    }
}
