<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'admin/php/conn.php';

// Set content type to JSON
header('Content-Type: application/json');

$response = array();

// Xử lý tăng số lượng
if (isset($_POST['action']) && $_POST['action'] == 'increase') {
    $id_sanpham = $_POST['id_sanpham'];
    
    if (isset($_SESSION['giohang'])) {
        $giohang = $_SESSION['giohang'];
        $giohang_capnhat = [];
        
        // Lấy số lượng tồn kho từ DB
        $sql = "SELECT soluong_sanpham FROM san_pham WHERE id_sanpham = '$id_sanpham'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_array($result);
        $soluong_tonkho = $row ? (int)$row['soluong_sanpham'] : 0;
        
        foreach ($giohang as $item) {
            if ($item['id_sanpham'] == $id_sanpham) {
                if ($item['soluong_sanpham'] < $soluong_tonkho) {
                    $item['soluong_sanpham']++;
                    $response['success'] = true;
                    $response['message'] = 'Đã tăng số lượng sản phẩm!';
                    $response['new_quantity'] = $item['soluong_sanpham'];
                    $response['new_total'] = $item['soluong_sanpham'] * $item['gia_sanpham'];
                    $response['stock_limit'] = $soluong_tonkho;
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Số lượng sản phẩm vượt quá tồn kho! Tồn kho hiện tại: ' . $soluong_tonkho;
                }
            }
            $giohang_capnhat[] = $item;
        }
        $_SESSION['giohang'] = $giohang_capnhat;
    }
}

// Xử lý giảm số lượng
if (isset($_POST['action']) && $_POST['action'] == 'decrease') {
    $id_sanpham = $_POST['id_sanpham'];
    
    if (isset($_SESSION['giohang'])) {
        $giohang = $_SESSION['giohang'];
        $giohang_capnhat = [];
        
        foreach ($giohang as $item) {
            if ($item['id_sanpham'] == $id_sanpham) {
                if ($item['soluong_sanpham'] > 1) {
                    $item['soluong_sanpham']--;
                    $response['success'] = true;
                    $response['message'] = 'Đã giảm số lượng sản phẩm!';
                    $response['new_quantity'] = $item['soluong_sanpham'];
                    $response['new_total'] = $item['soluong_sanpham'] * $item['gia_sanpham'];
                } else {
                    $response['success'] = false;
                    $response['message'] = 'Số lượng tối thiểu là 1. Sử dụng nút xóa để loại bỏ sản phẩm!';
                }
            }
            $giohang_capnhat[] = $item;
        }
        $_SESSION['giohang'] = $giohang_capnhat;
    }
}

// Tính tổng tiền giỏ hàng
if (isset($_SESSION['giohang'])) {
    $tongtien = 0;
    foreach ($_SESSION['giohang'] as $item) {
        $tongtien += $item['soluong_sanpham'] * $item['gia_sanpham'];
    }
    $response['cart_total'] = $tongtien;
}

echo json_encode($response);
?>
