<?php
/*
 * Full Name:           FATIN NURFITRAH BINTI ROSLAN
 * Student Reg. Number: 18DIT25F1103
 * Class:               DIT 4C
 * Track & Group:       Software
 * Course:              DFP40443 - Full Stack Web Development
 * Assessment:          Practical Work 1
 * Academic Session:    Session II : 2026/2027
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$courts = require BASE_PATH . '/data/courts.php';

require_once BASE_PATH . '/includes/header.php';
?>

<div class="hero-banner mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
    <div>
        <span class="badge rounded-pill mb-2 px-3 py-2" style="background:#ffffff; color:#c2185b;">PTSS Sports Unit</span>
        <h1 class="h2 fw-bold mb-1">Book Your Favourite Court</h1>
        <p class="mb-0 text-plum-muted fw-semibold">
            Open <strong>08:00 &ndash; 22:00</strong> &bull; Peak hours <strong>17:00 &ndash; 22:00</strong> &bull; Save <strong>10%</strong> on bookings of 3+ hours
        </p>
    </div>
    <div>
        <a href="booking_form.php" class="btn btn-pink btn-lg">Book a Court</a>
    </div>
</div>

<div class="row g-4">
    <?php foreach ($courts as $court): ?>
        <?php
            $isIndoor = strcasecmp((string)$court['type'], 'Indoor') === 0;
            $badgeClass = $isIndoor ? 'badge-indoor' : 'badge-outdoor';
        ?>
        <div class="col-md-6 col-lg-4">
            <div class="card card-pastel h-100">
                <div class="card-body d-flex flex-column p-4">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="small fw-bold text-plum-muted">ID: <?= htmlspecialchars((string)$court['id'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="badge <?= $badgeClass ?>"><?= htmlspecialchars((string)$court['type'], ENT_QUOTES, 'UTF-8') ?></span>
                    </div>
                    <h2 class="h5 fw-bold mb-3"><?= htmlspecialchars((string)$court['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="rate-pill text-center">
                                <div class="small text-plum-muted fw-semibold">Normal</div>
                                <div class="fw-bold">RM <?= number_format((float)$court['normalRate'], 2) ?>/hr</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="rate-pill text-center">
                                <div class="small text-plum-muted fw-semibold">Peak (17&ndash;22)</div>
                                <div class="fw-bold" style="color:#c2185b;">RM <?= number_format((float)$court['peakRate'], 2) ?>/hr</div>
                            </div>
                        </div>
                    </div>
                    <a href="booking_form.php" class="btn btn-outline-pink btn-sm mt-auto w-100">Reserve This Court</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
