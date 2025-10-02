<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/header.php';


$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
    $help_mgs = trim($_POST['help']);

    if (!empty($help_mgs)) {
        $stmt = $conn->prepare("INSERT INTO help (help_message) VALUES (?)");
        $stmt->bind_param("s", $help_mgs);

        if ($stmt->execute()) {
            $_SESSION['message'] = '<div class="alert alert-success">Your help message has been submitted.</div>';
        } else {
            $_SESSION['message'] = '<div class="alert alert-danger">Error: ' . htmlspecialchars($stmt->error) . '</div>';
        }

        // Redirect to avoid resubmission on refresh
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        $message = '<div class="alert alert-warning">Please enter a help message.</div>';
    }
}

// Display message from session if available
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}
?>

<div class="help pt-5">
    <div class="container pt-5">
        <h1 class="pb-5 text-center">How Can I Help You?</h1>

        <?php if (!empty($message)) echo $message; ?>

        <form class="form-floating" method="POST">
            <input type="text" class="form-control mb-3" id="helpText" placeholder="Describe your issue" name="help" required>
            <label for="helpText">Describe your issue</label>
            <button type="submit" name="submit" class="btn-main p-2">Submit</button>
        </form>
    </div>
</div>

<?php
require_once __DIR__ . '/../includes/footer.php';
?>
