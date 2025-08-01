<html>
    <?php include 'head.php';?>
    <body>
    <?php include 'top.php';?>
    <?php include 'hero.php';?>
    <div class="product-section">
            <div class="container">
                <div class="row">
                                        <?php 
                                        $ten_danhmuc = $_GET['id_danhmuc'];
                                        $sql = "SELECT * FROM san_pham, danh_muc 
                                        WHERE san_pham.ten_danhmuc = danh_muc.id_danhmuc 
                                        AND danh_muc.id_danhmuc = '$ten_danhmuc'"; 
                                        $result = mysqli_query($conn, $sql);
                                        $i = 0;
                                        while($row = mysqli_fetch_assoc($result)) {
                                            if ((int)$row['soluong_sanpham'] > 0) {
                                                $i++;
                                        ?>
                     <div class="col-12 col-md-4 col-lg-3 mb-5 mb-md-0">
                     <a class="product-item" href="themchitiet.php?id_sanpham=<?php echo $row['id_sanpham']?>">
                <img src="admin/img/<?php echo $row['hinhanhchinh_sanpham'];?>" class="img-fluid product-thumbnail" style="width: 80%">
                <h3 class="product-title"><?php echo $row['ten_sanpham'];?></h3>
                <strong class="product-price"><?php echo number_format($row['gia_sanpham'], 0, ',', '.')." VND";?></strong>

                <span class="icon-cross">
                    <img src="images/cross.svg" class="img-fluid">
                </span>
            </a>
        </div>
                                            <?php }
                                        }
                ?>
                    <!-- End Column 4 -->

                </div>
            </div>
        </div>


    <?php include 'footer.php';?>
    </body>
</html>