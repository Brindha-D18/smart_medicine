
<?php
include 'config.php';
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('location:auth-login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user data
$select_user = mysqli_query($conn, "SELECT * FROM user_info WHERE id = '$user_id'") or die('Query failed');

if(mysqli_num_rows($select_user) > 0){
    $fetch_user = mysqli_fetch_assoc($select_user);
    $username = $fetch_user['name'];
    $email = $fetch_user['email'];
} else {
    $username = "Guest";
    $email = "N/A";
}
?>



 <?php include('baseurl.php'); ?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>Pharma &mdash; Colorlib Template</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="https://fonts.googleapis.com/css?family=Rubik:400,700|Crimson+Text:400,400i" rel="stylesheet">
  <link rel="stylesheet" href="fonts/icomoon/style.css">

  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/magnific-popup.css">
  <link rel="stylesheet" href="css/jquery-ui.css">
  <link rel="stylesheet" href="css/owl.carousel.min.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">


  <link rel="stylesheet" href="css/aos.css">

  <link rel="stylesheet" href="css/style.css">

</head>

<body>

  <div class="site-wrap">


     <?php include('navbar-log.php'); ?>

    <?php
// Database connection
         include('config.php'); 
$conn = new mysqli("localhost", "root", "root@1234", "smart_medicine_inventory");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set default price range
$min_price = isset($_GET['min_price']) ? (float)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (float)$_GET['max_price'] : 10000;

// Fetch medicines based on the price filter
$sql = "SELECT id, product_name, price, image FROM medicines WHERE price BETWEEN ? AND ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("dd", $min_price, $max_price);
$stmt->execute();
$result = $stmt->get_result();
?>

<div class="site-section">
    <div class="container">
        <!-- Filter Form -->
        <div class="row">
            <div class="col-lg-12">
                <h3 class="mb-3 h6 text-uppercase text-black d-block">Filter by Price</h3>
                <form method="GET" class="form-inline">
                    <label for="min_price">Min Price: ₹</label>
                    <input type="number" name="min_price" id="min_price" value="<?php echo $min_price; ?>" required class="form-control mx-2">
                    
                    <label for="max_price">Max Price: ₹</label>
                    <input type="number" name="max_price" id="max_price" value="<?php echo $max_price; ?>" required class="form-control mx-2">
                    
                    <button type="submit" class="btn btn-primary">Filter</button>
                </form>
            </div>
        </div>

        <div class="row">
            <?php while ($row = $result->fetch_assoc()) { ?>
                <div class="col-sm-6 col-lg-4 text-center item mb-4">
                    <a href="shop-single-log.php?id=<?php echo $row['id']; ?>">
                          <?php 
                       $imagePath = htmlspecialchars($row['image']); 
                $fullImagePath = $baseUrl . $imagePath;
                ?>
                        <img src="<?php echo $fullImagePath; ?>" alt="<?= htmlspecialchars($row['product_name']) ?>" class="img-fluid">
                    </a>
                    <h3 class="text-dark">
                        <a href="shop-single-log.php?id=<?php echo $row['id']; ?>"><?php echo $row['product_name']; ?></a>
                    </h3>
                    <p class="price">₹<?php echo number_format($row['price'], 2); ?></p>
                </div>
            <?php } ?>
        </div>

       
    </div>
</div>

<?php
// Close database connection
$stmt->close();
$conn->close();
?>

    
    <div class="site-section bg-secondary bg-image" style="background-image: url('images/bg_2.jpg');">
      <div class="container">
        <div class="row align-items-stretch">
          <div class="col-lg-6 mb-5 mb-lg-0">
            <a href="#" class="banner-1 h-100 d-flex" style="background-image: url('images/bg_1.jpg');">
              <div class="banner-1-inner align-self-center">
                <h2>Pharma Products</h2>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Molestiae ex ad minus rem odio voluptatem.
                </p>
              </div>
            </a>
          </div>
          <div class="col-lg-6 mb-5 mb-lg-0">
            <a href="#" class="banner-1 h-100 d-flex" style="background-image: url('images/bg_2.jpg');">
              <div class="banner-1-inner ml-auto  align-self-center">
                <h2>Rated by Experts</h2>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Molestiae ex ad minus rem odio voluptatem.
                </p>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>


     <?php include('footer.php'); ?>
       </div>

  <script src="js/jquery-3.3.1.min.js"></script>
  <script src="js/jquery-ui.js"></script>
  <script src="js/popper.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script src="js/owl.carousel.min.js"></script>
  <script src="js/jquery.magnific-popup.min.js"></script>
  <script src="js/aos.js"></script>

  <script src="js/main.js"></script>

</body>

</html>