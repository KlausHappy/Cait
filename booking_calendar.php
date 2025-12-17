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

$userid = $_POST['userid'];

$sql_user = "SELECT USERNAME, EMAIL, PASSWORD FROM USERS WHERE USERID = $userid";
$result_user = sqlsrv_query($conn, $sql_user);

if ($result_user && sqlsrv_has_rows($result_user)) {
    $row_user = sqlsrv_fetch_array($result_user);
    $username = $row_user['USERNAME'];
    $useremail = $row_user['EMAIL'];
    $password = $row_user['PASSWORD'];
} else {
    die("User not found");
}

$sql = "SELECT * FROM FLIGHTS WHERE USERID = $userid ORDER BY DEPART_DATE ASC";
$result = sqlsrv_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Flight Schedule - Hollanov Air</title>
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
                        <form method="POST" action="login.php" style="display: inline;">
                            <input type="hidden" name="email" value="<?php echo $useremail; ?>">
                            <input type="hidden" name="password" value="<?php echo $password; ?>">
                            <button type="submit" class="btn btn-link nav-link" style="border: none; background: none; padding: 0; text-decoration: none;">
                                <i class="bi bi-house-fill"></i> Home
                            </button>
                        </form>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="booking_calendar.php" style="display: inline;">
                            <input type="hidden" name="userid" value="<?php echo $userid; ?>">
                            <button type="submit" class="btn btn-link nav-link active" style="border: none; background: none; padding: 0; text-decoration: none;">
                                <i class="bi bi-calendar-check"></i> Schedule
                            </button>
                        </form>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="destinations.php" style="display: inline;">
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

    <section class="py-5">
        <div class="container">
            <h2 class="mb-4">
                <i class="bi bi-calendar-event text-primary"></i> My Flight Schedule
            </h2>

            <?php
            if ($result && sqlsrv_has_rows($result)) {
                while ($row = sqlsrv_fetch_array($result)):
                    $departDate = $row['DEPART_DATE']->format('M d, Y');
                    $returnDate = $row['RETURN_DATE'] ? $row['RETURN_DATE']->format('M d, Y') : 'N/A';
                    $totalPassengers = $row['ADULTS'] + $row['CHILDREN'] + $row['INFANT'];
            ?>

            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center mb-3">
                                <i class="bi bi-airplane-fill text-primary me-2" style="font-size: 24px;"></i>
                                <h5 class="mb-0"><?php echo $row['SOURCE']; ?> → <?php echo $row['DESTINATION']; ?></h5>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <small class="text-muted d-block">
                                        <i class="bi bi-calendar-event"></i> DEPARTURE
                                    </small>
                                    <strong><?php echo $departDate; ?></strong>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <small class="text-muted d-block">
                                        <i class="bi bi-calendar-check"></i> RETURN
                                    </small>
                                    <strong><?php echo $returnDate; ?></strong>
                                </div>
                            </div>

                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <small class="text-muted d-block">
                                        <i class="bi bi-people-fill"></i> PASSENGERS
                                    </small>
                                    <span><?php echo $totalPassengers; ?> passenger(s) (<?php echo $row['ADULTS']; ?> Adults, <?php echo $row['CHILDREN']; ?> Children, <?php echo $row['INFANT']; ?> Infant)</span>
                                </div>
                                <div class="col-md-6">
                                    <small class="text-muted d-block">
                                        <i class="bi bi-star-fill"></i> CLASS
                                    </small>
                                    <span class="badge bg-primary"><?php echo $row['CABINCLASS']; ?></span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 text-end">
                            <button class="btn btn-sm btn-outline-primary mb-2" data-bs-toggle="modal" data-bs-target="#flightModal<?php echo $row['FLIGHTID']; ?>">
                                <i class="bi bi-eye-fill"></i> View Details
                            </button>

                            <form method="POST" action="delete_flight.php" style="display:inline;">
                                <input type="hidden" name="userid" value="<?php echo $userid; ?>">
                                <input type="hidden" name="delete_flightid" value="<?php echo $row['FLIGHTID']; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger mb-2">
                                    <i class="bi bi-trash-fill"></i> Cancel
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="flightModal<?php echo $row['FLIGHTID']; ?>" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">
                                <i class="bi bi-airplane-fill me-2"></i> Flight Details
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="text-muted small">FROM</label>
                                    <p class="fw-bold mb-0"><?php echo $row['SOURCE']; ?></p>
                                </div>
                                <div class="col-6">
                                    <label class="text-muted small">TO</label>
                                    <p class="fw-bold mb-0"><?php echo $row['DESTINATION']; ?></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <label class="text-muted small">DEPARTURE</label>
                                    <p class="fw-bold mb-0"><?php echo $departDate; ?></p>
                                </div>
                                <div class="col-6">
                                    <label class="text-muted small">RETURN</label>
                                    <p class="fw-bold mb-0"><?php echo $returnDate; ?></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row mb-3">
                                <div class="col-4">
                                    <label class="text-muted small">ADULTS</label>
                                    <p class="fw-bold mb-0"><?php echo $row['ADULTS']; ?></p>
                                </div>
                                <div class="col-4">
                                    <label class="text-muted small">CHILDREN</label>
                                    <p class="fw-bold mb-0"><?php echo $row['CHILDREN']; ?></p>
                                </div>
                                <div class="col-4">
                                    <label class="text-muted small">INFANT</label>
                                    <p class="fw-bold mb-0"><?php echo $row['INFANT']; ?></p>
                                </div>
                            </div>
                            <hr>
                            <div class="mb-0">
                                <label class="text-muted small">CABIN CLASS</label>
                                <p class="fw-bold mb-0"><?php echo $row['CABINCLASS']; ?></p>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <?php
                endwhile;
            } else {
                echo '<div class="card shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-calendar-x text-muted" style="font-size: 64px;"></i>
                        <h5 class="text-muted mt-3">No Flights Scheduled</h5>
                        <p class="text-muted mb-0">You don\'t have any flight searches yet. Start planning your trip!</p>
                    </div>
                </div>';
            }
            ?>
        </div>
    </section>

    <footer class="py-4 bg-white border-top mt-5">
        <div class="container text-center text-muted">
            <span>© 2025 Hollanov Air. All rights reserved.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
sqlsrv_close($conn);
?>
