<?php
// FILE: sua_san_pham.php
// CHỨC NĂNG: Hiển thị form chỉnh sửa sản phẩm và xử lý cập nhật (UPDATE)

include 'db_connect.php'; 

// --- 1. XỬ LÝ CẬP NHẬT DỮ LIỆU (POST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_edit'])) {
    // Lấy và làm sạch dữ liệu từ form
    $id_sp = intval($_POST['id_sp']);
    $ten_sp = trim($_POST['ten_sp']);
    // Ép kiểu giá trị (float)
    $sp_gia = floatval($_POST['sp_gia']); 
    $id_danh_muc = intval($_POST['id_danh_muc']);
    $error_message = null;

    // Kiểm tra tính hợp lệ cơ bản
    if (empty($ten_sp) || $sp_gia <= 0) {
        $error_message = "Vui lòng điền đầy đủ Tên Sản Phẩm và Giá phải lớn hơn 0.";
    }

    if (!$error_message) {
        // Chuẩn bị truy vấn UPDATE
        $sql_update = "UPDATE san_pham SET ten_sp=?, sp_gia=?, id_danh_muc=? WHERE id_sp=?";
        $stmt_update = $conn->prepare($sql_update);

        if ($stmt_update === false) {
            die("Lỗi chuẩn bị UPDATE: " . $conn->error);
        }

        // Gắn giá trị: 's' (string), 'd' (double/decimal), 'i' (integer)
        $stmt_update->bind_param("sidi", $ten_sp, $sp_gia, $id_danh_muc, $id_sp);

        if ($stmt_update->execute()) {
            // Chuyển hướng thành công về trang danh sách sản phẩm
            header("Location: danh_sach_san_pham.php?message=updated");
            exit();
        } else {
            $error_message = "Cập nhật thất bại: " . $stmt_update->error;
        }
        
        $stmt_update->close();
    }
}


// --- 2. LẤY DỮ LIỆU CŨ ĐỂ HIỂN THỊ FORM (GET) ---

// Kiểm tra nếu đang ở chế độ xem/sửa (nhận ID qua GET)
if (isset($_GET['id'])) {
    $id_sp = intval($_GET['id']);
    $product_to_edit_id = $id_sp;
} elseif (isset($_POST['id_sp'])) {
    // Nếu có lỗi POST (Form bị submit thất bại), sử dụng ID từ POST để hiển thị lại form
    $product_to_edit_id = intval($_POST['id_sp']);
} else {
    // Nếu không có ID, chuyển hướng về trang danh sách
    header("Location: danh_sach_san_pham.php");
    exit();
}

// Lấy thông tin sản phẩm cần sửa
$sql_sp = "SELECT id_sp, ten_sp, sp_gia, id_danh_muc FROM san_pham WHERE id_sp = ?";
$stmt_sp = $conn->prepare($sql_sp);
$stmt_sp->bind_param("i", $product_to_edit_id);
$stmt_sp->execute();
$result_sp = $stmt_sp->get_result();

if ($result_sp->num_rows === 0) {
    die("Không tìm thấy sản phẩm này!");
}

$product = $result_sp->fetch_assoc();
$stmt_sp->close();


// --- 3. LẤY TẤT CẢ DANH MỤC CHO DROPDOWN ---
$sql_dm = "SELECT id_danh_muc, ten_danh_muc FROM danh_muc ORDER BY ten_danh_muc ASC";
$result_dm = $conn->query($sql_dm); 

$categories = [];
if ($result_dm) {
    while($row_dm = $result_dm->fetch_assoc()) {
        $categories[] = $row_dm;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa Sản Phẩm</title>
    <link rel="stylesheet" href="dashboard.css">
    </head>
<body>
    
    <div class="content" style="max-width: 600px; margin: 50px auto;">
        <h2>✏️ Sửa Sản Phẩm: <?php echo htmlspecialchars($product['ten_sp']); ?></h2>
        
        <?php if (isset($error_message)): ?>
            <p style="color: #c2185b; background: #fce4ec; padding: 10px; border-radius: 5px; border: 1px solid #f8bbd0; font-weight: 500;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <form action="sua_sp.php" method="POST" class="add-product-form">
            <input type="hidden" name="id_sp" value="<?php echo htmlspecialchars($product['id_sp']); ?>">

            <label for="ten_sp">Tên Sản Phẩm:</label>
            <input type="text" id="ten_sp" name="ten_sp" value="<?php echo htmlspecialchars($product['ten_sp']); ?>" required>
            
            <label for="gia_sp">Giá:</label>
            <input type="number" id="gia_sp" name="sp_gia" value="<?php echo htmlspecialchars($product['sp_gia']); ?>" required>

            <label for="danh_muc_sp">Danh Mục:</label>
            <select id="danh_muc_sp" name="id_danh_muc" required>
                <option value="">-- Chọn Danh Mục --</option>
                <?php 
                foreach ($categories as $dm):
                    // Kiểm tra và chọn danh mục hiện tại của sản phẩm
                    $selected = ($dm['id_danh_muc'] == $product['id_danh_muc']) ? 'selected' : '';
                    echo '<option value="' . htmlspecialchars($dm["id_danh_muc"]) . '" ' . $selected . '>' . htmlspecialchars($dm["ten_danh_muc"]) . '</option>';
                endforeach;
                ?>
            </select>
            
            <button type="submit" name="submit_edit" class="button create-new">Cập Nhật Sản Phẩm</button>
            <a href="danh_sach_san_pham.php">
                <button type="button" class="edit" style="width: 100%; margin-top: 10px; background: #f06292;">Hủy bỏ</button>
            </a>
        </form>
    </div>
</body>
</html>