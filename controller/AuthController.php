<?php
// controller/AuthController.php
header('Content-Type: application/json; charset=utf-8');
session_start();

require_once __DIR__ . '/../db_connect.php';
require_once __DIR__ . '/../model/user.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = isset($_GET['action']) ? $_GET['action'] : (isset($_POST['action']) ? $_POST['action'] : null);

// Thêm helper để đọc JSON body
function getJsonBody() {
	$raw = file_get_contents('php://input');
	$data = json_decode($raw, true);
	return is_array($data) ? $data : array();
}

try {
	if ($method === 'POST') {
		$data = getJsonBody();
		if (empty($data)) {
			$data = $_POST;
		}

		if ($action === 'register' || (isset($data['action']) && $data['action']==='register')) {
			$ten = isset($data['name']) ? trim($data['name']) : (isset($data['ten']) ? trim($data['ten']) : '');
			$email = isset($data['email']) ? trim($data['email']) : '';
			$mat_khau = isset($data['password']) ? $data['password'] : '';

			if (!$ten || !$email || !$mat_khau) {
				echo json_encode(array('success'=>false,'message'=>'Vui lòng gửi đầy đủ tên, email và mật khẩu'));
				exit;
			}

			$res = User::register($conn, $ten, $email, $mat_khau);
			echo json_encode($res);
			exit;
		}

		if ($action === 'login' || (isset($data['action']) && $data['action']==='login')) {
			$email = isset($data['email']) ? trim($data['email']) : '';
			$mat_khau = isset($data['password']) ? $data['password'] : '';

			if (!$email || !$mat_khau) {
				echo json_encode(array('success'=>false,'message'=>'Email và mật khẩu là bắt buộc'));
				exit;
			}

		$user = User::login($conn, $email, $mat_khau);
		if ($user) {
			// Lưu session
			$_SESSION['user_id'] = $user['id'];
			$_SESSION['user_name'] = $user['name'];
			$_SESSION['role'] = $user['role'];

			// Chuyển hướng dựa theo role (relative path từ /auth/login.php)
			$redirect = ($user['role'] === 'admin') ? '../dashboard/admin.php' : '../index.php';
				echo json_encode(array('success'=>true,'message'=>'Đăng nhập thành công','role'=>$user['role'],'redirect'=>$redirect));
				exit;
			} else {
				echo json_encode(array('success'=>false,'message'=>'Email hoặc mật khẩu không đúng'));
				exit;
			}
		}

		if ($action === 'logout') {
			session_destroy();
			echo json_encode(array('success'=>true,'message'=>'Đăng xuất thành công'));
			exit;
		}
	}

	// Nếu không đúng method hoặc action
	echo json_encode(array('success'=>false,'message'=>'Yêu cầu không hợp lệ'));
} catch (Exception $e) {
	echo json_encode(array('success'=>false,'message'=>'Lỗi server: '.$e->getMessage()));
}

?>

