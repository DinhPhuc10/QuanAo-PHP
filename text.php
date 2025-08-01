<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ Hàng</title>
</head>
<body>
    <h1>Giỏ Hàng</h1>

    <!-- Hiển thị danh sách sản phẩm -->
    <div id="product-list">
        <div class="product" data-id="1" data-name="Sản phẩm 1" data-price="100">
            <h3>Sản phẩm 1</h3>
            <p>Giá: 100 VNĐ</p>
            <button onclick="addToCart(1, 'Sản phẩm 1', 100)">Thêm vào giỏ</button>
        </div>
        <div class="product" data-id="2" data-name="Sản phẩm 2" data-price="200">
            <h3>Sản phẩm 2</h3>
            <p>Giá: 200 VNĐ</p>
            <button onclick="addToCart(2, 'Sản phẩm 2', 300)">Thêm vào giỏ</button>
        </div>
        <!-- Thêm các sản phẩm khác tại đây -->
    </div>

    <!-- Hiển thị giỏ hàng -->
    <h2>Giỏ Hàng</h2>
    <div id="cart"></div>

    <button onclick="checkout()">Thanh toán</button>

    <script>
        let cart = [];

        // Thêm sản phẩm vào giỏ hàng
        function addToCart(id, name, price) {
            let product = cart.find(item => item.id === id);
            if (product) {
                product.quantity++;
            } else {
                cart.push({ id, name, price, quantity: 1 });
            }
            updateCart();
        }

        // Cập nhật hiển thị giỏ hàng
        function updateCart() {
            const cartDiv = document.getElementById('cart');
            cartDiv.innerHTML = ''; // Xóa giỏ hàng hiện tại
            cart.forEach(item => {
                cartDiv.innerHTML += `
                    <p>${item.name} x ${item.quantity} - ${item.price * item.quantity} VNĐ</p>
                `;
            });
        }

    </script>
</body>
</html>
