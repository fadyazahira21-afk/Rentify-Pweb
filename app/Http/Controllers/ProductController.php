<?php
 
namespace App\Http\Controllers;
 
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
 
class ProductController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();
 
        $products = Product::with('category')->latest()->paginate(10);
 
        return view('admin.products.index', compact('products'));
    }
 
    public function create()
    {
        $this->authorizeAdmin();
 
        $categories = Category::orderBy('name')->get();
 
        return view('admin.products.create', compact('categories'));
    }
 
    public function store(Request $request)
    {
        $this->authorizeAdmin();
 
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
 
        Product::create($data);
 
        return redirect()->route('admin.products.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }
 
    public function edit(Product $product)
    {
        $this->authorizeAdmin();
 
        $categories = Category::orderBy('name')->get();
 
        return view('admin.products.edit', compact('product', 'categories'));
    }
 
    public function update(Request $request, Product $product)
    {
        $this->authorizeAdmin();
 
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
 
        $product->update($data);
 
        return redirect()->route('admin.products.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }
 
    public function destroy(Product $product)
    {
        $this->authorizeAdmin();
 
        // Barang yang sudah pernah disewa tidak boleh dihapus.
        if ($product->bookings()->exists()) {
            return back()->with('error',
                'Barang sudah pernah disewa. Nonaktifkan saja barangnya.');
        }
 
        $product->delete();
 
        return redirect()->route('admin.products.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
 
    /* ---------- helper ---------- */
 
    private function validated(Request $request): array
    {
        return $request->validate([
            'category_id'   => ['required', 'exists:categories,id'],
            'name'          => ['required', 'string', 'max:150'],
            'description'   => ['nullable', 'string'],
            'image'         => ['nullable', 'url', 'max:255'],
            'stock'         => ['required', 'integer', 'min:0'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
        ]);
    }
}
