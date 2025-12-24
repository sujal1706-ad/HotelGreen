 <?php

    require('admin/inc/db-config.php');
    require('admin/inc/essentials.php');

    if (isset($_GET['email']) && isset($_GET['token'])) {
        $data = filteration($_GET);

        $query = select("SELECT * FROM `user_cred` WHERE `email`=? AND `token`=? LIMIT 1", [$data['email'], $data['token']], 'ss');

        if (mysqli_num_rows($query) == 1) {
            $fetch = mysqli_fetch_assoc($query);
            if ($fetch['is_verified'] == 1) {
                echo "<script>
                    alert('Email Already Verified!');
                    window.location.href = 'index.php';
                </script>";
            } else {
                $update = update("UPDATE `user_cred` SET `is_verified`=? WHERE `id`=?", [1, $fetch['id']], 'ii');
                if ($update) {
                    echo "<script>
                        alert('Email Verification successful!');
                        window.location.href = 'index.php';
                    </script>";
                } else {
                    echo "<script>
                        alert('Email Verification failed!');
                        window.location.href = 'index.php';
                    </script>";
                }
            }
        } else {
            echo "<script>
                alert('Invalid Link!');
                window.location.href = 'index.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('Invalid verification link!');
            window.location.href = 'index.php';
        </script>";
    }
    ?>

 <!DOCTYPE html>
 <html lang="en">

 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Email Verification - Hotel Green</title>
 </head>

 <body>
     <div style="text-align: center; padding: 50px;">
         <h2>Processing Email Verification...</h2>
         <p>Please wait while we verify your email address.</p>
     </div>
 </body>

 </html>