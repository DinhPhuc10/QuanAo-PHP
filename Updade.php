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
    <?php include 'thongbao.php';?>

		<?php include 'top.php';?>
		<!-- End Header/Navigation -->

		<!-- Start Hero Section -->
			<div class="hero">
				<div class="container">
					<div class="row justify-content-between">
						<div class="col-lg-5">
							<div class="intro-excerpt">
								<h1>Login</h1>
								<p class="mb-4">Hãy đăng nhập và trải nghiệm sản phẩm của chúng tôi, tạo môi trường làm việc tốt 
                  thân thiện với khách hàng, niệm vui của khách hàng là niệm hạnh phúc của chúng tôi.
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
		<!-- End Hero Section -->

		
		<!-- Start Contact Form -->
		<div class="untree_co-section">
      <div class="container">

        <div class="block">
          <div class="row justify-content-center">


            <div class="col-md-8 col-lg-8 pb-4">
            <!-- Section: Design Block -->
<section class="text-center text-lg-start">
  <style>
    .cascading-right {
      margin-right: -50px;
    }

    @media (max-width: 991.98px) {
      .cascading-right {
        margin-right: 0;
      }
    }
  </style>

  <!-- Jumbotron -->
  <div class="container py-4">
    <div class="row g-0">
      <div class="col-lg-12 mb-9 mb-lg-0">
        <div class="card cascading-right bg-body-tertiary" style="
            backdrop-filter: blur(30px);
            ">
          <div class="card-body p-5 shadow-5 text-left">
            <h2 class="fw-bold mb-5" align="center">Update:</h2>
            <div class="table-responsive">
            <table class="table table-bordered">
      <thead>
      <?php
      if(isset($_GET['ten']))
      {
        $id_khachhang = $_GET['ten'];
      ?>
       <form action="xuli.php" method="post">
        <tr>
            <td>
                    <div data-mdb-input-init class="form-outline mb-4">

                    <label class="form-label" for="form3Example3">Tên đăng nhập:</label>
                    <input type="text" id="form3Example3" class="form-control" name="tendangnhap"/>
                    <input type="hidden" id="form3Example3" class="form-control" value="<?php echo $id_khachhang?>" name="id_khachhang"/>
                    </div>
            </td>
         </tr>
         <tr>
            <td>
                <input type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block mb-4" value="Update" name="Update_ten">
            </td>
         </tr>
      </form>
       <?php
       exit;
      } 
      if(isset($_GET['mk'])){
        $id_khachhang = $_GET['mk'];
       ?>
        <form action="xuli.php" method="post">
            <tr>
                <td>
                        <div data-mdb-input-init class="form-outline mb-4">

                        <label class="form-label" for="form3Example3">Mật khẩu:</label>
                        <input type="password" id="form3Example3" class="form-control" name="matkhau"/>
                        <input type="hidden" id="form3Example3" class="form-control" value="<?php echo $id_khachhang?>" name="id_khachhang"/>
                        </div>
                </td>
            </tr>
            <tr>
                <td>
                    <input type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block mb-4" value="Update" name="Update_mk">
                </td>
            </tr>
      </form>
         <?php
         exit;
        }if(isset($_GET['img'])){
            $id_khachhang = $_GET['img'];
        ?>
         <form action="xuli.php" method="post" enctype="multipart/form-data" >
            <tr>
            <td>
                    <div data-mdb-input-init class="form-outline mb-4">

                    <label class="form-label" for="form3Example3">Avata:</label>
                    <input type="file" id="form3Example3" class="form-control" name="img" required/>
                    <input type="hidden" id="form3Example3" class="form-control" value="<?php echo $id_khachhang?>" name="id_khachhang"/>
                    </div>
            </td>
         </tr>
         <tr>
            <td>
                <input type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-block mb-4" value="Update" name="Update_img">
            </td>
         </tr>
        </form>
       <?php
       exit;
        }
       ?>
      </thead>
      
    </table>
</div>
          </div>
        </div>
      </div>

    
    </div>
  </div>
  <!-- Jumbotron -->
</section>
<!-- Section: Design Block -->

            </div>

          </div>

        </div>

      </div>


    </div>
  </div>

  <!-- End Contact Form -->

		

		<!-- Start Footer Section -->
		<?php include 'footer.php';?>
	</body>
	
</html>
