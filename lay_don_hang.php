<?php
// FILE: lay_don_hang.php - REWRITTEN
// CHỨC NĂNG: Lấy 10 đơn hàng gần nhất và trả về dưới dạng JSON

// 1. KẾT NỐI DATABASE
include 'db_connect.php'; 

// 2. TRUY VẤN DỮ LIỆU ĐƠN HÀNG (Mới nhất, giới hạn 10)
$sql_dh = "SELECT id_don_hang, ngay_dat, tong_tien, trang_thai
           FROM don_hang
           ORDER BY ngay_dat DESC
           LIMIT 10"; 

$result_dh = $conn->query($sql_dh);

$orders = array();

if ($result_dh !== false && $result_dh->num_rows > 0) { 
    while($row = $result_dh->fetch_assoc()) {
        // ĐỊNH DẠNG TIỀN TỆ Ở PHÍA PHP TRƯỚC KHI GỬI
        $row['tong_tien_format'] = number_format($row['tong_tien'], 0, ',', '.') . ' VNĐ';
        
        $orders[] = $row;
    }
}

// 3. ĐÓNG KẾT NỐI
$conn->close();

// 4. TRẢ VỀ DỮ LIỆU JSON
header('Content-Type: application/json; charset=utf-8');
echo json_encode($orders, JSON_UNESCAPED_UNICODE);
// KHÔNG CÓ THẺ ĐÓNG ?>