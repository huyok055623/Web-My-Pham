<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']);
$userName = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : '';
$userRole = isset($_SESSION['role']) ? $_SESSION['role'] : '';
?>
<header>🌸 Shop Mỹ Phẩm Cao Cấp 🌸</header>

    <nav class="navbar">
        <ul class="nav-links">
            <li><a href="#">Trang Chủ</a></li>
            <li><a href="./products.php">Sản Phẩm</a></li>
            <li><a href="#">Giới Thiệu</a></li>
            <li><a href="#">Liên Hệ</a></li>
        </ul>
        <div class="nav-account">
        <a href="cart.html" class="cart-icon"><i class="fas fa-shopping-cart"></i> Giỏ Hàng</a>
        
        <?php if ($isLoggedIn): ?>
            <div class="user-menu">
                <button class="user-btn"><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($userName); ?></button>
                <div class="dropdown-menu">
                    <a href="#" class="dropdown-item">Tài Khoản của Tôi</a>
                    <?php if ($userRole === 'admin'): ?>
                        <a href="./dashboard/admin.php" class="dropdown-item">Quản Lý Admin</a>
                    <?php endif; ?>
                    <a href="#" class="dropdown-item logout-btn">Đăng Xuất</a>
                </div>
            </div>
        <?php else: ?>
            <a href="./auth/login.php"><i class="fas fa-user-circle"></i> Đăng Nhập</a>
        <?php endif; ?>
    </div>
    </nav>

<style>
.user-menu {
    position: relative;
    display: inline-block;
}

.user-btn {
    background: none;
    border: none;
    color: inherit;
    cursor: pointer;
    font-size: 1em;
    padding: 5px 10px;
    border-radius: 4px;
    transition: background 0.3s;
}

.user-btn:hover {
    background: rgba(0, 0, 0, 0.1);
}

.dropdown-menu {
    display: none;
    position: absolute;
    right: 0;
    background: white;
    min-width: 180px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border-radius: 4px;
    z-index: 1000;
    top: 100%;
}

.dropdown-menu.show {
    display: block;
}

.dropdown-item {
    display: block;
    padding: 10px 15px;
    color: #333;
    text-decoration: none;
    transition: background 0.2s;
    border: none;
    width: 100%;
    text-align: left;
    cursor: pointer;
    background: none;
}

.dropdown-item:hover {
    background: #f0f0f0;
}

.dropdown-item.logout-btn {
    border-top: 1px solid #eee;
    color: #d9534f;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const userBtn = document.querySelector('.user-btn');
    const dropdownMenu = document.querySelector('.dropdown-menu');
    const logoutBtn = document.querySelector('.logout-btn');
    
    if (!userBtn || !dropdownMenu) return;
    
    // Toggle dropdown
    userBtn.addEventListener('click', function(e) {
        e.preventDefault();
        dropdownMenu.classList.toggle('show');
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.user-menu')) {
            dropdownMenu.classList.remove('show');
        }
    });
    
    // Logout handler
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            fetch('../controller/AuthController.php?action=logout', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' }
            }).then(r => r.json()).then(data => {
                if (data.success) {
                    window.location.href = '../index.php';
                }
            }).catch(err => console.error(err));
        });
    }
});
</script>
