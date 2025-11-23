<?php
session_start();

// Reset coupon if user clicked the button
if (isset($_POST['new_coupon'])) {
    unset($_SESSION['coupon']);
}

// Generate coupon only once per session
if (!isset($_SESSION['coupon'])) {

    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    $code = '';

    for ($i = 0; $i < 8; $i++) {
        $code .= $characters[rand(0, strlen($characters) - 1)];
    }

    $_SESSION['coupon'] = $code;
}
?>
<!DOCTYPE html>
<html>
<body>

<h2>Your Exclusive Coupon Code</h2>

<p><strong><?php echo $_SESSION['coupon']; ?></strong></p>

<form method="post">
    <button type="submit" name="new_coupon">Generate New Coupon</button>
</form>

<p>This coupon remains the same until you click "Generate New Coupon" or your session ends.</p>

</body>
</html>
