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
require_once BASE_PATH . '/includes/auth.php';

requireLogin();

use App\Booking\FeeCalculator;

$courts = require BASE_PATH . '/data/courts.php';
$calculator = new FeeCalculator($courts);

$errors = [];
$bookingSummary = null;

$preferredCourt = (string)($_COOKIE['preferred_court'] ?? '');
$selectedCourt = $preferredCourt;
$bookingDate = '';
$startTime = '';
$hoursInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedCourt = trim((string)(filter_input(INPUT_POST, 'court_id', FILTER_UNSAFE_RAW) ?? ''));
    $bookingDate   = trim((string)(filter_input(INPUT_POST, 'booking_date', FILTER_UNSAFE_RAW) ?? ''));
    $startTime     = trim((string)(filter_input(INPUT_POST, 'start_time', FILTER_UNSAFE_RAW) ?? ''));
    $hoursRaw      = filter_input(INPUT_POST, 'hours', FILTER_UNSAFE_RAW);
    $hoursInput    = trim((string)($hoursRaw ?? ''));

    // Validate court ID
    if ($calculator->findCourtById($selectedCourt) === null) {
        $errors[] = 'Please select a valid court.';
    }

    // Validate date (YYYY-MM-DD and not in the past)
    $today = date('Y-m-d');
    if ($bookingDate === '') {
        $errors[] = 'Booking date is required.';
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $bookingDate)) {
        $errors[] = 'Booking date format is invalid.';
    } else {
        [$year, $month, $day] = array_map('intval', explode('-', $bookingDate));
        if (!checkdate($month, $day, $year)) {
            $errors[] = 'Booking date is not a real calendar date.';
        } elseif ($bookingDate < $today) {
            $errors[] = 'Booking date cannot be in the past.';
        }
    }

    // Validate hours using filter_var()
    $validatedHours = filter_var(
        $hoursInput,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 4]]
    );
    if ($validatedHours === false) {
        $errors[] = 'Number of hours must be a whole number between 1 and 4.';
    }

    // Validate start time and end time (08:00 - 22:00)
    if (!preg_match('/^(\d{2}):00$/', $startTime, $timeMatch)) {
        $errors[] = 'Start time must be a full hour (e.g., 08:00 to 21:00).';
    } else {
        $startHour = (int)$timeMatch[1];
        if ($startHour < 8 || $startHour > 21) {
            $errors[] = 'Start time must be between 08:00 and 21:00.';
        } elseif ($validatedHours !== false && ($startHour + $validatedHours) > 22) {
            $errors[] = 'Booking must end by 22:00.';
        }
    }

    if (empty($errors)) {
        try {
            $fee = $calculator->calculateBookingFee($selectedCourt, $startTime, (int)$validatedHours);
            $court = $calculator->findCourtById($selectedCourt);
            $startHour = (int)substr($startTime, 0, 2);
            $endTime = sprintf('%02d:00', $startHour + (int)$validatedHours);

            if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            $bookingItem = [
                'id'        => uniqid('bk_', true),
                'courtId'   => $selectedCourt,
                'courtName' => (string)$court['name'],
                'date'      => $bookingDate,
                'startTime' => $startTime,
                'endTime'   => $endTime,
                'hours'     => (int)$validatedHours,
                'discount'  => ((int)$validatedHours >= 3) ? 10 : 0,
                'fee'       => $fee,
            ];

            $_SESSION['cart'][] = $bookingItem;

            setcookie(
                'preferred_court',
                $selectedCourt,
                [
                    'expires'  => time() + (30 * 24 * 60 * 60),
                    'path'     => '/',
                    'domain'   => '',
                    'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
                    'httponly' => true,
                    'samesite' => 'Lax',
                ]
            );

            $bookingSummary = $bookingItem;
        } catch (InvalidArgumentException $e) {
            error_log(
                sprintf("[%s] Booking Error: %s\n", date('Y-m-d H:i:s'), $e->getMessage()),
                3,
                LOG_FILE
            );
            $errors[] = 'Unable to calculate fee for the selected details. Please check your booking and try again.';
        }
    }
}

require_once BASE_PATH . '/includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="mb-3">
            <h1 class="h3 fw-bold mb-1">Book a Court</h1>
            <p class="text-plum-muted mb-0 fw-semibold">
                Full hours only (1&ndash;4 hours) &bull; 08:00 to 22:00 &bull; Peak rate applies from 17:00&ndash;22:00
            </p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4" role="alert">
                <div class="fw-bold mb-1">Please fix the following error(s):</div>
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if ($bookingSummary !== null): ?>
            <div class="alert rounded-4 border-0 shadow-sm mb-4" style="background:#fce4ec; color:#4a2538;" role="alert">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <h2 class="h5 fw-bold mb-1" style="color:#c2185b;">Booking Added to Cart!</h2>
                        <p class="mb-1">
                            <strong><?= htmlspecialchars($bookingSummary['courtName'], ENT_QUOTES, 'UTF-8') ?></strong> &bull;
                            <?= htmlspecialchars($bookingSummary['date'], ENT_QUOTES, 'UTF-8') ?> &bull;
                            <?= htmlspecialchars($bookingSummary['startTime'] . ' - ' . $bookingSummary['endTime'], ENT_QUOTES, 'UTF-8') ?>
                            (<?= (int)$bookingSummary['hours'] ?> hour(s))
                        </p>
                        <p class="mb-0 fw-semibold">
                            Calculated Fee: <strong class="fs-5" style="color:#c2185b;">RM <?= number_format((float)$bookingSummary['fee'], 2) ?></strong>
                            <?php if ($bookingSummary['discount'] > 0): ?>
                                <span class="badge rounded-pill ms-2 px-3 py-2" style="background:#f06292; color:#fff;">10% discount applied</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <a href="cart.php" class="btn btn-pink">View Cart</a>
                </div>
            </div>
        <?php endif; ?>

        <div class="card card-pastel">
            <div class="card-body p-4">
                <form method="POST" action="booking_form.php" novalidate>
                    <div class="mb-3">
                        <label for="court_id" class="form-label fw-semibold">Court</label>
                        <select class="form-select" id="court_id" name="court_id">
                            <option value="">-- Select a court --</option>
                            <?php foreach ($courts as $court): ?>
                                <option
                                    value="<?= htmlspecialchars((string)$court['id'], ENT_QUOTES, 'UTF-8') ?>"
                                    <?= $selectedCourt === (string)$court['id'] ? 'selected' : '' ?>
                                >
                                    <?= htmlspecialchars((string)$court['name'], ENT_QUOTES, 'UTF-8') ?>
                                    (Normal: RM <?= number_format((float)$court['normalRate'], 2) ?>, Peak: RM <?= number_format((float)$court['peakRate'], 2) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <?php if ($preferredCourt !== ''): ?>
                            <div class="form-text text-plum-muted">Your last selected court is automatically pre-selected.</div>
                        <?php endif; ?>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="booking_date" class="form-label fw-semibold">Date</label>
                            <input
                                type="date"
                                class="form-control"
                                id="booking_date"
                                name="booking_date"
                                value="<?= htmlspecialchars($bookingDate, ENT_QUOTES, 'UTF-8') ?>"
                            >
                        </div>

                        <div class="col-md-4">
                            <label for="start_time" class="form-label fw-semibold">Start Time</label>
                            <select class="form-select" id="start_time" name="start_time">
                                <option value="">-- Select start time --</option>
                                <?php for ($hour = 8; $hour <= 21; $hour++): ?>
                                    <?php $timeLabel = sprintf('%02d:00', $hour); ?>
                                    <option
                                        value="<?= $timeLabel ?>"
                                        <?= $startTime === $timeLabel ? 'selected' : '' ?>
                                    >
                                        <?= $timeLabel ?>
                                    </option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label for="hours" class="form-label fw-semibold">Hours (1 &ndash; 4)</label>
                            <input
                                type="number"
                                class="form-control"
                                id="hours"
                                name="hours"
                                min="1"
                                max="4"
                                placeholder="e.g., 3"
                                value="<?= htmlspecialchars($hoursInput, ENT_QUOTES, 'UTF-8') ?>"
                            >
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="index.php" class="btn btn-outline-pink">Back to Courts</a>
                        <button type="submit" class="btn btn-pink">Add to Cart</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
