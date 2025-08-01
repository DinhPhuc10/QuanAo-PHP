<?php
if(isset($_SESSION['thongbao']))
{ 
?>

    <script>
        swal("<?php echo $_SESSION['thongbao']['describe']?>", "<?php echo $_SESSION['thongbao']['text']?>", "<?php echo $_SESSION['thongbao']['status']?>");
    </script>
    <?php
     unset($_SESSION['thongbao']);
    }
?>