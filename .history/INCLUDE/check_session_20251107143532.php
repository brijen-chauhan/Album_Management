<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<script>
// Disable back button immediately
(function() {
    var backButtonPressed = false;
    
    // Method 1: pushState
    window.history.pushState(null, null, window.location.href);
    window.addEventListener('popstate', function(event) {
        window.history.pushState(null, null, window.location.href);
    });
    
    // Method 2: beforeunload
    window.addEventListener('beforeunload', function(e) {
        if (backButtonPressed) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
    
    // Method 3: detect keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if ((e.key === 'ArrowLeft' && e.altKey) || (e.key === 'Backspace')) {
            e.preventDefault();
            window.history.pushState(null, null, window.location.href);
        }
    });
})();
</script>
</head>
</html>