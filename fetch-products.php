<?php
include 'config.php';

$min_price = isset($_GET['min_price']) ? (float) $_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (float) $_GET['max_price'] : 10000;

$sql = "SELECT id, product_name, price, image FROM medicines WHERE price BETWEEN ? AND ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("dd", $min_price, $max_price);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '
        <div class="col-sm-6 col-lg-4 text-center item mb-4">
            <a href="shop-single.php?medicine_id=' . $row['id'] . '">
                <img src="' . htmlspecialchars($row['image']) . '" alt="' . htmlspecialchars($row['product_name']) . '" class="img-fluid">
            </a>
            <h3 class="text-dark"><a href="shop-single.php?medicine_id=' . $row['id'] . '">' . htmlspecialchars($row['product_name']) . '</a></h3>
            <p class="price">$' . number_format($row['price'], 2) . '</p>
        </div>';
    }
} else {
    echo '<p class="text-center w-100">No products available in this price range.</p>';
}
?>
