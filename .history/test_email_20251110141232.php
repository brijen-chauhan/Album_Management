<?php
echo "<h2>PHPMailer Setup Checker</h2>";

// Check 1: PHPMailer file exists
if (file_exists('PHPMailer-FE_v4.11/_lib/class.phpmailer.php')) {
    echo "✅ PHPMailer file found<br>";
} else {
    echo "❌ PHPMailer file NOT found<br>";
}

// Check 2: OpenSSL enabled
if (extension_loaded('openssl')) {
    echo "✅ OpenSSL extension enabled<br>";
} else {
    echo "❌ OpenSSL extension NOT enabled - Enable it in php.ini<br>";
}

// Check 3: PHP version
echo "✅ PHP Version: " . phpversion() . "<br>";

// Check 4: Can create PHPMailer object
require_once 'PHPMailer-FE_v4.11/_lib/class.phpmailer.php';
try {
    $mail = new PHPMailer();
    echo "✅ PHPMailer class loaded successfully<br>";
} catch (Exception $e) {
    echo "❌ Error loading PHPMailer: " . $e->getMessage() . "<br>";
}

echo "<br><strong>If all checks pass ✅, you're ready to run the test file!</strong>";
?>
```

**Run this first:**
```
http://localhost/Album_Management/check_setup.php
```

---

## 📋 Final Pre-Run Summary:

**Before running test_email.php, make sure:**

- [ ] XAMPP Apache is running (green)
- [ ] XAMPP MySQL is running (green)
- [ ] php.ini has `extension=openssl` enabled
- [ ] Apache restarted after php.ini change
- [ ] PHPMailer file exists in correct location
- [ ] Gmail 2-Step Verification enabled
- [ ] Gmail App Password generated (16 characters)
- [ ] Test file saved with correct Gmail credentials
- [ ] Windows Firewall allows Apache

---

## 🚀 Once All Checks Pass:

Then run:
```
http://localhost/Album_Management/test_email.php