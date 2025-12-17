<?php
$serverName = "GabAcer\\SQLEXPRESS";
$connectionOptions = [
    "Database" => "FLIGHT",
    "Uid" => "",
    "PWD" => ""
];

$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn == false)
    die(print_r(sqlsrv_errors(), true));
else
    echo '';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT USERID, USERNAME, EMAIL, PASSWORD FROM USERS WHERE EMAIL = '$email' AND PASSWORD = '$password'";
$result = sqlsrv_query($conn, $sql);

if (sqlsrv_has_rows($result)) {
    $row = sqlsrv_fetch_array($result);
    $userid = $row['USERID'];
    $username = $row['USERNAME'];
    $useremail = $row['EMAIL'];
    $password = $row['PASSWORD'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Hollanov Air – Flights & Hotels</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">
  <!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
  <div class="container">
    <a class="navbar-brand fw-bold" href="main.html">
      <i class="bi bi-airplane-fill text-primary"></i> Hollanov Air
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-center gap-2">
        <li class="nav-item">
          <span class="navbar-text me-2">
            <i class="bi bi-person-circle"></i> Welcome, <?php echo $username; ?>!
          </span>
        </li>

        <li class="nav-item">
          <form method="POST" action="login.php" style="display: inline">
            <input type="hidden" name="email" value="<?php echo $useremail; ?>">
            <input type="hidden" name="password" value="<?php echo $password; ?>">
            <button type="submit" class="btn btn-link nav-link active" style="border: none; background: none; padding: 0; text-decoration: none;">
              <i class="bi bi-house-fill"></i> Home
            </button>
          </form>
        </li>

        <li class="nav-item">
          <form method="POST" action="booking_calendar.php" style="display: inline">
            <input type="hidden" name="userid" value="<?php echo $userid; ?>">
            <button type="submit" class="btn btn-link nav-link" style="border: none; background: none; padding: 0; text-decoration: none;">
              <i class="bi bi-calendar-check"></i> Schedule
            </button>
          </form>
        </li>

        <li class="nav-item">
          <form method="POST" action="destinations.php" style="display: inline">
            <input type="hidden" name="userid" value="<?php echo $userid; ?>">
            <button type="submit" class="btn btn-link nav-link" style="border: none; background: none; padding: 0; text-decoration: none;">
              <i class="bi bi-geo-alt-fill"></i> Destinations
            </button>
          </form>
        </li>
        
        <li class="nav-item">
          <form method="POST" action="accounts.php" style="display: inline">
            <input type="hidden" name="userid" value="<?php echo $userid; ?>">
            <button type="submit" class="btn btn-link nav-link" style="border: none; background: none; padding: 0; text-decoration: none;">
              <i class="bi bi-person-badge"></i> Account
            </button>
          </form>
        </li>

        <li class="nav-item">
          <select class="form-select form-select-sm" id="currencySelector" onchange="changeCurrency()">
              <option value="PHP" selected>₱ PHP</option>
              <option value="USD">$ USD</option>
              <option value="EUR">€ EUR</option>
              <option value="GBP">£ GBP</option>
              <option value="JPY">¥ JPY</option>
          </select>
        </li>

        <li class="nav-item">
          <a class="btn btn-outline-danger btn-sm" href="main.html">
            <i class="bi bi-box-arrow-right"></i> Logout
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

  <section class="py-5" id="search-section">
    <div class="container">
      <div class="mb-4">
        <h1 class="h2 fw-bold mb-1">Hollanov Air</h1>
        <p class="text-muted mb-0">Search flights worldwide</p>
      </div>

      <div class="bg-white rounded-3 p-4 shadow-sm">
        <form method="POST" action="flight_results.php">
          <input type="hidden" name="userid" value="<?php echo $userid; ?>">

          <div class="row g-3 mb-3">
          <div class="col-md-3">
            <label class="form-label text-uppercase text-muted small fw-semibold">FROM</label>
            <select class="form-select" name="from" required>
              <option value="" selected disabled>Select PH airport</option>
              <option value="MNL">Philippines (MNL) - Manila</option>
              <option value="CEB">Philippines (CEB) - Cebu</option>
              <option value="DVO">Philippines (DVO) - Davao</option>
              <option value="CRK">Philippines (CRK) - Clark</option>
            </select>
          </div>

          <div class="col-md-3">
          <label class="form-label text-uppercase text-muted small fw-semibold">TO</label>
          <select class="form-select" name="to" required>
            <option value="" selected disabled>Select destination</option>
            <option value="HKG">Hong Kong (HKG)</option>
            <option value="SIN">Singapore (SIN)</option>
            <option value="ICN">South Korea (ICN) - Seoul/Incheon</option>
            <option value="NRT">Japan (NRT) - Tokyo/Narita</option>
            <option value="BKK">Thailand (BKK) - Bangkok</option>
            <option value="DXB">UAE (DXB) - Dubai</option>
            <option value="SYD">Australia (SYD) - Sydney</option>
            <option value="LHR">United Kingdom (LHR) - London/Heathrow</option>
            <option value="LAX">USA (LAX) - Los Angeles</option>
          </select>
        </div>

            <div class="col-md-3">
              <label class="form-label text-uppercase text-muted small fw-semibold">DEPART</label>
              <input type="date" class="form-control" name="depart" placeholder="mm/dd/yyyy" required>
            </div>
            <div class="col-md-3">
              <label class="form-label text-uppercase text-muted small fw-semibold">RETURN</label>
              <input type="date" class="form-control" name="return" placeholder="mm/dd/yyyy">
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-2">
              <label class="form-label text-uppercase text-muted small fw-semibold">ADULTS</label>
              <select class="form-select" name="adults" required>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
              </select>
              <small class="text-muted">12+ years</small>
            </div>
            <div class="col-md-2">
              <label class="form-label text-uppercase text-muted small fw-semibold">CHILDREN</label>
              <select class="form-select" name="children" required>
                <option value="0">0</option>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
              </select>
              <small class="text-muted">2 - 11 years</small>
            </div>
            <div class="col-md-2">
              <label class="form-label text-uppercase text-muted small fw-semibold">INFANT</label>
              <select class="form-select" name="infant" required>
                <option value="0">0</option>
                <option value="1">1</option>
                <option value="2">2</option>
              </select>
              <small class="text-muted">under 2 years</small>
            </div>
            <div class="col-md-3">
              <label class="form-label text-uppercase text-muted small fw-semibold">CABIN CLASS</label>
              <select class="form-select" name="cabin_class" required>
                <option value="Economy">Economy</option>
                <option value="Premium Economy">Premium Economy</option>
                <option value="Business">Business</option>
                <option value="First Class">First Class</option>
              </select>
            </div>
          </div>

          <div class="row">
            <div class="col-12 text-end">
              <button type="submit" class="btn btn-primary px-5 py-2">Search flights</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </section>

  <!-- HOT DEALS SECTION (with dropdown) -->
<section class="py-5 bg-light" id="destinations">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">Hot Hotel Deals</h2>
            <form method="POST" action="destinations.php" style="display: inline;">
                <input type="hidden" name="userid" value="<?php echo $userid; ?>">
                <button type="submit" class="small text-primary fw-semibold text-decoration-none" style="border: none; background: none; padding: 0; cursor: pointer;">See more deals &rarr;</button>
            </form>
        </div>
        
        <div class="row mb-4">
            <div class="col-md-6 mx-auto">
                <div class="d-flex gap-2">
                    <select class="form-select" id="hotelCityDropdown">
                        <option value="Tokyo" selected>Tokyo, Japan</option>
                        <option value="Paris">Paris, France</option>
                        <option value="New York">New York, USA</option>
                        <option value="London">London, UK</option>
                        <option value="Dubai">Dubai, UAE</option>
                        <option value="Singapore">Singapore</option>
                        <option value="Sydney">Sydney, Australia</option>
                        <option value="Bangkok">Bangkok, Thailand</option>
                        <option value="Hong Kong">Hong Kong</option>
                        <option value="Seoul">Seoul, South Korea</option>
                    </select>
                    <button class="btn btn-primary" type="button" id="hotelSearchButton">Search Hotels</button>
                </div>
            </div>
        </div>

        <div class="row g-4" id="hot-deals-grid"></div>
    </div>
</section>

<!-- POPULAR DESTINATIONS SECTION -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4 mb-0">Popular Destinations</h2>
            <form method="POST" action="destinations.php" style="display: inline;">
                <input type="hidden" name="userid" value="<?php echo $userid; ?>">
                <button type="submit" class="small text-primary fw-semibold text-decoration-none" style="border: none; background: none; padding: 0; cursor: pointer;">Explore more &rarr;</button>
            </form>
        </div>
        
        <div class="row mb-4">
            <div class="col-md-6 mx-auto">
                <div class="d-flex gap-2">
                    <select class="form-select" id="destCityDropdown">
                        <option value="298573" selected>Manila, Philippines</option>
                        <option value="298184">Tokyo, Japan</option>
                        <option value="294217">New York City, USA</option>
                        <option value="187147">London, UK</option>
                        <option value="293916">Paris, France</option>
                        <option value="304463">Singapore</option>
                        <option value="295424">Dubai, UAE</option>
                        <option value="298085">Bangkok, Thailand</option>
                    </select>
                    <button class="btn btn-primary" type="button" id="destSearchButton">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </div>
        </div>
        
        <div class="row g-4" id="destinationsGrid"></div>
    </div>
</section>

  <!-- FOOTER -->
  <footer class="py-4 bg-white border-top">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center small text-muted">
      <span>© 2025 Hollanov Air. All rights reserved.</span>
      <div class="mt-2 mt-md-0">
        <a href="#" class="text-muted text-decoration-none me-3">
          <i class="bi bi-shield-lock"></i> Privacy
        </a>
        <a href="#" class="text-muted text-decoration-none">
          <i class="bi bi-file-text"></i> Terms
        </a>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="hotel.js"></script>
<script src="tripadvisor.js"></script>
<script src="currency.js"></script>
</body>
</html>

<?php
} else {
    echo '<script>alert("Invalid email or password!"); window.location.href = "main.html";</script>';
}

sqlsrv_close($conn);
?>
