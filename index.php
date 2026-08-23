<?php
require_once __DIR__ . '/includes/init.php';

$pageTitle = 'Home';
$prices = ticketPrices();
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero-section">
    <div class="container py-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="eyebrow">WELCOME TO KIDZANIA KUALA LUMPUR</span>
                <h1 class="display-4 fw-bold mt-3">Big dreams start with a little adventure.</h1>
                <p class="lead mt-3">Plan your visit and get your tickets in a few simple steps. Learn, play and discover more than 60 real-world activities.</p>
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <?php if (isLoggedIn()): ?>
                        <a class="btn btn-warning btn-lg px-4" href="booking.php">Book a Ticket</a>
                        <a class="btn btn-outline-light btn-lg px-4" href="booking_history.php">My Bookings</a>
                    <?php else: ?>
                        <a class="btn btn-warning btn-lg px-4" href="register.php">Get Started</a>
                        <a class="btn btn-outline-light btn-lg px-4" href="login.php">I Have an Account</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-card">
                    <div class="hero-card-top">Today at KidZania</div>
                    <div class="p-4">
                        <div class="activity-item"><span>01</span><div><strong>Role-play</strong><small>Try exciting real-life careers</small></div></div>
                        <div class="activity-item"><span>02</span><div><strong>Learn</strong><small>Build confidence and new skills</small></div></div>
                        <div class="activity-item"><span>03</span><div><strong>Have fun</strong><small>Make wonderful family memories</small></div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="container py-5">
    <div class="text-center section-heading mb-4">
        <span class="eyebrow text-danger">TICKET RATES</span>
        <h2 class="fw-bold">Choose your ticket</h2>
        <p class="text-secondary">Prices are inclusive of 6% SST.</p>
    </div>
    <div class="row g-3 justify-content-center">
        <?php foreach ($prices as $category => $price): ?>
            <div class="col-sm-6 col-lg-4">
                <div class="price-card h-100">
                    <h3><?= e($category) ?></h3>
                    <p><?= $price > 0 ? e(formatPrice($price)) : 'FREE' ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="how-section py-5">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-md-4"><div class="step-number">1</div><h3>Create account</h3><p>Register your customer details securely.</p></div>
            <div class="col-md-4"><div class="step-number">2</div><h3>Book online</h3><p>Select a visit date, category and quantity.</p></div>
            <div class="col-md-4"><div class="step-number">3</div><h3>Print ticket</h3><p>View your booking and print it anytime.</p></div>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
