<?php 
// FILE: admin_dashboard.php
// KẾT NỐI DATABASE VÀO FILE CHÍNH
include 'db_connect.php'; 

// === 1. LẤY DỮ LIỆU THỐNG KÊ CHO CARD (STATS) ===

// Lấy số lượng sản phẩm
$sql_count_sp = "SELECT COUNT(id_sp) AS total_products FROM san_pham";
$result_count_sp = $conn->query($sql_count_sp);
$totalProducts = ($result_count_sp) ? ($result_count_sp->fetch_assoc()['total_products'] ?? 0) : 0;

// Lấy tổng đơn hàng
$sql_count_dh = "SELECT COUNT(id_don_hang) AS total_orders FROM don_hang";
$result_count_dh = $conn->query($sql_count_dh);
$totalOrders = ($result_count_dh) ? ($result_count_dh->fetch_assoc()['total_orders'] ?? 0) : 0;

// Lấy tổng doanh thu (Chỉ tính đơn hàng 'Đã giao')
$sql_revenue = "SELECT SUM(tong_tien) AS total_revenue FROM don_hang WHERE trang_thai = 'Đã giao'";
$result_revenue = $conn->query($sql_revenue);
$totalRevenue = ($result_revenue) ? ($result_revenue->fetch_assoc()['total_revenue'] ?? 0) : 0;

// === 2. LẤY DANH MỤC CHO FORM ===
$sql_dm = "SELECT id_danh_muc, ten_danh_muc FROM danh_muc ORDER BY ten_danh_muc ASC";
$result_dm = $conn->query($sql_dm); 

$categories = [];
if ($result_dm !== false && $result_dm->num_rows > 0) {
    while($row_dm = $result_dm->fetch_assoc()) {
        $categories[] = $row_dm;
    }
}

// Đóng kết nối sau khi đã lấy HẾT dữ liệu cần thiết
$conn->close(); 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bảng điều khiển Admin</title>
    <link rel="stylesheet" href="dashboard.css">
</head>
<body>
    <header class="admin-header">
        <h1>🌸 BẢNG ĐIỀU KHIỂN ADMIN</h1>
    </header>

    <div class="admin-dashboard-container"> 
        <div class="admin-container">
            <nav class="sidebar">
                <h3>Quản Lý</h3>
                <ul>
                    <li class="active"><a href="admin.php">📊 Tổng quan</a></li>
                    <li><a href="danh_sach_san_pham.php">📦 Quản lý sản phẩm</a></li>
                    <li><a href="danh_sach_danh_muc.php">🗂 Quản lý danh mục</a></li>
                    <li><a href="danh_sach_don_hang.php">🧾 Quản lý đơn hàng</a></li>
                    <li><a href="#">👥 Quản lý người dùng</a></li>
                    <li><a href="dashboard.html">🚪 Đăng xuất</a></li>
                </ul>
            </nav>
            
            <main class="content">
                <h2 id="welcome">Xin chào, Admin</h2>
                
                <h2>📊 Thống kê Tổng quan</h2>
                <div class="stats">
                    <div class="card">Tổng Đơn Hàng: <span id="totalOrders"><?php echo $totalOrders; ?></span></div>
                    <div class="card">Sản Phẩm Đang Bán: <span id="totalProducts"><?php echo $totalProducts; ?></span></div>
                    <div class="card">Tổng Doanh Thu: <span id="totalRevenue"><?php echo number_format($totalRevenue, 0, ',', '.') . ' VNĐ'; ?></span></div>
                </div>
                
                <h2>➕ Thêm Sản Phẩm Mới</h2>
                <form action="them_san_pham.php" method="POST" class="add-product-form">
                    <label for="ten_sp">Tên Sản Phẩm:</label>
                    <input type="text" id="ten_sp" name="ten_sp" required>
                    
                    <label for="gia_sp">Giá:</label>
                    <input type="number" id="gia_sp" name="gia_sp" required>

                    <label for="danh_muc_sp">Danh Mục:</label>
                    <select id="danh_muc_sp" name="danh_muc_sp" required>
                        <option value="">-- Chọn Danh Mục --</option>
                        <?php 
                        // Đổ dữ liệu danh mục từ mảng $categories
                        foreach ($categories as $row_dm):
                            echo '<option value="' . htmlspecialchars($row_dm["id_danh_muc"]) . '">' . htmlspecialchars($row_dm["ten_danh_muc"]) . '</option>';
                        endforeach;
                        ?>
                    </select>
                    
                    <button type="submit" name="submit_add" class="button create-new">Thêm Sản Phẩm</button>
                </form>

                <hr>

                <h3>🧾 Danh sách Đơn Hàng Gần Nhất</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Mã Đơn</th>
                            <th>Ngày Đặt</th>
                            <th>Tổng Tiền</th>
                            <th>Trạng Thái</th>
                        </tr>
                    </thead>
                    <tbody id="ordersTableBody">
                        <tr><td colspan="4">Đang tải dữ liệu đơn hàng...</td></tr>

                    </tbody>
                </table>
            </main>
        </div>
    </div> 
    
    <script src="admin.js"></script>
</body>
</html>