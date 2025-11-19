<?php
// FILE: them_san_pham_handler.php - REWRITTEN
// CHỨC NĂNG: Xử lý logic thêm sản phẩm mới vào database

// Kết nối database
include 'db_connect.php'; 

// Kiểm tra phương thức và dữ liệu form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_add'])) {
    
    // 1. Lấy và làm sạch dữ liệu từ form
    $ten_sp = trim($_POST['ten_sp']);
    $sp_gia = floatval($_POST['gia_sp']); 
    $id_danh_muc = intval($_POST['danh_muc_sp']); 
    
    $error_message = null;

    // 2. Kiểm tra tính hợp lệ
    if (empty($ten_sp)) {
        $error_message = "Vui lòng nhập Tên Sản Phẩm.";
    } elseif ($sp_gia <= 0) {
        $error_message = "Giá Sản Phẩm phải lớn hơn 0.";
    } elseif ($id_danh_muc <= 0) {
        $error_message = "Vui lòng chọn Danh Mục hợp lệ.";
    }

    // 3. Thực thi INSERT nếu không có lỗi
    if (!$error_message) {
        $sql = "INSERT INTO san_pham (ten_sp, sp_gia, id_danh_muc) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            $error_message = "Lỗi chuẩn bị truy vấn: " . $conn->error;
        } else {
            $stmt->bind_param("sdi", $ten_sp, $sp_gia, $id_danh_muc);

            if ($stmt->execute()) {
                // Thành công: Chuyển hướng
                header("Location: admin.php?message=product_added");
                exit();
            } else {
                $error_message = "Lỗi khi thêm sản phẩm: " . $stmt->error;
            }
            $stmt->close();
        }
    }
    
    // 4. Chuyển hướng lỗi
    if (isset($conn)) {
        $conn->close();
    }

    if ($error_message) {
        $redirect_url = "admin.php?error=" . urlencode($error_message);
        header("Location: " . $redirect_url);
        exit();
    }
} else {
    header("Location: admin.php");
    exit();
}
// KHÔNG CÓ THẺ ĐÓNG ?>