<?php
date_default_timezone_set('Asia/Kolkata');

/*
|--------------------------------------------------------------------------
| AJAX: SAVE CUSTOMER VISIT (same reservations.php page)
|--------------------------------------------------------------------------
| The browser posts action=save_visit to this page.
| A UNIQUE index on visit_site.`Mobile No` is required (SQL below).
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'save_visit') {
    header('Content-Type: application/json; charset=utf-8');

    require_once __DIR__ . '/includes/config.php';
    $conn = mysqli_connect($server, $username, $password, $dbname);

    if (!$conn) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Database connection failed']);
        exit;
    }

    mysqli_set_charset($conn, 'utf8mb4');

    $visitName = trim($_POST['name'] ?? '');
    $visitPhone = preg_replace('/\D+/', '', $_POST['phone'] ?? '');

    if (strlen($visitName) > 150 || !preg_match('/^[0-9]{10}$/', $visitPhone)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Enter a valid name and 10-digit mobile number']);
        mysqli_close($conn);
        exit;
    }

    $visitSql = "INSERT INTO `reservation_visit_site` (`Name`, `MobileNo`, `Count`, `sysdate`)
                 VALUES (?, ?, 1, NOW())
                 ON DUPLICATE KEY UPDATE
                    `Name` = IF(VALUES(`Name`) <> '', VALUES(`Name`), `Name`),
                    `Count` = COALESCE(`Count`, 0) + 1,
                    `sysdate` = NOW()";

    $visitStmt = mysqli_prepare($conn, $visitSql);

    if (!$visitStmt) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Could not prepare visit query']);
        mysqli_close($conn);
        exit;
    }

    mysqli_stmt_bind_param($visitStmt, 'ss', $visitName, $visitPhone);
    $visitOk = mysqli_stmt_execute($visitStmt);

    if ($visitOk) {
        echo json_encode(['success' => true, 'message' => 'Visit saved']);
    } else {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Could not save visit']);
    }

    mysqli_stmt_close($visitStmt);
    mysqli_close($conn);
    exit;
}

/* -----------------------------------------------------------------------
   NORMAL RESERVATION PAGE
------------------------------------------------------------------------ */

$page_title = 'Reservations';
$tz = new DateTimeZone('Asia/Kolkata');
$now = new DateTime('now', $tz);
$today = $now->format('Y-m-d');
$nowTime = $now->format('H:i');

$success = false;
$errors = [];
$whatsappSent = false;
$name = $email = $phone = $time = $occasion = $notes = '';
$date = $today;
$guests = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $date = trim($_POST['date'] ?? '');
    $time = trim($_POST['time'] ?? '');
    $guests = (int)($_POST['guests'] ?? 0);
    $occasion = trim($_POST['occasion'] ?? '');
    $notes = trim($_POST['notes'] ?? '');

    if ($name === '') $errors[] = 'Full name is required.';
    if ($email !== '' && (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (!preg_match('/^[0-9]{10}$/', $phone)) $errors[] = 'Phone number must contain exactly 10 digits (numbers only).';
    if ($date === '') $errors[] = 'Please choose a date.';
    if ($time === '') $errors[] = 'Please choose a time.';
    if ($guests < 1 || $guests > 100) $errors[] = 'Number of guests must be between 1 and 100.';
    if (strlen($notes) > 150) $errors[] = 'Special Requests must not exceed 150 characters.';

    if ($date !== '' && $time !== '') {
        $selected = DateTime::createFromFormat('!Y-m-d H:i', $date . ' ' . $time, $tz);
        $dtErr = DateTime::getLastErrors();
        $bad = $selected === false || ($dtErr !== false && ($dtErr['warning_count'] || $dtErr['error_count']));
        if ($bad) $errors[] = 'Please select a valid reservation date and time.';
        elseif ($selected <= $now) $errors[] = 'Past date/time is not allowed. Please select a future time.';
    }

    if (!$errors) {
        require_once __DIR__ . '/includes/config.php';
        $conn = mysqli_connect($server, $username, $password, $dbname);

        if (!$conn) {
        $errors[] = 'Database connection failed. Please try again.';
        } else {
        mysqli_set_charset($conn, 'utf8mb4');
        $conn->query("SET time_zone = '+05:30'");

        // Check existing booking for same date and mobile number
        $checkSql = "SELECT cust_name, cust_mobile, reservation_time, no_of_guest
                     FROM web_booking
                     WHERE bookingdate = ? AND cust_mobile = ?
                     LIMIT 1";

        $checkStmt = mysqli_prepare($conn, $checkSql);

        if ($checkStmt) {
            mysqli_stmt_bind_param($checkStmt, 'ss', $date, $phone);
            mysqli_stmt_execute($checkStmt);

            mysqli_stmt_bind_result(
                $checkStmt,
                $existingName,
                $existingMobile,
                $existingTime,
                $existingGuests
            );

            if (mysqli_stmt_fetch($checkStmt)) {
                $errors[] = "You have already booked! Name: $existingName, Mobile: $existingMobile, Reservation Time: $existingTime, Guests: $existingGuests.";
            }

            mysqli_stmt_close($checkStmt);
        } else {
            $errors[] = 'Unable to check existing reservation. Please try again.';
        }

        // Insert only if no duplicate booking exists
        if (!$errors) {
            $q = "INSERT INTO web_booking
                (bookingdate, cust_name, cust_email, cust_mobile, no_of_guest, reservation_time, occasion, remarks, sysdate)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())";

            $stmt = mysqli_prepare($conn, $q);

            if (!$stmt) {
                $errors[] = 'Unable to save your reservation. Please try again.';
            } else {
                mysqli_stmt_bind_param($stmt, 'ssssisss', $date, $name, $email, $phone, $guests, $time, $occasion, $notes);

                if (!mysqli_stmt_execute($stmt)) {
                    $errors[] = 'Unable to save your reservation. Please try again.';
                }

                mysqli_stmt_close($stmt);
            }
        }

        mysqli_close($conn);

        }

        if (!$errors) {
            $to = 'tubatadelhi@gmail.com';
            $subject = 'New Reservation Request - TUBATA';

            $body = '
<!DOCTYPE html><html><head><meta charset="UTF-8"><title>New Reservation Request</title></head>
<body style="font-family:Arial;background:#f5f5f5;padding:20px">
<div style="max-width:700px;margin:auto;background:#fff;padding:25px;border-radius:8px">
<h2 style="color:#222">New Reservation Request - TUBATA</h2>
<p style="color:#555">A new reservation request has been received from the TUBATA website.</p>
<h3 style="background:#222;color:#fff;padding:12px">CUSTOMER DETAILS</h3>
<table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;border:1px solid #ddd">
<tr><td style="border:1px solid #ddd;font-weight:bold;width:30%">Name</td><td style="border:1px solid #ddd">' . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . '</td></tr>
<tr><td style="border:1px solid #ddd;font-weight:bold">Email</td><td style="border:1px solid #ddd">' . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . '</td></tr>
<tr><td style="border:1px solid #ddd;font-weight:bold">Phone</td><td style="border:1px solid #ddd">' . htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') . '</td></tr>
</table>
<h3 style="background:#222;color:#fff;padding:12px;margin-top:25px">RESERVATION DETAILS</h3>
<table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;border:1px solid #ddd">
<tr><td style="border:1px solid #ddd;font-weight:bold;width:30%">Date</td><td style="border:1px solid #ddd">' . htmlspecialchars($date, ENT_QUOTES, 'UTF-8') . '</td></tr>
<tr><td style="border:1px solid #ddd;font-weight:bold">Time</td><td style="border:1px solid #ddd">' . htmlspecialchars($time, ENT_QUOTES, 'UTF-8') . '</td></tr>
<tr><td style="border:1px solid #ddd;font-weight:bold">Guests</td><td style="border:1px solid #ddd">' . $guests . '</td></tr>
<tr><td style="border:1px solid #ddd;font-weight:bold">Occasion</td><td style="border:1px solid #ddd">' . htmlspecialchars($occasion ?: 'None / Regular Visit', ENT_QUOTES, 'UTF-8') . '</td></tr>
<tr><td style="border:1px solid #ddd;font-weight:bold">Special Requests</td><td style="border:1px solid #ddd">' . nl2br(htmlspecialchars($notes ?: 'None', ENT_QUOTES, 'UTF-8')) . '</td></tr>
</table>
<p style="margin-top:25px;color:#777;font-size:13px">This reservation was submitted through the TUBATA website.</p>
</div></body></html>';

            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            $headers .= "From: TUBATA Website <tubatadelhi@gmail.com>\r\n";
            if ($email !== '') $headers .= "Reply-To: " . $email . "\r\n";

            $mailSent = mail($to, $subject, $body, $headers);

            require_once __DIR__ . '/includes/whatsapp.php';
            $whatsappResult = tubata_send_whatsapp([
                'phone' => $phone,
                'name' => $name,
                'email' => $email ?: 'customer@gmail.com',
                'date' => $date,
                'time' => $time,
                'guests' => $guests,
                'occasion' => $occasion,
                'notes' => $notes
            ]);

            $whatsappSent = !empty($whatsappResult['success']);

            if ($mailSent || $whatsappSent) $success = true;
            else $errors[] = 'Your reservation could not be submitted right now. Please call us directly.';
        }
    }
}

include 'includes/header.php';
?>

<section class="page-hero" style="background-image:url('images/main2.jpg')">
    <div class="page-hero-content" data-aos="fade-up">
        <span class="section-label light">Book Your Experience</span>
        <h1>Make a <em>Reservation</em></h1>
        <p>Reserve your table and let the journey begin</p>
    </div>
</section>

<section class="reservation-section section-pad">
<div class="container"><div class="reservation-form-card" data-aos="fade-up">
<div class="reservation-form-heading">
<h2>Book a <em>Table</em></h2>
<p>Choose your preferred date, time and party size. We look forward to welcoming you.</p>
</div>
<div class="res-form-wrap">

<?php if ($success): ?>
<div class="res-success">
    <div class="success-icon"><i class="fas fa-check-circle"></i></div>
    <h3>Reservation Request Sent!</h3>
    <p>Thank you, <strong><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></strong>. We've received your booking request for
    <strong><?= htmlspecialchars($date, ENT_QUOTES, 'UTF-8') ?></strong> at <strong><?= htmlspecialchars($time, ENT_QUOTES, 'UTF-8') ?></strong>
    for <strong><?= $guests ?></strong> guest<?= $guests > 1 ? 's' : '' ?>.</p>
    <p>A confirmation request will be sent to the TUBATA WhatsApp team. We look forward to welcoming you to TUBATA.</p>
    <p>For any queries or assistance regarding your booking, please call us at <strong>9211262620</strong>/<strong>9211262640</strong>.</p>
    <a href="index.php" class="btn btn-dark">Return Home</a>
</div>
<?php else: ?>

<?php if ($errors): ?>
<div class="form-errors"><i class="fas fa-exclamation-circle"></i><ul>
<?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
</ul></div>
<?php endif; ?>

<form class="res-form" method="POST" action="reservations.php" novalidate>
<div class="form-row">
    <div class="form-group">
        <label for="name">Full Name <span>*</span></label>
        <input type="text" id="name" name="name" placeholder="Your full name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" autocomplete="name" required>
    </div>
    <div class="form-group">
        <label for="phone">Phone Number <span>*</span></label>
        <input type="tel" id="phone" name="phone" placeholder="9999999999" value="<?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>" inputmode="numeric" maxlength="10" minlength="10" pattern="[0-9]{10}" autocomplete="tel" required>
        <small id="visit-save-status" aria-live="polite"></small>
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" placeholder="your@email.com" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" maxlength="254" autocomplete="email">
    </div>
    <div class="form-group">
        <label for="guests">Number of Guests <span>*</span></label>
        <select id="guests" name="guests" required>
            <option value="">Select guests</option>
            <?php for ($i = 1; $i <= 100; $i++): ?>
            <option value="<?= $i ?>" <?= $guests == $i ? 'selected' : '' ?>><?= $i ?> <?= $i == 1 ? 'Guest' : 'Guests' ?></option>
            <?php endfor; ?>
        </select>
    </div>
</div>

<div class="form-row">
    <div class="form-group">
        <label for="date">Date <span>*</span></label>
        <input type="date" id="date" name="date" min="<?= htmlspecialchars($today) ?>" value="<?= htmlspecialchars($date ?: $today) ?>" required>
    </div>
    <div class="form-group">
        <label for="time">Time <span>*</span></label>
        <select id="time" name="time" required>
            <option value="">Select time</option>
            <?php
            $slots = ['12:00','12:30','13:00','13:30','14:00','14:30','15:00','18:00','18:30','19:00','19:30','20:00','20:30','21:00','21:30','22:00','22:30','23:00','23:30','00:00','00:30','01:00','01:30','02:00'];
            foreach ($slots as $slot):
                $past = ($date === $today && $slot <= $nowTime);
            ?>
            <option value="<?= $slot ?>" <?= $time === $slot && !$past ? 'selected' : '' ?> <?= $past ? 'disabled' : '' ?>><?= $slot ?></option>
            <?php endforeach; ?>
        </select>
    </div>
</div>

<div class="form-group">
    <label for="occasion">Special Occasion</label>
    <select id="occasion" name="occasion">
        <option value="">None / Regular Visit</option>
        <option value="birthday" <?= $occasion === 'birthday' ? 'selected' : '' ?>>Birthday Celebration</option>
        <option value="anniversary" <?= $occasion === 'anniversary' ? 'selected' : '' ?>>Anniversary</option>
        <option value="proposal" <?= $occasion === 'proposal' ? 'selected' : '' ?>>Marriage Proposal</option>
        <option value="business" <?= $occasion === 'business' ? 'selected' : '' ?>>Business Dinner</option>
        <option value="other" <?= $occasion === 'other' ? 'selected' : '' ?>>Other</option>
    </select>
</div>

<div class="form-group">
    <label for="notes">Special Requests</label>
    <textarea id="notes" name="notes" rows="3" maxlength="150" placeholder="Dietary requirements, seating preferences, cake, decorations..."><?= htmlspecialchars($notes, ENT_QUOTES, 'UTF-8') ?></textarea>
    <div id="notes-counter" class="notes-counter"><span id="notes-character-count">0</span> / 150 characters</div>
</div>

<button type="submit" class="btn btn-gold btn-full"><i class="fas fa-calendar-check"></i> Confirm Reservation</button>

<!--<button type="submit" class="btn btn-gold btn-full"  disabled
    title="Kindly contact 9211262620 / 9211262640 for reservation."
    onclick="alert('Kindly Contact this Number: 92112 62620 / 92112 62640');"
    style="opacity: 0.6; cursor: not-allowed;"><i class="fas fa-calendar-check"></i> Confirm Reservation</button>-->


<p class="form-note">* Required fields. A confirmation email will be sent within 2 hours. For same-day reservations please call us directly.</p>
</form>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('.res-form');
    const nameInput = document.getElementById('name');
    const phoneInput = document.getElementById('phone');
    const emailInput = document.getElementById('email');
    const notesInput = document.getElementById('notes');
    const notesCount = document.getElementById('notes-character-count');
    const dateInput = document.getElementById('date');
    const timeInput = document.getElementById('time');
    const visitStatus = document.getElementById('visit-save-status');

    let visitSavedForCurrentDetails = '';
    let visitRequestRunning = false;

    phoneInput.addEventListener('input', () => {
        phoneInput.value = phoneInput.value.replace(/\D/g, '').slice(0, 10);
    });

    emailInput.addEventListener('input', () => {
        emailInput.value = emailInput.value.replace(/\s/g, '');
    });

    notesInput.addEventListener('input', () => {
        notesInput.value = notesInput.value.slice(0, 150);
        notesCount.textContent = notesInput.value.length;
    });
    notesCount.textContent = notesInput.value.length;

    async function saveCustomerVisit() {
        const customerName = nameInput.value.trim();
        const mobile = phoneInput.value.trim();
        const currentKey = mobile;

        if (!/^[0-9]{10}$/.test(mobile)) return;
        if (visitSavedForCurrentDetails === currentKey || visitRequestRunning) return;

        visitRequestRunning = true;
        visitStatus.textContent = 'Saving customer details...';

        const data = new FormData();
        data.append('action', 'save_visit');
        data.append('name', customerName);
        data.append('phone', mobile);

        try {
            const response = await fetch(window.location.pathname, {
                method: 'POST',
                body: data,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || 'Visit could not be saved');
            }

            visitSavedForCurrentDetails = currentKey;
            visitStatus.textContent = 'Customer details saved.';
        } catch (error) {
            visitStatus.textContent = 'Could not save details. Please move out of the field again to retry.';
            console.error('Visit tracking:', error);
        } finally {
            visitRequestRunning = false;
        }
    }

    // Save automatically when the visitor moves from Name or Mobile to the next field.
    phoneInput.addEventListener('input', function () {
    if (/^[0-9]{10}$/.test(phoneInput.value.trim())) {
        saveCustomerVisit();
        }
    });

    phoneInput.addEventListener('blur', saveCustomerVisit);

    function ist() {
        const x = new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Kolkata' }));
        return {
            date: x.getFullYear() + '-' + String(x.getMonth() + 1).padStart(2, '0') + '-' + String(x.getDate()).padStart(2, '0'),
            time: String(x.getHours()).padStart(2, '0') + ':' + String(x.getMinutes()).padStart(2, '0')
        };
    }

    function updateSlots() {
        const x = ist();
        dateInput.min = x.date;
        if (dateInput.value < x.date) dateInput.value = x.date;

        [...timeInput.options].forEach(option => {
            if (option.value) option.disabled = dateInput.value === x.date && option.value <= x.time;
        });

        if (dateInput.value === x.date && timeInput.value && timeInput.value <= x.time) {
            timeInput.value = '';
        }
        dateInput.setCustomValidity('');
        timeInput.setCustomValidity('');
    }

    dateInput.addEventListener('change', updateSlots);
    timeInput.addEventListener('change', updateSlots);
    updateSlots();
    setInterval(updateSlots, 30000);

    form.addEventListener('submit', event => {
        const x = ist();

        if (!dateInput.value) {
            event.preventDefault();
            dateInput.setCustomValidity('Please choose a date.');
            dateInput.reportValidity();
            return;
        }
        if (dateInput.value < x.date) {
            event.preventDefault();
            dateInput.setCustomValidity('Past dates are not allowed.');
            dateInput.reportValidity();
            return;
        }
        if (!timeInput.value) {
            event.preventDefault();
            timeInput.setCustomValidity('Please choose a time.');
            timeInput.reportValidity();
            return;
        }
        if (dateInput.value === x.date && timeInput.value <= x.time) {
            event.preventDefault();
            timeInput.setCustomValidity('Past time is not allowed. Please select a future time.');
            timeInput.reportValidity();
            return;
        }

        dateInput.setCustomValidity('');
        timeInput.setCustomValidity('');

        if (!/^\d{10}$/.test(phoneInput.value.trim())) {
            event.preventDefault();
            phoneInput.setCustomValidity('Phone number must contain exactly 10 digits.');
            phoneInput.reportValidity();
            return;
        }
        phoneInput.setCustomValidity('');

        if (emailInput.value && !emailInput.checkValidity()) {
            event.preventDefault();
            emailInput.setCustomValidity('Please enter a valid email address.');
            emailInput.reportValidity();
            return;
        }
        emailInput.setCustomValidity('');

        if (notesInput.value.length > 150) {
            event.preventDefault();
            notesInput.setCustomValidity('Special Requests must not exceed 150 characters.');
            notesInput.reportValidity();
            return;
        }
        notesInput.setCustomValidity('');
    });
});
</script>

<style>
.notes-counter { margin-top: 6px; text-align: right; font-size: 13px; color: #777; }
.notes-counter.word-limit-exceeded { color: #d00; font-weight: 600; }
#visit-save-status { display: block; margin-top: 5px; font-size: 12px; color: #666; }
</style>

<?php endif; ?>
</div></div></div>
</section>

<?php include 'includes/footer.php'; ?>
