<?php
include('header.php');
date_default_timezone_set('Asia/Kolkata');
?>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geo:ital@0;1&family=Goldman:wght@400;700&family=Libertinus+Math&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Roboto:ital,wght@0,100..900;1,100..900&family=Sansation:ital,wght@0,300;0,400;0,700;1,300;1,400;1,700&display=swap" rel="stylesheet">
    <style>
        .room-card:hover {
            box-shadow: 0px 0px 10px red;
        }

        :root {
            --bs-body-font-family: "Montserrat", sans-serif;
        }

        .custom-alert {
            position: fixed;
            top: 80px;
            right: 25px;
            z-index: 50;
        }
    </style>
</head>

<body>
    <div style="width: 100%;">
        <img src="Images/Main/Hotelpic.png" class="img-fluid mainimg" alt="Oops!!!">
    </div>

    <!-- Room -->
    <h2 class=" pt-4 text-center mb-4 fw-bold h-font" id="rooms"> OUR ROOMS </h2>
    <div class="container">
        <div class="row">

            <?php
            $room_res = select("SELECT * FROM `rooms` WHERE `status`=? AND `removed`=? LIMIT 3", [1, 0], 'ii');

            while ($room_data = mysqli_fetch_assoc($room_res)) {
                //get features of room
                $fea_q = mysqli_query($con, "SELECT f.name FROM `features` f
                                    INNER JOIN `room_features` rfea 
                                    ON f.srno = rfea.features_id 
                                    WHERE rfea.room_id = '$room_data[id]' LIMIT 5");

                $features_data = "";
                while ($fea_row = mysqli_fetch_assoc($fea_q)) {
                    $features_data .= "<span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>
                                $fea_row[name]
                                </span>";
                }


                //get facilities of room
                $fac_q = mysqli_query($con, "SELECT f.name FROM `facilities` f
                                    INNER JOIN `room_facilities` rfac 
                                    ON f.srno = rfac.facilities_id 
                                    WHERE rfac.room_id = '$room_data[id]'");

                $facilities_data = "";
                while ($fac_row = mysqli_fetch_assoc($fac_q)) {
                    $facilities_data .= "<span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>
                                $fac_row[name]
                                </span>";
                }

                //get thumbnail of image
                $room_thumb = ROOMS_IMG_PATH . "thumbnail.jpg";
                $thumb_q = mysqli_query($con, "SELECT * FROM `room_images`
                        WHERE `room_id`='$room_data[id]' 
                        AND `thumb`='1'");

                if (mysqli_num_rows($thumb_q) > 0) {
                    $thumb_res = mysqli_fetch_assoc($thumb_q);
                    $room_thumb = ROOMS_IMG_PATH . $thumb_res['image'];
                }
                //print room card
                echo <<< data
                    <div class="col-lg-3 col-lg-4 my-3">
                        <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
                            <img src="$room_thumb" class="card-img-top">
                            <div class="card-body">
                                <h5 class="card-title">$room_data[name]</h5>
                                <h6 class="mb-4">₹$room_data[price] per night</h6>
                                <div class="features mb-4">
                                    <h6 class="mb-l">Features</h6>
                                    $features_data
                                </div>
                                <div class="facilities mb-4">
                                    <h6 class="mb-l">facilities</h6>
                                    $facilities_data
                                </div>
                                <!-- rating -->
                                <div class="rating mb-4">
                                    <h6 class="mb-l">Rating</h6>
                                    <span class="badge rounded-pill bg-light">
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                    </span>
                                </div>

                                <div class="rating mb-4">
                                    <h6 class="mb-l">Guests</h6>
                                    <span class="badge rounded-pill bg-light text-dark text-wrap">
                                        $room_data[person] person
                                    </span>
                                </div>
                                <div class="d-flex justify-content-evenly mb-2">
                                    <a href="https://wa.me/919512437600?text=Hello%20I want to book a room!" target=_blank  class="btn btn-sm text-white custom-bg shadow-none">Enquire Now</a>
                                    <a href="room_details.php?id=$room_data[id]" class="btn btn-sm btn-outline-dark shadow-none">More Details</a> <!-- room page url-->
                                </div>
                            </div>
                        </div>
                    </div>
                data;
            }
            ?>

            <div class="col-lg-12 text-center mt-3">
                <a href="Rooms.php" class="btn btn-md btn-outline-dark fw-bold shadow-none align-items-center">More Rooms<i class="bi bi-arrow-right ms-2"></i></a> <!--  room url -->
            </div>
        </div>
    </div>

    <h2 class="mt-5 pt-4 text-center mb-4 fw-bold h-font" id="facilities"> FACILITIES</h2>
    <div class="container">
        <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">
            <?php
            // $res = mysqli_query($con,"SELECT * FROM `facilities` LIMIT 5 ORDER BY DESC");
            $res = mysqli_query($con,"SELECT * FROM `facilities` ORDER BY `srno` DESC LIMIT 5");
            $path = FACILITY_IMG_PATH;
            while ($row = mysqli_fetch_assoc($res)) {
                echo <<< data
                <div class="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
                    <img src="$path$row[icon]" width="80px">
                    <h5 class="mt-3">$row[name]</h5>
                </div>
                data;
            }
            ?>
        </div>
    </div>


    <!-- REACH US -->
    <h2 class="mt-5 pt-4 text-center mb-4 fw-bold h-font" id="contactus"> REACH US</h2>
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 p-4 mb-lg-0 mb-3 bg-white rounded">
                <iframe height="360px" class="w-100 rounded" src="<?php echo $contact_r['iframe'] ?>" loading="lazy"></iframe>
            </div>
            <div class="col-lg-4 col-md-4">
                <div class="bg-white p-4 rounded mb-4 shadow">
                    <h5>Call Us</h5>
                    <a href="tel: +<?php echo $contact_r['pn1'] ?>" class="d-inline-block mb-2 text-decoration-none text-dark">
                        <i class="bi bi-telephone"></i> +<?php echo $contact_r['pn1'] ?>
                    </a>
                    <br>
                    <?php
                    if ($contact_r['pn2'] != '') {
                        echo <<<data
                            <a href="tel: +$contact_r[pn2]" class="d-inline-block mb-2 text-decoration-none text-dark">
                                <i class="bi bi-telephone"></i>  +$contact_r[pn2]
                            </a>
                            data;
                    }
                    ?>

                </div>
                <div class="bg-white p-4 rounded mb-4 shadow">
                    <h5>Follow Us</h5>
                    <?php
                    if ($contact_r['x'] != '') {
                        echo <<<data
                                <a href="$contact_r[x]" class="d-inline-block mb-3">
                                     <span class="badge bg-light text-dark fs-6 p-2">
                                     <i class="bi bi-twitter-x me-1"></i> Twitter
                                     </span>
                                 </a>
                                 <br>
                            data;
                    }
                    ?>
                    <a href="<?php echo $contact_r['insta'] ?>" class="d-inline-block mb-3">
                        <span class="badge bg-light text-dark fs-6 p-2">
                            <i class="bi bi-instagram me-1"></i> Instagram
                        </span>
                    </a>
                    <br>
                    <a href="<?php echo $contact_r['fb'] ?>" class="d-inline-block mb-3">
                        <span class="badge bg-light text-dark fs-6 p-2">
                            <i class="bi bi-facebook me-1"></i> Facebook
                        </span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Password reset modal-->
    <div class="modal fade" id="recoveryModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="recovery-form">
                    <div class="modal-header">
                        <h5 class="modal-title align-items-center"><i class="bi bi-shield-lock fs-3 me-2"></i> Setup new Password</h5>
                    </div>
                    <div class="modal-body">
                        <div class="mb-4">
                            <label class="form-label">New Password</label>
                            <input type="password" name="pass" required class="form-control shadow-none">
                            <input type="hidden" name="email">
                            <input type="hidden" name="token">
                        </div>
                        <div class="text-end mb-2">
                            <button type="button" class="btn border-0 shadow-none shadow-none me-2" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn border-0 btn-dark shadow-none">Submit</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php
    include('footer.php');
    ?>

    <?php
    if (isset($_GET['account_recovery'])) {
        $data = filteration($_GET);

        $t_date = date('Y-m-d');
        $query = select(
            "SELECT * FROM `user_cred` WHERE `email`=? AND `token`=? AND `t_expire`=? LIMIT 1",
            [$data['email'], $data['token'], $t_date],
            'sss'
        );

        if (mysqli_num_rows(result: $query) == 1) {
            echo <<< showModal
            <script>
                var myModal = document.getElementById('recoveryModal');
                myModal.querySelector("input[name='email']").value = '$data[email]';
                myModal.querySelector("input[name='token']").value = '$data[token]';
                var modal = bootstrap.Modal.getOrCreateInstance(myModal) || new bootstrap.Modal(myModal);
                modal.show();
            </script>
            showModal;
        } else {
            alert('error', "Invalid or expired Link");
        }
    }


    ?>
</body>
<script>
    //recover account
    let recovery_form = document.getElementById('recovery-form');
    recovery_form.addEventListener('submit', (e) => {
        e.preventDefault();

        let data = new FormData();

        data.append('email', recovery_form.elements['email'].value);
        data.append('token', recovery_form.elements['token'].value);
        data.append('pass', recovery_form.elements['pass'].value);
        data.append('recover_user', '');

        var myModal = document.getElementById('recoveryModal');
        var modal = bootstrap.Modal.getInstance(myModal) || new bootstrap.Modal(myModal);



        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/login_register.php", true);
        xhr.onload = function() {
            if (this.responseText.trim() == 'failed') {
                alert('error', 'Account reset failed');
                return;
            } else {
                alert('success', 'Account reset successful');
                recovery_form.reset();
                modal.hide();
            }
        }
        xhr.send(data);
    })
</script>

</html>