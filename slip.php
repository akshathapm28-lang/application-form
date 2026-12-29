<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

date_default_timezone_set('Asia/Kolkata');

function clean_input(string $value): string
{
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}

$fullName      = clean_input((string) ($_POST['full_name'] ?? ''));
$usn           = clean_input((string) ($_POST['usn'] ?? ''));
$email         = clean_input((string) ($_POST['email'] ?? ''));
$mobile        = clean_input((string) ($_POST['mobile'] ?? ''));
$branchSem     = clean_input((string) ($_POST['branch_sem'] ?? ''));
$programTrack  = clean_input((string) ($_POST['program_track'] ?? ''));
$preferredDate = clean_input((string) ($_POST['preferred_date'] ?? ''));
$remarksRaw    = trim((string) ($_POST['remarks'] ?? ''));
$remarksSafe   = nl2br(htmlspecialchars($remarksRaw, ENT_QUOTES, 'UTF-8'));
$declaration   = isset($_POST['declaration']) ? 'Confirmed' : '';

$addonsRaw = $_POST['addons'] ?? [];
$addonsClean = [];
if (is_array($addonsRaw)) {
    foreach ($addonsRaw as $addon) {
        $item = clean_input((string) $addon);
        if ($item !== '') {
            $addonsClean[] = $item;
        }
    }
}

$errors = [];
if ($fullName === '') {
    $errors[] = 'Full Name is required.';
}
if ($usn === '') {
    $errors[] = 'Student USN is required.';
}
if ($email === '' || !filter_var(trim((string) ($_POST['email'] ?? '')), FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid Email Address is required.';
}
if (!preg_match('/^\d{10}$/', trim((string) ($_POST['mobile'] ?? '')))) {
    $errors[] = 'Mobile Number must be exactly 10 digits.';
}
if ($branchSem === '') {
    $errors[] = 'Branch & Semester is required.';
}
if ($programTrack === '') {
    $errors[] = 'Program Track is required.';
}
if ($preferredDate === '') {
    $errors[] = 'Preferred Date is required.';
}
if (empty($addonsClean)) {
    $errors[] = 'At least one Add-on must be selected.';
}
if ($remarksRaw === '') {
    $errors[] = 'Remarks / Notes are required.';
}
if ($declaration === '') {
    $errors[] = 'Declaration must be accepted.';
}

$registrationId = 'AKSH-2026-' . str_pad((string) random_int(1000, 9999), 4, '0', STR_PAD_LEFT);
$timestamp      = date('d M Y, h:i A T');

$formattedDate = $preferredDate;
if ($preferredDate !== '') {
    $dt = DateTime::createFromFormat('Y-m-d', $preferredDate);
    if ($dt !== false) {
        $formattedDate = $dt->format('d M Y');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Slip <?php echo $registrationId; ?> | Akshata PM</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page-shell">
        <header class="editorial-header">
            <p class="eyebrow">BCSL504 &bull; Web Technology Lab &bull; Official Receipt</p>
            <h1>Registration Confirmation Slip</h1>
            <p class="subtitle">
                Generated for <strong>Akshata PM</strong> &bull; Verified Application Record
            </p>
        </header>

        <section class="luxury-card receipt-card" aria-labelledby="receipt-heading">
            <?php if (!empty($errors)): ?>
                <div class="card-top-bar">
                    <h2 id="receipt-heading" class="card-title">Incomplete Submission</h2>
                    <span class="badge">Validation Error</span>
                </div>
                <p class="subtitle" style="margin-bottom: 1rem;">
                    Please return to the registration form and correct the following items:
                </p>
                <ul class="server-error-list">
                    <?php foreach ($errors as $err): ?>
                        <li><?php echo htmlspecialchars($err, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
                <div class="form-actions no-print">
                    <a href="index.php" class="btn btn-primary">Back to Registration Form</a>
                </div>
            <?php else: ?>
                <div class="card-top-bar">
                    <div>
                        <h2 id="receipt-heading" class="card-title">Application Summary</h2>
                        <p class="receipt-meta">Issued on <?php echo $timestamp; ?></p>
                    </div>
                    <div class="reg-id-box">
                        <span class="reg-id-label">Registration ID</span>
                        <strong class="reg-id-value"><?php echo $registrationId; ?></strong>
                    </div>
                </div>

                <div class="table-wrap">
                    <table class="receipt-table">
                        <tbody>
                            <tr>
                                <th scope="row">Full Name</th>
                                <td><?php echo $fullName; ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Student USN</th>
                                <td><?php echo $usn; ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Email Address</th>
                                <td><?php echo $email; ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Mobile Number</th>
                                <td><?php echo $mobile; ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Branch &amp; Semester</th>
                                <td><?php echo $branchSem; ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Program Track</th>
                                <td><span class="track-tag"><?php echo $programTrack; ?></span></td>
                            </tr>
                            <tr>
                                <th scope="row">Preferred Date</th>
                                <td><?php echo $formattedDate; ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Selected Add-ons</th>
                                <td>
                                    <ul class="addon-list">
                                        <?php foreach ($addonsClean as $addon): ?>
                                            <li><?php echo $addon; ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </td>
                            </tr>
                            <tr>
                                <th scope="row">Remarks / Notes</th>
                                <td class="remarks-cell"><?php echo $remarksSafe; ?></td>
                            </tr>
                            <tr>
                                <th scope="row">Declaration</th>
                                <td><?php echo $declaration; ?> &mdash; Authentic Student Submission</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="receipt-footer-note">
                    <p>Keep this slip for lab verification. Reference ID: <strong><?php echo $registrationId; ?></strong></p>
                </div>

                <div class="form-actions no-print">
                    <button type="button" class="btn btn-primary" onclick="window.print()">Print / Save PDF</button>
                    <a href="index.php" class="btn btn-secondary">Register Another</a>
                </div>
            <?php endif; ?>
        </section>

        <footer class="editorial-footer no-print">
            <p>&copy; <?php echo date('Y'); ?> Akshata PM &bull; BCSL504 Web Technology Lab</p>
        </footer>
    </main>
</body>
</html>
