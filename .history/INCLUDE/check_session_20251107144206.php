<?php
if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}
?>

<script>
// Disable back button
(function() {
    window.history.pushState(null, null, window.location.href);
    window.addEventListener('popstate', function() {
        window.history.pushState(null, null, window.location.href);
    });
})();
</script>