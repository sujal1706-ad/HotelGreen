<?php
require('inc/db-config.php');
require('inc/essentials.php');
adminLogin();
session_regenerate_id(true);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Green - ADMIN</title>
    <?php require('inc/links.php') ?>
    <style>
        #dashboard_menu {
            position: fixed;
            height: 100%;
        }

        @media screen and (max-width: 991px) {
            #dashboard_menu {
                width: 100%;
                height: auto;
            }

            #main_content {
                margin-top: 60px;
            }
        }

        .custom-bg {
            background-color: hsl(120, 61.80%, 60.00%);
            border: none;
        }

        .custom-bg:hover {
            background-color: hsl(120, 46.50%, 44.70%);
            border: none;
        }
    </style>
</head>

<body>
    <?php
    require('header.php');

    $current_users = mysqli_fetch_assoc(mysqli_query($con, "SELECT
        COUNT(id) AS `total`,
        COUNT(CASE WHEN `status`=1 THEN 1 END) AS `active`,
        COUNT(CASE WHEN `status`=0 THEN 1 END) AS `inactive`,
        COUNT(CASE WHEN `is_verified`=0 THEN 1 END) AS `unverified`
        FROM `user_cred`"));
    ?>

    <div class="container-fluid" id="main_content">
        <div class="row">
            <div class="col-lg-10 ms-auto p-4 overflow-hidden">
                <h3 class="mb-4">USERS</h3>
                <div class="row mb-3">
                    <div class="col-md-3 mb-4">
                        <div class="card text-center text-info p-3">
                            <h6>Total</h6>
                            <h1 class="mt-2 mb-0"><?php echo $current_users['total']; ?></h1>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card text-center text-success p-3">
                            <h6>Active </h6>
                            <h1 class="mt-2 mb-0"><?php echo $current_users['active']; ?></h1>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card text-center text-warning p-3">
                            <h6>Inactive</h6>
                            <h1 class="mt-2 mb-0"><?php echo $current_users['inactive']; ?></h1>
                        </div>
                    </div>
                    <div class="col-md-3 mb-4">
                        <div class="card text-center text-danger p-3">
                            <h6>Unverified</h6>
                            <h1 class="mt-2 mb-0"><?php echo $current_users['unverified']; ?></h1>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 ms-auto overflow-hidden">
                    <h3 class="mb-4">SETTINGS</h3>

                    <!-- Settings -->
                    <div class="card border--0 shadow-sm mb-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="card-title m-0">General Settings</h5>
                                <button type="button" class="btn btn-dark btn-sm shadow-none" data-bs-toggle="modal" data-bs-target="#general-s">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                            </div>
                            <h6 class="card-subtitle mb-1 fw-bold">Site Title</h6>
                            <p class="card-text" id="site_title"></p>
                            <h6 class="card-subtitle mb-1 fw-bold">About Us</h6>
                            <p class="card-text" id="site_about"></p>
                        </div>
                    </div>
                    <!-- Modal -->
                    <div class="modal fade" id="general-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <form id="general_s_form">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="staticBackdropLabel">General Settings</h5>
                                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label">Site Title</label>
                                            <input type="text" name="site_title" id="site_title_inp" class="form-control shadow-none" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">About Us</label>
                                            <textarea name="site_about" id="site_about_inp" class="form-control shadow-none" rows="6" required></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" onclick="site_title.value = general_data.site_title, site_about.value = general_data.site_about" class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                                        <button type="submit" class="btn custom-bg text-white shadow-none">SUBMIT</button>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>

                    <!-- Contactus -->
                    <div class="card border--0 shadow-sm mb-4">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="card-title m-0">Contact Settings</h5>
                                <button type="button" class="btn btn-dark btn-sm shadow-none" data-bs-toggle="modal" data-bs-target="#contact-s">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </button>
                            </div>
                            <div class="row">
                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <h6 class="card-subtitle mb-1 fw-bold">Address</h6>
                                        <p class="card-text" id="address"></p>
                                    </div>
                                    <div class="mb-4">
                                        <h6 class="card-subtitle mb-1 fw-bold">Google Map</h6>
                                        <p class="card-text" id="gmap"></p>
                                    </div>
                                    <div class="mb-4">
                                        <h6 class="card-subtitle mb-1 fw-bold">Phone numbers</h6>
                                        <p class="card-text">
                                            <i class="bi bi-telephone-fill"></i>
                                            <span id="pn1"></span>
                                        </p>
                                        <p class="card-text">
                                            <i class="bi bi-telephone-fill"></i>
                                            <span id="pn2"></span>
                                        </p>
                                    </div>
                                    <div class="mb-4">
                                        <h6 class="card-subtitle mb-1 fw-bold">E-mail</h6>
                                        <p class="card-text" id="email"></p>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="mb-4">
                                        <h6 class="card-subtitle mb-1 fw-bold">Social Links</h6>
                                        <p class="card-text mb-1">
                                            <i class="bi bi-twitter-x me-1 "></i>
                                            <span id="x"></span>
                                        </p>
                                        <p class="card-text mb-1">
                                            <i class="bi bi-facebook"></i>
                                            <span id="fb"></span>
                                        </p>
                                        <p class="card-text">
                                            <i class="bi bi-instagram"></i>
                                            <span id="insta"></span>
                                        </p>
                                    </div>
                                    <div class="mb-4">
                                        <h6 class="card-subtitle mb-1 fw-bold">iFrame</h6>
                                        <iframe id="iframe" class="border p-2 w-100" loading="lazy"></iframe>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <!--Contactus Modal -->
                    <div class="modal fade" id="contact-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <form id="contact_s_form">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="staticBackdropLabel">Contact Settings</h5>
                                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="container-fluid p-0">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Address</label>
                                                        <input type="text" name="address" id="address_inp" class="form-control shadow-none" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Google</label>
                                                        <input type="text" name="gmap" id="gmap_inp" class="form-control shadow-none" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Phone numbers</label>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text" id="basic-addon1"> <i class="bi bi-telephone"></i></span>
                                                            <input type="text" name="pn1" id="pn1_inp" class="form-control shadow-none" required>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text" id="basic-addon1"> <i class="bi bi-telephone"></i></span>
                                                            <input type="text" name="pn2" id="pn2_inp" class="form-control shadow-none">
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Email</label>
                                                        <input type="email" name="email" id="email_inp" class="form-control shadow-none" required>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">Social Links</label>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text" id="basic-addon1"> <i class="bi bi-twitter-x"></i></span>
                                                            <input type="text" name="x" id="x_inp" class="form-control shadow-none" required>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text" id="basic-addon1"> <i class="bi bi-facebook"></i></span>
                                                            <input type="text" name="fb" id="fb_inp" class="form-control shadow-none" required>
                                                        </div>
                                                        <div class="input-group mb-3">
                                                            <span class="input-group-text" id="basic-addon1"> <i class="bi bi-instagram"></i></span>
                                                            <input type="text" name="insta" id="insta_inp" class="form-control shadow-none" required>
                                                        </div>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label fw-bold">iFrame Src</label>
                                                        <input type="text" name="iframe" id="iframe_inp" class="form-control shadow-none" required>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" onclick="contacts_inp(contacts_data)" class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                                        <button type="submit" class="btn custom-bg text-white shadow-none">SUBMIT</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php require('inc/scripts.php'); ?>
    <script src="scripts/settings.js"></script>
</body>

</html>