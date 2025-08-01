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
		<!-- End Header/Navigation -->

		<!-- Start Hero Section -->
		<?php include 'hero.php';?>
		<!-- End Hero Section -->
    <?php include 'thongbao.php';?>
	

		<div class="untree_co-section">
    <div class="container">
      <div class="row">
        <div class="col-md-12 text-center pt-5">
          <span class="display-3 thankyou-icon text-primary">
            <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-cart-check mb-5" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" d="M11.354 5.646a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L8 8.293l2.646-2.647a.5.5 0 0 1 .708 0z"/>
              <path fill-rule="evenodd" d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5zM3.102 4l1.313 7h8.17l1.313-7H3.102zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4zm-7 1a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm7 0a1 1 0 1 0 0 2 1 1 0 0 0 0-2z"/>
            </svg>
          </span>
          <h2 class="display-3 text-black mb-4">Cảm ơn bạn!</h2>
          <div class="alert alert-success mx-auto" style="max-width: 600px;">
            <h4 class="alert-heading"><i class="fas fa-check-circle me-2"></i>Đặt hàng thành công!</h4>
            <p class="mb-2">Đơn hàng của bạn đã được ghi nhận và đang được xử lý.</p>
            <p class="mb-0">Chúng tôi sẽ liên hệ với bạn sớm nhất để xác nhận đơn hàng.</p>
          </div>

          <?php
          if(isset($_SESSION['id_khachhang'])) {
              $id_khachhang = $_SESSION['id_khachhang']['id_khachhang'];
          ?>
          <div class="mt-4 mb-4">
            <a href="donhang_khachhang.php?xemdon=<?php echo $id_khachhang?>" class="btn btn-primary btn-lg me-3">
              <i class="fas fa-list-alt me-2"></i>Xem đơn hàng của tôi
            </a>
            <a href="shop.php" class="btn btn-outline-primary btn-lg">
              <i class="fas fa-shopping-bag me-2"></i>Tiếp tục mua sắm
            </a>
          </div>
          <?php } else { ?>
          <div class="mt-4 mb-4">
            <a href="shop.php" class="btn btn-primary btn-lg">
              <i class="fas fa-shopping-bag me-2"></i>Tiếp tục mua sắm
            </a>
          </div>
          <?php } ?>

          <p class="lead mb-5 text-muted">Hãy tiếp tục mua sắm những món đồ nội thất sang trọng, quý phái cho ngôi nhà của bạn!</p>

          <div class="row mt-5">
            <div class="col-md-4 mb-3">
              <div class="card border-0 text-center">
                <div class="card-body">
                  <i class="fas fa-shipping-fast text-primary mb-3" style="font-size: 2rem;"></i>
                  <h5>Giao hàng nhanh</h5>
                  <p class="text-muted">Giao hàng trong 2-3 ngày làm việc</p>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="card border-0 text-center">
                <div class="card-body">
                  <i class="fas fa-phone-alt text-primary mb-3" style="font-size: 2rem;"></i>
                  <h5>Hỗ trợ 24/7</h5>
                  <p class="text-muted">Luôn sẵn sàng hỗ trợ bạn</p>
                </div>
              </div>
            </div>
            <div class="col-md-4 mb-3">
              <div class="card border-0 text-center">
                <div class="card-body">
                  <i class="fas fa-shield-alt text-primary mb-3" style="font-size: 2rem;"></i>
                  <h5>Bảo hành chất lượng</h5>
                  <p class="text-muted">Cam kết chất lượng sản phẩm</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

		<!-- Start Footer Section -->
		<?php include 'footer.php';?>
	</body>

</html>
