<?php

namespace App\Http\Controllers\AdminPC;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;
use Illuminate\Support\Facades\DB;

class CouponController extends Controller
{
    // Đảm bảo bảng tồn tại
    private function ensureTableExists()
    {
        DB::statement("CREATE TABLE IF NOT EXISTS coupons (
            id INT AUTO_INCREMENT PRIMARY KEY,
            code VARCHAR(50) UNIQUE NOT NULL,
            type ENUM('fixed', 'percent') NOT NULL DEFAULT 'fixed',
            value DECIMAL(10,2) NOT NULL,
            min_order_value DECIMAL(10,2) DEFAULT 0,
            expiry_date DATE NULL,
            status TINYINT(1) DEFAULT 1,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )");

        // Xử lý các cột bị sai một cách an toàn
        try {
            DB::statement("ALTER TABLE coupons MODIFY type ENUM('fixed', 'percent') NOT NULL DEFAULT 'fixed'");
        } catch (\Exception $e) {}

        if (\Illuminate\Support\Facades\Schema::hasColumn('coupons', 'min_order_amount')) {
            DB::statement("ALTER TABLE coupons CHANGE min_order_amount min_order_value DECIMAL(10,2) DEFAULT 0");
        }
        
        if (!\Illuminate\Support\Facades\Schema::hasColumn('coupons', 'min_order_value')) {
            DB::statement("ALTER TABLE coupons ADD COLUMN min_order_value DECIMAL(10,2) DEFAULT 0");
        }

        if (\Illuminate\Support\Facades\Schema::hasColumn('coupons', 'usage_limit')) {
            DB::statement("ALTER TABLE coupons DROP COLUMN usage_limit");
        }

        if (\Illuminate\Support\Facades\Schema::hasColumn('coupons', 'used_count')) {
            DB::statement("ALTER TABLE coupons DROP COLUMN used_count");
        }
    }

    public function index()
    {
        $this->ensureTableExists();
        $coupons = DB::table('coupons')->orderBy('id', 'desc')->get();
        return view('admin_pc.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin_pc.coupons.create');
    }

    public function store(Request $request)
    {
        $this->ensureTableExists();
        $request->validate([
            'code' => 'required|unique:coupons',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:0',
            'min_order_value' => 'nullable|numeric|min:0',
            'expiry_date' => 'nullable|date',
            'status' => 'required|boolean'
        ]);

        DB::table('coupons')->insert([
            'code' => strtoupper($request->code),
            'type' => $request->type,
            'value' => $request->value,
            'min_order_value' => $request->min_order_value ?? 0,
            'expiry_date' => $request->expiry_date,
            'status' => $request->status,
            'created_at' => now()
        ]);

        return redirect()->route('pc_admin.settings.coupons.index')->with('success', 'Thêm mã giảm giá thành công!');
    }

    public function destroy($id)
    {
        DB::table('coupons')->where('id', $id)->delete();
        return redirect()->route('pc_admin.settings.coupons.index')->with('success', 'Đã xóa mã giảm giá!');
    }
}
