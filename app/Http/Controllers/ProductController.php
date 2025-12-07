<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Service;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function index()
    {
        return Inertia::render('Dash/Products', [
            'products'   => Product::all(),
            'categories' => Category::all(),
            'services'   => Service::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric',
            'image'       => 'required|image|max:5048',
        ]);

        $file = $request->file('image');

        // // Upload file to Cloudinary via Storage facade
        // $path = Storage::disk('cloudinary')->putFile('krispos_products', $file);

        // // Get uploaded file details
        // $uploadedFile = Storage::disk('cloudinary')->url($path); // secure URL
        // $publicId     = pathinfo($path, PATHINFO_FILENAME);      // public_id for Cloudinary

     $upload = Cloudinary::uploadApi()->upload($file, [
         'folder' => 'krispos_products'
     ]);

        // Create product
        $product = Product::create([
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'category_id' => $request->category_id,
            'service_id'  => $request->service_id,
            'brand'       => $request->brand,
            'color'       => $request->color,
            'size'        => $request->size,
            'image_url'   => $upload['secure_url'],
            'public_id'   => $upload['public_id'],
        ]);

        return redirect()->route('products.index')->with('success', 'Product uploaded successfully!');
    }

    public function show(Product $product)
    {
        return Inertia::render('Products/Show', [
            'product' => $product
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'price'       => 'required|numeric',
            'image'       => 'nullable|image|max:5048',
        ]);

        $updateData = [
            'name'        => $request->name,
            'description' => $request->description,
            'price'       => $request->price,
            'category_id' => $request->category_id,
            'service_id'  => $request->service_id,
            'brand'       => $request->brand,
            'color'       => $request->color,
            'size'        => $request->size,
        ];

        if ($request->hasFile('image')) {
            $file = $request->file('image');

            // Delete old image from Cloudinary
            if ($product->public_id) {
                Storage::disk('cloudinary')->delete($product->public_id);
            }

            // Upload new image
            $path = Storage::disk('cloudinary')->putFile('krispos_products', $file);
            $uploadedFile = Storage::disk('cloudinary')->url($path);
            $publicId     = pathinfo($path, PATHINFO_FILENAME);

            $updateData['image_url'] = $uploadedFile;
            $updateData['public_id'] = $publicId;
        }

        $product->update($updateData);

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product)
    {
        // Delete image from Cloudinary
        if ($product->public_id) {
            Storage::disk('cloudinary')->delete($product->public_id);
        }

        // Delete product record
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }
}
