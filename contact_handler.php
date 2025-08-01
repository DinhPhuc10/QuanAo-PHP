<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'admin/php/conn.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['gui_lien_he'])) {
    // Lấy dữ liệu từ form
    $ho_ten = mysqli_real_escape_string($conn, trim($_POST['ho_ten']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $so_dien_thoai = mysqli_real_escape_string($conn, trim($_POST['so_dien_thoai']));
    $chu_de = mysqli_real_escape_string($conn, trim($_POST['chu_de']));
    $noi_dung = mysqli_real_escape_string($conn, trim($_POST['noi_dung']));
    
    // Validation
    $errors = array();
    
    if (empty($ho_ten)) {
        $errors[] = "Vui lòng nhập họ tên";
    }
    
    if (empty($email)) {
        $errors[] = "Vui lòng nhập email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ";
    }
    
    if (empty($chu_de)) {
        $errors[] = "Vui lòng nhập chủ đề";
    }
    
    if (empty($noi_dung)) {
        $errors[] = "Vui lòng nhập nội dung tin nhắn";
    }
    
    // Kiểm tra số điện thoại (nếu có)
    if (!empty($so_dien_thoai) && !preg_match('/^[0-9]{10,11}$/', $so_dien_thoai)) {
        $errors[] = "Số điện thoại không hợp lệ";
    }
    
    if (empty($errors)) {
        // Lưu vào database
        $sql = "INSERT INTO lien_he (ho_ten, email, so_dien_thoai, chu_de, noi_dung) 
                VALUES ('$ho_ten', '$email', '$so_dien_thoai', '$chu_de', '$noi_dung')";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['thongbao'] = array(
                "status" => "success",
                "text" => "Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi trong thời gian sớm nhất.",
                "describe" => "Thành công"
            );
        } else {
            $_SESSION['thongbao'] = array(
                "status" => "error",
                "text" => "Có lỗi xảy ra khi gửi tin nhắn. Vui lòng thử lại!",
                "describe" => "Thất bại"
            );
        }
    } else {
        $_SESSION['thongbao'] = array(
            "status" => "error",
            "text" => implode("<br>", $errors),
            "describe" => "Lỗi"
        );
    }
    
    // Redirect về trang about
    header('Location: about.php#contact-section');
    exit;
}
?>
