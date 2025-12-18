 <?php include('baseurl.php'); ?>
<?php
include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];

if (!isset($user_id)) {
    header('location:auth-login.php');
    exit();
}

// Update cart quantity
if (isset($_POST['action']) && $_POST['action'] == "update_cart") {
    $update_quantity = intval($_POST['cart_quantity']);
    $update_id = intval($_POST['cart_id']);

    $query = "UPDATE cart SET quantity = '$update_quantity' WHERE id = '$update_id' AND user_id = '$user_id'";
    if (mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
    exit();
}

// Remove item from cart
if (isset($_POST['action']) && $_POST['action'] == "remove_from_cart") {
    $remove_id = intval($_POST['cart_id']);

    $query = "DELETE FROM cart WHERE id = '$remove_id' AND user_id = '$user_id'";
    if (mysqli_query($conn, $query)) {
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error"]);
    }
    exit();
}

// Remove all items from cart
if (isset($_GET['delete_all'])) {
    mysqli_query($conn, "DELETE FROM cart WHERE user_id = '$user_id'") or die('query failed');
    header('location:index.php');
    exit();
}
?>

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

    <div class="bg-light py-3">
      <div class="container">
        <div class="row">
          <div class="col-md-12 mb-0">
            <a href="index.html">Home</a> <span class="mx-2 mb-0">/</span> 
            <strong class="text-black">Cart</strong>
          </div>
        </div>
      </div>
    </div>

    <div class="site-section">
      <div class="container">
        <div class="row mb-5">
          <form class="col-md-12" method="post">
            <div class="site-blocks-table">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th class="product-thumbnail">Image</th>
                    <th class="product-name">Product</th>
                    <th class="product-price">Price</th>
                    <th class="product-quantity">Quantity</th>
                    <th class="product-total">Total</th>
                    <th class="product-remove">Remove</th>
                  </tr>
                </thead>
                <tbody>
  <?php
  $select_cart = mysqli_query($conn, "SELECT * FROM cart WHERE user_id = '$user_id'") or die('query failed');
  $total = 0;

  if(mysqli_num_rows($select_cart) > 0){
    while($row = mysqli_fetch_assoc($select_cart)){
      $subtotal = $row['price'] * $row['quantity'];
      $total += $subtotal;
  ?>
  <tr>
    <td class="product-thumbnail">
      <img src="images/<?php echo $row['image']; ?>" alt="Image" class="img-fluid">
    </td>
    <td class="product-name">
      <h2 class="h5 text-black"><?php echo $row['name']; ?></h2>
    </td>
    <td>$<?php echo $row['price']; ?></td>
    <td>
      <form method="post" class="update-form">
        <input type="hidden" name="cart_id" value="<?php echo $row['id']; ?>">
        <div class="input-group mb-3" style="max-width: 120px;">
          <div class="input-group-prepend">
            <button class="btn btn-outline-primary js-btn-minus" type="button">−</button>
          </div>
          <input type="text" name="cart_quantity" class="form-control text-center quantity-input" value="<?php echo $row['quantity']; ?>">
          <div class="input-group-append">
            <button class="btn btn-outline-primary js-btn-plus" type="button">+</button>
          </div>
        </div>
      </form>
    </td>
    <td>$<?php echo $subtotal; ?></td>
    <td>
      <button class="btn btn-primary height-auto btn-sm remove-btn" data-id="<?php echo $row['id']; ?>">X</button>
    </td>
  </tr>
  <?php
    }
  } else {
    echo '<tr><td colspan="6" class="text-center">Your cart is empty</td></tr>';
  }
  ?>
</tbody>
              </table>
            </div>
          </form>
        </div>
    
        <div class="row">
          <div class="col-md-6">
            <div class="row mb-5">
              <div class="col-md-6 mb-3 mb-md-0">
                <button class="btn btn-primary btn-md btn-block">Update Cart</button>
              </div>
              <div class="col-md-6">
                <a href="shop-log.php"><button class="btn btn-outline-primary btn-md btn-block">Continue Shopping</button></a>
              </div>
            </div>
            <div class="row">
              <div class="col-md-12">
                <label class="text-black h4" for="coupon">Coupon</label>
                <p>Enter your coupon code if you have one.</p>
              </div>
              <div class="col-md-8 mb-3 mb-md-0">
                <input type="text" class="form-control py-3" id="coupon" placeholder="Coupon Code">
              </div>
              <div class="col-md-4">
                <button class="btn btn-primary btn-md px-4">Apply Coupon</button>
              </div>
            </div>
          </div>
          <div class="col-md-6 pl-5">
            <div class="row justify-content-end">
              <div class="col-md-7">
                <div class="row">
                  <div class="col-md-12 text-right border-bottom mb-5">
                    <h3 class="text-black h4 text-uppercase">Cart Totals</h3>
                  </div>
                </div>
                <div class="row mb-3">
                 
                </div>
                <div class="row mb-5">
                  <div class="col-md-6">
                    <span class="text-black">Total</span>
                  </div>
                 <div class="col-md-6 text-right">
    <strong class="text-black">$<?php echo number_format($total, 2); ?></strong>
</div>
                </div>
    
                <div class="row">
                  <div class="col-md-12">
                    <button class="btn btn-primary btn-lg btn-block" onclick="window.location='checkout.php'">Proceed To
                      Checkout</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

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

<script>
document.addEventListener("DOMContentLoaded", function () {
    // Update quantity via AJAX
    document.querySelectorAll(".quantity-input").forEach(function (input) {
        input.addEventListener("change", function () {
            var cart_id = this.closest("tr").querySelector("input[name='cart_id']").value;
            var quantity = this.value;

            fetch("cart.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: new URLSearchParams({
                    action: "update_cart",
                    cart_id: cart_id,
                    cart_quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success") {
                    location.reload();
                }
            });
        });
    });

    // Remove item from cart
    document.querySelectorAll(".remove-btn").forEach(function (button) {
        button.addEventListener("click", function () {
            var cart_id = this.getAttribute("data-id");

            fetch("cart.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: new URLSearchParams({
                    action: "remove_from_cart",
                    cart_id: cart_id
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === "success") {
                    location.reload();
                }
            });
        });
    });

    // Increase & decrease buttons
    document.querySelectorAll(".js-btn-minus").forEach(function (button) {
        button.addEventListener("click", function () {
            var input = this.closest(".input-group").querySelector(".quantity-input");
            var value = parseInt(input.value);
            if (value > 1) {
                input.value = value - 1;
                input.dispatchEvent(new Event("change"));
            }
        });
    });

    document.querySelectorAll(".js-btn-plus").forEach(function (button) {
        button.addEventListener("click", function () {
            var input = this.closest(".input-group").querySelector(".quantity-input");
            var value = parseInt(input.value);
            input.value = value + 1;
            input.dispatchEvent(new Event("change"));
        });
    });
});
</script>

  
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