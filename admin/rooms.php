<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Green Admin - ROOMS</title>
    <?php
    require('inc/links.php');
    require('inc/db-config.php');
    require('inc/essentials.php'); ?>

    <style>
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

<body class="bg-light">
    <?php require('header.php'); ?>
    <div class="container-fluid" id="main_content">
        <div class="row">
            <div class="col-lg-10 ms-auto p-4 overflow-hidden">
                <h3 class="mb-4">ROOMS</h3>

                <!-- Room -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="text-end mb-4">
                            <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#add-room">
                                <i class="bi bi-plus-square"></i> Add
                            </button>
                        </div>
                        <div class="table-responsive-lg" style="height:450px; overflow-y:scroll;">
                            <table class="table table-hover border">
                                <thead class="sticky-top">
                                    <tr class="bg-dark text-light">
                                        <th scope="col" class="bg-dark text-light">#</th>
                                        <th scope="col" class="bg-dark text-light">Name</th>
                                        <th scope="col" class="bg-dark text-light">Area</th>
                                        <th scope="col" class="bg-dark text-light">Guests</th>
                                        <th scope="col" class="bg-dark text-light">Price</th>
                                        <th scope="col" class="bg-dark text-light">Quantity</th>
                                        <th scope="col" class="bg-dark text-light">Status</th>
                                        <th scope="col" class="bg-dark text-light">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="room-data"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!--Room Modal -->
        <div class="modal fade" id="add-room" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form id="add_room_form" autocomplete="off">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Room</h5>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label fw-bold">Name</label>
                                    <input type="text" class="form-control shadow-none" name="name" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label fw-bold">Area</label>
                                    <input type="number" min="1" class="form-control shadow-none" name="area" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label fw-bold">Guests</label>
                                    <input type="number" min="1" class="form-control shadow-none" name="guests" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label fw-bold">Price</label>
                                    <input type="number" min="1" class="form-control shadow-none" name="price" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label fw-bold">Quantity</label>
                                    <input type="number" min="1" class="form-control shadow-none" name="quantity" required>
                                </div>
                                <div class="mb-3 col-12">
                                    <label class="form-label fw-bold">Features</label>
                                    <div class="row">
                                        <?php
                                        $res = selectAll('features');
                                        while ($opt = mysqli_fetch_assoc($res)) {
                                            echo "
                                                    <div class='col-md-3 mb-1'>
                                                        <label>
                                                            <input type='checkbox' name='features' value='$opt[srno]' class='form-check-input shadow-none'>
                                                            $opt[name]
                                                        </label>
                                                    </div>
                                                ";
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="mb-3 col-12">
                                    <label class="form-label fw-bold">Facilities</label>
                                    <div class="row">
                                        <?php
                                        $res = selectAll('facilities');
                                        while ($opt = mysqli_fetch_assoc($res)) {
                                            echo "
                                                    <div class='col-md-3 mb-1'>
                                                        <label>
                                                            <input type='checkbox' name='facilities' value='$opt[srno]' class='form-check-input shadow-none'>
                                                            $opt[name]
                                                        </label>
                                                    </div>
                                                ";
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="mb-3 col-12">
                                    <label class="form-label fw-bold">Description</label>
                                    <textarea name="desc" rows="4" class="form-control shadow-none" required></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="reset" class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                            <button type="submit" class="custom-bg text-white shadow-none">SUBMIT</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Edit Room -->
        <div class="modal fade" id="edit-room" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <form id="edit_room_form" autocomplete="off">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Edit Room</h5>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="mb-3 col-md-6">
                                    <label class="form-label fw-bold">Name</label>
                                    <input type="text" class="form-control shadow-none" name="name" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label fw-bold">Area</label>
                                    <input type="number" min="1" class="form-control shadow-none" name="area" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label fw-bold">Guests</label>
                                    <input type="number" min="1" class="form-control shadow-none" name="guests" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label fw-bold">Price</label>
                                    <input type="number" min="1" class="form-control shadow-none" name="price" required>
                                </div>
                                <div class="mb-3 col-md-6">
                                    <label class="form-label fw-bold">Quantity</label>
                                    <input type="number" min="1" class="form-control shadow-none" name="quantity" required>
                                </div>
                                <div class="mb-3 col-12">
                                    <label class="form-label fw-bold">Features</label>
                                    <div class="row">
                                        <?php
                                        $res = selectAll('features');
                                        while ($opt = mysqli_fetch_assoc($res)) {
                                            echo "
                                                    <div class='col-md-3 mb-1'>
                                                        <label>
                                                            <input type='checkbox' name='features' value='$opt[srno]' class='form-check-input shadow-none'>
                                                            $opt[name]
                                                        </label>
                                                    </div>
                                                ";
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="mb-3 col-12">
                                    <label class="form-label fw-bold">Facilities</label>
                                    <div class="row">
                                        <?php
                                        $res = selectAll('facilities');
                                        while ($opt = mysqli_fetch_assoc($res)) {
                                            echo "
                                                    <div class='col-md-3 mb-1'>
                                                        <label>
                                                            <input type='checkbox' name='facilities' value='$opt[srno]' class='form-check-input shadow-none'>
                                                            $opt[name]
                                                        </label>
                                                    </div>
                                                ";
                                        }
                                        ?>
                                    </div>
                                </div>
                                <div class="mb-3 col-12">
                                    <label class="form-label fw-bold">Description</label>
                                    <textarea name="desc" rows="4" class="form-control shadow-none" required></textarea>
                                </div>
                                <input type="hidden" id="room_id">
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="reset" class="btn text-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
                            <button type="submit" class="btn custom-bg text-white shadow-none">SUBMIT</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>


        <!--manage room images Modal -->
        <div class="modal fade" id="room-images" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Room Name</h5>
                        <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div id="image-alert"></div>
                        <div class="border-bottom border-3 pb-3 mb-3">
                            <form id="add_image_form">
                                <label class="form-label fw-bold">Add Image</label>
                                <input type="file" name="image" accept=".jpg, .png, .webp, .jpeg" class="form-control shadow-none mb-3" required>
                                <button type="submit" class="custom-bg text-white shadow-none">ADD</button>
                                <input type="hidden" name="room_id">
                            </form>
                        </div>
                        <div class="table-responsive-lg" style="height:350px; overflow-y:scroll;">
                            <table class="table table-hover border">
                                <thead class="sticky-top">
                                    <tr class="bg-dark text-light sticky-top">
                                        <th scope="col" class="bg-dark text-light" width="60%">Image</th>
                                        <th scope="col" class="bg-dark text-light">Thumb</th>
                                        <th scope="col" class="bg-dark text-light">Delete</th>
                                    </tr>
                                </thead>
                                <tbody id="room-image-data"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
 
    </script>
</body>
<?php require('inc/scripts.php') ?>
<script src="scripts/rooms.js"></script>
</html>