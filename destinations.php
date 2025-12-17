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

sqlsrv_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Popular Destinations - Hollanov Air</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        .destination-card {
            border: 0;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .destination-card:hover {
            transform: translateY(-5px);
        }
        .destination-card img {
            height: 250px;
            object-fit: cover;
        }
        .hero-destinations {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 4rem 0;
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
                            <button type="submit" class="btn btn-link nav-link" style="border: none; background: none; padding: 0; text-decoration: none;">
                                <i class="bi bi-calendar-check"></i> Schedule
                            </button>
                        </form>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="destinations.php" style="display: inline;">
                            <input type="hidden" name="userid" value="<?php echo $userid; ?>">
                            <button type="submit" class="btn btn-link nav-link active" style="border: none; background: none; padding: 0; text-decoration: none;">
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

    <!-- HERO SECTION -->
    <section class="hero-destinations">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">
                <i class="bi bi-globe-americas me-3"></i>Explore the World
            </h1>
            <p class="lead">
                <i class="bi bi-tags-fill me-2"></i>Discover amazing destinations at unbeatable prices
            </p>
        </div>
    </section>

    <!-- DESTINATIONS GRID -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h3">
                    <i class="bi bi-compass text-primary"></i> Popular Destinations
                </h2>
                <div class="d-flex gap-2">
                    <select id="citySelector" class="form-select form-select-sm" style="width: 250px;">
                        <option value="Manila|14.5995|120.9842" selected>Manila, Philippines</option>
                        <option value="Tokyo|35.6762|139.6503">Tokyo, Japan</option>
                        <option value="Singapore|1.3521|103.8198">Singapore</option>
                        <option value="Bangkok|13.7563|100.5018">Bangkok, Thailand</option>
                        <option value="Hong Kong|22.3193|114.1694">Hong Kong</option>
                        <option value="Seoul|37.5665|126.9780">Seoul, South Korea</option>
                        <option value="Dubai|25.2048|55.2708">Dubai, UAE</option>
                        <option value="Sydney|-33.8688|151.2093">Sydney, Australia</option>
                        <option value="London|51.5074|-0.1278">London, UK</option>
                        <option value="New York|40.7128|-74.0060">New York, USA</option>
                    </select>
                    <button class="btn btn-primary btn-sm" id="destSearchButton">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </div>

            <div class="row g-4" id="destinationsGrid">
                <!-- Amadeus results will be injected here -->
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="py-4 bg-white border-top mt-5">
        <div class="container text-center text-muted">
            <span>© 2025 Hollanov Air. All rights reserved.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="currency.js"></script>
    <script src="amadeus.js"></script>
</body>
</html>
