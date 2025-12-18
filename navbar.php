


<div class="site-navbar py-2">
    <div class="search-wrap">
        <div class="container">
            <!-- <a href="#" class="search-close js-search-close"><span class="icon-close2"></span></a> -->
         <!--  <form onsubmit="searchMedicine(); return false;">
    <input type="text" id="medicineName" class="form-control" placeholder="Search keyword and hit enter..." required>
</form> -->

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
    let queryString = `search-results.php?medicine_name=${encodeURIComponent(medicineName)}&user_lat=${lat}&user_lon=${lon}`;
    window.location.href = queryString;
}
</script>

        </div>
    </div>

    <div class="container">
        <div class="d-flex align-items-center justify-content-between">
            <div class="logo">
                <div class="site-logo">
                    <a href="index.html" class="js-logo-clone">Pharma</a>
                </div>
            </div>
            <div class="main-nav d-none d-lg-block">
                <nav class="site-navigation text-right text-md-center" role="navigation">
                    <ul class="site-menu js-clone-nav d-none d-lg-block">
                        <li class="active"><a href="index.php">Home</a></li>
                        <li><a href="shop.php">Store</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="contact.php">Contact</a></li>
                         <li><a href="auth-login.php">User Login</a></li>
                           <li><a href="supplier-module/auth-login.php">Supplier Login</a></li>
                        
                    </ul>
                </nav>
            </div>
            <div class="icons">
                <!-- <a href="#" class="icons-btn d-inline-block js-search-open"><span class="icon-search"></span></a> -->
              <!--   <a href="cart.php" class="icons-btn d-inline-block bag">
                    <span class="icon-shopping-bag"></span>
                    <span class="number">2</span>
                </a> -->
                <a href="#" class="site-menu-toggle js-menu-toggle ml-3 d-inline-block d-lg-none"><span
                        class="icon-menu"></span></a>

            </div>
        </div>
    </div>
</div>
