<?php
// FILE: xoa_san_pham.php
// CHỨC NĂNG: Nhận ID và xóa sản phẩm khỏi database

include 'db_connect.php'; // Kết nối database

// Kiểm tra xem ID sản phẩm có được truyền qua URL không
if (isset($_GET['id'])) {
    $id_sp = intval($_GET['id']); // Lấy và làm sạch ID

    // Chuẩn bị truy vấn DELETE
    $sql = "DELETE FROM san_pham WHERE id_sp = ?";

    // Sử dụng Prepared Statements để tránh lỗi SQL Injection
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        die("Lỗi chuẩn bị truy vấn: " . $conn->error);
    }
    
    // Gắn giá trị (Bind parameter): 'i' cho integer
    $stmt->bind_param("i", $id_sp);

    // Thực thi truy vấn
    if ($stmt->execute()) {
        // Chuyển hướng người dùng về trang danh sách sau khi xóa thành công
        header("Location: danh_sach_san_pham.php?message=deleted");
        exit();
    } else {
        // Thông báo lỗi nếu không thể xóa (ví dụ: sản phẩm đang nằm trong đơn hàng)
        die("Lỗi: Không thể xóa sản phẩm. Có thể sản phẩm này đang được tham chiếu trong các bảng khác (ví dụ: chi tiết đơn hàng). Lỗi: " . $stmt->error);
    }

    $stmt->close();
} else {
    // Nếu không có ID, chuyển hướng về trang danh sách
    header("Location: danh_sach_san_pham.php");
    exit();
}

$conn->close();
?>