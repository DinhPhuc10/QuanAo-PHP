<style>
.nav-item .dropdown-menu {
    background: #3b5d50; 
    border-radius: 5px;    
    box-shadow: 0 4px 8px rgba(0,0,0,0.2); 
}

.dropdown-item {
    padding: 10px 20px;
    color: #fff;  
    text-decoration: none; 
    display: block;
    border: 2px solid transparent; 
    border-radius: 3px; 
    transition: all 0.3s ease; 
}

.dropdown-item:hover {
    background-color: rgba(255, 255, 255, 0.5); 
    color: #fff; 
    border-color: #0066cc; 
    transform: scale(1.05); 
}

.nav-item .dropdown-toggle:hover {
    color: #007bff;
}

</style>
<nav class="custom-navbar navbar navbar navbar-expand-md navbar-dark bg-dark" arial-label="Furni navigation bar">

			<div class="container">
				<a class="navbar-brand" href="index.php">Elegance & Charm</a>

				<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarsFurni" aria-controls="navbarsFurni" aria-expanded="false" aria-label="Toggle navigation">
					<span class="navbar-toggler-icon"></span>
				</button>

				<div class="collapse navbar-collapse" id="navbarsFurni">
					<ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
						<li class="nav-item active">
							<a class="nav-link" href="index.php">Trang Chủ</a>
						</li>
						<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle"  href="shop.php" id="navbarShop" role="button" data-bs-toggle="dropdown" aria-expanded="false">Cửa hàng</a>
								<ul class="dropdown-menu" style="background: #3b5d50;">
								<?php 
                                        $sql = "SELECT * FROM danh_muc";
                                        $result = mysqli_query($conn, $sql);
                                        $i = 0;
                                        while($row = mysqli_fetch_assoc($result)) {
                                            $i++
                                        ?>
                                               <li><a class="dropdown-item" href="product.php?id_danhmuc=<?php echo $row['id_danhmuc'];?>"><?php echo $row['ten_danhmuc']?></a></li>
                                        <?php } ?>
									
								
								</ul>
					    </li>
						<li><a class="nav-link" href="about.php">Giới Thiệu</a></li>
						<li><a class="nav-link" href="services.php">Dịch vụ</a></li>
					</ul>
                      
					<ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">
					<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle"  href="#" id="navbarShop" role="button" data-bs-toggle="dropdown" aria-expanded="false"><img src="images/user.svg"></a>
								<ul class="dropdown-menu">
								<?php 
								if(isset($_SESSION['id_khachhang']))
								{
								?>
								<li><a class="dropdown-item" href="donhang_khachhang.php?xemdon=<?php echo $_SESSION['id_khachhang']['id_khachhang']?>">Xem đơn hàng</a></li>
								<li><a class="dropdown-item" href="caidat.php?caidat=<?php echo $_SESSION['id_khachhang']['id_khachhang']?>">Đổi thông tin</a></li>
								<li><a class="dropdown-item" href="xuli.php?dang_xuat">Đăng xuất</a></li>
								<?php
								}else{
								?>
                                               <li><a class="dropdown-item" href="login_dangnhap.php">Đăng Nhập</a></li>
											   <li><a class="dropdown-item" href="login.php">Đăng Ký</a></li>
											   <?php
								}  
											   ?>

                                      
									
									<!-- Add more products as needed -->
								</ul>
					    </li>
						<li><a class="nav-link" href="cart.php"><img src="images/cart.svg"></a></li>
					</ul>
				</div>
			</div>
				
		</nav>
		

		