<!doctype html>
<html lang="en">

<?php include 'head.php';?>

<body>

    <?php include 'thongbao.php';?>
    <?php include 'top.php';?>
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1 class="mb-3">Đơn hàng của bạn</h1>
                        <p class="mb-4">Theo dõi chi tiết các đơn hàng của bạn tại đây. Chúng tôi luôn sẵn lòng hỗ trợ bạn trong suốt quá trình mua sắm!</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="images/couch.png" class="img-fluid" alt="Order Tracking Illustration">
                    </div>
                </div>
            </div>
        </div>
    </div>
    ---

    <div class="untree_co-section">
        <div class="container">
            <div class="block">
                <div class="row justify-content-center"> <div class="col-lg-12">
                        <h2 class="fw-bold mb-4 text-center">Chi tiết các đơn hàng</h2>
                        <div class="table-responsive"> <table class="table table-bordered table-hover align-middle text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col" class="text-center">ID</th>
                                        <th scope="col" class="text-center">Hình ảnh</th>
                                        <th scope="col" class="text-center">Tên sản phẩm</th>
                                        <th scope="col" class="text-center">Giá</th>
                                        <th scope="col" class="text-center">Số lượng</th>
                                        <th scope="col" class="text-center">SĐT</th>
                                        <th scope="col" class="text-center">Địa chỉ</th>
                                        <th scope="col" class="text-center">Ngày đặt</th>
                                        <th scope="col" class="text-center">Trạng thái</th>
                                        <th scope="col" class="text-center">Hủy</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Ensure your database connection ($conn) is available.
                                    // If not, you might need to include your connection file, e.g., include 'config/database.php';
                                    
                                    if (isset($_GET['xemdon'])) {
                                        // Sanitize input to prevent SQL injection
                                        $id_khachhang = mysqli_real_escape_string($conn, $_GET['xemdon']);

                                        $sql = "SELECT * FROM giohang, khach_hang
                                                WHERE giohang.id_khachhang = khach_hang.id_khachhang
                                                AND giohang.id_khachhang = '$id_khachhang'
                                                ORDER BY ngay_dathang DESC"; // Order by date for better viewing
                                        $result = mysqli_query($conn, $sql);

                                        if (mysqli_num_rows($result) > 0) {
                                            $i = 0;
                                            while ($row = mysqli_fetch_assoc($result)) {
                                                $i++;
                                                ?>
                                                <tr>
                                                    <th scope="row"><?php echo $i; ?></th>
                                                    <td>
                                                        <img src="admin/img/<?php echo htmlspecialchars($row['hinhanh_sanpham']); ?>" class="img-fluid rounded" style="max-width: 80px; height: auto;" alt="<?php echo htmlspecialchars($row['ten_sanpham']); ?>">
                                                    </td>
                                                    <td><?php echo htmlspecialchars($row['ten_sanpham']); ?></td>
                                                    <td><?php echo number_format($row['gia_sanpham'], 0, ',', '.'); ?> VND</td>
                                                    <td><?php echo htmlspecialchars($row['soluong_sanpham']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['sdt_khachhang']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['diachi']); ?></td>
                                                    <td><?php echo htmlspecialchars($row['ngay_dathang']); ?></td>                                                    <td>
                                                        <?php
                                                            $status_class = '';
                                                            if ($row['trang_thai'] == 'Đang chờ xử lý') {
                                                                $status_class = 'bg-warning text-dark';
                                                            } elseif ($row['trang_thai'] == 'Đã giao hàng') {
                                                                $status_class = 'bg-success';
                                                            } elseif ($row['trang_thai'] == 'Đã hủy') {
                                                                $status_class = 'bg-danger';
                                                            } else {
                                                                $status_class = 'bg-info'; // Default for other statuses
                                                            }
                                                        ?>
                                                        <span class="badge <?php echo $status_class; ?>">
                                                            <?php echo htmlspecialchars($row['trang_thai']); ?>
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        // Cho phép xóa nếu trạng thái là "Đang chờ xử lý" hoặc "Đã giao hàng"
                                                        if ($row['trang_thai'] == 'Đang chờ xử lý' || $row['trang_thai'] == 'Đã giao hàng') {
                                                        ?>
                                                            <a href="xuli.php?xoa_giohang=<?php echo htmlspecialchars($row['id_donhang']); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Bạn có chắc muốn xóa đơn hàng này không?');" title="Xóa đơn hàng">
                                                                <i class="fas fa-trash-alt me-1"></i> Xóa
                                                            </a>
                                                        <?php
                                                        } else {
                                                            echo '<span class="text-muted">Không khả dụng</span>';
                                                        }
                                                        ?>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        } else {
                                            echo '<tr><td colspan="10" class="text-center py-4 text-muted">Bạn chưa có đơn hàng nào.</td></tr>';
                                        }
                                        mysqli_free_result($result); // Free result set
                                    } else {
                                        echo '<tr><td colspan="10" class="text-center py-4 text-muted">Vui lòng đăng nhập để xem đơn hàng của bạn.</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    ---

    <?php include 'footer.php';?>
    <script src="https://kit.fontawesome.com/YOUR_KIT_CODE.js" crossorigin="anonymous"></script>
    </body>

</html>