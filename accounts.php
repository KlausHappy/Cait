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

$userid = $_POST['userid'];

$sql_user = "SELECT USERID, USERNAME, EMAIL, PASSWORD FROM USERS WHERE USERID = $userid";
$result_user = sqlsrv_query($conn, $sql_user);

if ($result_user && sqlsrv_has_rows($result_user)) {
    $row_user = sqlsrv_fetch_array($result_user);
    $userid = $row_user['USERID'];
    $username = $row_user['USERNAME'];
    $useremail = $row_user['EMAIL'];
    $password = $row_user['PASSWORD'];
} else {
    die("User not found");
}

$sql_flights = "SELECT COUNT(*) AS flight_count FROM FLIGHTS WHERE USERID = $userid";
$result_flights = sqlsrv_query($conn, $sql_flights);
$row_flights = sqlsrv_fetch_array($result_flights);
$flight_count = $row_flights['flight_count'];

$sql_payments = "SELECT P.PAYMENT_ID, P.AMOUNT, P.CURRENCY, P.PAYMENT_METHOD, P.PAYMENT_STATUS, P.PAYMENT_DATE, 
                        P.CARD_NUMBER, P.CARD_BRAND, P.CARDHOLDER_NAME, 
                        F.SOURCE, F.DESTINATION, F.DEPART_DATE
                 FROM PAYMENTS P
                 INNER JOIN FLIGHTS F ON P.FLIGHTID = F.FLIGHTID
                 WHERE P.USERID = $userid
                 ORDER BY P.PAYMENT_DATE DESC";
$result_payments = sqlsrv_query($conn, $sql_payments);

$sql_payment_count = "SELECT COUNT(*) AS payment_count, SUM(AMOUNT) AS total_spent FROM PAYMENTS WHERE USERID = $userid";
$result_payment_count = sqlsrv_query($conn, $sql_payment_count);
$row_payment_count = sqlsrv_fetch_array($result_payment_count);
$payment_count = $row_payment_count['payment_count'];
$total_spent = $row_payment_count['total_spent'] ? $row_payment_count['total_spent'] : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>My Account - Hollanov Air</title>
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
              <button type="submit" class="btn btn-link nav-link" style="border: none; background: none; padding: 0; text-decoration: none;">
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
              <button type="submit" class="btn btn-link nav-link active" style="border: none; background: none; padding: 0; text-decoration: none;">
                <i class="bi bi-person-badge"></i> Account
              </button>
            </form>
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

          <li class="nav-item">
            <a class="btn btn-outline-danger btn-sm" href="main.html">
              <i class="bi bi-box-arrow-right"></i> Logout
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- ACCOUNT SECTION -->
  <section class="py-5">
    <div class="container">
      <h1 class="h2 fw-bold mb-4">
        <i class="bi bi-person-circle text-primary"></i> My Account
      </h1>

      <div class="row g-4">
        <!-- Account Information Card -->
        <div class="col-lg-6">
          <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0"><i class="bi bi-person-fill me-2"></i>Account Information</h5>
            </div>
            <div class="card-body">
              <table class="table table-borderless mb-0">
                <tbody>
                  <tr>
                    <th scope="row" class="text-muted" width="40%">User ID:</th>
                    <td><?php echo $userid; ?></td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-muted">Username:</th>
                    <td><?php echo $username; ?></td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-muted">Email:</th>
                    <td><?php echo $useremail; ?></td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-muted">Total Flight Searches:</th>
                    <td><?php echo $flight_count; ?></td>
                  </tr>
                  <tr>
                    <th scope="row" class="text-muted">Member Since:</th>
                    <td><?php echo date('F Y'); ?></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- Payment Statistics Card -->
        <div class="col-lg-6">
          <div class="card shadow-sm h-100">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0"><i class="bi bi-credit-card me-2"></i>Payment Statistics</h5>
            </div>
            <div class="card-body">
              <div class="row text-center mb-3">
                <div class="col-6">
                  <div class="border rounded p-3">
                    <h3 class="text-success mb-0"><?php echo $payment_count; ?></h3>
                    <small class="text-muted">Total Payments</small>
                  </div>
                </div>
                <div class="col-6">
                  <div class="border rounded p-3">
                    <h3 class="text-primary mb-0 price" data-base-price="<?php echo $total_spent; ?>">$<?php echo number_format($total_spent, 2); ?></h3>
                    <small class="text-muted">Total Spent</small>
                  </div>
                </div>
              </div>
              <div class="alert alert-info small mb-0">
                <i class="bi bi-info-circle me-2"></i>You have made <strong><?php echo $payment_count; ?></strong> successful payment<?php echo $payment_count != 1 ? 's' : ''; ?>.
              </div>
            </div>
          </div>
        </div>

        <!-- Payment History Card -->
        <div class="col-12">
          <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Payment History</h5>
            </div>
            <div class="card-body">
              <?php if ($payment_count > 0): ?>
                <div class="table-responsive">
                  <table class="table table-hover mb-0">
                    <thead class="table-light">
                      <tr>
                        <th>Date</th>
                        <th>Flight Route</th>
                        <th>Amount</th>
                        <th>Payment Method</th>
                        <th>Card</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php while ($payment = sqlsrv_fetch_array($result_payments)): ?>
                        <tr>
                          <td>
                            <small><?php echo $payment['PAYMENT_DATE']->format('M d, Y'); ?></small>
                          </td>
                          <td>
                            <strong><?php echo $payment['SOURCE']; ?></strong>
                            <i class="bi bi-arrow-right mx-1 text-muted small"></i>
                            <strong><?php echo $payment['DESTINATION']; ?></strong>
                          </td>
                          <td>
                            <span class="badge bg-success price" data-base-price="<?php echo $payment['AMOUNT']; ?>">$<?php echo number_format($payment['AMOUNT'], 2); ?></span>
                          </td>
                          <td>
                            <small><?php echo $payment['PAYMENT_METHOD']; ?></small>
                          </td>
                          <td>
                            <small>
                              <?php echo $payment['CARD_BRAND']; ?><br>
                              <span class="text-muted">**** <?php echo substr($payment['CARD_NUMBER'], -4); ?></span>
                            </small>
                          </td>
                          <td>
                            <?php if ($payment['PAYMENT_STATUS'] == 'Completed'): ?>
                              <span class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i>Completed
                              </span>
                            <?php else: ?>
                              <span class="badge bg-warning">
                                <?php echo $payment['PAYMENT_STATUS']; ?>
                              </span>
                            <?php endif; ?>
                          </td>
                        </tr>
                      <?php endwhile; ?>
                    </tbody>
                  </table>
                </div>
              <?php else: ?>
                <div class="text-center text-muted py-4">
                  <i class="bi bi-credit-card" style="font-size: 3rem; opacity: 0.5;"></i>
                  <p class="mb-0 mt-3">No payment history yet. Make your first booking!</p>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="py-4 bg-white border-top mt-5">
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
  <script src="currency.js"></script>
</body>
</html>

<?php
sqlsrv_close($conn);
?>
