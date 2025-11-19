<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Mỹ Phẩm 15 Sản Phẩm</title>
    <link rel="stylesheet" href="index.css"> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="./navbar.css">
</head>
<body>
 <?php 
 include("./paritals/header.php");
 ?>
    <div class="container">
        <section class="hero-banner">
            <img src="https://via.placeholder.com/1200x400/FFC0CB/FFFFFF?text=BANNER+KHUYEN+MAI+LON+MUA+SAM+MY+PHAM" alt="Banner Khuyến Mãi" class="banner-img">
            <div class="banner-content">
                <h2>GIẢM GIÁ SỐC 50% TẤT CẢ SẢN PHẨM</h2>
                <p>Khám phá bộ sưu tập chăm sóc da và trang điểm cao cấp. Chỉ duy nhất trong tháng này!</p>
                <a href="./products.html" class="cta-button">MUA SẮM NGAY</a>
            </div>
        </section>

        <section class="category-showcase">
            <h3>🛒 Danh Mục Nổi Bật</h3>
            <div class="categories">
                <a href="./products.html#skincare" class="category-card">
                    <img src="https://via.placeholder.com/150/f0f0f0?text=CHAM+SOC+DA" alt="Chăm Sóc Da">
                    <p>Chăm Sóc Da</p>
                </a>
                <a href="./products.html#makeup" class="category-card">
                    <img src="https://via.placeholder.com/150/f0f0f0?text=TRANG+DIEM" alt="Trang Điểm">
                    <p>Trang Điểm</p>
                </a>
                <a href="./products.html#bodycare" class="category-card">
                    <img src="https://via.placeholder.com/150/f0f0f0?text=CHAM+SOC+CO+THE" alt="Chăm Sóc Cơ Thể">
                    <p>Chăm Sóc Cơ Thể</p>
                </a>
                <a href="./products.html#newarrival" class="category-card">
                    <img src="https://via.placeholder.com/150/f0f0f0?text=HANG+MOI+VE" alt="Hàng Mới Về">
                    <p>Hàng Mới Về</p>
                </a>
            </div>
        </section>

        <section class="product-list">
            <h3>✨ Sản Phẩm Bán Chạy Nhất</h3>
            <div class="products-grid">
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Serum+Vitamin+C" alt="Serum Vitamin C">
                    <h4>Serum Phục Hồi Vitamin C</h4>
                    <p class="product-price">750.000đ</p>
                    <p class="product-old-price">1.500.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Serum Vitamin C', 750000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Kem+Duong+Am" alt="Kem Dưỡng Ẩm">
                    <h4>Kem Dưỡng Ẩm Chuyên Sâu Hyaluronic</h4>
                    <p class="product-price">490.000đ</p>
                    <p class="product-old-price">980.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Kem Dưỡng Ẩm HA', 490000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Kem+Chong+Nang" alt="Kem Chống Nắng">
                    <h4>Kem Chống Nắng SPF 50+</h4>
                    <p class="product-price">325.000đ</p>
                    <p class="product-old-price">650.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Kem Chống Nắng', 325000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Sua+Rua+Mat" alt="Sữa Rửa Mặt">
                    <h4>Sữa Rửa Mặt Tạo Bọt Chiết Xuất Hoa Hồng</h4>
                    <p class="product-price">180.000đ</p>
                    <p class="product-old-price">360.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Sữa Rửa Mặt', 180000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Son+Moi" alt="Son Môi">
                    <h4>Son Môi Lì Dạng Kem Màu Đỏ Ruby</h4>
                    <p class="product-price">250.000đ</p>
                    <p class="product-old-price">500.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Son Môi Đỏ Ruby', 250000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Phan+Nuoc" alt="Phấn Nước">
                    <h4>Phấn Nước Kiềm Dầu Cushion</h4>
                    <p class="product-price">399.000đ</p>
                    <p class="product-old-price">798.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Phấn Nước Cushion', 399000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Tinh+Chat+Duon" alt="Tinh Chất Dưỡng">
                    <h4>Tinh Chất Dưỡng Tóc Argan Oil</h4>
                    <p class="product-price">450.000đ</p>
                    <p class="product-old-price">900.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Tinh Chất Dưỡng Tóc', 450000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Tay+Da+Chet" alt="Tẩy Da Chết">
                    <h4>Tẩy Da Chết Cơ Thể Hạt Đào</h4>
                    <p class="product-price">150.000đ</p>
                    <p class="product-old-price">300.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Tẩy Da Chết Đào', 150000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Mat+Na+Ng" alt="Mặt Nạ Ngủ">
                    <h4>Mặt Nạ Ngủ Cấp Nước B5</h4>
                    <p class="product-price">280.000đ</p>
                    <p class="product-old-price">560.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Mặt Nạ Ngủ B5', 280000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Xi+Khoa+Trang" alt="Xịt Khóa Trang Điểm">
                    <h4>Xịt Khoá Trang Điểm Lâu Trôi</h4>
                    <p class="product-price">200.000đ</p>
                    <p class="product-old-price">400.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Xịt Khoá Makeup', 200000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Ke+Mat" alt="Kẻ Mắt Nước">
                    <h4>Kẻ Mắt Nước Không Lem Waterproof</h4>
                    <p class="product-price">120.000đ</p>
                    <p class="product-old-price">240.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Kẻ Mắt Nước', 120000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Sua+Tam+Huong" alt="Sữa Tắm Hương">
                    <h4>Sữa Tắm Hương Nước Hoa Pháp</h4>
                    <p class="product-price">190.000đ</p>
                    <p class="product-old-price">380.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Sữa Tắm Hương Hoa', 190000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Lotion+Trang" alt="Lotion Trắng Da">
                    <h4>Lotion Dưỡng Thể Trắng Da Vitamin E</h4>
                    <p class="product-price">300.000đ</p>
                    <p class="product-old-price">600.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Lotion Trắng Da', 300000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Kem+Mat+Chong" alt="Kem Mắt">
                    <h4>Kem Mắt Chống Lão Hóa Retinol</h4>
                    <p class="product-price">550.000đ</p>
                    <p class="product-old-price">1.100.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Kem Mắt Retinol', 550000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
                <div class="product-card">
                    <img src="https://via.placeholder.com/300x300/FADADD/000000?text=Toner+Can+Bang" alt="Toner">
                    <h4>Toner Cân Bằng pH Không Cồn</h4>
                    <p class="product-price">220.000đ</p>
                    <p class="product-old-price">440.000đ</p>
                    <button class="add-to-cart-btn" onclick="themVaoGio('Toner Cân Bằng', 220000)">
                        <i class="fas fa-cart-plus"></i> Thêm vào giỏ
                    </button>
                </div>
            </div>
            <div class="view-all-btn-container">
                <a href="./products.html" class="view-all-btn">XEM TẤT CẢ SẢN PHẨM</a>
            </div>
        </section>

        <section class="brand-intro">
            <h3>🛍️ Tại Sao Chọn Shop Chúng Tôi?</h3>
            <div class="intro-cards">
                <div class="intro-card">
                    <i class="fas fa-hand-holding-usd"></i>
                    <h4>Giá Tốt Nhất</h4>
                    <p>Cam kết giá cả cạnh tranh và nhiều chương trình ưu đãi hàng tháng.</p>
                </div>
                <div class="intro-card">
                    <i class="fas fa-certificate"></i>
                    <h4>Hàng Chính Hãng</h4>
                    <p>100% sản phẩm được nhập khẩu chính ngạch, có tem chống hàng giả.</p>
                </div>
                <div class="intro-card">
                    <i class="fas fa-shipping-fast"></i>
                    <h4>Giao Hàng Nhanh</h4>
                    <p>Giao hàng miễn phí cho đơn hàng trên 500k, giao siêu tốc trong 2h tại TP.HCM.</p>
                </div>
            </div>
        </section>
    </div>
 <?php
    include("./paritals/footer.php");
    ?>
    
    <script>
        const gioHang = [];

        function themVaoGio(tenSP, gia) {
            const sanPham = gioHang.find(sp => sp.ten === tenSP);
            if (sanPham) {
                sanPham.soluong += 1;
            } else {
                gioHang.push({ten: tenSP, gia: gia, soluong: 1});
            }
            hienThiGioHang();
        }

        function tangSoLuong(index) {
            gioHang[index].soluong += 1;
            hienThiGioHang();
        }

        function giamSoLuong(index) {
            if (gioHang[index].soluong > 1) {
                gioHang[index].soluong -= 1;
            } else {
                gioHang.splice(index, 1);
            }
            hienThiGioHang();
        }

        function xoaSanPham(index) {
            gioHang.splice(index, 1);
            hienThiGioHang();
        }

        function hienThiGioHang() {
            const tbody = document.getElementById('danhSachGioHang');
            const tong = document.getElementById('tongTien');
            tbody.innerHTML = '';
            let tongTien = 0;

            gioHang.forEach((sp, index) => {
                const thanhTien = sp.gia * sp.soluong;
                tongTien += thanhTien;
                tbody.innerHTML += `
                    <tr>
                        <td>${index+1}</td>
                        <td>${sp.ten}</td>
                        <td>${sp.gia.toLocaleString()}đ</td>
                        <td>
                            <button class="qty-btn" onclick="giamSoLuong(${index})">-</button>
                            ${sp.soluong}
                            <button class="qty-btn" onclick="tangSoLuong(${index})">+</button>
                        </td>
                        <td>${thanhTien.toLocaleString()}đ</td>
                        <td>
                            <button class="qty-btn delete-btn" onclick="xoaSanPham(${index})">Xóa</button>
                        </td>
                    </tr>
                `;
            });

            tong.innerHTML = `Tổng tiền: ${tongTien.toLocaleString()}đ`;
        }
    </script>
</body>
</html>