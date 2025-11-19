// FILE: dashboard_logic.js
// CHỨC NĂNG: Tải và hiển thị danh sách đơn hàng gần nhất qua AJAX

document.addEventListener('DOMContentLoaded', function() {
    
    function loadRecentOrders() {
        const tableBody = document.getElementById('ordersTableBody');

        // B1. KIỂM TRA BẮT BUỘC: Đảm bảo phần tử tồn tại
        if (!tableBody) {
            console.error('Lỗi: Không tìm thấy ordersTableBody. Kiểm tra lại ID trong admin_dashboard.php.');
            return;
        }

        // B2. Đặt trạng thái tải ban đầu
        tableBody.innerHTML = '<tr><td colspan="4">Đang tải dữ liệu đơn hàng...</td></tr>';
        
        fetch('lay_don_hang.php')
            .then(response => {
                if (!response.ok) {
                    throw new Error('Lỗi HTTP: Status ' + response.status);
                }
                return response.json(); 
            })
            .then(data => {
                // B3. Debugging: Xác nhận dữ liệu đã được nhận
                console.log('Dữ liệu Đơn Hàng đã nhận:', data); 
                
                if (!Array.isArray(data) || data.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="4">Không có đơn hàng nào gần đây.</td></tr>';
                    return;
                }

                let html = '';
                data.forEach(order => {
                    const price = order.tong_tien_format; 

                    let statusStyle = '';
                    if (order.trang_thai === 'Đã giao') {
                        statusStyle = 'background: #e8f5e9; color: #388e3c;';
                    } else if (order.trang_thai === 'Đang xử lý') {
                        statusStyle = 'background: #fff3e0; color: #f57f17;';
                    } else if (order.trang_thai === 'Đã hủy') {
                        statusStyle = 'background: #ffebee; color: #d32f2f;';
                    }

                    // B4. TẠO DÒNG HTML (Sử dụng <span> để styling cho đẹp hơn)
                    html += `
                        <tr>
                            <td>${order.id_don_hang}</td>
                            <td>${order.ngay_dat}</td>
                            <td>${price}</td>
                            <td style="text-align: center;">
                                <span style="display: block; padding: 5px; border-radius: 5px; font-weight: bold; ${statusStyle}">${order.trang_thai}</span>
                            </td>
                        </tr>
                    `;
                });
                
                // B5. CHÈN HTML VÀO BẢNG
                tableBody.innerHTML = html;
            })
            .catch(error => {
                console.error('LỖI CHUNG KHI TẢI ĐƠN HÀNG:', error);
                tableBody.innerHTML = '<tr><td colspan="4">Lỗi: Không thể tải dữ liệu. Vui lòng kiểm tra Console (F12).</td></tr>';
            });
    } 

    loadRecentOrders(); 
});