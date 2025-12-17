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

// Get search parameters
$userid = $_POST['userid'];
$from = $_POST['from'];
$to = $_POST['to'];
$depart = $_POST['depart'];
$return = $_POST['return'] ?? '';
$adults = $_POST['adults'];
$children = $_POST['children'];
$infant = $_POST['infant'];
$cabin_class = $_POST['cabin_class'];

// Get user info using prepared statement
$sql_user = "SELECT USERNAME, EMAIL, PASSWORD FROM USERS WHERE USERID = ?";
$params_user = array($userid);
$result_user = sqlsrv_query($conn, $sql_user, $params_user);

if ($result_user === false) {
    die(print_r(sqlsrv_errors(), true));
}

$row_user = sqlsrv_fetch_array($result_user);
$username = $row_user['USERNAME'];
$useremail = $row_user['EMAIL'];
$password = $row_user['PASSWORD'];

sqlsrv_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Flight Results - Hollanov Air</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
  <style>
    .flight-card {
      border-left: 4px solid #0d6efd;
      transition: all 0.3s ease;
    }
    .flight-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
    }
    .loading-spinner {
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 400px;
    }
    .airline-logo {
      width: 40px;
      height: 40px;
      object-fit: contain;
    }
  </style>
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
              <i class="bi bi-person-circle"></i> Welcome, <?php echo htmlspecialchars($username); ?>!
            </span>
          </li>

          <li class="nav-item">
            <select class="form-select form-select-sm" id="currencySelector" onchange="changeCurrency()">
              <option value="USD" selected>$ USD</option>
              <option value="PHP">₱ PHP</option>
              <option value="EUR">€ EUR</option>
              <option value="GBP">£ GBP</option>
              <option value="JPY">¥ JPY</option>
            </select>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- SEARCH SUMMARY -->
  <section class="py-4 bg-primary text-white">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-8">
          <h4 class="mb-2">
            <i class="fas fa-plane-departure me-2"></i><?php echo htmlspecialchars($from); ?> 
            <i class="fas fa-arrow-right mx-2"></i> 
            <?php echo htmlspecialchars($to); ?>
          </h4>
          <p class="mb-0">
            <i class="fas fa-calendar me-2"></i><?php echo htmlspecialchars($depart); ?>
            <?php if ($return): ?>
              <i class="fas fa-arrow-right mx-2"></i><?php echo htmlspecialchars($return); ?>
            <?php endif; ?>
            <span class="ms-3">
              <i class="fas fa-users me-2"></i><?php echo htmlspecialchars($adults); ?> Adult(s), <?php echo htmlspecialchars($children); ?> Child(ren), <?php echo htmlspecialchars($infant); ?> Infant(s)
            </span>
            <span class="ms-3">
              <i class="fas fa-chair me-2"></i><?php echo htmlspecialchars($cabin_class); ?>
            </span>
          </p>
        </div>
        <div class="col-md-4 text-end">
          <a href="main.html" class="btn btn-light">
            <i class="fas fa-search me-2"></i>New Search
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- FLIGHT RESULTS -->
  <section class="py-5">
    <div class="container">
      <div class="row">
        <!-- FILTERS SIDEBAR -->
        <div class="col-lg-3 mb-4">
          <div class="card shadow-sm">
            <div class="card-header bg-white">
              <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filters</h5>
            </div>
            <div class="card-body">
              <div class="mb-3">
                <label class="form-label fw-bold small">Sort By</label>
                <select class="form-select form-select-sm" id="sortFilter">
                  <option value="price">Price (Low to High)</option>
                  <option value="duration">Duration (Shortest)</option>
                  <option value="departure">Departure Time</option>
                </select>
              </div>
              
              <div class="mb-3">
                <label class="form-label fw-bold small">Stops</label>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="directOnly" checked>
                  <label class="form-check-label small" for="directOnly">Direct flights only</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="oneStop">
                  <label class="form-check-label small" for="oneStop">1 Stop</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" id="twoStop">
                  <label class="form-check-label small" for="twoStop">2+ Stops</label>
                </div>
              </div>

              <div class="mb-3">
                <label class="form-label fw-bold small">Max Price</label>
                <input type="range" class="form-range" id="priceRange" min="0" max="1000" step="10" value="1000">
                <div class="d-flex justify-content-between small">
                  <span>$0</span>
                  <span id="maxPriceDisplay">$1,000</span>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- RESULTS LIST -->
        <div class="col-lg-9">
          <div id="loadingSpinner" class="loading-spinner">
            <div class="text-center">
              <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                <span class="visually-hidden">Loading...</span>
              </div>
              <p class="mt-3 text-muted">Searching for available flights...</p>
            </div>
          </div>

          <div id="flightResults" style="display: none;">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 id="resultsCount">0 flights found</h5>
            </div>
            
            <div id="flightCards"></div>
          </div>

          <div id="noResults" style="display: none;" class="text-center py-5">
            <i class="fas fa-plane-slash fa-4x text-muted mb-3"></i>
            <h4>No Flights Found</h4>
            <p class="text-muted">Try adjusting your search criteria or dates.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Hidden form for proceeding to payment -->
  <form id="proceedForm" method="POST" action="payment_page.php" style="display: none;">
    <input type="hidden" name="userid" value="<?php echo htmlspecialchars($userid); ?>">
    <input type="hidden" name="from" value="<?php echo htmlspecialchars($from); ?>">
    <input type="hidden" name="to" value="<?php echo htmlspecialchars($to); ?>">
    <input type="hidden" name="depart" value="<?php echo htmlspecialchars($depart); ?>">
    <input type="hidden" name="return" value="<?php echo htmlspecialchars($return); ?>">
    <input type="hidden" name="adults" value="<?php echo htmlspecialchars($adults); ?>">
    <input type="hidden" name="children" value="<?php echo htmlspecialchars($children); ?>">
    <input type="hidden" name="infant" value="<?php echo htmlspecialchars($infant); ?>">
    <input type="hidden" name="cabin_class" value="<?php echo htmlspecialchars($cabin_class); ?>">
    <input type="hidden" name="selected_price" id="selectedPrice" value="">
    <input type="hidden" name="selected_flight" id="selectedFlight" value="">
  </form>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="currency.js"></script>
  <script>
    // Flight search parameters
    var searchParams = {
      from: '<?php echo htmlspecialchars($from); ?>',
      to: '<?php echo htmlspecialchars($to); ?>',
      depart: '<?php echo htmlspecialchars($depart); ?>',
      return: '<?php echo htmlspecialchars($return); ?>',
      adults: <?php echo intval($adults); ?>,
      children: <?php echo intval($children); ?>,
      infant: <?php echo intval($infant); ?>,
      cabin_class: '<?php echo htmlspecialchars($cabin_class); ?>'
    };
  </script>
  <script src="flight_search.js"></script>
</body>
</html>
