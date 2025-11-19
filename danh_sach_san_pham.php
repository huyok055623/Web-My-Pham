<?php
// FILE: danh_sach_san_pham.php

// 1. KẾT NỐI DATABASE
include 'db_connect.php'; 

// 2. TRUY VẤN DỮ LIỆU SẢN PHẨM (JOIN với bảng danh_muc)
$sql_sp = "SELECT 
            sp.id_sp, 
            sp.ten_sp, 
            sp.sp_gia, 
            dm.ten_danh_muc
            FROM san_pham AS sp
            INNER JOIN danh_muc AS dm ON sp.id_danh_muc = dm.id_danh_muc
            ORDER BY sp.id_sp DESC";

$result_sp = $conn->query($sql_sp);
$products = [];

// Xử lý kết quả truy vấn sản phẩm (Fix Warning: num_rows on bool)
if ($result_sp !== false && $result_sp->num_rows > 0) {
    while($row = $result_sp->fetch_assoc()) {
        $products[] = $row;
    }
}

// 3. TRUY VẤN TẤT CẢ DANH MỤC CHO DROPDOWN
$sql_dm = "SELECT id_danh_muc, ten_danh_muc FROM danh_muc ORDER BY ten_danh_muc ASC";
$result_dm = $conn->query($sql_dm);
$categories = [];

if ($result_dm !== false) {
    while($row_dm = $result_dm->fetch_assoc()) {
        $categories[] = $row_dm;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Sản phẩm - Admin</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>

<div class="content">
    
    <?php if (isset($_GET['message'])): ?>
        <p style="padding: 15px; border-radius: 8px; margin-bottom: 20px;">
        <?php
        $msg = $_GET['message'];
        if ($msg == 'deleted'):
            echo '<span style="color: #880e4f; background: #fce4ec; padding: 5px 10px; border-radius: 5px; border: 1px solid #f8bbd0;">✅ Sản phẩm đã được xóa thành công!</span>';
        elseif ($msg == 'updated'):
            echo '<span style="color: #1b5e20; background: #c8e6c9; padding: 5px 10px; border-radius: 5px; border: 1px solid #a5d6a7;">✅ Sản phẩm đã được cập nhật thành công!</span>';
        endif;
        ?>
        </p>
    <?php endif; ?>
    <h2>Quản Lý Sản Phẩm</h2>

    <div class="actions" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">

        <div class="category-filter">
            <label for="category-select">Chọn Danh Mục:</label>
            <select name="category-select" id="category-select" class="form-control">
                <option value="">-- Chọn Danh Mục --</option> 
                
                <?php
                if (!empty($categories)) {
                    foreach ($categories as $dm): 
                ?>
                        <option value="<?php echo htmlspecialchars($dm['id_danh_muc']); ?>">
                            <?php echo htmlspecialchars($dm['ten_danh_muc']); ?>
                        </option>
                <?php 
                    endforeach;
                }
                ?>
                
            </select>
        </div>
        <a href="them_san_pham.php">
            <button class="button create-new">Thêm Sản Phẩm mới</button>
        </a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên Sản Phẩm</th>
                <th>Giá</th>
                <th>Danh Mục</th> 
                <th>Thao Tác</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (empty($products)): 
            ?>
                <tr>
                    <td colspan="5">Không có sản phẩm nào trong cơ sở dữ liệu.</td>
                </tr>
            <?php 
            else:
                foreach ($products as $sp): 
            ?>
                <tr>
                    <td><?php echo htmlspecialchars("SP" . $sp['id_sp']); ?></td> 
                    <td><?php echo htmlspecialchars($sp['ten_sp']); ?></td>
                    <td><?php echo number_format($sp['sp_gia'], 0, ',', '.') . ' VNĐ'; ?></td> 
                    <td><?php echo htmlspecialchars($sp['ten_danh_muc']); ?></td>
                    <td>
                        <a href="sua_sp.php?id=<?php echo htmlspecialchars($sp['id_sp']); ?>">
                            <button class="edit"> Sửa</button>
                        </a>
                        <a href="xoa_sp.php?id=<?php echo htmlspecialchars($sp['id_sp']); ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                            <button class="delete"> Xóa</button>
                        </a>
                    </td>
                </tr>
            <?php 
                endforeach;
            endif; 
            ?>
        </tbody>
    </table>

</div>

<?php
// ĐÓNG KẾT NỐI: Phải đặt ở CUỐI file PHP chính
$conn->close();
?>

</body>
</html>