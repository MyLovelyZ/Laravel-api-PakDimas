<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function create (Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
        ]);

        $category = Category::create($validated);
        return response()->json([
            'status'=>true,
            'message'=>'Category created successfully',
            'data'=>$category
        ]);
    }
}
