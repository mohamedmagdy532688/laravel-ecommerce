<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Http\Request;

class FirstController extends Controller
{

    public function MainPage()
    {

        $categories = category::all();
        return view('welcome', ['categories' => $categories]);
    }

    public function reviews()
    {

        $reviews = Review::all();
        return view('products.reviews',  compact('reviews'));
    }

    public function storereview(Request $request)
    {
        $request->validate([
            'name'        => ['required', 'max:100'] ,   // required يعني لازم يكون فيه قيمه
            'phone'       => 'required',
            'email'    => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);

        $newreview = new Review();
        $newreview-> name  = $request->name;
        $newreview-> phone = $request->phone;
        $newreview-> email = $request->email;
        $newreview-> subject = $request->subject;
        $newreview-> message = $request->message;

        $newreview->save();


    return redirect('products.reviews')->with('success', 'Review added successfully');
    }

    public function GetCategoryProducts($catid = null)
    {

        if ($catid) {
            $products = product::where('category_id', $catid)->paginate(6);
            return view('products.index', ['products' => $products]);
        } else {
            $products = product::paginate(6);
            return view('products.index', ['products' => $products]);
        }
    }

    public function GetAllCategorywithProducts()
    {

        $categories = category::all();
        $products   = product::all();
        return view('category', ['products' => $products, 'categories' => $categories]);
    }
}
