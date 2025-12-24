<?php
require_once('config.php');
//FRONTEND
define('SITE_URL','http://localhost/Hotel%20Green/HG/');
define('ROOMS_IMG_PATH', '/Hotel Green/HG/Images/Rooms/');
define('USERS_IMG_PATH', '/Hotel Green/HG/Images/Users/');
define('FACILITY_IMG_PATH', '/Hotel Green/HG/Images/Facilities/');

//BACKEND
define('UPLOAD_IMAGE_DIR', $_SERVER['DOCUMENT_ROOT'] . '/Hotel Green/HG/Images/');
define('ROOMS_FOLDER', 'Rooms/');
define('USERS_FOLDER', 'Users/');
define('FACILITIES_FOLDER', 'Facilities/');

//sendgrid api key
// define('SENDGRID_API_KEY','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');
define('SENDGRID_EMAIL','sujaldevmurari17@gmail.com');
define('SENDGRID_NAME','Hotel Green');


// Email Configuration
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_USER', 'sujaldevmurari17@gmail.com');
define('SMTP_PASS', 'wjap sisz yvcv scpq'); // NOT your regular password!

function adminLogin()
{
    session_start();
    if (!(isset($_SESSION['adminLogin']) && $_SESSION['adminLogin'] == true)) {
        echo "<script>
            window.location.href='index.php';
        </script>";
        exit;
    }

    // session_regenerate_id(true);
}

function redirect($url)
{
    echo "
    <script>window.location.href='$url';
    </script>";
    exit;
}

function alert($type, $msg)
{
    $bs_class = ($type == "success") ? "alert-success" : "alert-danger";
    echo <<< alert
        <div class="alert $bs_class alert-dismissible fade show custom-alert" role="alert">
            <strong class="me-3">$msg</strong>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>      
    alert;
}


function uploadImage($image, $folder)
{
    $valid_mime_types = ['image/jpeg', 'image/png', 'image/webp'];
    $img_mime = $image['type'];

    if (!in_array($img_mime, $valid_mime_types)) {
        return 'inv_img'; // Invalid image mime or format
    } else if (($image['size'] / (1024 * 1024)) > 10) {
        return 'inv_size'; // Invalid size greater than 2mb
    } else {
        $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
        $rname = 'IMG_' . random_int(11111, 99999) . '_' . time() . ".$ext";
        // Use UPLOAD_IMAGE_DIR and the provided $folder variable
        $img_path = UPLOAD_IMAGE_DIR . $folder . $rname;

        if (move_uploaded_file($image['tmp_name'], $img_path)) {
            return $rname;
        } else {
            return 'upd_failed';
        }
    }
}

function deleteImage($image_name, $folder)
{
    $path = UPLOAD_IMAGE_DIR . $folder . $image_name;
    if (file_exists($path)) {
        return unlink($path); // Returns true on success, false on failure
    }
    return false; // File does not exist
}


function uploadUserImage($image)
{
    $valid_mime_types = ['image/jpeg', 'image/png', 'image/webp'];
    $img_mime = $image['type'];

    if (!in_array($img_mime, $valid_mime_types)) {
        return 'inv_img'; // Invalid image mime or format
    } else {
        $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
        $rname = 'IMG_' . random_int(11111, 99999) .".jpeg";
        // Use UPLOAD_IMAGE_DIR and the provided $folder variable
        $img_path = UPLOAD_IMAGE_DIR.USERS_FOLDER.$rname;

        if($ext == 'png' || $ext == 'PNG'){
            $img = imagecreatefrompng($image['tmp_name']);
        }
        else if($ext == 'webp' || $ext == 'WEBP'){
            $img = imagecreatefromwebp($image['tmp_name']);
        }
        else{
            $img = imagecreatefromjpeg($image['tmp_name']);
        }

        if (imagejpeg($img,$img_path,75)) {
            return $rname;
        } else {
            return 'upd_failed';
        }
    }
}


function uploadSVGImage($image, $folder)
{
    $valid_mime_types = ['image/svg+xml'];
    $img_mime = $image['type'];

    if (!in_array($img_mime, $valid_mime_types)) {
        return 'inv_img'; // Invalid image mime or format
    } else if (($image['size'] / (1024 * 1024)) > 5) {
        return 'inv_size'; // Invalid size greater than 1mb
    } else {
        $ext = pathinfo($image['name'], PATHINFO_EXTENSION);
        $rname = 'IMG_' . random_int(11111, 99999) . '_' . time() . ".$ext";
        // Use UPLOAD_IMAGE_DIR and the provided $folder variable
        $img_path = UPLOAD_IMAGE_DIR . $folder . $rname;

        if (move_uploaded_file($image['tmp_name'], $img_path)) {
            return $rname;
        } else {
            return 'upd_failed';
        }
    }
}