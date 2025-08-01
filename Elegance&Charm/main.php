<div class="product-section">
			<div class="container">
				<div class="row">

					<!-- Start Column 1 -->
					<div class="col-md-12 col-lg-3 mb-5 mb-lg-0">
						<h2 class="mb-4 section-title">Được chế tác bằng vật liệu tuyệt vời.</h2>
						<p class="mb-4">Cho đến cuối đời, chẳng ai muốn làm dân chơi cả. Anh ấy không thích xe tải. Aliquam vulputate velit imperdiet đau tạm thời buồn.</p>
						<p><a href="shop.php" class="btn">Khám phá</a></p>
					</div> 
					<!-- End Column 1 -->

					<!-- Start Column 2 -->
					<?php 
						$sql = "SELECT * FROM san_pham";
						$result = mysqli_query($conn, $sql);
						$i = 0;
						while($row = mysqli_fetch_assoc($result)) {
						if ($i >= 3) break; // Dừng vòng lặp khi đã hiển thị đủ 3 sản phẩm
						if ((int)$row['soluong_sanpham'] > 0) {
					?>
						<div class="col-md-12 col-lg-3 mb-5 mb-lg-0">
							<a class="product-item" href="themchitiet.php?id_sanpham=<?php echo $row['id_sanpham'];?>">
								<img src="admin/img/<?php echo $row['hinhanhchinh_sanpham']; ?>" class="img-fluid product-thumbnail" style="width: 80%;">
								<h3 class="product-title"><?php echo $row['ten_sanpham']; ?></h3>
								<strong class="product-price"><?php echo number_format($row['gia_sanpham'], 0, ',', '.')." VND"; ?></strong>

								<span class="icon-cross">
									<img src="images/cross.svg" class="img-fluid">
								</span>
							</a>
						</div>
					<?php 
						$i++; 
						}
					} 
?>
				
					<!-- End Column 4 -->

				</div>
			</div>
		</div>