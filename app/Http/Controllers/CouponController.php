<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CouponController extends Controller
{
    public function create(){
        $categories = Category::pluck('name', 'id'); // 'name' for display, 'id' for value
        return view('coupon', compact('categories'));
    }

    public function store(Request $request){
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|integer',
            'discount' => 'required|integer',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
        ]);
        return view('welcome');
    }
}
