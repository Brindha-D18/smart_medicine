<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>

    
</body>
</html>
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


     <?php include('navbar.php'); ?>

    <div class="site-section">
      <div class="container">
        
        <div class="row">
          <div class="col-lg-6">
          
         
        </div>
    
        <div class="row">
      
        <h2 class="text-center mt-4">Search Results</h2>
        <div class="row" id="medicineResults">Loading...</div>
    
<script src="baseurl.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const urlParams = new URLSearchParams(window.location.search);
        const medicineName = urlParams.get("medicine_name");
        const userLat = urlParams.get("user_lat");
        const userLon = urlParams.get("user_lon");

        if (!medicineName || !userLat || !userLon) {
            document.getElementById("medicineResults").innerHTML = "<p class='text-center text-danger'>Invalid search parameters.</p>";
            return;
        }

        fetchMedicineData(medicineName, userLat, userLon);
    });

    function fetchMedicineData(medicineName, lat, lon) {
        let apiURL = `nearest-medicine.php?medicine_name=${encodeURIComponent(medicineName)}&user_lat=${lat}&user_lon=${lon}`;
        console.log("API URL:", apiURL);

        fetch(apiURL)
        .then(response => response.json())
        .then(data => {
            let resultHTML = "";
            if (data.length > 0) {
                data.forEach(medicine => {
                    resultHTML += `
                        <div class="col-sm-6 col-lg-4 text-center item mb-4">
                            ${medicine.on_sale ? '<span class="tag">Sale</span>' : ''}
                            <a href="shop-single.php?medicine_id=${medicine.id}"> 
                                <img src="${baseUrl}${medicine.image}" alt="${medicine.product_name}" class="img-fluid">
                            </a>
                            <h3 class="text-dark">
                                <a href="shop-single.php?medicine_id=${medicine.id}">${medicine.product_name}</a>
                            </h3>
                            <p class="price">${medicine.old_price ? `<del>$${medicine.old_price}</del> &mdash; ` : ''} $${medicine.price}</p>
                             <p class="price">Supplier Information: ${medicine.supplier_information}</p>
                            <p class="price">Stock: ${medicine.stock_quantity}</p>
                            <p class="price">Location: ${medicine.location}</p>
                            <p class="price">Distance: ${medicine.distance.toFixed(2)} km</p>
                        </div>
                    `;
                });
            } else {
                resultHTML = "<p class='text-center text-danger'>No nearby medicines found.</p>";
            }
            document.getElementById("medicineResults").innerHTML = resultHTML;
        })
        .catch(error => {
            console.error("Error fetching data:", error);
            document.getElementById("medicineResults").innerHTML = "<p class='text-center text-danger'>Error fetching medicine data. Please try again.</p>";
        });
    }
    </script>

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