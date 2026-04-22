<?php
use Illuminate\Support\Facades\DB;

try {
    DB::statement('SET FOREIGN_KEY_CHECKS=0;');
    
    $sql = file_get_contents('public/source/source/db_banhang.sql');
    
    // Tìm đoạn INSERT INTO `products`
    if (preg_match('/INSERT INTO `products` \((.*?)\) VALUES\s*(.*?);/s', $sql, $matches)) {
        $columns = $matches[1];
        $values_str = $matches[2];
        
        // Tách các cụm giá trị (row) - các row cách nhau bởi ),(
        $rows = preg_split('/\),\s*\(/', $values_str);
        
        $count = 0;
        foreach ($rows as $row) {
            $row = trim($row, "() \n\r\t");
            try {
                DB::statement("INSERT INTO products ($columns) VALUES ($row)");
                $count++;
            } catch (\Exception $e) {
                // echo "Lỗi dòng: " . substr($row, 0, 30) . " -> " . $e->getMessage() . "\n";
            }
        }
        echo "Đã khôi phục thành công $count sản phẩm!\n";
    } else {
        echo "Không tìm thấy dữ liệu sản phẩm trong file SQL.\n";
    }
    
    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
} catch (\Exception $e) {
    echo "Lỗi: " . $e->getMessage();
}
