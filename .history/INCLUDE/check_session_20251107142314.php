<?php

if (!isset($_SESSION['user_id'])) {
    header("Location: user_login.php");
    exit();
}
?>

<script>
function disableBackButton() {
    window.history.pushState(null, null, window.location.href);
    window.onpopstate = function() {
        window.history.pushState(null, null, window.location.href);
    };
}

disableBackButton();

window.addEventListener('load', disableBackButton);

setTimeout(disableBackButton, 100);
</script>