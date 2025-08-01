<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'admin/php/conn.php';
if (isset($_GET['cong'])) {
    $id_sanpham = $_GET['cong'];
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
                    $_SESSION['thongbao'] = array(
                        "status" => "success",
                        "text" => "Đã tăng số lượng sản phẩm!",
                        "describe" => "Thành công"
                    );
                } else {
                    $_SESSION['thongbao'] = array(
                        "status" => "error",
                        "text" => "Số lượng sản phẩm vượt quá tồn kho! Tồn kho hiện tại: " . $soluong_tonkho,
                        "describe" => "Thất bại"
                    );
                }
            }
            $giohang_capnhat[] = $item;
        }
        $_SESSION['giohang'] = $giohang_capnhat;
    }
    header('Location: cart.php');
    exit;
}

if (isset($_GET['tru'])) {
    $id_sanpham = $_GET['tru'];

    // Kiểm tra nếu giỏ hàng tồn tại trong session
    if (isset($_SESSION['giohang'])) {
        $giohang = $_SESSION['giohang']; // Lấy giỏ hàng hiện tại từ session
        $giohang_capnhat = []; // Khởi tạo mảng giỏ hàng cập nhật

        // Duyệt qua giỏ hàng để tìm sản phẩm và trừ số lượng
        foreach ($giohang as $item) {
            if ($item['id_sanpham'] == $id_sanpham) {
                // Nếu sản phẩm đã có trong giỏ hàng, trừ số lượng
                if ($item['soluong_sanpham'] > 1) {
                    $item['soluong_sanpham']--; // Giảm số lượng sản phẩm xuống 1 nếu số lượng > 1
                    $_SESSION['thongbao'] = array(
                        "status" => "success",
                        "text" => "Đã giảm số lượng sản phẩm!",
                        "describe" => "Thành công"
                    );
                } else {
                    $_SESSION['thongbao'] = array(
                        "status" => "warning",
                        "text" => "Số lượng tối thiểu là 1. Sử dụng nút xóa để loại bỏ sản phẩm!",
                        "describe" => "Cảnh báo"
                    );
                }
            }
            // Thêm sản phẩm vào giỏ hàng cập nhật
            $giohang_capnhat[] = $item;
        }

        // Cập nhật lại giỏ hàng trong session
        $_SESSION['giohang'] = $giohang_capnhat;
    }

    // Chuyển hướng đến trang giỏ hàng
    header('Location: cart.php');
    exit;
}

// Xử lý khi click nút "Xóa" sản phẩm
if (isset($_GET['xoa'])) {
    $id_sanpham = $_GET['xoa'];

    if (isset($_SESSION['giohang'])) {
        $giohang = $_SESSION['giohang'];
        $giohang_capnhat = [];

        // Duyệt qua giỏ hàng để loại bỏ sản phẩm có id_sanpham tương ứng
        foreach ($giohang as $item) {
            if ($item['id_sanpham'] != $id_sanpham) {
                $giohang_capnhat[] = $item; // Giữ lại sản phẩm khác
            }
        }

        // Cập nhật giỏ hàng trong session
        $_SESSION['giohang'] = $giohang_capnhat;

        $_SESSION['thongbao'] = array(
            "status" => "success",
            "text" => "Đã xóa sản phẩm khỏi giỏ hàng!",
            "describe" => "Thành công"
        );
    }

    // Chuyển hướng đến trang giỏ hàng
    header('Location: cart.php');
    exit;
}

if (isset($_GET['id_giohang'])) {
    // Lấy ID sản phẩm từ URL
    $id_sanpham = $_GET['id_giohang'];
    // Lấy số lượng từ URL, mặc định là 1 nếu không có
    $soluong = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 1;

    // Truy vấn cơ sở dữ liệu để lấy thông tin sản phẩm
    $sql = "SELECT * FROM san_pham WHERE id_sanpham = '$id_sanpham'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_array($result); // Lấy thông tin sản phẩm từ cơ sở dữ liệu

    if ($row) {
        $soluong_tonkho = (int)$row['soluong_sanpham'];

        // Kiểm tra tồn kho
        if ($soluong_tonkho <= 0) {
            $_SESSION['thongbao'] = array(
                "status" => "error",
                "text" => "Sản phẩm đã hết hàng!",
                "describe" => "Thất bại"
            );
            header('Location: cart.php');
            exit;
        }
        // Kiểm tra giỏ hàng đã tồn tại trong session chưa
        if (isset($_SESSION['giohang'])) {
            $giohang = $_SESSION['giohang']; // Lấy giỏ hàng hiện tại từ session
            $giohang_capnhat = []; // Khởi tạo mảng giỏ hàng cập nhật

            // Kiểm tra xem sản phẩm đã có trong giỏ hàng chưa
            $found = false;
            foreach ($giohang as $item) {
                if ($item['id_sanpham'] == $id_sanpham) {
                    // Tính tổng số lượng sau khi cộng dồn
                    $soluong_moi = $item['soluong_sanpham'] + $soluong;

                    // Kiểm tra không vượt quá tồn kho
                    if ($soluong_moi > $soluong_tonkho) {
                        $_SESSION['thongbao'] = array(
                            "status" => "error",
                            "text" => "Số lượng sản phẩm vượt quá tồn kho! Tồn kho hiện tại: " . $soluong_tonkho,
                            "describe" => "Thất bại"
                        );
                        header('Location: cart.php');
                        exit;
                    }

                    // Nếu sản phẩm đã có trong giỏ hàng, cộng dồn số lượng
                    $giohang_capnhat[] = array(
                        "id_sanpham" => $id_sanpham,
                        "ten_sanpham" => $item['ten_sanpham'],
                        "hinhanh_sanpham" => $item['hinhanh_sanpham'],
                        "soluong_sanpham" => $soluong_moi,  // Cộng dồn số lượng
                        "gia_sanpham" => $item['gia_sanpham']
                    );
                    $found = true;
                } else {
                    // Nếu sản phẩm không có trong giỏ hàng, giữ nguyên các sản phẩm khác
                    $giohang_capnhat[] = $item;
                }
            }

            // Nếu sản phẩm chưa có trong giỏ hàng, thêm sản phẩm mới vào giỏ hàng
            if (!$found) {
                // Kiểm tra số lượng không vượt quá tồn kho cho sản phẩm mới
                if ($soluong > $soluong_tonkho) {
                    $_SESSION['thongbao'] = array(
                        "status" => "error",
                        "text" => "Số lượng sản phẩm vượt quá tồn kho! Tồn kho hiện tại: " . $soluong_tonkho,
                        "describe" => "Thất bại"
                    );
                    header('Location: cart.php');
                    exit;
                }

                $giohang_moi = array(
                    "id_sanpham" => $id_sanpham,
                    "ten_sanpham" => $row['ten_sanpham'],
                    "hinhanh_sanpham" => $row['hinhanhchinh_sanpham'],
                    "soluong_sanpham" => $soluong,
                    "gia_sanpham" => $row['gia_sanpham']
                );
                $giohang_capnhat[] = $giohang_moi;
            }

            // Cập nhật lại giỏ hàng trong session
            $_SESSION['giohang'] = $giohang_capnhat;
        } else {
            // Nếu giỏ hàng chưa tồn tại trong session, kiểm tra số lượng trước khi tạo mới
            if ($soluong > $soluong_tonkho) {
                $_SESSION['thongbao'] = array(
                    "status" => "error",
                    "text" => "Số lượng sản phẩm vượt quá tồn kho! Tồn kho hiện tại: " . $soluong_tonkho,
                    "describe" => "Thất bại"
                );
                header('Location: cart.php');
                exit;
            }

            // Tạo giỏ hàng mới với sản phẩm đầu tiên
            $giohang_moi = array(
                "id_sanpham" => $id_sanpham,
                "ten_sanpham" => $row['ten_sanpham'],
                "hinhanh_sanpham" => $row['hinhanhchinh_sanpham'],
                "soluong_sanpham" => $soluong,
                "gia_sanpham" => $row['gia_sanpham']
            );
            $_SESSION['giohang'] = array($giohang_moi);
        }

        // Thông báo thành công
        $_SESSION['thongbao'] = array(
            "status" => "success",
            "text" => "Đã thêm sản phẩm vào giỏ hàng thành công!",
            "describe" => "Thành công"
        );

        // Chuyển hướng đến trang giỏ hàng
        header('Location: cart.php');
        exit;
    } else {
        echo "Sản phẩm không tồn tại!";
    }
}

if(isset($_POST['dang_nhap']))
{   $tendangnhap = $_POST['tendangnhap'];
    $matkhau = $_POST['matkhau'];
    
    if($tendangnhap == "" || $matkhau =="")
{
        $_SESSION['thongbao'] = array("status" => "error",
        "text"  => "Yêu cầu nhập thông tin.",
        "describe"  => "Thất bại"
        );
        header('location:login_dangnhap.php');
        
        exit;
}
    
    $sql_ht = "SELECT * FROM `khach_hang` WHERE `ten_khachhang` = '$tendangnhap' AND matkhau = '$matkhau'";
    $result = mysqli_query($conn, $sql_ht);
    $row = mysqli_fetch_array($result);
    if (mysqli_num_rows($result) > 0) {
        header('Location: index.php');
        $_SESSION['thongbao'] = array(
            "status" => "success",
            "text" => "Đăng nhập thành công hãy trải nghiệm và đánh giá shop đi nào.",
            "describe" => "Thành công"
        );
        $_SESSION['id_khachhang'] = array("id_khachhang" =>$row['id_khachhang'],
                                            "ten_khachhang" =>$row["ten_khachhang"],
                                        ); 
        exit;
    }else{
               
        $_SESSION['thongbao'] = array(
            "status" => "error",
            "text" => "Tên đang nhập hoặc mật khẩu sai.",
            "describe" => "Thất bại"
        );
        header('Location: login_dangnhap.php');
        exit;
    }     
}


    


if (isset($_POST['thanhtoan'])) {
    $sdt = $_POST['sdt'];
    $diachi = $_POST['diachi'];
    $id_khachhang = $_POST['id_khachhang'];
    $phuongthuc = isset($_POST['phuongthuc']) ? $_POST['phuongthuc'] : '';
    $img_thanhtoan = '';
    // Nếu là chuyển khoản thì xử lý upload ảnh
    if ($phuongthuc == 'bank') {
        if (isset($_FILES['bankImage']) && $_FILES['bankImage']['error'] == 0) {
            $target_dir = "C:/xampp/htdocs/Elegance&Charm/admin/img/";
            if (!file_exists($target_dir)) {
                mkdir($target_dir, 0777, true);
            }
            $file_name = time() . '_' . basename($_FILES['bankImage']['name']);
            $target_file = $target_dir . $file_name;
            if (move_uploaded_file($_FILES['bankImage']['tmp_name'], $target_file)) {
                $img_thanhtoan = $file_name;
            }
        }
    }
    if($sdt =="" || $diachi==""){
        $_SESSION['thongbao'] = array(
            "status" => "error",
            "text" => "Yêu cầu nhập thông tin giao hàng.",
            "describe" => "Thất bại"
        );
        header('Location: cart.php');
        exit;
    }
    if (isset($_SESSION['giohang'])) {
        $tongtien = 0;
        foreach ($_SESSION['giohang'] as $item) {
            $thanhtien = $item['soluong_sanpham'] * $item['gia_sanpham'];  
            $tongtien += $thanhtien;
            date_default_timezone_set('Asia/Ho_Chi_Minh');
            $gio = date('H');
            $phut = date('i');
            $ngay_dathang = date('d/m/Y');
            $ngay_h = "$ngay_dathang  $gio: $phut";
            $ten_sanpham = $item['ten_sanpham'];
            $trang_thai = 'Đang chờ xử lý';
            $pt_thanhtoan_text = ($phuongthuc == 'cod') ? 'Thanh toán khi nhận hàng (COD)' : 'Chuyển khoản ngân hàng';
            $sql = "INSERT INTO `giohang` (`ten_sanpham`, `gia_sanpham`, `hinhanh_sanpham`, `soluong_sanpham`, `tongtien_sanpham`, `id_khachhang`, `sdt_khachhang`, `diachi`, `trang_thai`, `ngay_dathang`, `img_thanhtoan`, `Pt_ThanhToan`) VALUES ('" . $item['ten_sanpham'] . "', '" . $item['gia_sanpham'] . "', '" . $item['hinhanh_sanpham'] . "', '" . $item['soluong_sanpham'] . "', '" . $thanhtien . "', '$id_khachhang', '$sdt', '$diachi', '$trang_thai','$ngay_h', '$img_thanhtoan', '" . $pt_thanhtoan_text . "')";
            if (!mysqli_query($conn, $sql)) {
                $_SESSION['thongbao'] = array(
                    "status" => "error",
                    "text" => "Lỗi cơ sở dữ liệu ! liên hệ admin xử lí.",
                    "describe" => "Thất bại"
                );
                header('Location: login_dangnhap.php');
                exit;
            }
            // Trừ số lượng tồn kho
            $id_sanpham = $item['id_sanpham'];
            $sql_tonkho = "UPDATE san_pham SET soluong_sanpham = soluong_sanpham - " . (int)$item['soluong_sanpham'] . " WHERE id_sanpham = '$id_sanpham'";
            mysqli_query($conn, $sql_tonkho);
            // Nếu hết hàng thì cập nhật trạng thái sản phẩm
            $sql_check = "SELECT soluong_sanpham FROM san_pham WHERE id_sanpham = '$id_sanpham'";
            $result_check = mysqli_query($conn, $sql_check);
            $row_check = mysqli_fetch_array($result_check);
            if ($row_check && (int)$row_check['soluong_sanpham'] <= 0) {
                mysqli_query($conn, "UPDATE san_pham SET trang_thai='Hết hàng' WHERE id_sanpham = '$id_sanpham'");
            }
        }

        // Xóa giỏ hàng sau khi thanh toán thành công
        unset($_SESSION['giohang']);

        $_SESSION['thongbao'] = array(
            "status" => "success",
            "text" => "Thanh toán thành công! Đơn hàng của bạn đang được xử lý.",
            "describe" => "Thành công"
        );
        header('Location: thankyou.php');
        exit;
    }
}

   



?>
