<?php
 
namespace App\Http\Controllers;
 
use App\Models\Category;
use Illuminate\Http\Request;
 
class CategoryController extends Controller
{
    public function index()
    {
        $this->authorizeAdmin();
 
        $categories = Category::withCount('products')->orderBy('name')->paginate(10);
 
        return view('admin.categories.index', compact('categories'));
    }
 
    public function create()
    {
        $this->authorizeAdmin();
 
        return view('admin.categories.create');
    }
 
    public function store(Request $request)
    {
        $this->authorizeAdmin();
 
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
 
        Category::create($data + ['is_active' => $request->boolean('is_active')]);
 
        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }
 
    public function edit(Category $category)
    {
        $this->authorizeAdmin();
 
        return view('admin.categories.edit', compact('category'));
    }
 
    public function update(Request $request, Category $category)
    {
        $this->authorizeAdmin();
 
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100',
                              'unique:categories,name,' . $category->id],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
 
        $category->update($data + ['is_active' => $request->boolean('is_active')]);
 
        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }
 
    public function destroy(Category $category)
    {
        $this->authorizeAdmin();
 
        if ($category->products()->exists()) {
            return back()->with('error',
                'Kategori masih memiliki barang. Nonaktifkan saja kategorinya.');
        }
 
        $category->delete();
 
        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
