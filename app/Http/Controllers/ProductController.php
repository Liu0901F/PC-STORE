<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductType;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('type_products')->get();
        return view('admin.product.list', compact('products'));
    }

    public function create()
    {
        $types = ProductType::all();
        return view('admin.product.add', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'id_type' => 'required',
            'unit_price' => 'required|numeric',
            'promotion_price' => 'nullable|numeric',
            'unit' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = new Product();
        $product->name = $request->name;
        $product->id_type = $request->id_type;
        $product->description = $request->description ?? '';
        $product->unit_price = $request->unit_price;
        $product->promotion_price = $request->promotion_price ?? 0;
        $product->unit = $request->unit;
        $product->new = $request->new ? 1 : 0;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('source/source/image/product'), $filename);
            $product->image = $filename;
        }

        $product->save();

        return redirect()->route('product.index')->with('success', 'Thêm sản phẩm thành công!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $types = ProductType::all();
        return view('admin.product.edit', compact('product', 'types'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'id_type' => 'required',
            'unit_price' => 'required|numeric',
            'promotion_price' => 'nullable|numeric',
            'unit' => 'required',
        ]);

        $product = Product::findOrFail($id);
        $product->name = $request->name;
        $product->id_type = $request->id_type;
        $product->description = $request->description ?? '';
        $product->unit_price = $request->unit_price;
        $product->promotion_price = $request->promotion_price ?? 0;
        $product->unit = $request->unit;
        $product->new = $request->new ? 1 : 0;

        if ($request->hasFile('image')) {
            // Delete old image
            $oldImagePath = public_path('source/source/image/product/' . $product->image);
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('source/source/image/product'), $filename);
            $product->image = $filename;
        }

        $product->save();

        return redirect()->route('product.index')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        
        // Delete image
        $imagePath = public_path('source/source/image/product/' . $product->image);
        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }

        $product->delete();

        return redirect()->route('product.index')->with('success', 'Xóa sản phẩm thành công!');
    }
}
