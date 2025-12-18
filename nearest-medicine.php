<?php
include 'config.php';

if (isset($_GET['medicine_name']) && isset($_GET['user_lat']) && isset($_GET['user_lon'])) {
    $medicine_name = $_GET['medicine_name'];
    $user_lat = $_GET['user_lat'];
    $user_lon = $_GET['user_lon'];

    // Haversine formula to find the nearest location
    $query = "SELECT id, product_name, supplier_information,price, stock_quantity, image, location, latitude, longitude,
              ( 6371 * acos( cos( radians(?) ) * cos( radians(latitude) ) * 
              cos( radians(longitude) - radians(?) ) + sin( radians(?) ) * sin( radians(latitude) ) ) ) 
              AS distance 
              FROM medicines 
              WHERE product_name LIKE ? 
              HAVING distance < 50 
              ORDER BY distance ASC 
              LIMIT 5";

    $stmt = $conn->prepare($query);
    $search_term = "%$medicine_name%"; 
    $stmt->bind_param("ddds", $user_lat, $user_lon, $user_lat, $search_term);
    $stmt->execute();
    $result = $stmt->get_result();

    $medicines = [];
    while ($row = $result->fetch_assoc()) {
        $medicines[] = $row;
    }

    echo json_encode($medicines);
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(["error" => "Invalid request. Provide medicine_name, user_lat, and user_lon."]);
}
?>
