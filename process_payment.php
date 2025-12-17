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

// Get data from POST
$userid = $_POST['userid'];
$source = $_POST['from'];
$destination = $_POST['to'];
$depart_date = $_POST['depart'];
$return_date = $_POST['return'];
$adults = $_POST['adults'];
$children = $_POST['children'];
$infant = $_POST['infant'];
$cabinclass = $_POST['cabin_class'];
$total_price = $_POST['total_price'];
$payment_method = $_POST['payment_method'];
$cardholder_name = $_POST['cardholder_name'];
$card_number = $_POST['card_number'];
$card_brand = $_POST['card_brand'];

// Step 1: Insert flight search
$sql_flight = "INSERT INTO FLIGHTS (SOURCE, DESTINATION, DEPART_DATE, RETURN_DATE, ADULTS, CHILDREN, INFANT, CABINCLASS, USERID) 
               VALUES ('$source', '$destination', '$depart_date', '$return_date', $adults, $children, $infant, '$cabinclass', $userid)";
$result_flight = sqlsrv_query($conn, $sql_flight);

if ($result_flight) {
    // Get the inserted FLIGHTID
    $sql_get_id = "SELECT @@IDENTITY AS FLIGHTID";
    $result_id = sqlsrv_query($conn, $sql_get_id);
    $row_id = sqlsrv_fetch_array($result_id);
    $flight_id = $row_id['FLIGHTID'];
    
    // Step 2: Insert payment record
    $sql_payment = "INSERT INTO PAYMENTS (FLIGHTID, USERID, AMOUNT, CURRENCY, PAYMENT_METHOD, PAYMENT_STATUS, CARD_NUMBER, CARD_BRAND, CARDHOLDER_NAME) 
                    VALUES ($flight_id, $userid, $total_price, 'PHP', '$payment_method', 'Completed', '$card_number', '$card_brand', '$cardholder_name')";
    $result_payment = sqlsrv_query($conn, $sql_payment);
    
    if ($result_payment) {
        // Get user credentials for redirect
        $sql_user = "SELECT EMAIL, PASSWORD FROM USERS WHERE USERID = $userid";
        $result_user = sqlsrv_query($conn, $sql_user);
        $row_user = sqlsrv_fetch_array($result_user);
        $email = $row_user['EMAIL'];
        $password = $row_user['PASSWORD'];
        
        sqlsrv_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Payment Successful</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-lg border-success">
          <div class="card-header bg-success text-white text-center">
            <h3><i class="fas fa-check-circle"></i> Payment Successful!</h3>
          </div>
          <div class="card-body text-center">
            <h5 class="text-success mb-4">Your booking has been confirmed!</h5>
            <p><strong>Amount Paid:</strong> ₱<?php echo number_format($total_price); ?></p>
            <p><strong>Route:</strong> <?php echo $source; ?> → <?php echo $destination; ?></p>
            <p><strong>Card:</strong> <?php echo $card_brand; ?> (<?php echo $card_number; ?>)</p>
            <p><strong>Cardholder:</strong> <?php echo $cardholder_name; ?></p>
            <hr>
            <form method="POST" action="login.php">
              <input type="hidden" name="email" value="<?php echo $email; ?>">
              <input type="hidden" name="password" value="<?php echo $password; ?>">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-home me-2"></i>Return to Homepage
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
    } else {
        echo "Payment failed: " . print_r(sqlsrv_errors(), true);
    }
} else {
    echo "Flight booking failed: " . print_r(sqlsrv_errors(), true);
}
?>
