<?php
session_start();

if (isset($_POST['productId']) && isset($_POST['quantity'])) {
    $productId = $_POST['productId'];
    $quantity = $_POST['quantity'];
    
    if (isset($_SESSION['giohang']) && is_array($_SESSION['giohang'])) {
        foreach ($_SESSION['giohang'] as &$item) {
            if ($item['id_sanpham'] == $productId) {
                $item['soluong_sanpham'] = $quantity;
                break;
            }
        }

        // Respond with updated cart data
        echo json_encode([
            'success' => true,
            'cart' => $_SESSION['giohang']
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    }
}
?>
