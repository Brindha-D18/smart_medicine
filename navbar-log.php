<?php

include 'config.php';
session_start();
$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:auth-login.php');
};

if(isset($_GET['logout'])){
   unset($user_id);
   session_destroy();
   header('location:auth-login.php');
};



?>
 <?php
      $select_user = mysqli_query($conn, "SELECT * FROM user_info WHERE id = '$user_id'") or die('query failed');
      if(mysqli_num_rows($select_user) > 0){
         $fetch_user = mysqli_fetch_assoc($select_user);
      };
   ?>

   
<div class="site-navbar py-2">
    <div class="search-wrap">
        <div class="container">
            <a href="#" class="search-close js-search-close"><span class="icon-close2"></span></a>

            <form onsubmit="searchMedicine(); return false;">
                <input type="text" id="medicineName" class="form-control" placeholder="Search keyword and hit enter..." required>
            </form>

            <div id="searchResults"></div> <!-- This is where results will be displayed -->

            <script>
                function searchMedicine() {
                    let medicineName = document.getElementById("medicineName").value.trim();

                    if (medicineName === "") {
                        alert("Please enter a medicine name!");
                        return;
                    }

                    if (navigator.geolocation) {
                        navigator.geolocation.getCurrentPosition(position => {
                            let userLat = position.coords.latitude;
                            let userLon = position.coords.longitude;
                            redirectToResultsPage(medicineName, userLat, userLon);
                        }, error => {
                            console.warn("Geolocation failed, using fallback location.");
                            let fallbackLat = 13.0827;
                            let fallbackLon = 80.2707;
                            redirectToResultsPage(medicineName, fallbackLat, fallbackLon);
                        });
                    } else {
                        alert("Geolocation is not supported by this browser.");
                    }
                }

                function redirectToResultsPage(medicineName, lat, lon) {
                    let queryString = `search-results-log.php?medicine_name=${encodeURIComponent(medicineName)}&user_lat=${lat}&user_lon=${lon}`;
                    window.location.href = queryString;
                }
            </script>

        </div>
    </div>

    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <div class="logo">
                <div class="site-logo">
                    <a href="index-log.php" class="js-logo-clone">Pharma</a>
                </div>
            </div>
            <div class="main-nav d-none d-lg-block">
                <nav class="site-navigation text-right text-md-center" role="navigation">
                    <ul class="site-menu js-clone-nav d-none d-lg-block">
                        <li class="active"><a href="index-log.php">Home</a></li>
                        <li><a href="shop-log.php">Store</a></li>
                        <li><a href="about-log.php">About</a></li>
                        <li><a href="contact-log.php">Contact</a></li>
                         <li><a href="javascript:;">Username:<?php echo $fetch_user['name']; ?></a></li>
                        
                    </ul>
                </nav>
            </div>
            <div class="icons">
                <a href="#" class="icons-btn d-inline-block js-search-open"><span class="icon-search"></span></a>
               <a href="cart.php" class="icons-btn d-inline-block bag">
                    <span class="icon-shopping-bag"></span>
                  
                </a>
                
             
                    <!-- Show Logout Button if User is Logged In -->
                    <a href="auth-logout.php" class="btn btn-danger ml-3">Logout</a>
               
                  
                
                <a href="#" class="site-menu-toggle js-menu-toggle ml-3 d-inline-block d-lg-none">
                    <span class="icon-menu"></span>
                </a>
            </div>
        </div>
    </div>
</div>
