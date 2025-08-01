<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'admin/php/conn.php';

if (!isset($_GET['id_sanpham'])) {
    header('Location: shop.php');
    exit;
}

$id_sanpham = $_GET['id_sanpham'];
$sql = "SELECT sp.*, dm.ten_danhmuc FROM san_pham sp 
        JOIN danh_muc dm ON sp.ten_danhmuc = dm.id_danhmuc 
        WHERE sp.id_sanpham = '$id_sanpham'";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    header('Location: shop.php');
    exit;
}
?>

<html>
<?php include 'head.php';?>
<body>
<?php include 'top.php';?>

<!-- Breadcrumb -->


<!-- Hero Section -->
<?php include 'hero.php';?>

<!-- Product Detail Section -->
<div class="untree_co-section">
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="product-detail-img">
                    <img src="admin/img/<?php echo $product['hinhanhchinh_sanpham']; ?>" 
                         class="img-fluid rounded shadow-lg" alt="<?php echo $product['ten_sanpham']; ?>">
                </div>
            </div>
            <div class="col-md-6">
                <div class="product-detail-info">
                    <h2 class="mb-3"><?php echo $product['ten_sanpham']; ?></h2>
                    <p class="text-muted mb-2">Danh mục: <span class="fw-bold"><?php echo $product['ten_danhmuc']; ?></span></p>
                    
                    <div class="price-section mb-4">
                        <h3 class="text-primary fw-bold"><?php echo number_format($product['gia_sanpham'], 0, ',', '.'); ?> VNĐ</h3>
                    </div>

                    <div class="stock-info mb-4">
                        <?php if ((int)$product['soluong_sanpham'] > 0): ?>
                            <div class="d-flex align-items-center">
                                <span class="badge bg-success fs-6 me-3">Còn hàng</span>
                                <div class="stock-details">
                                    <small class="text-muted">Tồn kho: </small>
                                    <strong class="text-primary"><?php echo $product['soluong_sanpham']; ?> sản phẩm</strong>
                                </div>
                            </div>
                        <?php else: ?>
                            <span class="badge bg-danger fs-6">Hết hàng</span>
                        <?php endif; ?>
                    </div>

                    <div class="product-description mb-4">
                        <h5><i class="fas fa-info-circle me-2"></i>Mô tả sản phẩm</h5>
                        <p>Sản phẩm được chế tác từ vật liệu cao cấp, thiết kế tinh tế và sang trọng. 
                           Phù hợp cho không gian hiện đại, mang lại sự thoải mái và đẳng cấp cho ngôi nhà của bạn.</p>
                        
                        <div class="product-features mt-3">
                            <h6><i class="fas fa-star me-2"></i>Đặc điểm nổi bật:</h6>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>Chất liệu cao cấp, bền đẹp</li>
                                <li><i class="fas fa-check text-success me-2"></i>Thiết kế hiện đại, sang trọng</li>
                                <li><i class="fas fa-check text-success me-2"></i>Dễ dàng vệ sinh và bảo quản</li>
                                <li><i class="fas fa-check text-success me-2"></i>Bảo hành chính hãng</li>
                            </ul>
                        </div>
                    </div>

                    <div class="quantity-section mb-4">
                        <label class="form-label">Số lượng:</label>
                        <div class="input-group" style="width: 150px;">
                            <button class="btn btn-outline-secondary" type="button" onclick="decreaseQuantity()">-</button>
                            <input type="number" class="form-control text-center" id="quantity" value="1" min="1" max="<?php echo $product['soluong_sanpham']; ?>">
                            <button class="btn btn-outline-secondary" type="button" onclick="increaseQuantity()">+</button>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <?php if ((int)$product['soluong_sanpham'] > 0): ?>
                            <button class="btn btn-primary btn-lg me-3" onclick="addToCart(<?php echo $product['id_sanpham']; ?>)">
                                <i class="fas fa-shopping-cart me-2"></i>Thêm vào giỏ hàng
                            </button>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-lg me-3" disabled>
                                <i class="fas fa-times me-2"></i>Hết hàng
                            </button>
                        <?php endif; ?>
                        <a href="shop.php" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-arrow-left me-2"></i>Tiếp tục mua sắm
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Related Products Section -->
<div class="product-section before-footer-section">
    <div class="container">
        <div class="row">
            <div class="col-md-12 text-center mb-5">
                <h2 class="section-title">Sản phẩm liên quan</h2>
            </div>
        </div>
        <div class="row">
            <?php 
            $related_sql = "SELECT * FROM san_pham WHERE ten_danhmuc = '{$product['ten_danhmuc']}' 
                           AND id_sanpham != '$id_sanpham' AND soluong_sanpham > 0 LIMIT 4";
            $related_result = mysqli_query($conn, $related_sql);
            while($related = mysqli_fetch_assoc($related_result)): 
            ?>
            <div class="col-12 col-md-4 col-lg-3 mb-5">
                <a class="product-item" href="themchitiet.php?id_sanpham=<?php echo $related['id_sanpham']; ?>">
                    <img src="admin/img/<?php echo $related['hinhanhchinh_sanpham']; ?>" class="img-fluid product-thumbnail">
                    <h3 class="product-title"><?php echo $related['ten_sanpham']; ?></h3>
                    <strong class="product-price"><?php echo number_format($related['gia_sanpham'], 0, ',', '.'); ?> VNĐ</strong>
                    <span class="icon-cross">
                        <img src="images/cross.svg" class="img-fluid">
                    </span>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<?php include 'footer.php';?>

<script>
function increaseQuantity() {
    const input = document.getElementById('quantity');
    const max = parseInt(input.getAttribute('max'));
    if (parseInt(input.value) < max) {
        input.value = parseInt(input.value) + 1;
    }
}

function decreaseQuantity() {
    const input = document.getElementById('quantity');
    if (parseInt(input.value) > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

function addToCart(productId) {
    const quantity = parseInt(document.getElementById('quantity').value);
    const maxQuantity = parseInt(document.getElementById('quantity').getAttribute('max'));

    // Kiểm tra số lượng hợp lệ
    if (quantity <= 0) {
        alert('Số lượng phải lớn hơn 0!');
        return;
    }

    if (quantity > maxQuantity) {
        alert(`Số lượng không được vượt quá ${maxQuantity} sản phẩm!`);
        return;
    }

    // Hiển thị loading
    const button = event.target;
    const originalText = button.innerHTML;
    button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Đang thêm...';
    button.disabled = true;

    // Chuyển hướng với delay nhỏ để người dùng thấy loading
    setTimeout(() => {
        window.location.href = `giohang_xuli.php?id_giohang=${productId}&quantity=${quantity}`;
    }, 500);
}
</script>

<style>
.product-detail-img img {
    max-height: 500px;
    object-fit: cover;
    border-radius: 15px;
    transition: transform 0.3s ease;
}

.product-detail-img img:hover {
    transform: scale(1.05);
}

.product-detail-info {
    padding: 2rem;
    background: #f8f9fa;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.price-section {
    border-bottom: 2px solid #3b82f6;
    padding-bottom: 1rem;
    margin-bottom: 1.5rem;
}

.price-section h3 {
    color: #3b82f6;
    font-size: 2rem;
    font-weight: 700;
}

.quantity-section .input-group {
    border: 2px solid #e5e7eb;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.quantity-section .form-control {
    border: none;
    box-shadow: none;
    font-weight: 600;
    font-size: 1.1rem;
}

.quantity-section .btn {
    border: none;
    background: #f3f4f6;
    font-weight: 600;
    transition: background-color 0.3s ease;
}

.quantity-section .btn:hover {
    background: #e5e7eb;
}

.action-buttons {
    margin-top: 2rem;
}

.action-buttons .btn {
    border-radius: 10px;
    padding: 12px 24px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.action-buttons .btn-primary {
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    border: none;
    box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
}

.action-buttons .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
}

.action-buttons .btn-outline-primary {
    border: 2px solid #3b82f6;
    color: #3b82f6;
}

.action-buttons .btn-outline-primary:hover {
    background: #3b82f6;
    transform: translateY(-2px);
}

.badge {
    padding: 0.7rem 1.2rem;
    border-radius: 25px;
    font-size: 0.9rem;
    font-weight: 600;
}

.product-description {
    background: white;
    padding: 1.5rem;
    border-radius: 10px;
    border-left: 4px solid #3b82f6;
}

.stock-info .badge {
    font-size: 1rem;
}

.hero {
     color: white;
}

.section-title {
    color: #1f2937;
    font-weight: 700;
    position: relative;
}

.section-title::after {
    content: '';
    position: absolute;
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
    width: 60px;
    height: 3px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    border-radius: 2px;
}

.product-item {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 15px;
    overflow: hidden;
}

.product-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.breadcrumb {
    background: transparent;
    padding: 0;
    margin: 0;
}

.breadcrumb-item a {
    color: #6b7280;
    text-decoration: none;
    transition: color 0.3s ease;
}

.breadcrumb-item a:hover {
    color: #3b82f6;
}

.breadcrumb-item.active {
    color: #1f2937;
    font-weight: 600;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: "›";
    color: #9ca3af;
    font-weight: 600;
}

.product-features ul li {
    padding: 0.3rem 0;
    color: #4b5563;
}

.untree_co-section {
    padding: 4rem 0;
}
</style>

</body>
</html>
