<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * عرض كل المنتجات
     */
    public function index()
    {
        $products = Product::paginate(10); // أو all() لو مش عايز pagination
        return view('products.index', compact('products'));
    }

    /**
     * صفحة إضافة منتج جديد
     */
public function create()
{
    $allcategories = Category::all();
    return view('products.create', compact('allcategories'));
}

    /**
     * تخزين منتج جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'unique:products,name', 'max:50'],
            'price'       => 'required|numeric|min:1',
            'quantity'    => 'required|integer|min:1',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'photo'       => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product              = new Product();
        $product->name        = $request->name;
        $product->price       = $request->price;
        $product->quantity    = $request->quantity;
        $product->description = $request->description;
        $product->category_id = $request->category_id;

        if ($request->hasFile('photo')) {
            $filename = Str::uuid()->toString() . "-" . $request->photo->getClientOriginalName();
            $request->photo->move(public_path('uploads'), $filename);
            $product->imagepath = 'uploads/' . $filename;
        }

        $product->save();

        return redirect()->route('products.index')->with('success', 'Product created successfully');
    }

    /**
     * صفحة تعديل منتج
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $allcategories = Category::all();
        return view('products.editproduct', compact('product', 'allcategories'));
    }

    /**
     * تحديث منتج
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|max:50|unique:products,name,' . $id,
            'price'       => 'required|numeric|min:1',
            'quantity'    => 'required|integer',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'photo'       => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $product->name        = $request->name;
        $product->price       = $request->price;
        $product->quantity    = $request->quantity;
        $product->description = $request->description;
        $product->category_id = $request->category_id;

        if ($request->hasFile('photo')) {
            $filename = Str::uuid()->toString() . "-" . $request->photo->getClientOriginalName();
            $request->photo->move(public_path('uploads'), $filename);
            $product->imagepath = 'uploads/' . $filename;
        }

        $product->save();

        return redirect()->route('products.index')->with('success', 'Product updated successfully');
    }

    /**
     * حذف منتج
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->route('products.index')->with('error', 'Product not found');
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully');
    }

    /**
     * البحث عن منتج
     */
    public function search(Request $request)
    {
        $products = Product::where('name', 'LIKE', '%' . $request->search . '%')
            ->orWhere('description', 'LIKE', '%' . $request->search . '%')
            ->orWhere('price', 'LIKE', '%' . $request->search . '%')
            ->paginate();

        return view('products.index', compact('products'));
    }

    /**
     * جدول المنتجات (اختياري)
     */
    public function ProductTable()
    {
        $products = Product::all();
        return view('products.ProductTable', compact('products'));
    }
}
