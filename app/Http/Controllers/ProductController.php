<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductPhoto;

class ProductController extends Controller
{
    /**
     * عرض كل المنتجات
     */
    public function index()
    {
        $products = Product::paginate(10);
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

        // رفع الصورة
        if ($request->hasFile('photo')) {
            $filename = Str::uuid()->toString() . "-" . $request->photo->getClientOriginalName();
            $request->photo->move(public_path('uploads'), $filename);
            $product->imagepath = 'uploads/' . $filename;
        }

        $product->save();

        return redirect()->route('products.index')->with('success', 'تم إضافة المنتج بنجاح ✅');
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
            'quantity'    => 'required|integer|min:1',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'photo'       => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = Product::findOrFail($id);
        $product->name        = $request->name;
        $product->price       = $request->price;
        $product->quantity    = $request->quantity;
        $product->description = $request->description;
        $product->category_id = $request->category_id;

        // لو فيه صورة جديدة اترفعت
        if ($request->hasFile('photo')) {
            $filename = Str::uuid()->toString() . "-" . $request->photo->getClientOriginalName();
            $request->photo->move(public_path('uploads'), $filename);
            $product->imagepath = 'uploads/' . $filename;
        }

        $product->save();

        return redirect()->route('products.index')->with('success', 'تم تحديث المنتج بنجاح ✅');
    }

    /**
     * حذف منتج
     */
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return redirect()->route('products.index')->with('error', 'المنتج غير موجود ❌');
        }

        $product->delete();
        return redirect()->route('products.index')->with('success', 'تم حذف المنتج بنجاح 🗑️');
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
     * جدول المنتجات
     */
    public function ProductTable()
    {
        $products = Product::all();
        return view('products.ProductTable', compact('products'));
    }

    public function AddProductImages($productid)
    {
        $product = Product::find($productid);
        $ProductPhoto = ProductPhoto::where('product_id', $productid)->get();

        return view('products.AddProductImages', ['product' => $product, 'ProductPhoto' => $ProductPhoto]);
    }

    public function destroyproductphoto($id)
    {
        $ProductPhoto = ProductPhoto::find($id);
        if (!$ProductPhoto) {
            return redirect()->back()->with('error', 'المنتج غير موجود ❌');
        }
        $productId = $ProductPhoto->product_id;
        $ProductPhoto->delete();
        return redirect()->route('AddImages', ['productid' => $productId])->with('success', 'تم حذف المنتج بنجاح 🗑️');
    }

    public function storeProductPhoto(Request $request, $productid)
{
    // التحقق من الصورة
    $request->validate([
        'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    // رفع الصورة
    $path = $request->file('photo')->store('uploads/products', 'public');

    // حفظ في الداتابيس
    ProductPhoto::create([
        'product_id' => $productid,
        'imagepath' => 'storage/' . $path,
    ]);

    return redirect()->route('AddImages', ['productid' => $productid])
        ->with('success', '✅ تم رفع الصورة بنجاح');
}


    public function showProduct($productid)
    {
        $product = Product::with('category', 'ProductPhoto')->find($productid);
        $relatedproducts = Product::where("category_id", $product->category_id)->where("id", "!=", $productid)
        ->inRandomOrder()->
        limit(3)->
        get();

        return view('products.showProduct', compact('product', 'relatedproducts'));
    }

}
