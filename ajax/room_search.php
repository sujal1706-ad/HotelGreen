<?php 
require('../admin/inc/db-config.php');
require('../admin/inc/essentials.php');

// Check if search parameters exist
if (isset($_POST['search']) || isset($_POST['name'])) {
    $search_term = isset($_POST['name']) ? $_POST['name'] : $_POST['search'];
    
    // If search term is empty, show all rooms
    if (empty($search_term)) {
        $query = "SELECT * FROM `rooms` WHERE `status`=? AND `removed`=?";
        $params = [1, 0];
        $types = 'ii';
    } else {
        $query = "SELECT * FROM `rooms` WHERE `name` LIKE ? AND `status`=? AND `removed`=?";
        $params = ["%$search_term%", 1, 0];
        $types = 'sii';
    }

    // Execute query
    if (function_exists('select')) {
        $room_res = select($query, $params, $types);
    } else {
        // Fallback to direct mysqli query
        $stmt = $con->prepare($query);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $room_res = $stmt->get_result();
    }
    
    if (mysqli_num_rows($room_res) == 0) {
        echo "<div class='text-center mt-5'><h5>No rooms found!</h5></div>";
        exit;
    }

    $data = '';
    while ($room_data = mysqli_fetch_assoc($room_res)) {
        //get features of room
        $fea_q = mysqli_query($con, "SELECT f.name FROM `features` f
                                INNER JOIN `room_features` rfea 
                                ON f.srno = rfea.features_id 
                                WHERE rfea.room_id = '{$room_data['id']}'");

        $features_data = "";
        if ($fea_q && mysqli_num_rows($fea_q) > 0) {
            while ($fea_row = mysqli_fetch_assoc($fea_q)) {
                $features_data .= "<span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>
                                {$fea_row['name']}
                                </span>";
            }
        } else {
            $features_data = "<span class='text-muted'>No features available</span>";
        }

        //get facilities of room
        $fac_q = mysqli_query($con, "SELECT f.name FROM `facilities` f
                                INNER JOIN `room_facilities` rfac 
                                ON f.srno = rfac.facilities_id 
                                WHERE rfac.room_id = '{$room_data['id']}'");

        $facilities_data = "";
        if ($fac_q && mysqli_num_rows($fac_q) > 0) {
            while ($fac_row = mysqli_fetch_assoc($fac_q)) {
                $facilities_data .= "<span class='badge rounded-pill bg-light text-dark text-wrap me-1 mb-1'>
                                {$fac_row['name']}
                                </span>";
            }
        } else {
            $facilities_data = "<span class='text-muted'>No facilities available</span>";
        }

        //get thumbnail of image
        $room_thumb = ROOMS_IMG_PATH . "thumbnail.jpg";
        $thumb_q = mysqli_query($con, "SELECT * FROM `room_images`
                    WHERE `room_id`='{$room_data['id']}' 
                    AND `thumb`='1'");

        if ($thumb_q && mysqli_num_rows($thumb_q) > 0) {
            $thumb_res = mysqli_fetch_assoc($thumb_q);
            $room_thumb = ROOMS_IMG_PATH . $thumb_res['image'];
        }

        // Build the card HTML
        $data .= "
            <div class='card mb-4 border-0 shadow'>
                <div class='row g-0 p-3 align-items-center'>
                    <div class='col-md-5 mb-lg-0 mb-md-0 mb-3'>
                        <img src='{$room_thumb}' class='img-fluid rounded' alt='Room Image'>
                    </div>
                    <div class='col-md-5 px-lg-3 px-md-3 px-0'>
                        <h5 class='mb-3'>{$room_data['name']}</h5>
                        <div class='room-info mb-3'>
                            <h6 class='mb-1'>Area: {$room_data['area']} sq ft</h6>
                            <h6 class='mb-1'>Quantity Available: {$room_data['quantity']}</h6>
                        </div>
                        <div class='features mb-3'>
                            <h6 class='mb-1'>Features</h6>
                            {$features_data}
                        </div>
                        <div class='facilities mb-4'>
                            <h6 class='mb-1'>Facilities</h6>
                            {$facilities_data}
                        </div>
                        <div class='guests mb-3'>
                            <h6 class='mb-1'>Guests</h6>
                            <span class='badge rounded-pill bg-light text-dark text-wrap'>
                            {$room_data['person']} Adults
                            </span>
                        </div>
                        <div class='description'>
                            <h6 class='mb-1'>Description</h6>
                            <p class='text-muted'>{$room_data['description']}</p>
                        </div>
                    </div>
                    <div class='col-md-2 mt-lg-0 mt-md-0 mt-4 text-center'>
                        <h6 class='mb-4'>₹ {$room_data['price']} per night</h6>
                        <a href='#' class='btn btn-sm w-100 text-white custom-bg shadow-none mb-2'>Enquire Now</a>
                        <a href='room_details.php?id={$room_data['id']}' class='btn btn-sm w-100 btn-outline-dark shadow-none'>More Details</a>
                    </div>
                </div>
            </div>
        ";
    }
    
    echo $data;
}
?>