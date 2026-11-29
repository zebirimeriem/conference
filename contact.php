<?php
require_once 'includes/db.php';
require_once 'includes/functions.php';

$errors  = [];
$name    = '';
$email   = '';
$subject = '';
$message = '';

// ----- When the form is sent -----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = clean($_POST['name'] ?? '');
    $email   = clean($_POST['email'] ?? '');
    $subject = clean($_POST['subject'] ?? '');
    $message = clean($_POST['message'] ?? '');
    $trap    = $_POST['website'] ?? '';

    // Hidden trap field: only robots fill it. Pretend it worked, save nothing.
    if ($trap !== '') {
        header('Location: contact.php?sent=1');
        exit;
    }

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors['name'] = 'Enter your name (2 to 100 characters).';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
        $errors['email'] = 'Enter a valid email, like name@example.com.';
    }

    if (mb_strlen($subject) < 3 || mb_strlen($subject) > 150) {
        $errors['subject'] = 'Enter a subject (3 to 150 characters).';
    }

    if (mb_strlen($message) < 10 || mb_strlen($message) > 2000) {
        $errors['message'] = 'Write a message (10 to 2000 characters).';
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO messages_contact (name, email, subject, message) VALUES (?, ?, ?, ?)'
            );
            $stmt->execute([$name, $email, $subject, $message]);

            header('Location: contact.php?sent=1');
            exit;
        } catch (PDOException $e) {
            $errors['general'] = 'Something went wrong. Please try again later.';
        }
    }
}

// ----- Social media links (replace the addresses with the real accounts) -----
$social = [
    ['name' => 'Facebook',  'url' => 'https://www.facebook.com/'],
    ['name' => 'LinkedIn',  'url' => 'https://www.linkedin.com/'],
    ['name' => 'Instagram', 'url' => 'https://www.instagram.com/'],
    ['name' => 'X',         'url' => 'https://x.com/'],
];

$pageTitle = 'Contact';
require 'includes/header.php';
?>

<h1>Contact</h1>

<?php if (isset($_GET['sent'])): ?>

    <div class="success-box">
        <h2>Thank you! Your message was sent.</h2>
        <p>The organizers will answer you by email.</p>
    </div>
    <p><a href="contact.php">Send another message</a></p>

<?php else: ?>

    <p>Do you have a question? Write to the organizers.</p>

    <?php if (isset($errors['general'])): ?>
        <div class="error-box"><?php echo htmlspecialchars($errors['general']); ?></div>
    <?php endif; ?>

    <form id="contact-form" action="contact.php" method="post">

        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" required maxlength="100"
                   value="<?php echo htmlspecialchars($name); ?>">
            <span class="error" data-for="name"><?php echo htmlspecialchars($errors['name'] ?? ''); ?></span>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required maxlength="150"
                   value="<?php echo htmlspecialchars($email); ?>">
            <span class="error" data-for="email"><?php echo htmlspecialchars($errors['email'] ?? ''); ?></span>
        </div>

        <div class="form-group">
            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject" required minlength="3" maxlength="150"
                   value="<?php echo htmlspecialchars($subject); ?>">
            <span class="error" data-for="subject"><?php echo htmlspecialchars($errors['subject'] ?? ''); ?></span>
        </div>

        <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="6" required minlength="10" maxlength="2000"><?php echo htmlspecialchars($message); ?></textarea>
            <small class="char-count" id="message-count">0 / 2000</small>
            <span class="error" data-for="message"><?php echo htmlspecialchars($errors['message'] ?? ''); ?></span>
        </div>

        <!-- Trap for robots: hidden from people -->
        <div class="hp-field" aria-hidden="true">
            <label for="website">Leave this field empty</label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
        </div>

        <button type="submit" class="btn-submit">Send message</button>

    </form>

<?php endif; ?>

<section>
    <h2>Follow us</h2>
    <ul class="social-links">
        <?php foreach ($social as $link): ?>
            <li>
                <a href="<?php echo htmlspecialchars($link['url']); ?>" target="_blank" rel="noopener">
                    <?php echo htmlspecialchars($link['name']); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>

<?php require 'includes/footer.php'; ?>