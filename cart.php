<!doctype html>
<html lang="en">
<?php include 'head.php'; ?>

<body>

    <?php include 'top.php'; ?>
    <?php include 'thongbao.php'; ?>
    <div class="hero">
        <div class="container">
            <div class="row justify-content-between align-items-center">
                <div class="col-lg-5">
                    <div class="intro-excerpt">
                        <h1 class="mb-4 text-white">Giỏ Hàng Của Bạn</h1>
                        <p class="mb-5 text-white-50">Kiểm tra lại các sản phẩm yêu thích và tiến hành thanh toán!</p>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="hero-img-wrap">
                        <img src="images/couch.png" class="img-fluid position-relative" style="top: -110px; height: 435px; object-fit: contain;" alt="Hero Image">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="untree_co-section before-footer-section">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="card shadow-lg rounded-4 p-lg-5 p-4 mb-5" style="background:#f8f9fa;">
                        <form method="post" action="giohang_xuli.php" enctype="multipart/form-data">
                            <div class="table-responsive mb-4">
                                <table class="table align-middle table-bordered table-hover bg-white rounded-3 w-100">
                                    <thead class="table-light">
                                        <tr class="text-center">
                                            <th class="product-thumbnail py-3">Ảnh</th>
                                            <th class="product-name py-3">Tên Sản Phẩm</th>
                                            <th class="product-price py-3">Giá</th>
                                            <th class="product-quantity py-3">Số lượng</th>
                                            <th class="product-total py-3">Thành Tiền</th>
                                            <th class="product-remove py-3">Xóa</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $tongtien = 0;
                                        if (isset($_SESSION['giohang']) && !empty($_SESSION['giohang'])) { // Check if giohang is not empty
                                            $giohang = $_SESSION['giohang'];
                                            foreach ($giohang as $item) {
                                                $thanhtien = $item['soluong_sanpham'] * $item['gia_sanpham'];
                                                $tongtien += $thanhtien;

                                                // Lấy thông tin tồn kho từ database
                                                $sql_tonkho = "SELECT soluong_sanpham FROM san_pham WHERE id_sanpham = '{$item['id_sanpham']}'";
                                                $result_tonkho = mysqli_query($conn, $sql_tonkho);
                                                $row_tonkho = mysqli_fetch_array($result_tonkho);
                                                $soluong_tonkho = $row_tonkho ? (int)$row_tonkho['soluong_sanpham'] : 0;
                                        ?>
                                                <tr>
                                                    <td class="product-thumbnail text-center py-3">
                                                        <img src="admin/img/<?php echo $item['hinhanh_sanpham']; ?>" class="img-fluid rounded" style="max-width:80px; max-height:80px; object-fit:cover;" alt="<?php echo $item['ten_sanpham']; ?>">
                                                    </td>
                                                    <td class="product-name py-3">
                                                        <h2 class="h5 text-black mb-1"><?php echo $item['ten_sanpham'] ?></h2>
                                                        <small class="text-muted">
                                                            Tồn kho:
                                                            <span class="<?php echo $soluong_tonkho > 0 ? 'text-success' : 'text-danger'; ?> fw-bold">
                                                                <?php echo $soluong_tonkho; ?> sản phẩm
                                                            </span>
                                                        </small>
                                                    </td>
                                                    <td class="product-price py-3"><?php echo number_format($item['gia_sanpham'], 0, ',', '.') . " VNĐ" ?></td>
                                                    <td class="product-quantity py-3">
                                                        <div class="input-group d-flex align-items-center justify-content-center" style="max-width: 140px; margin: auto;">
                                                            <div class="input-group-prepend">
                                                                <button type="button" class="btn btn-outline-dark decrease-btn <?php echo $item['soluong_sanpham'] <= 1 ? 'disabled' : ''; ?>"
                                                                        data-product-id="<?php echo $item['id_sanpham']; ?>"
                                                                        data-current-quantity="<?php echo $item['soluong_sanpham']; ?>"
                                                                        <?php echo $item['soluong_sanpham'] <= 1 ? 'disabled' : ''; ?>>
                                                                   &minus;
                                                                </button>
                                                            </div>
                                                            <input type="text" class="form-control text-center quantity-amount"
                                                                   id="quantity-<?php echo $item['id_sanpham']; ?>"
                                                                   value="<?php echo $item['soluong_sanpham'] ?>" readonly aria-label="Quantity">
                                                            <div class="input-group-append">
                                                                <button type="button" class="btn btn-outline-dark increase-btn <?php echo $item['soluong_sanpham'] >= $soluong_tonkho ? 'disabled' : ''; ?>"
                                                                        data-product-id="<?php echo $item['id_sanpham']; ?>"
                                                                        data-current-quantity="<?php echo $item['soluong_sanpham']; ?>"
                                                                        data-stock-limit="<?php echo $soluong_tonkho; ?>"
                                                                        <?php echo $item['soluong_sanpham'] >= $soluong_tonkho ? 'disabled' : ''; ?>>
                                                                   &plus;
                                                                </button>
                                                            </div>
                                                        </div>
                                                        <div id="warning-<?php echo $item['id_sanpham']; ?>">
                                                            <?php if ($item['soluong_sanpham'] >= $soluong_tonkho): ?>
                                                                <small class="text-warning d-block text-center mt-1">
                                                                    <i class="fas fa-exclamation-triangle"></i> Đã đạt tối đa
                                                                </small>
                                                            <?php endif; ?>
                                                        </div>
                                                    </td>
                                                    <td class="product-total py-3">
                                                        <span class="total-price text-dark fw-bold" id="total-<?php echo $item['id_sanpham']; ?>"><?php echo number_format($thanhtien, 0, ',', '.') . " VNĐ" ?></span>
                                                    </td>
                                                    <td class="product-remove py-3">
                                                        <a href="giohang_xuli.php?xoa=<?php echo $item['id_sanpham'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này khỏi giỏ hàng?');">X</a>
                                                    </td>
                                                </tr>
                                            <?php
                                            }
                                        } else {
                                            ?>
                                            <tr>
                                                <td colspan="6" class="text-center py-5">
                                                    <div class="empty-cart-message">
                                                        <i class="fas fa-shopping-cart text-muted mb-4" style="font-size: 4rem; opacity: 0.3;"></i>
                                                        <h4 class="text-muted fw-normal mb-3">Giỏ hàng của bạn đang trống!</h4>
                                                        <p class="lead text-muted mb-4">Hãy khám phá cửa hàng và thêm những sản phẩm nội thất yêu thích vào giỏ hàng nhé.</p>
                                                        <div class="d-flex justify-content-center gap-3">
                                                            <a href="index.php" class="btn btn-primary">
                                                                <i class="fas fa-home me-2"></i>Về trang chủ
                                                            </a>
                                                            <a href="shop.php" class="btn btn-outline-primary">
                                                                <i class="fas fa-shopping-bag me-2"></i>Xem sản phẩm
                                                            </a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </form>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4 mb-md-0">
                            <a class="btn btn-outline-dark px-4 py-2" href="index.php">
                                <i class="fa fa-arrow-left me-2"></i> Tiếp tục mua sắm
                            </a>
                        </div>
                        <div class="col-md-6">
                            <div class="row">
                                <div class="9">
                                    <div class="p-4 bg-light rounded-4 shadow-sm">
                                        <div class="row">
                                            <div class="col-12 text-right border-bottom pb-3 mb-4">
                                                <h3 class="text-black h4 text-uppercase fw-bold">Tổng Đơn Hàng</h3>
                                            </div>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col-md-6">
                                                <span class="text-black fw-bold">Tổng tiền</span>
                                            </div>
                                            <div class="col-md-6 text-end">
                                                <strong class="text-primary fs-4" id="cart-total"><?php echo number_format($tongtien, 0, ',', '.') . " VNĐ" ?></strong>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-12">
                                                <?php
                                                if (isset($_SESSION['id_khachhang'])) {
                                                ?>
                                                    <form action="giohang_xuli.php" method="POST" enctype="multipart/form-data">
                                                        <div class="mb-3">
                                                            <label for="sdt" class="form-label fw-bold">Số Điện thoại:</label>
                                                            <input type="number" class="form-control" id="sdt" placeholder="Nhập số điện thoại..." name="sdt" required>
                                                            <input type="hidden" name="id_khachhang" value="<?php echo $_SESSION['id_khachhang']['id_khachhang'] ?>">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="diachi" class="form-label fw-bold">Địa chỉ giao hàng:</label>
                                                            <input type="text" class="form-control" id="diachi" name="diachi" placeholder="Số nhà, đường, ấp/khu phố, phường/xã, quận/huyện, tỉnh..." required>
                                                        </div>

                                                        <div class="mb-4 p-3 rounded shadow-sm bg-white border">
                                                            <label class="form-label fw-bold mb-3" style="font-size:1.1rem;">
                                                                <i class="bi bi-credit-card-2-front-fill text-primary me-2"></i> Phương thức thanh toán:
                                                            </label>
                                                            <div class="d-flex flex-column flex-md-row gap-3">
                                                                <div class="form-check p-3 rounded border flex-grow-1" style="transition:box-shadow .2s;">
                                                                    <input class="form-check-input" type="radio" name="phuongthuc" id="cod" value="cod" checked>
                                                                    <label class="form-check-label d-flex align-items-center" for="cod">
                                                                        <i class="bi bi-truck text-success me-2 fs-5"></i> <span class="fw-bold">Thanh toán khi nhận hàng (COD)</span>
                                                                        <div class="small text-muted ms-auto">Nhận hàng rồi mới trả tiền</div>
                                                                    </label>
                                                                </div>
                                                                <div class="form-check p-3 rounded border flex-grow-1" style="transition:box-shadow .2s;">
                                                                    <input class="form-check-input" type="radio" name="phuongthuc" id="bank" value="bank">
                                                                    <label class="form-check-label d-flex align-items-center" for="bank">
                                                                        <i class="bi bi-bank text-info me-2 fs-5"></i> <span class="fw-bold">Chuyển khoản ngân hàng</span>
                                                                        <div class="small text-muted ms-auto">Chuyển khoản trước khi giao hàng</div>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div id="bank-info" class="mb-4 p-4 rounded shadow-sm bg-light border border-info" style="display:none;">
                                                            <div class="d-flex align-items-center mb-3">
                                                                <i class="bi bi-info-circle-fill text-info me-2" style="font-size:1.5rem;"></i>
                                                                <strong class="text-info fs-5">Thông tin chuyển khoản</strong>
                                                            </div>
                                                            <ul class="list-unstyled mb-0 ms-4">
                                                                <li class="mb-2"><strong>Ngân hàng:</strong> <span class="text-dark">Vietcombank</span></li>
                                                                <li class="mb-2"><strong>Số tài khoản:</strong> <span class="text-dark">9978294905</span></li>
                                                                <li class="mb-2"><strong>Chủ tài khoản:</strong> <span class="text-dark">Vũ Đình Phúc</span></li>
                                                                <li class="mb-2"><strong>Nội dung:</strong> <span class="text-dark">SĐT của bạn và giờ chuyển khoản</span></li>
                                                            </ul>
                                                            <div class="mt-4">
                                                                <label class="form-label fw-bold" for="bankImage">
                                                                    <i class="bi bi-image text-secondary me-2"></i> Ảnh xác nhận chuyển khoản
                                                                </label>
                                                                <input type="file" class="form-control" name="bankImage" id="bankImage" accept="image/*">
                                                                <div class="form-text text-muted mt-2">Vui lòng tải lên ảnh chụp màn hình chuyển khoản thành công để xác minh đơn hàng.</div>
                                                            </div>
                                                        </div>

                                                        <button type="submit" class="btn btn-success btn-lg w-100 py-3 fw-bold shadow-sm" name="thanhtoan" onclick="return confirmPayment()">Thanh toán đơn hàng</button>
                                                    </form>
                                                <?php
                                                } else {
                                                ?>
                                                    <a class="btn btn-outline-primary btn-lg w-100 py-3 fw-bold" href="login_dangnhap.php">Đăng nhập để đặt hàng</a>
                                                <?php
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php' ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const radioButtons = document.querySelectorAll('input[name="phuongthuc"]');
            const bankInfoDiv = document.getElementById('bank-info');

            function toggleBankInfo() {
                bankInfoDiv.style.display = document.getElementById('bank').checked ? 'block' : 'none';
            }

            radioButtons.forEach(function(el) {
                el.addEventListener('change', toggleBankInfo);
            });

            // Initial check in case "bank" is pre-selected or page reloads
            toggleBankInfo();
        });
    </script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <script>
    // Hàm format số tiền
    function formatCurrency(amount) {
        return new Intl.NumberFormat('vi-VN').format(amount) + ' VNĐ';
    }

    // Hàm hiển thị thông báo
    function showNotification(message, type = 'success') {
        // Tạo thông báo toast
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed`;
        toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(toast);

        // Tự động ẩn sau 3 giây
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 3000);
    }

    // Xử lý tăng số lượng
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('increase-btn')) {
            e.preventDefault();

            const button = e.target;
            const productId = button.getAttribute('data-product-id');
            const currentQuantity = parseInt(button.getAttribute('data-current-quantity'));
            const stockLimit = parseInt(button.getAttribute('data-stock-limit'));

            // Kiểm tra giới hạn tồn kho
            if (currentQuantity >= stockLimit) {
                showNotification('Số lượng sản phẩm đã đạt tối đa tồn kho!', 'error');
                return;
            }

            // Disable button và hiển thị loading
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

            // Gửi AJAX request
            fetch('ajax_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=increase&id_sanpham=${productId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Cập nhật số lượng
                    document.getElementById(`quantity-${productId}`).value = data.new_quantity;

                    // Cập nhật tổng tiền sản phẩm
                    document.getElementById(`total-${productId}`).textContent = formatCurrency(data.new_total);

                    // Cập nhật tổng tiền giỏ hàng
                    document.getElementById('cart-total').textContent = formatCurrency(data.cart_total);

                    // Cập nhật data attributes
                    button.setAttribute('data-current-quantity', data.new_quantity);
                    document.querySelector(`.decrease-btn[data-product-id="${productId}"]`).setAttribute('data-current-quantity', data.new_quantity);

                    // Kiểm tra và cập nhật trạng thái nút
                    if (data.new_quantity >= data.stock_limit) {
                        button.disabled = true;
                        button.classList.add('disabled');
                        document.getElementById(`warning-${productId}`).innerHTML = `
                            <small class="text-warning d-block text-center mt-1">
                                <i class="fas fa-exclamation-triangle"></i> Đã đạt tối đa
                            </small>
                        `;
                    }

                    // Enable nút giảm nếu số lượng > 1
                    const decreaseBtn = document.querySelector(`.decrease-btn[data-product-id="${productId}"]`);
                    if (data.new_quantity > 1) {
                        decreaseBtn.disabled = false;
                        decreaseBtn.classList.remove('disabled');
                    }

                    showNotification(data.message, 'success');
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Có lỗi xảy ra, vui lòng thử lại!', 'error');
            })
            .finally(() => {
                // Restore button
                button.disabled = false;
                button.innerHTML = '&plus;';
            });
        }
    });

    // Xử lý giảm số lượng
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('decrease-btn')) {
            e.preventDefault();

            const button = e.target;
            const productId = button.getAttribute('data-product-id');
            const currentQuantity = parseInt(button.getAttribute('data-current-quantity'));

            // Kiểm tra số lượng tối thiểu
            if (currentQuantity <= 1) {
                showNotification('Số lượng tối thiểu là 1. Sử dụng nút xóa để loại bỏ sản phẩm!', 'error');
                return;
            }

            // Disable button và hiển thị loading
            button.disabled = true;
            button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

            // Gửi AJAX request
            fetch('ajax_cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=decrease&id_sanpham=${productId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Cập nhật số lượng
                    document.getElementById(`quantity-${productId}`).value = data.new_quantity;

                    // Cập nhật tổng tiền sản phẩm
                    document.getElementById(`total-${productId}`).textContent = formatCurrency(data.new_total);

                    // Cập nhật tổng tiền giỏ hàng
                    document.getElementById('cart-total').textContent = formatCurrency(data.cart_total);

                    // Cập nhật data attributes
                    button.setAttribute('data-current-quantity', data.new_quantity);
                    document.querySelector(`.increase-btn[data-product-id="${productId}"]`).setAttribute('data-current-quantity', data.new_quantity);

                    // Kiểm tra và cập nhật trạng thái nút
                    if (data.new_quantity <= 1) {
                        button.disabled = true;
                        button.classList.add('disabled');
                    }

                    // Enable nút tăng và ẩn warning
                    const increaseBtn = document.querySelector(`.increase-btn[data-product-id="${productId}"]`);
                    increaseBtn.disabled = false;
                    increaseBtn.classList.remove('disabled');
                    document.getElementById(`warning-${productId}`).innerHTML = '';

                    showNotification(data.message, 'success');
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Có lỗi xảy ra, vui lòng thử lại!', 'error');
            })
            .finally(() => {
                // Restore button
                button.disabled = false;
                button.innerHTML = '&minus;';
            });
        }
    });

    // Xác nhận thanh toán
    function confirmPayment() {
        const cartItems = document.querySelectorAll('tbody tr');
        let hasItems = false;

        // Kiểm tra xem có sản phẩm trong giỏ hàng không
        cartItems.forEach(row => {
            if (!row.querySelector('.empty-cart-message')) {
                hasItems = true;
            }
        });

        if (!hasItems) {
            showNotification('Giỏ hàng của bạn đang trống!', 'error');
            return false;
        }

        // Kiểm tra thông tin bắt buộc
        const sdt = document.querySelector('input[name="sdt"]');
        const diachi = document.querySelector('input[name="diachi"]');
        const phuongthuc = document.querySelector('input[name="phuongthuc"]:checked');

        if (!sdt || !sdt.value.trim()) {
            showNotification('Vui lòng nhập số điện thoại!', 'error');
            sdt.focus();
            return false;
        }

        if (!diachi || !diachi.value.trim()) {
            showNotification('Vui lòng nhập địa chỉ giao hàng!', 'error');
            diachi.focus();
            return false;
        }

        if (!phuongthuc) {
            showNotification('Vui lòng chọn phương thức thanh toán!', 'error');
            return false;
        }

        // Kiểm tra ảnh chuyển khoản nếu chọn thanh toán chuyển khoản
        if (phuongthuc.value === 'bank') {
            const bankImage = document.querySelector('input[name="bankImage"]');
            if (!bankImage || !bankImage.files.length) {
                showNotification('Vui lòng tải lên ảnh xác nhận chuyển khoản!', 'error');
                bankImage.focus();
                return false;
            }
        }

        // Xác nhận cuối cùng
        return confirm('Bạn có chắc chắn muốn thanh toán đơn hàng này không?');
    }
    </script>

    <style>
    .btn.disabled {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }

    .quantity-amount {
        font-weight: 600;
        border: none !important;
        box-shadow: none !important;
        background-color: #f8f9fa;
    }

    .input-group .btn {
        border-radius: 0;
        font-weight: 600;
        transition: all 0.3s ease;
        min-width: 40px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .input-group .btn:hover:not(.disabled):not(:disabled) {
        background-color: #343a40;
        color: white;
        transform: scale(1.05);
    }

    .input-group .btn:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        background-color: #e9ecef;
        border-color: #dee2e6;
        color: #6c757d;
    }

    .product-thumbnail img {
        transition: transform 0.3s ease;
    }

    .product-thumbnail img:hover {
        transform: scale(1.1);
    }

    .table tbody tr {
        transition: background-color 0.3s ease;
    }

    .table tbody tr:hover {
        background-color: #f8f9fa !important;
    }

    .text-warning {
        font-size: 0.75rem;
        font-weight: 600;
    }

    /* Loading spinner animation */
    .fa-spinner {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Toast notification styles */
    .alert.position-fixed {
        animation: slideInRight 0.3s ease-out;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    /* Button loading state */
    .btn .fa-spinner {
        font-size: 0.8rem;
    }

    /* Improved input group styling */
    .input-group {
        border: 1px solid #dee2e6;
        border-radius: 0.375rem;
        overflow: hidden;
    }

    .input-group .form-control {
        border: none;
        border-radius: 0;
    }

    .input-group .btn {
        border: none;
        border-radius: 0;
    }

    .input-group .btn:first-child {
        border-right: 1px solid #dee2e6;
    }

    .input-group .btn:last-child {
        border-left: 1px solid #dee2e6;
    }

    /* Empty cart styling */
    .empty-cart-message {
        padding: 3rem 2rem;
    }

    .empty-cart-message .fas {
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    .gap-3 {
        gap: 1rem !important;
    }
    </style>

    </body>

</html>