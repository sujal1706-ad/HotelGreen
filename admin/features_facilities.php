<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Green Admin - Features & Facilities</title>
    <?php
    require('inc/links.php');
    require('inc/db-config.php');
    require('inc/essentials.php');
    adminLogin(); ?>
    <style>
        .custom-bg {
            background-color: hsl(120, 61.80%, 60.00%);
            border: none;
        }

        .custom-bg:hover {
            background-color: hsl(120, 46.50%, 44.70%);
            border: none;
        }

        .custom-alert {
            top: 80px;
            right: 25px;
            z-index: 999;
            max-width: 400px;
        }
    </style>
</head>

<body class="bg-light">
    <?php require('header.php'); ?>
    <div class="container-fluid" id="main_content">
        <div class="row">
            <div class="col-lg-10 ms-auto p-4 overflow-hidden">
                <h3 class="mb-4">FEATURES AND FACILITIES</h3>

                <!-- Feature -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="card-title m-0">FEATURES</h5>
                            <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#feature-s">
                                <i class="bi bi-plus-square"></i> Add
                            </button>
                        </div>
                        <div class="table-responsive-md" style="height:350px; overflow-y:scroll;">
                            <table class="table table-hover border">
                                <thead>
                                    <tr class="bg-dark text-light">
                                        <th scope="col" class="bg-dark text-light">#</th>
                                        <th scope="col" class="bg-dark text-light">Name</th>
                                        <th scope="col" class="bg-dark text-light">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="features-data"></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Facility-->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="card-title m-0">FACILITIES</h5>
                            <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#facility-s">
                                <i class="bi bi-plus-square"></i> Add
                            </button>
                        </div>
                        <div class="table-responsive-md" style="height:350px; overflow-y:scroll;">
                            <table class="table table-hover border">
                                <thead>
                                    <tr class="bg-dark text-light">
                                        <th scope="col" class="bg-dark text-light">#</th>
                                        <th scope="col" class="bg-dark text-light">Icon</th>
                                        <th scope="col" class="bg-dark text-light">Name</th>
                                        <th scope="col" class="bg-dark text-light" width="40%">Description</th>
                                        <th scope="col" class="bg-dark text-light">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="facilities-data"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Feature Modal -->
        <div class="modal fade" id="feature-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form id="feature_s_form">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Feature</h5>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Name</label>
                                <input type="text" class="form-control shadow-none" name="feature_name" required>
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

        <!-- Facility Modal -->
        <div class="modal fade" id="facility-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form id="facility_s_form">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Add Facility</h5>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Name</label>
                                <input type="text" class="form-control shadow-none" name="facility_name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">Icon</label>
                                <input type="file" accept=".svg" class="form-control shadow-none" name="facility_icon" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea class="form-control shadow-none" rows="3" name="facility_desc"></textarea>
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
    </div>

    <?php require('inc/scripts.php') ?>

    <script>
        let feature_s_form = document.getElementById('feature_s_form');
        let facility_s_form = document.getElementById('facility_s_form');

        feature_s_form.addEventListener('submit', function(e) {
            e.preventDefault();
            add_feature();
        });

        function add_feature() {
            let data = new FormData();
            data.append('name', feature_s_form.elements['feature_name'].value);
            data.append('add_feature', '');

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/features_facilities.php", true);

            xhr.onload = function() {
                var myModal = document.getElementById('feature-s');
                var modal = bootstrap.Modal.getInstance(myModal) || new bootstrap.Modal(myModal);
                modal.hide();

                if (this.responseText.trim() == '1') {
                    showAlert('success', 'New Feature Added!');
                    feature_s_form.elements['feature_name'].value = '';
                    get_features();
                } else {
                    showAlert('error', 'Server Error: ' + this.responseText);
                }
            }

            xhr.onerror = function() {
                showAlert('error', 'Network Error!');
            }

            xhr.send(data);
        }

        function get_features() {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/features_facilities.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                document.getElementById('features-data').innerHTML = this.responseText;
            }

            xhr.send('get_features');
        }

        function rem_feature(val) {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/features_facilities.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (this.responseText.trim() == '1') {
                    showAlert('success', 'Feature Removed Successfully!');
                    get_features();
                } else if (this.responseText.trim() == '0') {
                    showAlert('error', 'Feature could not be removed - it may be in use by rooms');
                } else {
                    showAlert('error', 'Failed to remove feature. Response: ' + this.responseText);
                }
            }

            xhr.onerror = function() {
                showAlert('error', 'Network error occurred');
            }

            xhr.send('rem_feature=' + val);
        }

        facility_s_form.addEventListener('submit', function(e) {
            e.preventDefault();
            add_facility();
        });

        function add_facility() {
            let data = new FormData();
            data.append('name', facility_s_form.elements['facility_name'].value);
            data.append('icon', facility_s_form.elements['facility_icon'].files[0]);
            data.append('desc', facility_s_form.elements['facility_desc'].value);
            data.append('add_facility', '');

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/features_facilities.php", true);

            // Inside the add_facility() onload function
            xhr.onload = function() {
                var myModal = document.getElementById('facility-s');
                var modal = bootstrap.Modal.getInstance(myModal) || new bootstrap.Modal(myModal);
                modal.hide();

                // Check for success first
                if (this.responseText.trim() == '1') {
                    showAlert('success', 'New Facility added!');
                    facility_s_form.reset();
                    get_facilities();
                } else if (this.responseText.trim() == 'inv_img') {
                    showAlert('error', "Only SVG files are allowed");
                } else if (this.responseText.trim() == 'inv_size') {
                    showAlert('error', 'Image should be less than 2MB!');
                } else if (this.responseText.trim() == 'upd_failed') {
                    showAlert('error', 'Image upload failed. SERVER DOWN!');
                } else {
                    showAlert('error', 'Failed to add facility. Response: ' + this.responseText);
                }
            }

            xhr.onerror = function() {
                showAlert('error', 'Network Error!');
            }

            xhr.send(data);
        }

        function get_facilities() {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/features_facilities.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                document.getElementById('facilities-data').innerHTML = this.responseText;
            }

            xhr.send('get_facilities');
        }

        function rem_facility(val) {
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "ajax/features_facilities.php", true);
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');

            xhr.onload = function() {
                if (this.responseText.trim() == '1') {
                    showAlert('success', 'Facility Removed Successfully!');
                    get_facilities();
                } else if (this.responseText.trim() == '0') {
                    showAlert('error', 'Facility could not be removed - it may be in use by rooms');
                } else {
                    showAlert('error', 'Failed to remove facility. Response: ' + this.responseText);
                }
            }

            xhr.onerror = function() {
                showAlert('error', 'Network error occurred');
            }

            xhr.send('rem_facility=' + val);
        }

        function showAlert(type, message) {
            // Remove existing alert if any
            let existingAlert = document.querySelector('.custom-alert');
            if (existingAlert) {
                existingAlert.remove();
            }

            // Create alert element
            let alertDiv = document.createElement('div');
            alertDiv.className = 'alert custom-alert position-fixed alert-dismissible fade show';

            if (type === 'success') {
                alertDiv.classList.add('alert-success');
                alertDiv.innerHTML = `
                    <strong>Success!</strong> ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
            } else if (type === 'error') {
                alertDiv.classList.add('alert-danger');
                alertDiv.innerHTML = `
                    <strong>Error!</strong> ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
            }

            // Append to body
            document.body.appendChild(alertDiv);

            // Auto remove after 5 seconds
            setTimeout(function() {
                if (alertDiv) {
                    alertDiv.remove();
                }
            }, 5000);
        }

        window.onload = function() {
            get_features();
            get_facilities();
        }
    </script>
</body>

</html>