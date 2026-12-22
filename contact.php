<?php
// BrandList - Contact Us page (contact.php)
// Messages are saved in the contact_messages collection in MongoDB.
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Contact Us';
$activePage = 'contact';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) {
        setFlash('error', 'Security check failed. Please try again.');
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $message = trim($_POST['message'] ?? '');
        if ($name === '' || mb_strlen($name) > 100) {
            setFlash('error', 'Please enter your name.');
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            setFlash('error', 'Please enter a valid email address.');
        } elseif ($message === '' || mb_strlen($message) > 1000) {
            setFlash('error', 'Please write a message (1-1000 characters).');
        } else {
            $db->contact_messages->insertOne([
                'name' => $name,
                'email' => $email,
                'message' => $message,
                'created_at' => new MongoDB\BSON\UTCDateTime(),
            ]);
            setFlash('success', 'Thank you! Your message was sent. We will get back to you soon.');
        }
    }
    redirect('contact.php');
}

include __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="form-card">
            <h1 style="text-align:center;margin-bottom:.4rem">Contact Us</h1>
            <p style="text-align:center;color:var(--grey)">Questions, feedback or a brand you want us to add? Write to us.</p>
            <form action="contact.php" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" name="name" id="name" maxlength="100" value="<?= old('name') ?>" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" value="<?= old('email') ?>" required>
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea name="message" id="message" rows="5" maxlength="1000" required><?= old('message') ?></textarea>
                </div>
                <button class="btn btn-block" type="submit">Send Message</button>
            </form>
            <p style="text-align:center;margin-top:1rem;color:var(--grey);font-size:.9rem">Or email us directly: <a href="mailto:hello@brandlist.pk">hello@brandlist.pk</a></p>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
