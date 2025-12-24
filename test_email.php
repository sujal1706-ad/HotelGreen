<?php
// Email Debug Test
error_reporting(E_ALL);
ini_set('display_errors', 1);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// === UPDATE THESE VALUES ===
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'sujaldevmurari17@gmail.com'); // Your Gmail
define('SMTP_PASS', 'wjap sisz yvcv scpq'); // Gmail App Password
define('TEST_EMAIL', 'tcprediction@gmail.com'); // Email to receive test

echo "<h2>Email Sending Test</h2>";
echo "<hr>";

$mail = new PHPMailer(true);

try {
    // Enable verbose debug output
    $mail->SMTPDebug = 2; // 0=off, 1=client, 2=client+server
    $mail->Debugoutput = function($str, $level) {
        echo "<p style='margin: 2px; font-family: monospace; font-size: 12px;'>$str</p>";
    };

    // Server settings
    echo "<h3>Configuring SMTP...</h3>";
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    echo "<p><strong>SMTP Host:</strong> " . SMTP_HOST . "</p>";
    echo "<p><strong>SMTP User:</strong> " . SMTP_USER . "</p>";
    echo "<p><strong>SMTP Port:</strong> 587</p>";
    echo "<hr>";

    // Recipients
    echo "<h3>Setting Recipients...</h3>";
    $mail->setFrom(SMTP_USER, 'Hotel Green Test');
    $mail->addAddress(TEST_EMAIL);
    echo "<p><strong>From:</strong> " . SMTP_USER . "</p>";
    echo "<p><strong>To:</strong> " . TEST_EMAIL . "</p>";
    echo "<hr>";

    // Content
    echo "<h3>Preparing Email Content...</h3>";
    $mail->isHTML(true);
    $mail->Subject = 'Test Email from Hotel Green - ' . date('Y-m-d H:i:s');
    $mail->Body = '<h1>Test Email</h1><p>If you receive this, email is working!</p><p>Sent at: ' . date('Y-m-d H:i:s') . '</p>';
    
    echo "<p><strong>Subject:</strong> " . $mail->Subject . "</p>";
    echo "<hr>";

    // Send
    echo "<h3>Sending Email...</h3>";
    $mail->send();
    
    echo "<hr>";
    echo "<h2 style='color: green;'>✓ EMAIL SENT SUCCESSFULLY!</h2>";
    echo "<p>Check your inbox at: <strong>" . TEST_EMAIL . "</strong></p>";
    echo "<p>Also check SPAM/JUNK folder!</p>";
    
} catch (Exception $e) {
    echo "<hr>";
    echo "<h2 style='color: red;'>✗ EMAIL FAILED</h2>";
    echo "<p><strong>Error:</strong> {$mail->ErrorInfo}</p>";
    echo "<p><strong>Exception:</strong> {$e->getMessage()}</p>";
}

echo "<hr>";
echo "<h3>Common Issues & Solutions:</h3>";
echo "<ul>
    <li><strong>SMTP connect() failed:</strong> Wrong credentials or App Password not generated</li>
    <li><strong>Authentication failed:</strong> Use App Password, not regular Gmail password</li>
    <li><strong>Connection timeout:</strong> Port 587 might be blocked, try port 465 with SSL</li>
    <li><strong>Email in spam:</strong> Check SPAM/JUNK folder</li>
</ul>";

echo "<hr>";
echo "<h3>How to Generate Gmail App Password:</h3>";
echo "<ol>
    <li>Go to: <a href='https://myaccount.google.com/security' target='_blank'>Google Account Security</a></li>
    <li>Enable 2-Step Verification (if not enabled)</li>
    <li>Go to: <a href='https://myaccount.google.com/apppasswords' target='_blank'>App Passwords</a></li>
    <li>Select 'Mail' and 'Other (Custom name)'</li>
    <li>Name it 'Hotel Green'</li>
    <li>Copy the 16-character password</li>
    <li>Use this password as SMTP_PASS (not your regular password)</li>
</ol>";

echo "<hr>";
echo "<h3>Alternative: Use Port 465 with SSL</h3>";
echo "<p>If port 587 doesn't work, try changing to:</p>";
echo "<pre style='background: #f5f5f5; padding: 10px;'>
\$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
\$mail->Port = 465;
</pre>";
?>