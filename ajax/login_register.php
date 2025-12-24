<?php
require('../admin/inc/db-config.php');
require('../admin/inc/essentials.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// FIXED: Correct path from ajax folder
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

date_default_timezone_set('Asia/Kolkata');

function send_mail($mail, $token, $type) 
{
    // Log for debugging
    error_log("send_mail called: email=$mail, type=$type");
    
    if($type == 'email_confirmation'){
        $page = 'email_confirm.php';
        $subject = "Account Verification Link - Hotel Green";
        $content = "confirm your email";
        $link = SITE_URL . $page . "?email=" . urlencode($mail) . "&token=" . urlencode($token);
    } else {
        $page = 'index.php';
        $subject = "Account Reset Link - Hotel Green";
        $content = "reset your password";
        $link = SITE_URL . $page . "?account_recovery&email=" . urlencode($mail) . "&token=" . urlencode($token);
    }

    $phpmailer = new PHPMailer(true);

    try {
        // Server settings
        $phpmailer->isSMTP();
        $phpmailer->Host = SMTP_HOST;
        $phpmailer->SMTPAuth = true;
        $phpmailer->Username = SMTP_USER;
        $phpmailer->Password = SMTP_PASS;
        $phpmailer->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $phpmailer->Port = 587;

        // Recipients
        $phpmailer->setFrom(SMTP_USER, 'Hotel Green');
        $phpmailer->addAddress($mail);

        // Content
        $phpmailer->isHTML(true);
        $phpmailer->Subject = $subject;
        $phpmailer->Body = "
        <div style='font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: 0 auto; border: 1px solid #ddd;'>
            <div style='background-color: #4CAF50; color: white; padding: 20px; text-align: center;'>
                <h1 style='margin: 0;'>Hotel Green</h1>
            </div>
            <div style='padding: 20px;'>
                <h2 style='color: #333;'>$subject</h2>
                <p style='font-size: 16px; line-height: 1.6;'>Hello,</p>
                <p style='font-size: 16px; line-height: 1.6;'>Thank you for choosing Hotel Green. Click the button below to $content:</p>
                <div style='text-align: center; margin: 30px 0;'>
                    <a href='$link' style='background-color: #4CAF50; color: white; padding: 15px 30px; text-decoration: none; border-radius: 5px; display: inline-block; font-size: 16px; font-weight: bold;'>
                        " . strtoupper($content) . "
                    </a>
                </div>
                <p style='font-size: 14px; color: #666;'>Or copy and paste this link in your browser:</p>
                <p style='word-break: break-all; color: #4CAF50; background: #f5f5f5; padding: 15px; border-radius: 5px; font-size: 12px;'>$link</p>
                <hr style='border: none; border-top: 1px solid #ddd; margin: 30px 0;'>
                <p style='color: #999; font-size: 12px;'>If you didn't request this, please ignore this email.</p>
                <p style='color: #999; font-size: 12px;'>Best regards,<br><strong>Hotel Green Team</strong></p>
            </div>
        </div>
        ";

        $phpmailer->send();
        error_log("Email sent successfully to: $mail");
        return 1;
        
    } catch (Exception $e) {
        error_log("Mail Error: " . $phpmailer->ErrorInfo);
        error_log("Exception: " . $e->getMessage());
        return 0;
    }
}

if (isset($_POST['register'])) {
    error_log("=== Registration Started ===");
    $data = filteration($_POST);
    
    error_log("Registration email: " . $data['email']);

    //match pass and confirm pass
    if ($data['pass'] != $data['cpass']) {
        error_log("Password mismatch");
        echo 'pass_mismatch';
        exit;
    }

    //check whether user exists or not
    $u_exist = select(
        "SELECT * FROM `user_cred` WHERE `email`=? OR `phonenum`=? LIMIT 1",
        [$data['email'], $data['phonenum']],
        'ss'
    );

    if (mysqli_num_rows($u_exist) != 0) {
        $u_exist_fetch = mysqli_fetch_assoc($u_exist);
        $response = ($u_exist_fetch['email'] == $data['email']) ? 'email_already' : 'phone_already';
        error_log("User exists: $response");
        echo $response;
        exit;
    }

    //upload user image to server
    $img = uploadUserImage($_FILES['profile']);

    if ($img == 'inv_img') {
        error_log("Invalid image");
        echo 'inv_img';
        exit;
    } else if ($img == 'upd_failed') {
        error_log("Image upload failed");
        echo 'upd_failed';
        exit;
    }

    //send confirmation link to user's email
    $token = bin2hex(random_bytes(16));
    error_log("Generated token: $token");
    error_log("Attempting to send email to: " . $data['email']);

    $mail_result = send_mail($data['email'], $token, 'email_confirmation');
    error_log("Mail send result: " . ($mail_result ? 'SUCCESS' : 'FAILED'));
    
    if (!$mail_result) {
        error_log("Mail failed - exiting");
        echo "mail_failed";
        exit;
    }

    error_log("Mail sent successfully, proceeding with DB insert");

    $enc_pass = password_hash($data['pass'], PASSWORD_BCRYPT);

    $query = "INSERT INTO `user_cred`(`name`, `email`, `address`, `phonenum`, `pincode`, `dob`, `profile`, `password`, `token`) VALUES (?,?,?,?,?,?,?,?,?)";

    $values = [$data['name'], $data['email'], $data['address'], $data['phonenum'], $data['pincode'], $data['dob'], $img, $enc_pass, $token];
    
    if (insert($query, $values, 'sssssssss')) {
        error_log("Registration successful!");
        echo 1;
    } else {
        error_log("Database insert failed");
        echo "ins_failed";
    }
}

if (isset($_POST['login'])) {
    $data = filteration($_POST);

    $u_exist = select(
        "SELECT * FROM `user_cred` WHERE `email`=? OR `phonenum`=? LIMIT 1",
        [$data['emailmob'], $data['emailmob']],
        'ss'
    );

    if (mysqli_num_rows($u_exist) == 0) {
        echo "inv_email_mob";
        exit;
    } else {
        $u_fetch = mysqli_fetch_assoc($u_exist);
        if ($u_fetch['is_verified'] == 0) {
            echo 'not_verified';
        } else if ($u_fetch['status'] == 0) {
            echo 'inactive';
        } else {
            if (!password_verify($data['pass'], $u_fetch['password'])) {
                echo 'invalid_pass';
            } else {
                session_start();
                $_SESSION['login'] = true;
                $_SESSION['uId'] = $u_fetch['id'];
                $_SESSION['uName'] = $u_fetch['name'];
                $_SESSION['uPic'] = $u_fetch['profile'];
                $_SESSION['uPhone'] = $u_fetch['phonenum'];
                echo 1;
            }
        }
    }
}

if (isset($_POST['forgot_pass'])) {
    $data = filteration($_POST);

    $u_exist = select(
        "SELECT * FROM `user_cred` WHERE `email`=?",
        [$data['email']],
        's'
    );

    if (mysqli_num_rows($u_exist) == 0) {
        echo "inv_email";
        exit;
    } else {
        $u_fetch = mysqli_fetch_assoc($u_exist);
        if ($u_fetch['is_verified'] == 0) {
            echo 'not_verified';
        } else if ($u_fetch['status'] == 0) {
            echo 'inactive';
        } else {
            //Send reset link to email
            $token = bin2hex(random_bytes(16));
            if(!send_mail($data['email'], $token, 'account_recovery')){
                echo 'mail_failed';
            } else {
                $date = date('Y-m-d');
                $query = mysqli_query($con, "UPDATE `user_cred` SET `token`='$token', `t_expire`='$date' WHERE `id`='$u_fetch[id]'");

                if($query){
                    echo 1;
                } else {
                    echo 'upd_failed';
                }
            }
        }
    }
}

if (isset($_POST['recover_user'])) {
    $data = filteration($_POST);

    $enc_pass = password_hash($data['pass'], PASSWORD_BCRYPT);
    $query = "UPDATE `user_cred` SET `password`=?, `token`=?, `t_expire`=?
            WHERE `email`=? AND `token`=?";

    $values = [$enc_pass, null, null, $data['email'], $data['token']];
    if(update($query, $values, 'sssss')){
        echo 1;
    } else {
        echo 0;
    }
}
?>
<style>
    .custom-alert {
        position: fixed;
        top: 80px;
        right: 25px;
        z-index: 50;
    }
</style>