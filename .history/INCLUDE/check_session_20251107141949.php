<?php
// check_session.php - For Dashboard pages only

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}
?>

<script>
// Disable back button by replacing history
function disableBackButton() {
    window.history.pushState(null, null, window.location.href);
    window.onpopstate = function() {
        window.history.pushState(null, null, window.location.href);
    };
}

// Call immediately (don't wait for load event)
disableBackButton();

// Also call after page fully loads
window.addEventListener('load', disableBackButton);

// Call again after a short delay to ensure it works
setTimeout(disableBackButton, 100);
</script>