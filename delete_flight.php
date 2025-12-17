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
$delete_flightid = $_POST['delete_flightid'];

// Step 1: Delete payment record first (foreign key constraint)
$delete_payment_sql = "DELETE FROM PAYMENTS WHERE FLIGHTID = ? AND USERID = ?";
$params_payment = array($delete_flightid, $userid);
sqlsrv_query($conn, $delete_payment_sql, $params_payment);

// Step 2: Delete flight record
$delete_flight_sql = "DELETE FROM FLIGHTS WHERE FLIGHTID = ? AND USERID = ?";
$params_flight = array($delete_flightid, $userid);
$result = sqlsrv_query($conn, $delete_flight_sql, $params_flight);

sqlsrv_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Flight Cancelled - Hollanov Air</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center mt-5">
            <div class="col-md-6">
                <div class="alert alert-success alert-dismissible fade show shadow" role="alert">
                    <h4 class="alert-heading">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor" class="bi bi-check-circle-fill me-2" viewBox="0 0 16 16">
                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg>
                        Flight Cancelled!
                    </h4>
                    <p class="mb-0">Your flight has been cancelled successfully.</p>
                </div>

                <form method="POST" action="booking_calendar.php">
                    <input type="hidden" name="userid" value="<?php echo $userid; ?>">
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Return to Schedule</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
