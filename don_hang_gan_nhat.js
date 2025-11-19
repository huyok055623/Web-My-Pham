// FILE: dashboard_logic.js

document.addEventListener('DOMContentLoaded', function() {
    
    // Hàm tải và hiển thị danh sách đơn hàng gần nhất
    function loadRecentOrders() {
        const tableBody = document.getElementById('ordersTableBody');
        
        // Gửi yêu cầu AJAX đến file lay_don_hang.php
        fetch('lay_don_hang.php')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json(); // Phân tích phản hồi JSON
            })
            .then(data => {
                // Kiểm tra nếu không có đơn hàng
                if (data.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="4">Không có đơn hàng nào gần đây.</td></tr>';
                    return;
                }

                let html = '';
                data.forEach(order => {
                    // Định dạng màu sắc trạng thái (Tùy chọn)
                    let statusColor = '';
                    if (order.trang_thai === 'Đã giao') {
                        statusColor = 'background: #e8f5e9; color: #388e3c; font-weight: bold;';
                    } else if (order.trang_thai === 'Đang xử lý') {
                        statusColor = 'background: #fff3e0; color: #f57f17; font-weight: bold;';
                    } else if (order.trang_thai === 'Đã hủy') {
                        statusColor = 'background: #ffebee; color: #d32f2f; font-weight: bold;';
                    }

                    // Thêm dòng vào bảng
                    html += `
                        <tr>
                            <td>${order.id_don_hang}</td>
                            <td>${order.ngay_dat}</td>
                            <td>${order.tong_tien_format || (new Intl.NumberFormat('vi-VN').format(order.tong_tien) + ' VNĐ')}</td>
                            <td style="${statusColor}">${order.trang_thai}</td>
                        </tr>
                    `;
                });
                tableBody.innerHTML = html;
            })
            .catch(error => {
                console.error('Lỗi khi tải đơn hàng:', error);
                tableBody.innerHTML = '<tr><td colspan="4">Lỗi: Không thể tải dữ liệu đơn hàng.</td></tr>';
            });
    }

    loadRecentOrders(); 
});