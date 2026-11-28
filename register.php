<?php
$pageTitle = 'Register';
require 'includes/header.php';

$capacity = (int) $pdo->query('SELECT capacity FROM conference_info LIMIT 1')->fetchColumn();
$taken = (int) $pdo->query(
    "SELECT COUNT(*) FROM participants WHERE status IN ('pending', 'confirmed')"
)->fetchColumn();
$remaining = max(0, $capacity - $taken);

$talks = $pdo->query(
    'SELECT id, title, talk_date, start_time, end_time FROM talks ORDER BY talk_date, start_time'
)->fetchAll();
$currentDay = '';
?>

<h1>Registration</h1>

<p class="places">
    <strong>Places remaining:</strong> <?php echo $remaining; ?> of <?php echo $capacity; ?>
</p>

<?php if (isset($_GET['success'])): ?>

    <div class="success-box">
        <h2>Thank you! Your registration was received.</h2>
        <p>Its status is <strong>pending</strong>. The organizers will review it and confirm it.</p>
    </div>

<?php elseif ($remaining <= 0): ?>

    <p class="notice">Sorry, the conference is full. Registration is closed.</p>

<?php else: ?>

<form id="register-form" action="register_process.php" method="post" enctype="multipart/form-data">

    <div class="form-group">
        <label for="last_name">Last name</label>
        <input type="text" id="last_name" name="last_name" required maxlength="100">
        <span class="error" data-for="last_name"></span>
    </div>

    <div class="form-group">
        <label for="first_name">First name</label>
        <input type="text" id="first_name" name="first_name" required maxlength="100">
        <span class="error" data-for="first_name"></span>
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required maxlength="150">
        <span class="error" data-for="email"></span>
    </div>

    <div class="form-group">
        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone" required
               pattern="[0-9+ ]{8,15}"
               title="8 to 15 characters: digits, spaces or +">
        <span class="error" data-for="phone"></span>
    </div>

    <div class="form-group">
        <label for="institution">Organization / institution</label>
        <input type="text" id="institution" name="institution" required maxlength="150">
        <span class="error" data-for="institution"></span>
    </div>

    <div class="form-group">
        <label for="category">Category</label>
        <select id="category" name="category" required>
            <option value="">-- Choose your category --</option>
            <option value="Student">Student</option>
            <option value="Professional">Professional</option>
            <option value="Academic">Academic</option>
        </select>
        <span class="error" data-for="category"></span>
    </div>

    <div class="form-group" id="certificate-group">
        <label for="certificate">Enrollment certificate (optional, PDF, JPG or PNG, max 2 MB)</label>
        <input type="file" id="certificate" name="certificate" accept=".pdf,.jpg,.jpeg,.png">
        <span class="error" data-for="certificate"></span>
    </div>

    <fieldset class="form-group">
        <legend>Sessions you want to attend</legend>

        <?php foreach ($talks as $talk): ?>

            <?php if ($talk['talk_date'] !== $currentDay): ?>
                <?php $currentDay = $talk['talk_date']; ?>
                <p class="session-day"><?php echo date('l, d F Y', strtotime($currentDay)); ?></p>
            <?php endif; ?>

            <label class="session-option">
                <input type="checkbox" name="sessions[]" value="<?php echo (int) $talk['id']; ?>">
                <?php echo substr($talk['start_time'], 0, 5); ?>
                -
                <?php echo substr($talk['end_time'], 0, 5); ?>
                &nbsp;<?php echo htmlspecialchars($talk['title']); ?>
            </label>

        <?php endforeach; ?>

        <span class="error" data-for="sessions"></span>
    </fieldset>

    <div class="form-group">
        <label class="terms-option">
            <input type="checkbox" id="terms" name="terms" required>
            I accept the terms and conditions
        </label>
        <span class="error" data-for="terms"></span>
    </div>

    <button type="submit" class="btn-submit">Register</button>

</form>

<?php endif; ?>

<?php require 'includes/footer.php'; ?>