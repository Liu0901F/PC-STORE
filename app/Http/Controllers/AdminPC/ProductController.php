<?php

namespace App\Http\Controllers\AdminPC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->ensureTableExists();
    }

    private function ensureTableExists()
    {
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'content')) {
            Schema::table('products', function (Blueprint $table) {
                $table->longText('content')->nullable()->after('description');
            });
        }
    }

    public function index()
    {
        $products = Product::with('category')->orderBy('id', 'desc')->paginate(10);
        return view('admin_pc.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->get();
        return view('admin_pc.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);
        
        // Ưu tiên Upload file, nếu không có thì lấy Link URL
        if ($request->hasFile('image')) {
            $imageName = time().'_main.'.$request->image->extension();  
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        } elseif ($request->image_url) {
            $data['image'] = $request->image_url;
        }

        $product = Product::create($data);

        // Lưu ảnh phụ từ File (Upload)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $imageName = time().'_gallery_'.$key.'.'.$image->extension();
                $image->move(public_path('images/gallery'), $imageName);
                ProductImage::create(['product_id' => $product->id, 'image' => $imageName]);
            }
        }

        // Lưu ảnh phụ từ Link (URL) - Mỗi dòng 1 link
        if ($request->images_url) {
            $urls = preg_split('/\r\n|\r|\n/', $request->images_url);
            foreach ($urls as $url) {
                $url = trim($url);
                if ($url) {
                    ProductImage::create(['product_id' => $product->id, 'image' => $url]);
                }
            }
        }

        return redirect()->route('pc_admin.products.index')->with('success', 'Thêm sản phẩm thành công!');
    }

    public function edit($id)
    {
        $product = Product::with('images')->findOrFail($id);
        $categories = Category::all();
        return view('admin_pc.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'name' => 'required|max:255',
            'price' => 'required|numeric',
        ]);

        $data = $request->all();
        $data['slug'] = Str::slug($request->name);

        // Cập nhật ảnh chính
        if ($request->hasFile('image')) {
            if($product->image && !Str::startsWith($product->image, ['http://', 'https://']) && file_exists(public_path('images/'.$product->image))){
                @unlink(public_path('images/'.$product->image));
            }
            $imageName = time().'_main.'.$request->image->extension();  
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        } elseif ($request->image_url) {
            $data['image'] = $request->image_url;
        }

        $product->update($data);

        // Thêm ảnh phụ mới từ File
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $imageName = time().'_gallery_'.$key.'.'.$image->extension();
                $image->move(public_path('images/gallery'), $imageName);
                ProductImage::create(['product_id' => $product->id, 'image' => $imageName]);
            }
        }

        // Thêm ảnh phụ mới từ Link
        if ($request->images_url) {
            $urls = preg_split('/\r\n|\r|\n/', $request->images_url);
            foreach ($urls as $url) {
                $url = trim($url);
                if ($url) {
                    ProductImage::create(['product_id' => $product->id, 'image' => $url]);
                }
            }
        }

        return redirect()->route('pc_admin.products.index')->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function deleteImage($id)
    {
        $img = ProductImage::findOrFail($id);
        if(!Str::startsWith($img->image, ['http://', 'https://']) && file_exists(public_path('images/gallery/'.$img->image))){
            @unlink(public_path('images/gallery/'.$img->image));
        }
        $img->delete();
        return redirect()->back()->with('success', 'Đã xóa ảnh thư viện.');
    }

    public function destroy($id)
    {
        $product = Product::with('images')->findOrFail($id);
        if($product->image && !Str::startsWith($product->image, ['http://', 'https://']) && file_exists(public_path('images/'.$product->image))){
            @unlink(public_path('images/'.$product->image));
        }
        foreach ($product->images as $img) {
            if(!Str::startsWith($img->image, ['http://', 'https://']) && file_exists(public_path('images/gallery/'.$img->image))){
                @unlink(public_path('images/gallery/'.$img->image));
            }
        }
        $product->delete();
        return redirect()->route('pc_admin.products.index')->with('success', 'Đã xóa sản phẩm.');
    }
}
