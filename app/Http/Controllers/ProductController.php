<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    
    public function index(Request $request) {
        $query = Product::query();
    
        // Search filter (name)
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
    
        // Color Filter (Exact Match for ENUM)
        if ($request->filled('color')) {
            $query->where('color', $request->color);
        }
    
        // Size Filter (Exact Match for ENUM)
        if ($request->filled('size')) {
            $query->where('size', $request->size);
        }
    
        // Status Filter (Exact Match for ENUM)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
    
        // Price Range Dropdown Filter
        if ($request->filled('price_range')) {
            $priceRange = explode('-', $request->price_range);
            if (count($priceRange) === 2) {
                $query->whereBetween('price', [$priceRange[0], $priceRange[1]]);
            }
        }
    
        // Featured Filter
        if ($request->filled('featured')) {
            $query->where('featured', $request->featured);
        }
    
        // Category Filter (Exact Match)
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
    
        // Fetch Categories for Dropdown
        $categories = Category::pluck('name', 'id');
    
        $products = $query->paginate(10);
    
        return view('products.index', compact('products', 'categories'));
    }
    
    
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('products.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{

   
    // Validation Rules
    $request->validate([
        'name'        => 'required|string|max:255',
        'sku'         => 'required|string|unique:products,sku',
        'price'       => 'required|numeric|min:0',
        'quantity'    => 'required|integer|min:0',
        'description' => 'nullable|string',
        'status'      => 'required|in:active,inactive',
        'category_id' => 'required|exists:categories,id',
       'image_url' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'discount'    => 'nullable|numeric|min:0',
        'tax_rate'    => 'nullable|numeric|min:0|max:100', // Max 100% tax
        'featured'    => 'boolean',
        'color'       => 'required|in:red,blue,green,black,white',
        'size'        => 'required|in:S,M,L,XL,XXL',
    ]);

    // Handle Image Upload
    $imagePath = null;
    if ($request->hasFile('image_url')) {
        $imagePath = $request->file('image_url')->store('products', 'public'); // Store in "storage/app/public/products"
    }

    // Fetch Inputs
    $price = $request->price;
    $discount = $request->discount ?? 0;
    $tax_rate = $request->tax_rate ?? 0;

    // Validate Discount (should not exceed price)
    if ($discount > $price) {
        return back()->withErrors(['discount' => 'Discount cannot be greater than the price']);
    }

    // Calculate Discounted Price
    $discounted_price = $price - $discount;

    // Calculate Tax Amount
    $tax_amount = ($discounted_price * $tax_rate) / 100;

    // Final Price Calculation
    $final_price = $discounted_price + $tax_amount;

    // Save Product
    $product = Product::create([
        'name'        => $request->name,
        'sku'         => $request->sku,
        'price'       => $final_price,  // Store final price
        'quantity'    => $request->quantity,
        'description' => $request->description,
        'status'      => $request->status,
        'category_id' => $request->category_id,
        'image_url'   => $imagePath, // Save image path in database
        'discount'    => $discount,
        'tax_rate'    => $tax_rate,
        'featured'    => $request->featured ? 1 : 0,
        'color'       => $request->color,
        'size'        => $request->size,
    ]);

    return redirect()->route('products.index')->with('success', 'Product added successfully!');
}


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('products.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    // Find product by ID
    $product = Product::findOrFail($id);

    // Validation Rules
    $request->validate([
        'name'        => 'required|string|max:255',
        'sku'         => 'required|string|unique:products,sku,' . $id,
        'price'       => 'required|numeric|min:0',
        'quantity'    => 'required|integer|min:0',
        'description' => 'nullable|string',
        'status'      => 'required|in:active,inactive',
        'category_id' => 'required|exists:categories,id',
        'image_url'   => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        'discount'    => 'nullable|numeric|min:0',
        'tax_rate'    => 'nullable|numeric|min:0|max:100',
        'featured'    => 'boolean',
        'color'       => 'required|in:red,blue,green,black,white',
        'size'        => 'required|in:S,M,L,XL,XXL',
    ]);

    // Handle Image Upload
    $imagePath = $product->image_url;

    if ($request->hasFile('image_url')) {
        // Delete old image if exists
        if ($product->image_url) {
            Storage::delete('public/' . $product->image_url);
        }

        // Upload new image
        $imagePath = $request->file('image_url')->store('products', 'public');
    }

    // Fetch Inputs
    $price = $request->price;
    $discount = $request->discount ?? 0;
    $tax_rate = $request->tax_rate ?? 0;

 
    if ($discount > $price) {
        return back()->withErrors(['discount' => 'Discount cannot be greater than the price']);
    }

    
    $discounted_price = $price - $discount;

    // Calculate Tax Amount
    $tax_amount = ($discounted_price * $tax_rate) / 100;

    // Final Price Calculation
    $final_price = $discounted_price + $tax_amount;

    // Update Product
    $product->update([
        'name'        => $request->name,
        'sku'         => $request->sku,
        'price'       => $final_price,  // Store final price
        'quantity'    => $request->quantity,
        'description' => $request->description,
        'status'      => $request->status,
        'category_id' => $request->category_id,
        'image_url'   => $imagePath, // Store new or old image path
        'discount'    => $discount,
        'tax_rate'    => $tax_rate,
        'featured'    => $request->featured ? 1 : 0,
        'color'       => $request->color,
        'size'        => $request->size,
    ]);

    return redirect()->route('products.index')->with('success', 'Product updated successfully!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
