<?php

namespace App\Http\Controllers\AdminPC;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function __construct()
    {
        $this->ensureTableExists();
    }

    private function ensureTableExists()
    {
        if (!Schema::hasTable('banners')) {
            Schema::create('banners', function (Blueprint $table) {
                $table->id();
                $table->string('title')->nullable();
                $table->string('image')->nullable();
                $table->string('link')->nullable();
                $table->string('position')->default('main_slider'); // main_slider, mini_banner, right_banner
                $table->tinyInteger('status')->default(1);
                $table->timestamps();
            });
            
            // Seed some default banners so the frontend doesn't break
            Banner::create([
                'title' => 'Linh Kiện Gaming. Bứt Phá Hiệu Năng',
                'image' => 'https://i.imgur.com/vHqQJvS.png',
                'link' => '#',
                'position' => 'main_slider',
                'status' => 1
            ]);
        }
    }

    public function index()
    {
        $banners = Banner::orderBy('id', 'desc')->paginate(10);
        return view('admin_pc.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin_pc.banners.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();
        $data['status'] = $request->has('status') ? 1 : 0;

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/banners'), $filename);
            $data['image'] = $filename;
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        }

        Banner::create($data);
        return redirect()->route('pc_admin.banners.index')->with('success', 'Thêm banner thành công!');
    }

    public function edit($id)
    {
        $banner = Banner::findOrFail($id);
        return view('admin_pc.banners.edit', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $banner = Banner::findOrFail($id);
        $data = $request->all();
        $data['status'] = $request->has('status') ? 1 : 0;

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/banners'), $filename);
            $data['image'] = $filename;
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        }

        $banner->update($data);
        return redirect()->route('pc_admin.banners.index')->with('success', 'Cập nhật banner thành công!');
    }

    public function destroy($id)
    {
        $banner = Banner::findOrFail($id);
        $banner->delete();
        return redirect()->route('pc_admin.banners.index')->with('success', 'Xóa banner thành công!');
    }
}
