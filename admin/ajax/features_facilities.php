<?php
require('../inc/db-config.php');
require('../inc/essentials.php');

// ADD FEATURE
// ADD FEATURE
// ADD FEATURE
if(isset($_POST['add_feature'])) {
    try {
        $frm_data = filteration($_POST);

        if(empty($frm_data['name'])) {
            echo "Feature name is required";
            exit;
        }

        $q = "INSERT INTO `features`(`name`) VALUES (?)";
        $values = [$frm_data['name']];
        $res = insert($q, $values, 's');

        if($res > 0) {
            echo 1; // Explicitly return 1 on success
        } else {
            echo 0; // Return 0 on failure
        }
        
    } catch(Exception $e) {
        echo 0; // Return 0 for any exceptions
    }
    exit;
}

// GET FEATURES
if(isset($_POST['get_features'])) {
    try {
        $res = selectAll('features');
        $i = 1;
        
        if(mysqli_num_rows($res) == 0) {
            echo "<tr><td colspan='3' class='text-center'>No features found</td></tr>";
            exit;
        }
        
        while($row = mysqli_fetch_assoc($res)) {
            echo "
                <tr>
                    <td>$i</td>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>
                        <button type='button' onclick='rem_feature($row[srno])' class='btn btn-danger btn-sm shadow-none'>
                            <i class='bi bi-trash'></i> Delete
                        </button>
                    </td>
                </tr>
            ";
            $i++;
        }
        
    } catch(Exception $e) {
        echo "<tr><td colspan='3' class='text-center text-danger'>Error loading features</td></tr>";
    }
    exit;
}

// REMOVE FEATURE
if(isset($_POST['rem_feature'])) {
    try {
        $frm_data = filteration($_POST);
        $feature_id = $frm_data['rem_feature'];
        
        $check_exists = "SELECT * FROM `features` WHERE `srno` = ?";
        $exists_res = select($check_exists, [$feature_id], 'i');
        
        if(mysqli_num_rows($exists_res) == 0) {
            echo "0";
            exit;
        }
        
        $check_usage = "SELECT * FROM `room_features` WHERE `features_id` = ?";
        $usage_res = select($check_usage, [$feature_id], 'i');
        
        if(mysqli_num_rows($usage_res) > 0) {
            $remove_from_rooms = "DELETE FROM `room_features` WHERE `features_id` = ?";
            $remove_res = delete($remove_from_rooms, [$feature_id], 'i');
            
            if(!$remove_res) {
                echo "0";
                exit;
            }
        }
        
        $delete_feature = "DELETE FROM `features` WHERE `srno` = ?";
        $result = delete($delete_feature, [$feature_id], 'i');
        
        echo $result ? "1" : "0";
        
    } catch(Exception $e) {
        echo "0";
    }
    exit;
}

// ADD FACILITY
if(isset($_POST['add_facility'])) {
    try {
        $frm_data = filteration($_POST);
        
        if(empty($frm_data['name'])) {
            echo "Facility name is required";
            exit;
        }
        
        if(isset($_FILES['icon']) && $_FILES['icon']['error'] == 0) {
            $img_r = uploadSVGImage($_FILES['icon'], FACILITIES_FOLDER);
            
            if($img_r == 'inv_img') {
                echo $img_r;
                exit;
            } else if($img_r == 'inv_size') {
                echo $img_r;
                exit;
            } else if($img_r == 'upd_failed') {
                echo $img_r;
                exit;
            }
        } else {
            echo "Icon file is required";
            exit;
        }
        
        $q = "INSERT INTO `facilities`(`icon`, `name`, `description`) VALUES (?,?,?)";
        $values = [$img_r, $frm_data['name'], $frm_data['desc']];
        $res = insert($q, $values, 'sss');
        
        if($res>0){
            echo 1;
        } else{
            echo 0;
        }
        exit;
        
    } catch(Exception $e) {
        echo "Error: " . $e->getMessage();
    }
    exit;
}

// GET FACILITIES
if(isset($_POST['get_facilities'])) {
    try {
        $res = selectAll('facilities');
        $i = 1;
        $path = FACILITY_IMG_PATH;
        
        if(mysqli_num_rows($res) == 0) {
            echo "<tr><td colspan='5' class='text-center'>No facilities found</td></tr>";
            exit;
        }
        
        while($row = mysqli_fetch_assoc($res)) {
            echo "
                <tr>
                    <td>$i</td>
                    <td><img src='$path$row[icon]' width='50px' height='50px'></td>
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>" . htmlspecialchars($row['description']) . "</td>
                    <td>
                        <button type='button' onclick='rem_facility($row[srno])' class='btn btn-danger btn-sm shadow-none'>
                            <i class='bi bi-trash'></i> Delete
                        </button>
                    </td>
                </tr>
            ";
            $i++;
        }
        
    } catch(Exception $e) {
        echo "<tr><td colspan='5' class='text-center text-danger'>Error loading facilities</td></tr>";
    }
    exit;
}

// REMOVE FACILITY
if(isset($_POST['rem_facility'])) {
    try {
        $frm_data = filteration($_POST);
        $facility_id = $frm_data['rem_facility'];
        
        $facility_info = select("SELECT * FROM `facilities` WHERE `srno` = ?", [$facility_id], 'i');
        
        if(mysqli_num_rows($facility_info) == 0) {
            echo "0";
            exit;
        }
        
        $facility_data = mysqli_fetch_assoc($facility_info);
        
        $remove_from_rooms = "DELETE FROM `room_facilities` WHERE `facilities_id` = ?";
        delete($remove_from_rooms, [$facility_id], 'i');
        
        if(!empty($facility_data['icon']) && function_exists('deleteImage')) {
            deleteImage($facility_data['icon'], FACILITIES_FOLDER);
        }
        
        $result = delete("DELETE FROM `facilities` WHERE `srno` = ?", [$facility_id], 'i');
        
        echo $result ? "1" : "0";
        
    } catch(Exception $e) {
        echo "0";
    }
    exit;
}

echo "No valid action specified";
?>