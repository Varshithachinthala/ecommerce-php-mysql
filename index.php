<?php
session_start();
include 'includes/db.php'; // Your PDO connection

/* ================================
   INSERT SAMPLE PRODUCTS IF EMPTY
================================ */
$checkStmt = $conn->query("SELECT COUNT(*) FROM products");
$productCount = $checkStmt->fetchColumn();

if ($productCount == 0) {
    $insertStmt = $conn->prepare(
        "INSERT INTO products (name, price, description, image) VALUES (?, ?, ?, ?)"
    );

    $sampleProducts = [
        ['name' => 'Laptop', 'price' => 55000, 'description' => 'High performance laptop for work and gaming', 'image' => 'laptop.jpg'],
        ['name' => 'Smartphone', 'price' => 25000, 'description' => 'Latest Android smartphone with high-quality camera', 'image' => 'mobile.jpg'],
        ['name' => 'Headphones', 'price' => 3000, 'description' => 'Noise cancelling over-ear headphones', 'image' => 'headphones.jpg'],
        ['name' => 'Smart Watch', 'price' => 8000, 'description' => 'Fitness tracking smartwatch with heart rate monitor', 'image' => 'watch.jpg'],
        ['name' => 'Tablet', 'price' => 20000, 'description' => '10-inch tablet perfect for study and entertainment', 'image' => 'tablet.jpg'],
        ['name' => 'Camera', 'price' => 35000, 'description' => 'Digital camera with 24MP resolution and 4K video', 'image' => 'camera.jpg'],
        ['name' => 'Bluetooth Speaker', 'price' => 4000, 'description' => 'Portable Bluetooth speaker with deep bass', 'image' => 'speaker.jpg'],
        ['name' => 'Gaming Mouse', 'price' => 2500, 'description' => 'RGB gaming mouse with adjustable DPI', 'image' => 'mouse.jpg'],
        ['name' => 'Mechanical Keyboard', 'price' => 6000, 'description' => 'Mechanical keyboard with tactile switches', 'image' => 'keyboard.jpg'],
        ['name' => 'External Hard Drive', 'price' => 4500, 'description' => '1TB external hard drive for backups and storage', 'image' => 'harddrive.jpg']
    ];

    foreach ($sampleProducts as $product) {
        $insertStmt->execute([
            $product['name'],
            $product['price'],
            $product['description'],
            $product['image']
        ]);
    }
}


$stmt = $conn->query("SELECT * FROM products");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ================================
   LOGOUT HANDLER
================================ */
if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Store</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; margin:0; padding:0; background:#f8f8f8; }
        header { background:#007bff; color:#fff; padding:15px; display:flex; justify-content:space-between; align-items:center; }
        header h1 { margin:0; font-size:24px; }
        nav a, nav button { color:#fff; text-decoration:none; margin-left:10px; font-size:14px; }
        nav button { background:#0056b3; border:none; padding:5px 10px; cursor:pointer; border-radius:4px; }
        .main-container { padding:20px; max-width:1200px; margin:auto; }
        .product-list { display:flex; flex-wrap:wrap; gap:20px; }
        .product { background:#fff; padding:15px; border-radius:8px; width:calc(25% - 20px); box-shadow:0 2px 5px rgba(0,0,0,0.1); }
        .product img { max-width:100%; height:150px; object-fit:cover; margin-bottom:10px; border-radius:5px; }
        .add-to-cart-button { background:#28a745; color:#fff; border:none; padding:8px 12px; cursor:pointer; border-radius:5px; font-size:14px; }
        .add-to-cart-button:hover { background:#218838; }
        footer { text-align:center; padding:15px; background:#f1f1f1; margin-top:20px; }
        @media (max-width: 900px) { .product { width:calc(50% - 20px); } }
        @media (max-width: 600px) { .product { width:100%; } }
    </style>
</head>
<body>

<header>
    <h1>Welcome to Our Store</h1>
    <nav>
        <?php if (isset($_SESSION['user_id'])) : ?>
            <a href="pages/cart.php">Cart</a>
            <form method="POST" style="display:inline;">
                <button type="submit" name="logout">Logout</button>
            </form>
        <?php else : ?>
            <a href="pages/login.php">Login</a>
            <a href="pages/register.php">Register</a>
            <a href="pages/cart.php">Cart</a>
        <?php endif; ?>
    </nav>
</header>

<div class="main-container">
    <h2>Products</h2>
    <div class="product-list">
        <?php if (empty($products)) : ?>
            <p>No products available.</p>
        <?php else : ?>
            <?php foreach ($products as $product) : ?>
                <div class="product">
                    <img src="images/<?= htmlspecialchars($product['image']); ?>" alt="<?= htmlspecialchars($product['name']); ?>">
                    <h3><?= htmlspecialchars($product['name']); ?></h3>
                    <p>Price: $<?= number_format($product['price'], 2); ?></p>
                    <p><?= htmlspecialchars($product['description']); ?></p>
                    <form method="POST" action="pages/cart.php">
                        <input type="hidden" name="product_id" value="<?= $product['id']; ?>">
                        <button type="submit" name="add_to_cart" class="add-to-cart-button">Add to Cart</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<footer>
    <p>&copy; <?= date('Y'); ?> Online Store. All rights reserved.</p>
</footer>

</body>
</html>
