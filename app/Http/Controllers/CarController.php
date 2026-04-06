<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Mf;

use Illuminate\Support\Facades\File;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Car::with('manufacturer')->get();
        return view('cars.index', compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $manufacturers = Mf::all();
        return view('cars.create', compact('manufacturers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'model' => 'required|string|max:255',
            'description' => 'required|string',
            'produced_on' => 'required|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'mf_id' => 'required|exists:mfs,id',
        ]);

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $validated['image'] = $imageName;
        }

        Car::create($validated);

        return redirect()->route('cars.index')->with('success', 'Đã thêm xe mới và tải ảnh lên thành công.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $car = Car::with('manufacturer')->findOrFail($id);
        return view('cars.show', compact('car'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $car = Car::findOrFail($id);
        $manufacturers = Mf::all();
        return view('cars.edit', compact('car', 'manufacturers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $car = Car::findOrFail($id);

        $validated = $request->validate([
            'model' => 'required|string|max:255',
            'description' => 'required|string',
            'produced_on' => 'required|date',
            'mf_id' => 'required|exists:mfs,id',
        ]);

        if ($request->hasFile('image')) {
            $request->validate([
                'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
            
            // Xóa ảnh cũ nếu có trong thư mục
            if ($car->image && File::exists(public_path('images/' . $car->image))) {
                File::delete(public_path('images/' . $car->image));
            }

            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $validated['image'] = $imageName;
        }

        $car->update($validated);

        return redirect()->route('cars.index')->with('success', 'Cập nhật xe và ảnh thành công.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $car = Car::findOrFail($id);

        // Xóa file ảnh trong thư mục public/images trước khi xóa bản ghi
        if ($car->image && File::exists(public_path('images/' . $car->image))) {
            File::delete(public_path('images/' . $car->image));
        }

        $car->delete();

        return redirect()->route('cars.index')->with('success', 'Xóa xe và ảnh liên quan thành công.');
    }
}
