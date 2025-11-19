<?php
// model/user.php
// Class để xử lý tương tác bảng `nguoi_dung`

class User {
    // Đăng ký user mới
    // $conn: mysqli connection
    public static function register($conn, $ten, $email, $mat_khau) {
        // Kiểm tra email đã tồn tại
        $sql = "SELECT id_nguoi_dung FROM nguoi_dung WHERE email = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        if (!$stmt) return array('success'=>false,'message'=>'Prepare failed');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $stmt->close();
            return array('success'=>false,'message'=>'Email đã được sử dụng');
        }
        $stmt->close();

        // Chèn user mới (mặc định vai_tro = 'user')
        $insert = "INSERT INTO nguoi_dung (ten_nguoi_dung, email, mat_khau, vai_tro) VALUES (?, ?, ?, 'user')";
        $stmt = $conn->prepare($insert);
        if (!$stmt) return array('success'=>false,'message'=>'Prepare failed insert');
        $stmt->bind_param('sss', $ten, $email, $mat_khau);
        $ok = $stmt->execute();
        if (!$ok) {
            $err = $stmt->error;
            $stmt->close();
            return array('success'=>false,'message'=>'Lỗi khi tạo tài khoản: '.$err);
        }
        $newId = $stmt->insert_id;
        $stmt->close();

        return array('success'=>true,'message'=>'Đăng ký thành công','user_id'=>$newId);
    }

    // Đăng nhập: trả về user row nếu đúng, null nếu sai
    public static function login($conn, $email, $mat_khau) {
        $sql = "SELECT id_nguoi_dung, ten_nguoi_dung, email, mat_khau, vai_tro FROM nguoi_dung WHERE email = ? LIMIT 1";
        $stmt = $conn->prepare($sql);
        if (!$stmt) return null;
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if (!$res) { $stmt->close(); return null; }
        $user = $res->fetch_assoc();
        $stmt->close();

        if (!$user) return null;

        // Trong db hiện tại mật khẩu lưu dạng plain-text, so sánh trực tiếp
        if ($user['mat_khau'] === $mat_khau) {
            // Trả về thông tin cần thiết
            return array(
                'id' => $user['id_nguoi_dung'],
                'name' => $user['ten_nguoi_dung'],
                'email' => $user['email'],
                'role' => $user['vai_tro']
            );
        }

        return null;
    }
}

?>
