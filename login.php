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

if (!empty($_SESSION['user'])) {
    header('Location: booking_form.php');
    exit;
}

$users = require BASE_PATH . '/data/users.php';

$errorMessage = '';
$emailInput = '';
$status = (string)filter_input(INPUT_GET, 'status', FILTER_SANITIZE_SPECIAL_CHARS);

if (!isset($_SESSION['failedAttempts'])) {
    $_SESSION['failedAttempts'] = 0;
}
if (!isset($_SESSION['lockoutUntil'])) {
    $_SESSION['lockoutUntil'] = 0;
}

$remainingLockout = (int)$_SESSION['lockoutUntil'] - time();
$isLocked = $remainingLockout > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emailInput = trim((string)(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL) ?? ''));
    $passwordInput = (string)($_POST['password'] ?? '');

    if ($isLocked) {
        $minutes = intdiv($remainingLockout, 60);
        $seconds = $remainingLockout % 60;
        $errorMessage = sprintf(
            'Too many failed attempts. Login is blocked. Please wait %d minute(s) and %d second(s).',
            $minutes,
            $seconds
        );
    } else {
        $matchedUser = null;
        foreach ($users as $user) {
            if (strcasecmp($user['email'], $emailInput) === 0) {
                $matchedUser = $user;
                break;
            }
        }

        if ($matchedUser !== null && password_verify($passwordInput, $matchedUser['password'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'name'  => $matchedUser['name'],
                'email' => $matchedUser['email'],
            ];
            $_SESSION['lastActivity'] = time();
            $_SESSION['failedAttempts'] = 0;
            $_SESSION['lockoutUntil'] = 0;

            header('Location: booking_form.php');
            exit;
        }

        $_SESSION['failedAttempts'] = (int)$_SESSION['failedAttempts'] + 1;

        if ((int)$_SESSION['failedAttempts'] >= MAX_LOGIN_ATTEMPTS) {
            $_SESSION['lockoutUntil'] = time() + LOCKOUT_SECONDS;
            $isLocked = true;
            $remainingLockout = LOCKOUT_SECONDS;
            $errorMessage = 'Too many failed attempts. Login is blocked for 5 minutes (5 minute(s) and 0 second(s) remaining).';
        } else {
            $attemptsLeft = MAX_LOGIN_ATTEMPTS - (int)$_SESSION['failedAttempts'];
            $errorMessage = "Invalid email or password. {$attemptsLeft} attempt(s) remaining.";
        }
    }
} elseif ($isLocked) {
    $minutes = intdiv($remainingLockout, 60);
    $seconds = $remainingLockout % 60;
    $errorMessage = sprintf(
        'Too many failed attempts. Login is blocked. Please wait %d minute(s) and %d second(s).',
        $minutes,
        $seconds
    );
}

require_once BASE_PATH . '/includes/header.php';
?>

<div class="row justify-content-center py-3">
    <div class="col-md-6 col-lg-5">
        <div class="card card-pastel">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="badge rounded-pill px-3 py-2 mb-2" style="background:#fce4ec; color:#c2185b;">Welcome Back</span>
                    <h1 class="h3 fw-bold mb-1">Student Login</h1>
                    <p class="small text-plum-muted mb-0">Sign in to reserve a court and view your booking cart.</p>
                </div>

                <?php if ($status === 'timeout'): ?>
                    <div class="alert alert-warning rounded-4 border-0 shadow-sm" role="alert">
                        Your session expired after 10 minutes of inactivity. Please log in again.
                    </div>
                <?php endif; ?>

                <?php if ($errorMessage !== ''): ?>
                    <div class="alert alert-danger rounded-4 border-0 shadow-sm" role="alert">
                        <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login.php" novalidate>
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email address</label>
                        <input
                            type="email"
                            class="form-control"
                            id="email"
                            name="email"
                            placeholder="student@courtbook.test"
                            value="<?= htmlspecialchars($emailInput, ENT_QUOTES, 'UTF-8') ?>"
                            required
                        >
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <input
                            type="password"
                            class="form-control"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            required
                        >
                    </div>
                    <button type="submit" class="btn btn-pink w-100 py-2" <?= $isLocked ? 'disabled' : '' ?>>
                        Log In
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>
