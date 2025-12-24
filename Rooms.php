<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Green - ROOMS</title>
</head>

<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script> -->

<body class="bg-white">
    <?php require('header.php') ?>
    <div class="my-5 pt-5 px-4">
        <div class="container-fluid">
            <div class="row align-items-center mb-3">
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <h2 class="fw-bold h-font mb-0">OUR ROOMS</h2>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="d-flex justify-content-end">
                        <input type="text"
                            oninput="search_room(this.value)"
                            class="form-control shadow-none"
                            style="max-width: 300px;"
                            placeholder="Type To Search">
                    </div>
                </div>
            </div>
            <div class="h-line bg-dark"></div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 col-md-12 px-5" id="room-data">

                <?php
                $room_res = select("SELECT * FROM `rooms` WHERE `status`=? AND `removed`=?", [1, 0], 'ii');

                while ($room_data = mysqli_fetch_assoc($room_res)) {
                    //get features of room
                    $fea_q = mysqli_query($con, "SELECT f.name FROM `features` f
                                    INNER JOIN `room_features` rfea 
                                    ON f.srno = rfea.features_id 
                                    WHERE rfea.room_id = '$room_data[id]'");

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
                    <div class="card mb-4 border-0 shadow">
                        <div class="row g-0 p-3 align-items-center">
                            <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
                                <img src="$room_thumb" class="img-fluid rounded" alt="OPPS!">
                            </div>
                        <div class="col-md-5 px-lg-3 px-md-3 px-0">
                            <h5 class="mb-3">$room_data[name]</h5>
                            <div class="features mb-3">
                                <h6 class="mb-l">Features</h6>
                                $features_data
                            </div>
                            <div class="facilities mb-4">
                                <h6 class="mb-l">Facilities</h6>
                                $facilities_data
                            </div>
                            <div class="guests">
                                <h6 class="mb-l">Guests</h6>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">
                                $room_data[person]
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2 mt-lg-0 mt-md-0 mt-4 stext-center">
                            <h6 class="mb-4">₹ $room_data[price] per night</h6>
                            <a href="https://wa.me/919512437600?text=Hello%20I want to book a room!" target=_blank  class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Enquire Now</a>
                            <a href="room_details.php?id=$room_data[id]" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
                        </div>
                    </div>
                </div>
                data;
                }
                ?>
            </div>
        </div>
    </div>
    <?php include('footer.php') ?>
    <script>
        function search_room(val) {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/room_search.php", true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                document.getElementById('room-data').innerHTML = this.responseText;
            }

            xhr.send('search=' + encodeURIComponent(val));
        }
    </script>
</body>


</html>