<?php
 
namespace App\Http\Controllers;
 
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
 
class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->where('is_active', true);
 
        if ($request->filled('q')) {
            $query->where('name', 'like', '%' . $request->q . '%');
        }
 
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
 
        $products   = $query->latest()->paginate(12)->withQueryString();
        $categories = Category::where('is_active', true)->orderBy('name')->get();
 
        return view('catalog.index', compact('products', 'categories'));
    }
 
    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
 
        $product->load('category');
 
        $reviews   = $product->reviews()->with('user')->latest()->take(10)->get();
        $avgRating = $product->reviews()->avg('rating');
 
        return view('catalog.show', compact('product', 'reviews', 'avgRating'));

    }
}
