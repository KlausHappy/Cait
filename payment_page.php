<?php
// Database connection
$serverName = "GabAcer\\SQLEXPRESS";
$connectionOptions = [
    "Database" => "FLIGHT",
    "Uid" => "",
    "PWD" => ""
];

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn == false)
    die(print_r(sqlsrv_errors(), true));

// Get flight search data from POST
$userid = $_POST['userid'];
$source = $_POST['from'];
$destination = $_POST['to'];
$depart_date = $_POST['depart'];
$return_date = $_POST['return'];
$adults = $_POST['adults'];
$children = $_POST['children'];
$infant = $_POST['infant'];
$cabinclass = $_POST['cabin_class'];

// Get selected flight price from flight_results.php
$selected_price = $_POST['selected_price'];
$selected_flight = $_POST['selected_flight'];

// Calculate total price based on actual flight price
$base_price = $selected_price;
$adult_price = $adults * $base_price;
$child_price = $children * ($base_price * 0.7);
$infant_price = $infant * ($base_price * 0.1);
$total_price = $adult_price + $child_price + $infant_price;

// Get user info
$sql_user = "SELECT USERNAME, EMAIL, PASSWORD FROM USERS WHERE USERID = $userid";
$result_user = sqlsrv_query($conn, $sql_user);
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
  <title>Payment - Hollanov Air</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">
      <a class="navbar-brand fw-bold" href="main.html">Hollanov Air</a>
      <div class="navbar-text">Welcome, <?php echo $username; ?>!</div>
    </div>
  </nav>

  <!-- PAYMENT SECTION -->
  <section class="py-5">
    <div class="container">
      <h1 class="h2 fw-bold mb-4">Complete Your Booking</h1>

      <div class="row g-4">
        <!-- Flight Summary Card -->
        <div class="col-lg-4">
          <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
              <h5 class="mb-0"><i class="bi bi-airplane"></i> Flight Summary</h5>
            </div>
            <div class="card-body">
              <table class="table table-borderless small mb-0">
                <tbody>
                  <tr>
                    <td class="text-muted">From:</td>
                    <td class="fw-bold"><?php echo $source; ?></td>
                  </tr>
                  <tr>
                    <td class="text-muted">To:</td>
                    <td class="fw-bold"><?php echo $destination; ?></td>
                  </tr>
                  <tr>
                    <td class="text-muted">Depart:</td>
                    <td><?php echo $depart_date; ?></td>
                  </tr>
                  <tr>
                    <td class="text-muted">Return:</td>
                    <td><?php echo $return_date; ?></td>
                  </tr>
                  <tr>
                    <td class="text-muted">Passengers:</td>
                    <td><?php echo $adults; ?> Adult(s), <?php echo $children; ?> Child(ren), <?php echo $infant; ?> Infant(s)</td>
                  </tr>
                  <tr>
                    <td class="text-muted">Cabin Class:</td>
                    <td><?php echo $cabinclass; ?></td>
                  </tr>
                </tbody>
              </table>

              <hr>

              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted">Base Price (per person):</span>
                <span>$<?php echo number_format($base_price, 2); ?></span>
              </div>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted">Adults (<?php echo $adults; ?> × $<?php echo number_format($base_price, 2); ?>):</span>
                <span>$<?php echo number_format($adult_price, 2); ?></span>
              </div>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted">Children (<?php echo $children; ?> × $<?php echo number_format($base_price * 0.7, 2); ?>):</span>
                <span>$<?php echo number_format($child_price, 2); ?></span>
              </div>
              <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="text-muted">Infants (<?php echo $infant; ?> × $<?php echo number_format($base_price * 0.1, 2); ?>):</span>
                <span>$<?php echo number_format($infant_price, 2); ?></span>
              </div>

              <hr>

              <div class="d-flex justify-content-between align-items-center">
                <span class="h5 mb-0">Total:</span>
                <span class="h4 text-primary mb-0" id="totalPrice">$<?php echo number_format($total_price, 2); ?></span>
              </div>
            </div>
          </div>
        </div>

        <!-- Payment Form Card -->
        <div class="col-lg-8">
          <div class="card shadow-sm">
            <div class="card-header bg-success text-white">
              <h5 class="mb-0"><i class="bi bi-credit-card"></i> Payment Details</h5>
            </div>
            <div class="card-body">
              <form method="POST" action="process_payment.php" id="paymentForm">
                <!-- Hidden fields -->
                <input type="hidden" name="userid" value="<?php echo $userid; ?>">
                <input type="hidden" name="from" value="<?php echo $source; ?>">
                <input type="hidden" name="to" value="<?php echo $destination; ?>">
                <input type="hidden" name="depart" value="<?php echo $depart_date; ?>">
                <input type="hidden" name="return" value="<?php echo $return_date; ?>">
                <input type="hidden" name="adults" value="<?php echo $adults; ?>">
                <input type="hidden" name="children" value="<?php echo $children; ?>">
                <input type="hidden" name="infant" value="<?php echo $infant; ?>">
                <input type="hidden" name="cabin_class" value="<?php echo $cabinclass; ?>">
                <input type="hidden" name="total_price" value="<?php echo $total_price; ?>">
                <input type="hidden" name="base_price" value="<?php echo $base_price; ?>">
                <input type="hidden" name="selected_flight" value="<?php echo $selected_flight; ?>">

                <!-- Payment Method -->
                <div class="mb-3">
                  <label class="form-label fw-bold">Payment Method</label>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_method" id="creditCard" value="Credit Card" checked>
                    <label class="form-check-label" for="creditCard">
                      <i class="bi bi-credit-card-2-front"></i> Credit Card
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_method" id="debitCard" value="Debit Card">
                    <label class="form-check-label" for="debitCard">
                      <i class="bi bi-wallet2"></i> Debit Card
                    </label>
                  </div>
                  <div class="form-check">
                    <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="PayPal">
                    <label class="form-check-label" for="paypal">
                      <i class="bi bi-paypal"></i> PayPal
                    </label>
                  </div>
                </div>

                <hr>

                <!-- Card Details -->
                <div class="row g-3">
                  <div class="col-12">
                    <label class="form-label">Cardholder Name</label>
                    <input type="text" class="form-control" name="cardholder_name" placeholder="gab" required>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Card Brand</label>
                    <select class="form-select" name="card_brand" required>
                      <option value="" selected disabled>Select card brand</option>
                      <option value="Visa">Visa</option>
                      <option value="Mastercard">Mastercard</option>
                    </select>
                  </div>

                  <div class="col-md-6">
                    <label class="form-label">Card Number</label>
                    <input type="text" class="form-control" name="card_number" placeholder="1234 5678 9101 1121" maxlength="19" required>
                  </div>
                </div>

                <hr>

                <!-- Submit Button -->
                <div class="d-grid gap-2">
                  <button type="submit" class="btn btn-success btn-lg">
                    <i class="bi bi-lock-fill"></i> Pay $<?php echo number_format($total_price, 2); ?>
                  </button>
                </div>
              </form>
              
              <!-- Cancel Button -->
              <form method="POST" action="login.php" class="mt-2">
                <input type="hidden" name="email" value="<?php echo $useremail; ?>">
                <input type="hidden" name="password" value="<?php echo $password; ?>">
                <button type="submit" class="btn btn-outline-secondary w-100">
                  <i class="bi bi-arrow-left"></i> Cancel
                </button>
              </form>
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
        <a href="#" class="text-muted text-decoration-none me-3">Privacy</a>
        <a href="#" class="text-muted text-decoration-none">Terms</a>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
