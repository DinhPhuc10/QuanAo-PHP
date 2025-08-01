<div class="hero">
				<div class="container">
					<div class="row justify-content-between">
						<div class="col-lg-5">
							<div class="intro-excerpt">
								<h1>Studio thiết kế <span clsas="d-block">nội thất hiện đại 
								
									<?php 
									
								if(isset($_SESSION['id_khachhang']))
								{
								?>
								<p class="navbar-brand"><?php echo $_SESSION['id_khachhang']['ten_khachhang']; ?></p>
								<?php
								}
								include 'thongbao.php';
								?>
                                

								</span></h1>
								<p class="mb-4">
									"Không chỉ bán nội thất 
									– chúng tôi trao gửi cảm hứng cho tổ ấm của bạn."
								</p>
								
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