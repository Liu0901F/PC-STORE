<?php
use Illuminate\Support\Facades\DB;

try {
    DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    
    // Xóa và tạo lại toàn bộ bảng cũ
    $tables = [
        'products' => 'id int PRIMARY KEY, name text, id_type int, description text, unit_price double, promotion_price double, image text, unit text, new int, created_at timestamp NULL, updated_at timestamp NULL',
        'type_products' => 'id int PRIMARY KEY, name text, description text, image text, created_at timestamp NULL, updated_at timestamp NULL',
        'slide' => 'id int PRIMARY KEY, link text, image text',
        'users' => 'id int PRIMARY KEY, full_name text, email varchar(255), password text, phone text, address text, remember_token text, created_at timestamp NULL, updated_at timestamp NULL',
        'bills' => 'id int PRIMARY KEY, id_customer int, date_order date, total double, payment text, note text, created_at timestamp NULL, updated_at timestamp NULL',
        'bill_detail' => 'id int PRIMARY KEY, id_bill int, id_product int, quantity int, unit_price double, created_at timestamp NULL, updated_at timestamp NULL',
        'customer' => 'id int PRIMARY KEY, name text, gender text, email text, address text, phone_number text, note text, created_at timestamp NULL, updated_at timestamp NULL',
        'news' => 'id int PRIMARY KEY, title text, content text, image text, create_at timestamp NULL, update_at timestamp NULL'
    ];

    foreach ($tables as $name => $cols) {
        DB::statement("DROP TABLE IF EXISTS $name");
        DB::statement("CREATE TABLE $name ($cols) ENGINE=MyISAM");
    }

    $sql = file_get_contents('public/source/source/db_banhang.sql');
    // Loại bỏ các dòng comment --
    $sql = preg_replace('/^--.*$/m', '', $sql);
    
    $statements = explode(';', $sql);
    $count = 0;
    foreach ($statements as $st) {
        $st = trim($st);
        if (empty($st)) continue;
        if (stripos($st, 'INSERT INTO') !== false) {
            try {
                DB::unprepared($st . ';');
                $count++;
            } catch (\Exception $e) {
                echo "Lỗi tại: " . substr($st, 0, 50) . " -> " . $e->getMessage() . "\n";
            }
        }
    }
    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    echo "\n--- KẾT QUẢ KHÔI PHỤC ---\n";
    foreach ($tables as $name => $cols) {
        echo "Bảng $name: " . DB::table($name)->count() . " dòng\n";
    }
} catch (\Exception $e) {
    echo "Lỗi: " . $e->getMessage();
}
