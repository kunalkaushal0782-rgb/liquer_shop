<!-- products.php -->
<?php
session_start();

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = array();
}

// Sample products
$products = array(
    1 => array('id' => 1, 'name' => 'Laptop', 'price' => 50000, 'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=300'),
    2 => array('id' => 2, 'name' => 'Mobile Phone', 'price' => 25000, 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=300'),
    3 => array('id' => 3, 'name' => 'Headphones', 'price' => 2000, 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=300'),
    4 => array('id' => 4, 'name' => 'Keyboard', 'price' => 1500, 'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=300')
);

// Handle Add to Cart
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;
    
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$product_id] = array(
            'id' => $products[$product_id]['id'],
            'name' => $products[$product_id]['name'],
            'price' => $products[$product_id]['price'],
            'image' => $products[$product_id]['image'],
            'quantity' => $quantity
        );
    }
    
    header('Location: products.php');
    exit();
}

// Handle Update Quantity
if (isset($_POST['update_quantity'])) {
    $product_id = $_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    
    if ($quantity > 0) {
        $_SESSION['cart'][$product_id]['quantity'] = $quantity;
    } else {
        unset($_SESSION['cart'][$product_id]);
    }
    
    header('Location: products.php');
    exit();
}

// Handle Remove from Cart
if (isset($_GET['remove'])) {
    $product_id = $_GET['remove'];
    unset($_SESSION['cart'][$product_id]);
    header('Location: products.php');
    exit();
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add to Cart System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        h1, h2 {
            color: #333;
            margin-bottom: 20px;
        }
        
        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .product-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .product-image {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 5px;
            margin-bottom: 15px;
        }
        
        .product-card h3 {
            color: #333;
            margin-bottom: 10px;
        }
        
        .quantity-selector {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 15px 0;
        }
        
        .quantity-selector label {
            font-weight: bold;
            color: #333;
        }
        
        .quantity-input {
            width: 60px;
            padding: 5px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 3px;
            font-size: 16px;
        }
        
        .price {
            color: #28a745;
            font-size: 20px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .btn {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }
        
        .btn:hover {
            background-color: #0056b3;
        }
        
        .cart-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            border-bottom: 1px solid #eee;
            gap: 15px;
        }
        
        .cart-item-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }
        
        .cart-item:last-child {
            border-bottom: none;
        }
        
        .item-details {
            flex: 1;
        }
        
        .cart-quantity-control {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .cart-quantity-input {
            width: 50px;
            padding: 5px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 3px;
        }
        
        .update-btn {
            background-color: #28a745;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            font-size: 14px;
        }
        
        .update-btn:hover {
            background-color: #218838;
        }
        
        .item-name {
            font-weight: bold;
            color: #333;
        }
        
        .item-price {
            color: #666;
            margin-top: 5px;
        }
        
        .remove-btn {
            background-color: #dc3545;
            color: white;
            padding: 5px 15px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
        }
        
        .remove-btn:hover {
            background-color: #c82333;
        }
        
        .cart-total {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #333;
            font-size: 20px;
            font-weight: bold;
            text-align: right;
        }
        
        .empty-cart {
            text-align: center;
            color: #666;
            padding: 20px;
        }
        
        .cart-count {
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 14px;
            margin-left: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Products 
            <?php if (count($_SESSION['cart']) > 0): ?>
                <span class="cart-count"><?php echo count($_SESSION['cart']); ?></span>
            <?php endif; ?>
        </h1>
        
        <div class="products">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="product-image">
                    <h3><?php echo $product['name']; ?></h3>
                    <p class="price">₹<?php echo number_format($product['price']); ?></p>
                    <form method="POST" action="">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <div class="quantity-selector">
                            <label for="qty_<?php echo $product['id']; ?>">Qty:</label>
                            <input type="number" id="qty_<?php echo $product['id']; ?>" name="quantity" value="1" min="1" max="99" class="quantity-input">
                        </div>
                        <button type="submit" name="add_to_cart" class="btn">Add to Cart</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
        
        <div class="cart-section">
            <h2>Shopping Cart</h2>
            
            <?php if (count($_SESSION['cart']) > 0): ?>
                <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div class="cart-item">
                        <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" class="cart-item-image">
                        <div class="item-details">
                            <div class="item-name"><?php echo $item['name']; ?></div>
                            <div class="item-price">
                                ₹<?php echo number_format($item['price']); ?> × <?php echo $item['quantity']; ?> = 
                                ₹<?php echo number_format($item['price'] * $item['quantity']); ?>
                            </div>
                        </div>
                        <form method="POST" action="" class="cart-quantity-control">
                            <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                            <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" min="1" max="99" class="cart-quantity-input">
                            <button type="submit" name="update_quantity" class="update-btn">Update</button>
                        </form>
                        <a href="?remove=<?php echo $item['id']; ?>" class="remove-btn">Remove</a>
                    </div>
                <?php endforeach; ?>
                
                <div class="cart-total">
                    Total: ₹<?php echo number_format($total); ?>
                </div>
            <?php else: ?>
                <p class="empty-cart">Your cart is empty</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>