<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductType; // Assuming the model is ProductType
use Illuminate\Support\Facades\File;

class TypeProductController extends Controller
{
    public function index()
    {
        $types = ProductType::all();
        return view('admin.typeproduct.list', compact('types'));
    }

    public function create()
    {
        return view('admin.typeproduct.add');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:type_products,name',
            'description' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'name.required' => 'Vui lòng nhập tên loại sản phẩm.',
            'name.unique' => 'Tên loại sản phẩm đã tồn tại.',
            'description.required' => 'Vui lòng nhập mô tả.',
            'image.required' => 'Vui lòng chọn hình ảnh.',
        ]);

        $type = new ProductType();
        $type->name = $request->name;
        $type->description = $request->description;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('source/source/image/product'), $filename);
            $type->image = $filename;
        }

        $type->save();

        return redirect()->route('typeproduct.index')->with('success', 'Thêm loại sản phẩm thành công!');
    }

    public function edit($id)
    {
        $type = ProductType::findOrFail($id);
        return view('admin.typeproduct.edit', compact('type'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:type_products,name,' . $id,
            'description' => 'required',
        ], [
            'name.required' => 'Vui lòng nhập tên loại sản phẩm.',
            'name.unique' => 'Tên loại sản phẩm đã tồn tại.',
            'description.required' => 'Vui lòng nhập mô tả.',
        ]);

        $type = ProductType::findOrFail($id);
        $type->name = $request->name;
        $type->description = $request->description;

        if ($request->hasFile('image')) {
            // Delete old image
            $oldImagePath = public_path('source/source/image/product' . $type->image);
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('source/source/image/product'), $filename);
            $type->image = $filename;
        }

        $type->save();

        return redirect()->route('typeproduct.index')->with('success', 'Cập nhật thành công!');
    }

    public function destroy($id)
    {
        $type = ProductType::findOrFail($id);
        
        // Delete image
        $imagePath = public_path('source/source/image/product/' . $type->image);
        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }

        $type->delete();

        return redirect()->route('typeproduct.index')->with('success', 'Xóa thành công!');
    }
}
