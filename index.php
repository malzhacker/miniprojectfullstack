<?php
require_once __DIR__ . '/config.php';

$pageTitle = 'Home';
$prices = ticketPrices();
require_once __DIR__ . '/includes/header.php';
?>
<section class="home-banner py-5">
    <div class="container">
        <h1>KidZania e-Ticketing System</h1>
        <p class="lead">Book your KidZania Kuala Lumpur ticket online.</p>

        <?php if (isLoggedIn()): ?>
            <a class="btn btn-warning" href="booking.php">Book Ticket</a>
            <a class="btn btn-light" href="booking_history.php">View Booking History</a>
        <?php else: ?>
            <a class="btn btn-warning" href="register.php">Register</a>
            <a class="btn btn-light" href="login.php">Login</a>
        <?php endif; ?>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h2 class="h5 mb-0">Ticket Price</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped mb-0">
                            <thead>
                                <tr>
                                    <th>Ticket Category</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($prices as $category => $price): ?>
                                    <tr>
                                        <td><?= e($category) ?></td>
                                        <td><?= $price > 0 ? e(formatPrice($price)) : 'FREE' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <p class="small text-muted mt-2">Prices are inclusive of 6% SST.</p>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h2 class="h5 mb-0">How to Book</h2>
                </div>
                <div class="card-body">
                    <ol class="mb-0 ps-3">
                        <li class="mb-2">Register a customer account.</li>
                        <li class="mb-2">Login using your username and password.</li>
                        <li class="mb-2">Select booking date, ticket category and quantity.</li>
                        <li>Confirm the booking and print the ticket.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
