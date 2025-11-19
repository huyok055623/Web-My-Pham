<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh Sách Sản Phẩm - Shop Mỹ Phẩm</title>
    <link rel="stylesheet" href="index.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="./navbar.css">
    <link rel="stylesheet" href="./products.css">
    <style>
        /* CSS riêng cho products.html */
        .page-title {
            text-align: center;
            color: #ff3399;
            margin: 30px auto 20px;
            font-size: 32px;
            font-weight: bold;
        }
        /* Điều chỉnh Nav Bar link active nếu bạn muốn */
        .navbar .nav-links li:nth-child(2) a {
            background-color: #ff70b4;
            color: white;
        }
        /* Cho sản phẩm có hình ảnh minh họa (nếu bạn thêm vào sau này) */
        .product img {
            height: auto;
            max-height: 150px; /* Chiều cao cố định nếu muốn */
            object-fit: cover;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <header>✨ Khám Phá Tất Cả Sản Phẩm ✨</header>

    <nav class="navbar">
        <ul class="nav-links">
            <li><a href="index.html">Trang Chủ</a></li>
            <li><a href="products.html">Sản Phẩm</a></li>
            <li><a href="#">Giới Thiệu</a></li>
            <li><a href="#">Liên Hệ</a></li>
        </ul>
        <div class="nav-account">
            <a href="cart.html" class="cart-icon"><i class="fas fa-shopping-cart"></i> Giỏ Hàng</a>
            <a href="#"><i class="fas fa-user-circle"></i> Tài Khoản</a>
        </div>
    </nav>
    <h1 class="page-title">Tất Cả Sản Phẩm Cao Cấp</h1>

    <div class="container">
        <div class="product">
            <h3>✨ Nước Tẩy Trang L'Oréal</h3>
            <p>Giá: 155.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Nước Tẩy Trang L\'Oréal', 155000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3>🧴 Sữa Rửa Mặt Hada Labo</h3>
            <p>Giá: 98.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Sữa Rửa Mặt Hada Labo', 98000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3>💄 Son Romand</h3>
            <p>Giá: 165.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Son Romand', 165000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3>🌿 Mặt Nạ Cocoon</h3>
            <p>Giá: 110.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Mặt Nạ Cocoon', 110000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3>☁️ Bông Tẩy Trang</h3>
            <p>Giá: 25.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Bông Tẩy Trang', 25000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3>💖 Son Dưỡng Môi</h3>
            <p>Giá: 120.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Son Dưỡng Môi', 120000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3>💧 Kem Dưỡng Ẩm</h3>
            <p>Giá: 299.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Kem Dưỡng Ẩm', 299000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3>🌸 Nước Hoa Hương Hoa</h3>
            <p>Giá: 320.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Nước Hoa Hương Hoa', 320000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3>🌟 Mặt Nạ Ngọc Trai</h3>
            <p>Giá: 135.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Mặt Nạ Ngọc Trai', 135000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3>💋 Son Kem Lì</h3>
            <p>Giá: 180.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Son Kem Lì', 180000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3>☀️ Kem Chống Nắng SPF50</h3>
            <p>Giá: 250.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Kem Chống Nắng SPF50', 250000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3>🛁 Tẩy Tế Bào Chết</h3>
            <p>Giá: 120.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Tẩy Tế Bào Chết', 120000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3>👀 Kem Mắt Trắng Sáng</h3>
            <p>Giá: 195.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Kem Mắt Trắng Sáng', 195000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3>🌙 Mặt Nạ Ngủ Dưỡng Ẩm</h3>
            <p>Giá: 150.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Mặt Nạ Ngủ Dưỡng Ẩm', 150000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3>💧 Serum Dưỡng Da Tinh Chất</h3>
            <p>Giá: 280.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Serum Dưỡng Da Tinh Chất', 280000)">Mua ngay</div>
        </div>
        <div class="product">
            <h3> Tonner</h3>
            <p>Giá: 220.000đ</p>
            <div class="btn-buy" onclick="themVaoGio('Tonner', 120000)">Mua ngay</div>
        </div>
        </div>

    <footer>
        <div class="footer-content">
            <div class="footer-section about">
                <h3>Về Shop 🌸</h3>
                <p>Cung cấp các sản phẩm mỹ phẩm cao cấp, chính hãng với giá tốt nhất.</p>
            </div>
            <div class="footer-section links">
                <h3>Liên Kết Nhanh</h3>
                <ul>
                    <li><a href="#">Trang Chủ</a></li>
                    <li><a href="#">Chính Sách Đổi Trả</a></li>
                    <li><a href="#">Câu Hỏi Thường Gặp</a></li>
                </ul>
            </div>
            <div class="footer-section contact">
                <h3>Liên Hệ</h3>
                <p><i class="fas fa-map-marker-alt"></i> Địa chỉ: 123 Đường Mỹ Phẩm, Quận 1, TP.HCM</p>
                <p><i class="fas fa-phone"></i> Điện thoại: 0123 456 789</p>
                <p><i class="fas fa-envelope"></i> Email: support@shopmypham.com</p>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2025 Shop Mỹ Phẩm Cao Cấp | Design by Gemini
        </div>
    </footer>
    <script>
        let gioHang = JSON.parse(localStorage.getItem('gioHang')) || [];

        function luuGioHang() {
            localStorage.setItem('gioHang', JSON.stringify(gioHang));
        }

        function themVaoGio(tenSP, gia) {
            const sanPham = gioHang.find(sp => sp.ten === tenSP);
            if (sanPham) {
                sanPham.soluong += 1;
            } else {
                gioHang.push({ten: tenSP, gia: gia, soluong: 1});
            }
            luuGioHang();
            // Không cần hienThiGioHang() trên trang này
            alert(`Đã thêm ${tenSP} vào giỏ hàng!`);
        }
    </script>
</body>
</html>