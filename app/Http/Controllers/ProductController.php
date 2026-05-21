<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;


class ProductController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view products', only: ['index', 'show']),
            new Middleware('permission:create products', only: ['create', 'store']),
            new Middleware('permission:edit products', only: ['edit', 'update']),
            new Middleware('permission:delete products', only: ['destroy']),
        ];
    }
    public function index()
    {
        $products = Product::with('category')->get();
        return view('product.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('product.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    // public function store(ProductRequest $request)
    // {
    //     $imagePath = null;
    //     // Image Upload
    //     if ($request->hasFile('image')) {

    //         $imagePath = $request->file('image')
    //             ->store('products', 'public');
    //     }

    //     // Save Product
    //     Product::create([
    //         'name' => $request->name,
    //         'description' => $request->description,
    //         'price' => $request->price,
    //         'category_id' => $request->category_id,
    //         'image' => $imagePath,
    //     ]);

    //     return redirect()->route('products.index')
    //         ->with('success', 'Product created successfully.');
    // }

    public function store(ProductRequest $request)
    {
        $imagePath = null;

        // Handle Cropped Base64 Image
        if ($request->filled('cropped_image')) {
            $image_parts = explode(";base64,", $request->cropped_image);
            if (count($image_parts) >= 2) {
                $image_base64 = base64_decode($image_parts[1]);
                // Generate a unique filename
                $fileName = Str::uuid() . '.jpg';
                $imagePath = 'products/' . $fileName;
                // Save to storage/app/public/products
                Storage::disk('public')->put($imagePath, $image_base64);
            }
        }
        // Fallback: Standard Image Upload
        elseif ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // Save Product
        Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image' => $imagePath,
        ]);
        return redirect()->route('products.index')
            ->with('success', 'Product created successfully.');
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
    public function edit(string $id)
    {
        $categories = Category::all();
        $product = Product::findOrFail($id);
        return view('product.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    // public function update(ProductRequest $request, string $id)
    // {
    //     $product = Product::findOrFail($id);

    //     $imagePath = $product->image;

    //     // New Image Upload
    //     if ($request->hasFile('image')) {

    //         // Old image delete
    //         if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
    //             unlink(storage_path('app/public/' . $product->image));
    //         }

    //         // Upload new image
    //         $imagePath = $request->file('image')
    //             ->store('products', 'public');
    //     }

    //     // Update Product
    //     $product->update([
    //         'name' => $request->name,
    //         'description' => $request->description,
    //         'price' => $request->price,
    //         'category_id' => $request->category_id,
    //         'image' => $imagePath,
    //     ]);

    //     return redirect()->route('products.index')
    //         ->with('success', 'Product updated successfully.');
    // }

    public function update(ProductRequest $request, string $id)
    {
        $product = Product::findOrFail($id);

        $imagePath = $product->image;

        // Check if a cropped image was submitted (Base64)
        if ($request->filled('cropped_image')) {
            // Delete old image
            if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
                unlink(storage_path('app/public/' . $product->image));
            }
            // Decode the base64 string
            $imageParts = explode(";base64,", $request->cropped_image);
            $imageTypeAux = explode("image/", $imageParts[0]);
            $imageType = $imageTypeAux[1];
            $imageBase64 = base64_decode($imageParts[1]);
            // Generate a unique filename and set the path
            $fileName = uniqid() . '.png';
            $imagePath = 'products/' . $fileName;
            // Save the newly cropped image
            Storage::disk('public')->put($imagePath, $imageBase64);

        }
        // Fallback: standard file upload (just in case JS fails)
        elseif ($request->hasFile('image')) {
            // Delete old image
            if ($product->image && file_exists(storage_path('app/public/' . $product->image))) {
                unlink(storage_path('app/public/' . $product->image));
            }

            // Upload new image
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // Update Product
        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image' => $imagePath,
        ]);

        return redirect()->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }
}
