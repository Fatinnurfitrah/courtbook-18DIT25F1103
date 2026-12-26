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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_id'])) {
    $removeId = (string)$_POST['remove_id'];
    if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
        $_SESSION['cart'] = array_values(array_filter(
            $_SESSION['cart'],
            static fn(array $item): bool => $item['id'] !== $removeId
        ));
    }
    header('Location: cart.php');
    exit;
}

$cartItems = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : [];
$totalFee = 0.0;
foreach ($cartItems as $item) {
    $totalFee += (float)$item['fee'];
}

require_once BASE_PATH . '/includes/header.php';
?>

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-4">
    <div>
        <h1 class="h3 fw-bold mb-1">Booking Cart</h1>
        <p class="text-plum-muted mb-0 fw-semibold">Review your selected courts and total booking fee.</p>
    </div>
    <a href="booking_form.php" class="btn btn-pink">Add Another Booking</a>
</div>

<?php if (empty($cartItems)): ?>
    <div class="card card-pastel text-center p-5">
        <h2 class="h5 fw-bold mb-2">Your cart is empty</h2>
        <p class="text-plum-muted mb-3">Choose a court to start adding bookings to your session.</p>
        <div>
            <a href="booking_form.php" class="btn btn-pink">Book a Court</a>
        </div>
    </div>
<?php else: ?>
    <div class="card card-pastel overflow-hidden">
        <div class="table-responsive">
            <table class="table table-pastel table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>Court</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Hours</th>
                        <th>Fee (RM)</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $index => $item): ?>
                        <tr>
                            <td class="ps-4 fw-semibold"><?= $index + 1 ?></td>
                            <td>
                                <span class="fw-bold"><?= htmlspecialchars((string)$item['courtName'], ENT_QUOTES, 'UTF-8') ?></span>
                                <?php if (!empty($item['discount'])): ?>
                                    <span class="badge rounded-pill ms-1" style="background:#fce4ec; color:#c2185b;">-10%</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars((string)$item['date'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)$item['startTime'] . ' - ' . (string)$item['endTime'], ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= (int)$item['hours'] ?></td>
                            <td class="fw-bold">RM <?= number_format((float)$item['fee'], 2) ?></td>
                            <td class="text-end pe-4">
                                <form method="POST" action="cart.php" class="d-inline">
                                    <input type="hidden" name="remove_id" value="<?= htmlspecialchars((string)$item['id'], ENT_QUOTES, 'UTF-8') ?>">
                                    <button type="submit" class="btn btn-outline-pink btn-sm">Remove</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="5" class="text-end py-3 fs-6">Total Fee:</th>
                        <th colspan="2" class="py-3 fs-5" style="color:#c2185b;">RM <?= number_format($totalFee, 2) ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
<?php endif; ?>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
