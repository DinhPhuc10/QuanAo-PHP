<!doctype html>
<html lang="en">

<?php include 'head.php'; ?>

<body>

    <?php include 'thongbao.php'; ?>
    <?php include 'top.php'; ?>
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1 class="mb-4 text-white">Thông tin tài khoản</h1>
                        <p class="mb-5 text-white-50">Vui lòng cập nhật thông tin của bạn để chúng tôi có thể phục vụ bạn tốt hơn.</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="images/couch.png" class="img-fluid position-relative" style="top: -110px; height: 435px; object-fit: contain;" alt="Account Info Hero Image">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="untree_co-section pt-5 pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-9 col-lg-7">
                    <div class="card shadow-lg border-0 rounded-4 p-4 p-md-5 bg-light">
                        <div class="card-body">
                            <h2 class="fw-bold text-center mb-5 text-dark">Thông tin tài khoản của bạn</h2>

                            <?php
                            // Ensure $conn is available from head.php or another included file
                            // For demonstration, let's assume $conn is connected.
                            // If this page is accessed directly, make sure 'caidat' parameter exists
                            if (isset($_GET['caidat'])) {
                                $id_khachhang = $_GET['caidat'];
                                $sql = "SELECT * FROM khach_hang WHERE id_khachhang = '$id_khachhang'";
                                $result = mysqli_query($conn, $sql);
                                $row = mysqli_fetch_assoc($result);

                                if ($row) { // Check if a user was found
                            ?>
                                    <div class="list-group list-group-flush border-bottom mb-4">
                                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                            <div>
                                                <strong class="text-secondary me-2">Tên Đăng nhập:</strong>
                                                <span class="text-dark fw-bold"><?php echo htmlspecialchars($row['ten_khachhang']); ?></span>
                                            </div>
                                            <a href="Updade.php?ten=<?php echo htmlspecialchars($row['id_khachhang']); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3" title="Chỉnh sửa tên đăng nhập">
                                                <i class="fa-solid fa-pen me-1"></i> Sửa
                                            </a>
                                        </div>

                                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                            <div>
                                                <strong class="text-secondary me-2">Mật khẩu:</strong>
                                                <span class="text-dark fw-bold">********</span> </div>
                                            <a href="Updade.php?mk=<?php echo htmlspecialchars($row['id_khachhang']); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3" title="Chỉnh sửa mật khẩu">
                                                <i class="fa-solid fa-pen me-1"></i> Sửa
                                            </a>
                                        </div>

                                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                                            <div>
                                                <strong class="text-secondary me-2">Avatar:</strong>
                                                <?php if (!empty($row['avata'])) { ?>
                                                    <img src="admin/img/<?php echo htmlspecialchars($row['avata']); ?>" class="img-fluid rounded-circle ms-2" style="width: 60px; height: 60px; object-fit: cover;" alt="User Avatar">
                                                <?php } else { ?>
                                                    <span class="text-muted">Chưa có avatar</span>
                                                <?php } ?>
                                            </div>
                                            <a href="Updade.php?img=<?php echo htmlspecialchars($row['id_khachhang']); ?>" class="btn btn-outline-primary btn-sm rounded-pill px-3" title="Chỉnh sửa avatar">
                                                <i class="fa-solid fa-pen me-1"></i> Sửa
                                            </a>
                                        </div>
                                    </div>
                                <?php
                                } else {
                                ?>
                                    <div class="alert alert-warning text-center" role="alert">
                                        Không tìm thấy thông tin tài khoản.
                                    </div>
                                <?php
                                }
                            } else {
                                // Handle case where 'caidat' parameter is not set, e.g., redirect or show a message
                                ?>
                                <div class="alert alert-info text-center" role="alert">
                                    Vui lòng chọn tài khoản để xem thông tin.
                                </div>
                            <?php
                            }
                            ?>

                            <div class="text-center mt-5">
                                <a href="index.php" class="btn btn-primary px-4 py-2 rounded-pill">
                                    <i class="fa-solid fa-home me-2"></i> Về trang chủ
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js" integrity="sha512-..." crossorigin="anonymous"></script>

</body>

</html>