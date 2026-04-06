<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Http\Requests\StoreRestaurantRequest;
use Illuminate\Http\Request;

class RestaurantController extends Controller
{
    public function index()
    {
        $restaurants = Restaurant::all();
        $categories = ['Cơm Dĩa', 'Bánh mỳ', 'Bún phở'];
        $grouped = [];
        foreach ($categories as $cat) {
            $grouped[$cat] = $restaurants->where('category', $cat);
        }
        return view('restaurants.index', compact('grouped'));
    }

    public function create()
    {
        return view('restaurants.create');
    }

    public function store(StoreRestaurantRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image_file')) {
            $imageName = time().'.'.$request->image_file->extension();  
            $request->image_file->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        } else {
            $images = [
                'Cơm Dĩa' => 'com_sieu_mai.png',
                'Bánh mỳ' => 'banh_mi.png',
                'Bún phở' => 'bun_pho.png'
            ];
            $data['image'] = $images[$data['category']] ?? 'com_sieu_mai.png';
        }

        Restaurant::create($data);

        return redirect()->route('restaurants.index')->with('success', 'Thêm món ăn thành công!');
    }

    public function show($id)
    {
        $product = Restaurant::findOrFail($id);
        return view('restaurants.show', compact('product'));
    }
}
