<div class="product-section">
	<div class="container">
		<!-- Tiêu đề section -->
		<div class="row mb-4">
			<div class="col-12 text-center">
				<h2 class="section-title">Sản phẩm nội thất</h2>
				<p class="lead text-muted">Khám phá bộ sưu tập nội thất cao cấp của chúng tôi</p>
			</div>
		</div>

		<!-- Thanh tìm kiếm và bộ lọc -->
		<div class="row mb-4">
			<div class="col-12">
				<div class="search-filter-container">
					<form method="GET" action="" class="search-form">
						<div class="row g-3 align-items-end">
							<!-- Tìm kiếm theo tên -->
							<div class="col-md-4">
								<label class="form-label">Tìm kiếm sản phẩm</label>
								<div class="input-group">
									<input type="text" class="form-control" name="search"
										   placeholder="Nhập tên sản phẩm..."
										   value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
									<button class="btn btn-outline-primary" type="submit">
										<i class="fas fa-search"></i>
									</button>
								</div>
							</div>

							<!-- Lọc theo giá -->
							<div class="col-md-3">
								<label class="form-label">Sắp xếp theo giá</label>
								<select class="form-select" name="price_sort" onchange="this.form.submit()">
									<option value="">Chọn sắp xếp</option>
									<option value="asc" <?php echo (isset($_GET['price_sort']) && $_GET['price_sort'] == 'asc') ? 'selected' : ''; ?>>
										Giá thấp đến cao
									</option>
									<option value="desc" <?php echo (isset($_GET['price_sort']) && $_GET['price_sort'] == 'desc') ? 'selected' : ''; ?>>
										Giá cao đến thấp
									</option>
								</select>
							</div>

							<!-- Sắp xếp theo tên -->
							<div class="col-md-3">
								<label class="form-label">Sắp xếp theo tên</label>
								<select class="form-select" name="name_sort" onchange="this.form.submit()">
									<option value="">Chọn sắp xếp</option>
									<option value="asc" <?php echo (isset($_GET['name_sort']) && $_GET['name_sort'] == 'asc') ? 'selected' : ''; ?>>
										A đến Z
									</option>
									<option value="desc" <?php echo (isset($_GET['name_sort']) && $_GET['name_sort'] == 'desc') ? 'selected' : ''; ?>>
										Z đến A
									</option>
								</select>
							</div>

							<!-- Nút reset -->
							<div class="col-md-2">
								<a href="?" class="btn btn-outline-secondary w-100">
									<i class="fas fa-redo me-1"></i>Reset
								</a>
							</div>
						</div>

						<!-- Bộ lọc giá nâng cao -->
						<div class="row mt-3">
							<div class="col-md-6">
								<label class="form-label">Lọc theo khoảng giá</label>
								<div class="row g-2">
									<div class="col-6">
										<input type="number" class="form-control" name="min_price"
											   placeholder="Giá từ..."
											   value="<?php echo isset($_GET['min_price']) ? $_GET['min_price'] : ''; ?>">
									</div>
									<div class="col-6">
										<input type="number" class="form-control" name="max_price"
											   placeholder="Giá đến..."
											   value="<?php echo isset($_GET['max_price']) ? $_GET['max_price'] : ''; ?>">
									</div>
								</div>
							</div>
							<div class="col-md-3 d-flex align-items-end">
								<button type="submit" class="btn btn-primary">
									<i class="fas fa-filter me-2"></i>Lọc giá
								</button>
							</div>
							<div class="col-md-3 d-flex align-items-end">
								<small class="text-muted">
									<i class="fas fa-info-circle me-1"></i>
									Nhập khoảng giá để lọc sản phẩm
								</small>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>

		<!-- Hiển thị tất cả sản phẩm -->
		<div class="row" id="products-container">
			<?php
				// Xây dựng câu truy vấn SQL với điều kiện tìm kiếm và sắp xếp
				$sql = "SELECT * FROM san_pham WHERE soluong_sanpham > 0";

				// Tìm kiếm theo tên sản phẩm
				if (isset($_GET['search']) && !empty($_GET['search'])) {
					$search = mysqli_real_escape_string($conn, $_GET['search']);
					$sql .= " AND ten_sanpham LIKE '%$search%'";
				}

				// Lọc theo khoảng giá
				if (isset($_GET['min_price']) && !empty($_GET['min_price'])) {
					$min_price = (int)$_GET['min_price'];
					$sql .= " AND gia_sanpham >= $min_price";
				}

				if (isset($_GET['max_price']) && !empty($_GET['max_price'])) {
					$max_price = (int)$_GET['max_price'];
					$sql .= " AND gia_sanpham <= $max_price";
				}

				// Sắp xếp
				$orderBy = "ORDER BY id_sanpham DESC"; // Mặc định

				if (isset($_GET['price_sort']) && !empty($_GET['price_sort'])) {
					if ($_GET['price_sort'] == 'asc') {
						$orderBy = "ORDER BY gia_sanpham ASC";
					} elseif ($_GET['price_sort'] == 'desc') {
						$orderBy = "ORDER BY gia_sanpham DESC";
					}
				} elseif (isset($_GET['name_sort']) && !empty($_GET['name_sort'])) {
					if ($_GET['name_sort'] == 'asc') {
						$orderBy = "ORDER BY ten_sanpham ASC";
					} elseif ($_GET['name_sort'] == 'desc') {
						$orderBy = "ORDER BY ten_sanpham DESC";
					}
				}

				$sql .= " " . $orderBy;

				$result = mysqli_query($conn, $sql);
				$product_count = 0;
				while($row = mysqli_fetch_assoc($result)) {
					$product_count++;
			?>
				<div class="col-6 col-md-4 col-lg-3 mb-4">
					<div class="product-item-wrapper position-relative">
						<a class="product-item" href="themchitiet.php?id_sanpham=<?php echo $row['id_sanpham'];?>">
							<img src="admin/img/<?php echo $row['hinhanhchinh_sanpham']; ?>"
								 class="img-fluid product-thumbnail"
								 alt="<?php echo $row['ten_sanpham']; ?>"
								 loading="lazy">
							<h3 class="product-title"><?php echo $row['ten_sanpham']; ?></h3>
							<strong class="product-price"><?php echo number_format($row['gia_sanpham'], 0, ',', '.')." VND"; ?></strong>

							<span class="icon-cross">
								<img src="images/cross.svg" class="img-fluid">
							</span>
						</a>

						<!-- Badge số lượng tồn kho -->
						<div class="stock-badge">
							<small class="text-muted">Còn <?php echo $row['soluong_sanpham']; ?> sản phẩm</small>
						</div>
					</div>
				</div>
			<?php } ?>
		</div>

		<!-- Hiển thị thông tin kết quả -->
		<div class="row mt-3">
			<div class="col-12">
				<?php if ($product_count > 0): ?>
					<div class="search-results-info">
						<p class="text-muted mb-2">
							Hiển thị <strong><?php echo $product_count; ?></strong> sản phẩm
							<?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
								cho từ khóa "<strong><?php echo htmlspecialchars($_GET['search']); ?></strong>"
							<?php endif; ?>
							<?php if ((isset($_GET['min_price']) && !empty($_GET['min_price'])) || (isset($_GET['max_price']) && !empty($_GET['max_price']))): ?>
								trong khoảng giá
								<?php if (isset($_GET['min_price']) && !empty($_GET['min_price'])): ?>
									từ <strong><?php echo number_format($_GET['min_price'], 0, ',', '.'); ?> VND</strong>
								<?php endif; ?>
								<?php if (isset($_GET['max_price']) && !empty($_GET['max_price'])): ?>
									đến <strong><?php echo number_format($_GET['max_price'], 0, ',', '.'); ?> VND</strong>
								<?php endif; ?>
							<?php endif; ?>
						</p>

						<?php if (isset($_GET['price_sort']) && !empty($_GET['price_sort'])): ?>
							<small class="text-info">
								<i class="fas fa-sort-amount-<?php echo $_GET['price_sort'] == 'asc' ? 'up' : 'down'; ?>"></i>
								Đã sắp xếp theo giá <?php echo $_GET['price_sort'] == 'asc' ? 'thấp đến cao' : 'cao đến thấp'; ?>
							</small>
						<?php elseif (isset($_GET['name_sort']) && !empty($_GET['name_sort'])): ?>
							<small class="text-info">
								<i class="fas fa-sort-alpha-<?php echo $_GET['name_sort'] == 'asc' ? 'down' : 'up'; ?>"></i>
								Đã sắp xếp theo tên <?php echo $_GET['name_sort'] == 'asc' ? 'A-Z' : 'Z-A'; ?>
							</small>
						<?php endif; ?>
					</div>
				<?php else: ?>
					<div class="no-products text-center">
						<i class="fas fa-search text-muted mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
						<?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
							<h4 class="text-muted">Không tìm thấy sản phẩm nào</h4>
							<p class="text-muted">Không có sản phẩm nào phù hợp với từ khóa "<strong><?php echo htmlspecialchars($_GET['search']); ?></strong>"</p>
							<a href="?" class="btn btn-primary mt-2">
								<i class="fas fa-redo me-2"></i>Xem tất cả sản phẩm
							</a>
						<?php else: ?>
							<h4 class="text-muted">Hiện tại chưa có sản phẩm nào</h4>
							<p class="text-muted">Vui lòng quay lại sau!</p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<!-- Nút xem thêm -->
		<div class="row mt-4">
			<div class="col-12 text-center">
				<a href="shop.php" class="btn btn-primary btn-lg">
					<i class="fas fa-shopping-bag me-2"></i>Xem tất cả sản phẩm
				</a>
			</div>
		</div>
	</div>
</div>

<style>
.product-section {
	padding: 4rem 0;
}

.section-title {
	font-size: 2.5rem;
	font-weight: 700;
	color: #2f2f2f;
	margin-bottom: 1rem;
}

/* Search and Filter Styles */
.search-filter-container {
	background: white;
	padding: 2rem;
	border-radius: 15px;
	box-shadow: 0 2px 15px rgba(0,0,0,0.1);
	margin-bottom: 2rem;
}

.search-form .form-label {
	font-weight: 600;
	color: #2f2f2f;
	margin-bottom: 0.5rem;
}

.search-form .form-control,
.search-form .form-select {
	border: 2px solid #e9ecef;
	border-radius: 8px;
	padding: 0.75rem 1rem;
	transition: all 0.3s ease;
}

.search-form .form-control:focus,
.search-form .form-select:focus {
	border-color: #3b5d50;
	box-shadow: 0 0 0 0.2rem rgba(59, 93, 80, 0.25);
}

.search-form .btn {
	border-radius: 8px;
	padding: 0.75rem 1.5rem;
	font-weight: 600;
	transition: all 0.3s ease;
}

.search-form .btn-outline-primary {
	border-color: #3b5d50;
	color: #3b5d50;
}

.search-form .btn-outline-primary:hover {
	background-color: #3b5d50;
	border-color: #3b5d50;
}

.search-form .btn-outline-secondary:hover {
	transform: translateY(-2px);
}

.search-results-info {
	background: #f8f9fa;
	padding: 1rem 1.5rem;
	border-radius: 10px;
	border-left: 4px solid #3b5d50;
}

.search-results-info small {
	display: block;
	margin-top: 0.5rem;
}

.product-item-wrapper {
	height: 100%;
}

.product-item {
	display: block;
	text-decoration: none;
	color: inherit;
	background: white;
	border-radius: 15px;
	padding: 1.5rem;
	transition: all 0.3s ease;
	box-shadow: 0 2px 10px rgba(0,0,0,0.1);
	height: 100%;
	position: relative;
	overflow: hidden;
}

.product-item:hover {
	transform: translateY(-5px);
	box-shadow: 0 8px 25px rgba(0,0,0,0.15);
	text-decoration: none;
	color: inherit;
}

.product-thumbnail {
	width: 100%;
	height: 200px;
	object-fit: cover;
	border-radius: 10px;
	margin-bottom: 1rem;
}

.product-title {
	font-size: 1.1rem;
	font-weight: 600;
	color: #2f2f2f;
	margin-bottom: 0.5rem;
	line-height: 1.4;
}

.product-price {
	font-size: 1.2rem;
	font-weight: 700;
	color: #3b5d50;
}

.icon-cross {
	position: absolute;
	top: 15px;
	right: 15px;
	width: 35px;
	height: 35px;
	background: #3b5d50;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	opacity: 0;
	transition: all 0.3s ease;
}

.product-item:hover .icon-cross {
	opacity: 1;
}

.icon-cross img {
	width: 15px;
	height: 15px;
	filter: brightness(0) invert(1);
}

.stock-badge {
	position: absolute;
	bottom: 10px;
	right: 10px;
	background: rgba(59, 93, 80, 0.9);
	color: white;
	padding: 0.25rem 0.5rem;
	border-radius: 15px;
	font-size: 0.75rem;
	opacity: 0;
	transition: all 0.3s ease;
}

.product-item:hover + .stock-badge,
.product-item-wrapper:hover .stock-badge {
	opacity: 1;
}

.no-products {
	padding: 3rem 0;
}

.no-products i {
	opacity: 0.5;
}

/* Loading animation */
.product-thumbnail {
	background: #f8f9fa;
	transition: all 0.3s ease;
}

.product-thumbnail:hover {
	transform: scale(1.05);
}

/* Search highlight */
mark {
	background-color: #fff3cd;
	color: #856404;
	padding: 0.1rem 0.2rem;
	border-radius: 3px;
	font-weight: 600;
}

/* Loading spinner */
.fa-spinner {
	animation: spin 1s linear infinite;
}

@keyframes spin {
	0% { transform: rotate(0deg); }
	100% { transform: rotate(360deg); }
}

/* Filter badges */
.filter-badge {
	display: inline-block;
	background: #3b5d50;
	color: white;
	padding: 0.25rem 0.75rem;
	border-radius: 15px;
	font-size: 0.875rem;
	margin: 0.25rem;
}

/* Responsive */
@media (max-width: 768px) {
	.product-thumbnail {
		height: 150px;
	}

	.product-title {
		font-size: 1rem;
	}

	.product-price {
		font-size: 1.1rem;
	}
}
</style>

<script>
// Tự động submit form khi thay đổi select
document.addEventListener('DOMContentLoaded', function() {
    const priceSort = document.querySelector('select[name="price_sort"]');
    const nameSort = document.querySelector('select[name="name_sort"]');

    // Khi thay đổi sắp xếp giá, reset sắp xếp tên
    if (priceSort) {
        priceSort.addEventListener('change', function() {
            if (this.value && nameSort) {
                nameSort.value = '';
            }
        });
    }

    // Khi thay đổi sắp xếp tên, reset sắp xếp giá
    if (nameSort) {
        nameSort.addEventListener('change', function() {
            if (this.value && priceSort) {
                priceSort.value = '';
            }
        });
    }

    // Tìm kiếm khi nhấn Enter
    const searchInput = document.querySelector('input[name="search"]');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                this.form.submit();
            }
        });
    }

    // Hiệu ứng loading cho form
    const searchForm = document.querySelector('.search-form');
    if (searchForm) {
        searchForm.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                submitBtn.disabled = true;
            }
        });
    }

    // Smooth scroll đến kết quả sau khi tìm kiếm
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('search') || urlParams.has('price_sort') || urlParams.has('name_sort')) {
        setTimeout(() => {
            document.getElementById('products-container').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }, 100);
    }
});

// Hàm clear tất cả filter
function clearAllFilters() {
    window.location.href = window.location.pathname;
}

// Hàm highlight từ khóa tìm kiếm
function highlightSearchTerm() {
    const urlParams = new URLSearchParams(window.location.search);
    const searchTerm = urlParams.get('search');

    if (searchTerm) {
        const productTitles = document.querySelectorAll('.product-title');
        productTitles.forEach(title => {
            const regex = new RegExp(`(${searchTerm})`, 'gi');
            title.innerHTML = title.innerHTML.replace(regex, '<mark>$1</mark>');
        });
    }
}

// Gọi hàm highlight sau khi trang load
document.addEventListener('DOMContentLoaded', highlightSearchTerm);
</script>