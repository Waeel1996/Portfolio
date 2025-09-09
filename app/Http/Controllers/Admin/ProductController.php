<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // جلب المنتجات مع علاقة الفئة لعرضها
        $products = Product::with('category')->latest()->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // جلب كل الفئات لعرضها في القائمة المنسدلة
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // التحقق من صحة البيانات المدخلة
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // صورة اختيارية
        ]);

        // التعامل مع رفع الصورة إذا كانت موجودة
        if ($request->hasFile('image')) {
            // تخزين الصورة في مجلد 'products' داخل 'storage/app/public'
            $path = $request->file('image')->store('products', 'public');
            $validated['image'] = $path;
        }

        // إنشاء المنتج الجديد في قاعدة البيانات
        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     * (Not used in this admin panel, but good to have)
     */
    public function show(Product $product)
    {
        // عادةً ما نعيد التوجيه إلى صفحة التعديل
        return redirect()->route('admin.products.edit', $product);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        // جلب كل الفئات لعرضها في القائمة المنسدلة
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        // التحقق من صحة البيانات المدخلة
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // التعامل مع رفع صورة جديدة
        if ($request->hasFile('image')) {
            // أولاً، حذف الصورة القديمة إذا كانت موجودة
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            // تخزين الصورة الجديدة
            $path = $request->file('image')->store('products', 'public');
            $validated['image'] = $path;
        }

        // تحديث بيانات المنتج
        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        // حذف الصورة المرتبطة بالمنتج من مجلد التخزين
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // حذف المنتج من قاعدة البيانات
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
