<?php

namespace App\Http\Controllers\AdminPC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $shipping_fee = Setting::get('shipping_fee', 30000);
        return view('admin_pc.settings.index', compact('shipping_fee'));
    }

    public function updateShipping(Request $request)
    {
        $request->validate([
            'shipping_fee' => 'required|numeric|min:0'
        ]);

        Setting::set('shipping_fee', $request->shipping_fee);

        return redirect()->back()->with('success', 'Đã cập nhật phí vận chuyển mới thành công!');
    }
}
