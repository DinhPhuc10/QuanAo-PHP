<html>
      <?php include 'head.php';?>
    <body>
    <?php include 'top.php';?>
	<div class="hero">
				<div class="container">
					<div class="row justify-content-between">
						<div class="col-lg-5">
							<div class="intro-excerpt">
								<h1>Giới thiệu</h1>
								<p class="mb-4">"Không chỉ bán nội thất – chúng tôi trao gửi cảm hứng cho tổ ấm của bạn."</p>
								
							</div>
						</div>
						<div class="col-lg-7">
							<div class="hero-img-wrap">
								<img src="images/couch.png" class="img-fluid">
							</div>
						</div>
					</div>
				</div>
			</div>
    <?php include 'gioithieu.php';?>

    <!-- Contact Section -->
    <div class="untree_co-section" id="contact-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h2 class="section-title">Liên hệ với chúng tôi</h2>
                    <p class="lead text-muted">Hãy để lại tin nhắn, chúng tôi sẽ phản hồi sớm nhất có thể</p>
                </div>
            </div>

            <div class="row">
                <!-- Thông tin liên hệ -->
                <div class="col-lg-4 mb-5">
                    <div class="contact-info">
                        <h4 class="mb-4">Thông tin liên hệ</h4>

                        <div class="contact-item mb-3">
                            <div class="d-flex align-items-center">
                                <div class="contact-icon me-3">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Địa chỉ</h6>
                                    <p class="text-muted mb-0">02 Phạm Quý Thích, Quận Tân Phú, TP.HCM</p>
                                </div>
                            </div>
                        </div>

                        <div class="contact-item mb-3">
                            <div class="d-flex align-items-center">
                                <div class="contact-icon me-3">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Điện thoại</h6>
                                    <p class="text-muted mb-0">0978294905</p>
                                </div>
                            </div>
                        </div>

                        <div class="contact-item mb-3">
                            <div class="d-flex align-items-center">
                                <div class="contact-icon me-3">
                                    <i class="fas fa-envelope"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Email</h6>
                                    <p class="text-muted mb-0">elegance&charm@gmail.com</p>
                                </div>
                            </div>
                        </div>

                        <div class="contact-item mb-3">
                            <div class="d-flex align-items-center">
                                <div class="contact-icon me-3">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Giờ làm việc</h6>
                                    <p class="text-muted mb-0">T2 - T7: 8:00 - 18:00<br>Chủ nhật: 9:00 - 17:00</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form liên hệ -->
                <div class="col-lg-8">
                    <div class="contact-form">
                        <form method="POST" action="contact_handler.php" class="needs-validation" novalidate>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="ho_ten" class="form-label">Họ và tên <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="ho_ten" name="ho_ten" required>
                                    <div class="invalid-feedback">
                                        Vui lòng nhập họ tên
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="email" name="email" required>
                                    <div class="invalid-feedback">
                                        Vui lòng nhập email hợp lệ
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="so_dien_thoai" class="form-label">Số điện thoại</label>
                                    <input type="tel" class="form-control" id="so_dien_thoai" name="so_dien_thoai"
                                           pattern="[0-9]{10,11}" placeholder="0123456789">
                                    <div class="invalid-feedback">
                                        Số điện thoại không hợp lệ
                                    </div>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="chu_de" class="form-label">Chủ đề <span class="text-danger">*</span></label>
                                    <select class="form-select" id="chu_de" name="chu_de" required>
                                        <option value="">Chọn chủ đề</option>
                                        <option value="Tư vấn sản phẩm">Tư vấn sản phẩm</option>
                                        <option value="Hỗ trợ kỹ thuật">Hỗ trợ kỹ thuật</option>
                                        <option value="Khiếu nại">Khiếu nại</option>
                                        <option value="Góp ý">Góp ý</option>
                                        <option value="Khác">Khác</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        Vui lòng chọn chủ đề
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="noi_dung" class="form-label">Nội dung tin nhắn <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="noi_dung" name="noi_dung" rows="5"
                                          placeholder="Nhập nội dung tin nhắn của bạn..." required></textarea>
                                <div class="invalid-feedback">
                                    Vui lòng nhập nội dung tin nhắn
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit" name="gui_lien_he" class="btn btn-primary btn-lg px-5">
                                    <i class="fas fa-paper-plane me-2"></i>Gửi tin nhắn
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Phần tra cứu phản hồi từ admin -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="fas fa-search me-2"></i>Tra cứu phản hồi từ admin
                            </h5>
                        </div>
                        <div class="card-body">
                            <p class="text-muted mb-4">Nhập email để xem phản hồi từ admin về các tin nhắn bạn đã gửi trước đó</p>

                            <form method="POST" action="" class="mb-4">
                                <div class="row">
                                    <div class="col-md-8">
                                        <input type="email" class="form-control" name="search_email"
                                               placeholder="Nhập email của bạn..." required
                                               value="<?php echo isset($_POST['search_email']) ? htmlspecialchars($_POST['search_email']) : ''; ?>">
                                    </div>
                                    <div class="col-md-4">
                                        <button type="submit" name="tra_cuu_phan_hoi" class="btn btn-success w-100">
                                            <i class="fas fa-search me-2"></i>Tra cứu
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <?php
                            // Xử lý tra cứu phản hồi
                            if (isset($_POST['tra_cuu_phan_hoi']) && !empty($_POST['search_email'])) {
                                include 'admin/php/conn.php';

                                $search_email = mysqli_real_escape_string($conn, $_POST['search_email']);
                                $sql = "SELECT * FROM lien_he WHERE email = '$search_email' AND (trang_thai = 'da_tra_loi' OR ghi_chu_admin IS NOT NULL) ORDER BY ngay_gui DESC";
                                $result = mysqli_query($conn, $sql);

                                if ($result && mysqli_num_rows($result) > 0) {
                                    echo '<div class="alert alert-success">';
                                    echo '<i class="fas fa-check-circle me-2"></i>Tìm thấy ' . mysqli_num_rows($result) . ' phản hồi từ admin';
                                    echo '</div>';

                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo '<div class="card mb-3 border-left-success">';
                                        echo '<div class="card-body">';
                                        echo '<div class="row">';
                                        echo '<div class="col-md-8">';
                                        echo '<h6 class="card-title text-primary">' . htmlspecialchars($row['chu_de']) . '</h6>';
                                        echo '<p class="text-muted small mb-2">Gửi lúc: ' . date('d/m/Y H:i', strtotime($row['ngay_gui'])) . '</p>';
                                        echo '<p class="card-text"><strong>Tin nhắn của bạn:</strong><br>' . nl2br(htmlspecialchars($row['noi_dung'])) . '</p>';

                                        if (!empty($row['ghi_chu_admin'])) {
                                            echo '<div class="alert alert-info mt-3">';
                                            echo '<h6 class="alert-heading"><i class="fas fa-reply me-2"></i>Phản hồi từ admin:</h6>';
                                            echo '<p class="mb-0">' . nl2br(htmlspecialchars($row['ghi_chu_admin'])) . '</p>';
                                            echo '</div>';
                                        }
                                        echo '</div>';
                                        echo '<div class="col-md-4 text-end">';

                                        $status_badges = array(
                                            'chua_doc' => '<span class="badge bg-warning">Chưa đọc</span>',
                                            'da_doc' => '<span class="badge bg-info">Đã đọc</span>',
                                            'da_tra_loi' => '<span class="badge bg-success">Đã trả lời</span>'
                                        );
                                        echo $status_badges[$row['trang_thai']];
                                        echo '</div>';
                                        echo '</div>';
                                        echo '</div>';
                                        echo '</div>';
                                    }
                                } else {
                                    echo '<div class="alert alert-warning">';
                                    echo '<i class="fas fa-exclamation-triangle me-2"></i>Không tìm thấy phản hồi nào từ admin cho email này.';
                                    echo '<br><small class="text-muted">Có thể admin chưa phản hồi hoặc email không chính xác.</small>';
                                    echo '</div>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php';?>

    <script>
    // Bootstrap form validation
    (function() {
        'use strict';
        window.addEventListener('load', function() {
            var forms = document.getElementsByClassName('needs-validation');
            var validation = Array.prototype.filter.call(forms, function(form) {
                form.addEventListener('submit', function(event) {
                    if (form.checkValidity() === false) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        }, false);
    })();

    // Smooth scroll to contact section if hash exists
    if (window.location.hash === '#contact-section') {
        setTimeout(function() {
            document.getElementById('contact-section').scrollIntoView({
                behavior: 'smooth'
            });
        }, 100);
    }
    </script>

    <style>
    /* Contact Section Styles */
    .untree_co-section {
        padding: 4rem 0;
    }

    .section-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2f2f2f;
        margin-bottom: 1rem;
    }

    .contact-info {
        background: white;
        padding: 2rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        height: fit-content;
    }

    .contact-item {
        padding: 1rem 0;
        border-bottom: 1px solid #f0f0f0;
    }

    .contact-item:last-child {
        border-bottom: none;
    }

    .contact-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #3b5d50, #2d4a3e);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .contact-form {
        background: white;
        padding: 2.5rem;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .form-label {
        font-weight: 600;
        color: #2f2f2f;
        margin-bottom: 0.5rem;
    }

    .form-control,
    .form-select {
        border: 2px solid #e9ecef;
        border-radius: 8px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
        font-size: 1rem;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #3b5d50;
        box-shadow: 0 0 0 0.2rem rgba(59, 93, 80, 0.25);
    }

    .btn-primary {
        background: linear-gradient(135deg, #3b5d50, #2d4a3e);
        border: none;
        border-radius: 25px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(59, 93, 80, 0.3);
    }

    .text-danger {
        color: #dc3545 !important;
    }

    .invalid-feedback {
        display: block;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875em;
        color: #dc3545;
    }

    .was-validated .form-control:invalid,
    .was-validated .form-select:invalid {
        border-color: #dc3545;
    }

    .was-validated .form-control:valid,
    .was-validated .form-select:valid {
        border-color: #28a745;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .contact-info,
        .contact-form {
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 2rem;
        }

        .contact-form {
            padding: 1.5rem;
        }
    }

    /* Animation */
    .contact-info,
    .contact-form {
        animation: fadeInUp 0.6s ease-out;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .contact-item:hover .contact-icon {
        transform: scale(1.1);
        transition: transform 0.3s ease;
    }

    /* CSS cho phần tra cứu phản hồi */
    .btn-success {
        background: linear-gradient(135deg, #28a745, #20c997);
        border: none;
        border-radius: 8px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .btn-success:hover {
        background: linear-gradient(135deg, #20c997, #17a2b8);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
    }

    .border-left-success {
        border-left: 4px solid #28a745 !important;
    }

    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .card-header {
        border-radius: 12px 12px 0 0 !important;
        border-bottom: none;
        padding: 1.25rem 1.5rem;
    }

    .alert {
        border: none;
        border-radius: 10px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.5rem;
    }

    .alert-success {
        background: linear-gradient(135deg, #d4edda, #c3e6cb);
        color: #155724;
        border-left: 4px solid #28a745;
    }

    .alert-warning {
        background: linear-gradient(135deg, #fff3cd, #ffeaa7);
        color: #856404;
        border-left: 4px solid #ffc107;
    }

    .alert-info {
        background: linear-gradient(135deg, #d1ecf1, #bee5eb);
        color: #0c5460;
        border-left: 4px solid #17a2b8;
    }

    .badge {
        font-size: 0.8rem;
        padding: 0.5rem 0.75rem;
        border-radius: 20px;
        font-weight: 600;
    }

    .text-primary {
        color: #3b5d50 !important;
    }

    .card-title {
        font-weight: 600;
        margin-bottom: 0.75rem;
    }

    .alert-heading {
        font-weight: 600;
        margin-bottom: 0.75rem;
        color: inherit;
    }
    </style>

    <?php if (isset($_SESSION['thongbao'])): ?>
    <script>
        swal({
            title: "<?php echo $_SESSION['thongbao']['describe']; ?>",
            text: "<?php echo $_SESSION['thongbao']['text']; ?>",
            icon: "<?php echo $_SESSION['thongbao']['status']; ?>",
            button: "OK",
        });
    </script>
    <?php unset($_SESSION['thongbao']); endif; ?>

    </body>
</html>