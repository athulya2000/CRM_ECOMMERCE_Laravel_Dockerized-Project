<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;


class ProductController extends Controller
{
    
    public function index(Request $request)
{
    $status = $request->query('status');  
    $categoryId = $request->query('category');

    $query = Product::query();

    if ($status) {
        $statusArray = explode(',', $status); // Allow multiple statuses
        $query->whereIn('status', $statusArray);
    }

    if ($categoryId) {
        $categoryArray = explode(',', $categoryId); // Allow multiple categories
        $query->whereIn('category_id', $categoryArray);
    }

    return response()->json([
        'products' => $query->get() // Fetch all products without pagination
    ], 200);
}

}
