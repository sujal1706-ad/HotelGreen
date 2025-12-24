<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Green Admin - USERS</title>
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
                <h3 class="mb-4">Users</h3>

                <!-- Room -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="text-end mb-4">
                            <input type="text" oninput="search_user(this.value)" class="form-control shadow-none w-25 ms-auto" placeholder="Type To Search">
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover text-center border" style="min-width: 1300px;">
                                <thead class="sticky-top">
                                    <tr class="bg-dark text-light">
                                        <th scope="col" class="bg-dark text-light">#</th>
                                        <th scope="col" class="bg-dark text-light">Name</th>
                                        <th scope="col" class="bg-dark text-light">Email</th>
                                        <th scope="col" class="bg-dark text-light">Phone Number</th>
                                        <th scope="col" class="bg-dark text-light">Location</th>
                                        <th scope="col" class="bg-dark text-light">DOB</th>
                                        <th scope="col" class="bg-dark text-light">Verified</th>
                                        <th scope="col" class="bg-dark text-light">Status</th>
                                        <th scope="col" class="bg-dark text-light">Date</th>
                                        <th scope="col" class="bg-dark text-light">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="users-data"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</body>
<?php require('inc/scripts.php') ?>
<script src="scripts/users.js"></script>
</html>