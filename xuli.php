<?php
     if (session_status() == PHP_SESSION_NONE) {
         session_start();
     }
     include 'admin/php/conn.php';
     if(isset($_POST['dang_ky']))
     {
        $tendangnhap = $_POST['tendangnhap'];
        $matkhau = $_POST['matkhau'];
        $xacminh_matkhau = $_POST['xacminh_matkhau'];
        $avata = "anh-den-ngau-012.jpg";
        //kiêm tra nhập thông tin
       if($tendangnhap == "" || $matkhau =="" || $xacminh_matkhau == "")
       {
                    $_SESSION['thongbao'] = array("status" => "error",
                    "text"  => "Yêu cầu nhập thông tin.",
                    "describe"  => "Thất bại"
                );
                    header('location:login.php');
                    exit;
       }

       if($matkhau != $xacminh_matkhau)
       {
                    $_SESSION['thongbao'] = array("status" => "error",
                    "text"  => "Mật khẩu không giống nhau, yêu cầu nhập lại.",
                    "describe"  => "Thất bại"
                );
                    header(header: 'location:login.php');
                    exit;
       }
       if(strlen($matkhau) < 8 || strlen($tendangnhap) < 8)
       {
                    $_SESSION['thongbao'] = array("status" => "error",
                    "text"  => "Tên đăng nhập hoặc Mật khẩu phải nhập hơn 8 ký tự",
                    "describe"  => "Thất bại"
                );
                    header(header: 'location:login.php');
                    exit;
       }
       if (strpos($tendangnhap, ' ') !== false) {
             
                $_SESSION['thongbao'] = array("status" => "error",
                "text"  => "Tên đăng nhập không chưa khoảng trắng !",
                "describe"  => "Thất bại"
            );
                header(header: 'location:login.php');
                exit;

       }
       $sql_ht = "SELECT * FROM `khach_hang` WHERE `ten_khachhang` = '$tendangnhap'";
                                        $result = mysqli_query($conn, $sql_ht);
                                        if (mysqli_num_rows($result) > 0) {
                                            // Nếu có tên đăng nhập trùng lặp, hiển thị thông báo lỗi
                                            $_SESSION['thongbao'] = array(
                                                "status" => "error",
                                                "text" => "Tên đăng nhập đã tồn tại.",
                                                "describe" => "Thất bại"
                                            );
                                            header('Location: login.php');
                                            exit;
                                        }
                                        
        $sql = "INSERT INTO `khach_hang`(`matkhau`, `avata`, `ten_khachhang`) VALUES ('$matkhau','$avata','$tendangnhap')";
         if(mysqli_query($conn, $sql))
         {
                                                $_SESSION['thongbao'] = array("status" => "success",
                                                "text"  => "Đăng ký thành Công.",
                                                "describe"  => "Thành công"
                                            );
                                            header(header: 'location:login_dangnhap.php');
                                            exit;
         }else
            {
                                            $_SESSION['thongbao'] = array("status" => "error",
                                            "text"  => "Lỗi hệ thống ! liên hệ admin",
                                            "describe"  => "Thất bại"  );
                                            header(header: 'location:login.php');
                                            exit;
            }    

           
            }
           
            if(isset($_GET['dang_xuat']))
            {
                session_unset();
                header('Location: index.php');
                    exit;
            }
            //update tên đăng nhập.
     if(isset($_POST['Update_ten']))
     {
        $ten = $_POST['tendangnhap'];
        $id = $_POST['id_khachhang'];
      //kiểm tra độ dài
        if( strlen($ten) < 8)
       {
                    $_SESSION['thongbao'] = array("status" => "error",
                    "text"  => "Tên đăng nhập  phải nhập hơn 8 ký tự",
                    "describe"  => "Thất bại"
                );
                  header(header: 'location:Updade.php?ten='.$id);
                    exit;
       }
       //kiểm tra rổng
       if($ten == "")
       {
                    $_SESSION['thongbao'] = array("status" => "error",
                    "text"  => "Yêu cầu nhập thông tin.",
                    "describe"  => "Thất bại"
                );
                header(header: 'location:Updade.php?ten='.$id);
                    exit;
       }
       if (strpos($ten, ' ') !== false) {
             
        $_SESSION['thongbao'] = array("status" => "error",
        "text"  => "Tên đăng nhập không chưa khoảng trắng !",
        "describe"  => "Thất bại"
    );
        header(header: 'location:Updade.php?ten='.$id);
        exit;

}
        $sql_t = "UPDATE `khach_hang` SET`ten_khachhang`='$ten' WHERE id_khachhang = '$id'";
        mysqli_query($conn,$sql_t);
         
        $_SESSION['thongbao'] = array("status" => "success",
        "text"  => "Update thành Công.",
        "describe"  => "Thành công"
            );
            header(header: 'location:caidat.php?caidat='.$id);
            exit;
     }

      //update tên đăng nhập.
      if(isset($_POST['Update_mk']))
      {
         $matkhau = $_POST['matkhau'];
         $id = $_POST['id_khachhang'];
       //kiểm tra độ dài
         if( strlen($matkhau) < 8)
        {
                     $_SESSION['thongbao'] = array("status" => "error",
                     "text"  => "Mật khẩu phải nhập hơn 8 ký tự",
                     "describe"  => "Thất bại"
                 );
                   header(header: 'location:Updade.php?mk='.$id);
                     exit;
        }
        
         $sql_t = "UPDATE `khach_hang` SET`matkhau`='$matkhau' WHERE id_khachhang = '$id'";
         mysqli_query($conn,$sql_t);
          
         $_SESSION['thongbao'] = array("status" => "success",
         "text"  => "Update thành Công.",
         "describe"  => "Thành công"
             );
             header(header: 'location:caidat.php?caidat='.$id);
             exit;
      }

      //update img
      if(isset($_POST['Update_img']))
      {
          $id = $_POST['id_khachhang'];
          $img_C = $_FILES['img'];
          $imageTmpPath = $img_C['tmp_name'];  
          $imageName = $img_C['name'];    
          
         
          $uniqueImageName = uniqid() . '_' . $imageName;
          
      
          $uploadDir = 'C:/xampp/htdocs/Elegance&Charm/admin/img/';
          $filePath = $uploadDir . $uniqueImageName;  
          
        
          if (file_exists($filePath)) {
              unlink($filePath); 
          }
          if (move_uploaded_file($imageTmpPath, $uploadDir . $imageName)) {
         $sql_t = "UPDATE `khach_hang` SET`avata`='$imageName' WHERE id_khachhang = '$id'";
         mysqli_query($conn,$sql_t);
          
         $_SESSION['thongbao'] = array("status" => "success",
         "text"  => "Update thành Công.",
         "describe"  => "Thành công"
             );
             header(header: 'location:caidat.php?caidat='.$id);
             exit;
      }
    }
    if(isset($_GET['xoa_giohang'])) {
        $id_giohang = $_GET['xoa_giohang'];
        
        // Fetch the customer ID
        $sql_l = "SELECT * FROM giohang WHERE id_donhang = '$id_giohang'";
        $result_l = mysqli_query($conn, $sql_l);
        if (!$result_l) {
            die('Query failed: ' . mysqli_error($conn)); // Check if the query fails
        }
        $row_l = mysqli_fetch_array($result_l);
        
        if ($row_l) {
            $id_khachhang_giohang = $row_l['id_khachhang'];
            
            // Delete the cart entry
            $sql = "DELETE FROM giohang WHERE id_donhang='$id_giohang'";
            if (!mysqli_query($conn, $sql)) {
                die('Delete query failed: ' . mysqli_error($conn)); // Check if the delete query fails
            }
            
            $_SESSION['thongbao'] = array(
                "status" => "success",
                "text" => "Đơn hàng đã được xóa thành công",
                "describe" => "Thành công"
            );
            
            // Redirect to the orders page
            header('Location: donhang_khachhang.php?xemdon=' . $id_khachhang_giohang);
            exit;
        }
    }
?>