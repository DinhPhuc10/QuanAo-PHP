<!-- /*
* Bootstrap 5
* Template Name: Furni
* Template Author: Untree.co
* Template URI: https://untree.co/
* License: https://creativecommons.org/licenses/by/3.0/
*/ -->
<!doctype html>
<html lang="en">
	<?php include 'head.php';?>

	<body>

		<!-- Start Header/Navigation -->
		<?php include 'top.php';?>
		<?php include 'hero.php';?>
		<!-- End Hero Section -->

		

		<div class="untree_co-section product-section before-footer-section">
		    <div class="container">
		      	<div class="row">
				  <?php 
                                        $sql = "SELECT * FROM san_pham";
                                        $result = mysqli_query($conn, $sql);
                                        $i = 0;
										
                                        while($row = mysqli_fetch_assoc($result)) {
                                            
                                        ?>
		      		<!-- Start Column 1 -->
					<div class="col-12 col-md-4 col-lg-3 mb-5">
						<a class="product-item" href="themchitiet.php?id_sanpham=<?php echo $row['id_sanpham'];?>">
							<img src="admin/img/<?php echo $row['hinhanhchinh_sanpham'];?>" class="img-fluid product-thumbnail">
							<h3 class="product-title"><?php echo $row['ten_sanpham'];?></h3>
							<strong class="product-price"><?php echo number_format($row['gia_sanpham'], 0, ',', '.')." VND"?></strong>

							<span class="icon-cross">
								<img src="images/cross.svg" class="img-fluid">
							</span>
						</a>
					</div> 
					<?php
				}
				?>
					<!-- End Column 1 -->
						
					

		      	</div>
		    </div>
		</div>


		<!-- Start Footer Section -->
		<?php include "footer.php";?>
	</body>

</html>
