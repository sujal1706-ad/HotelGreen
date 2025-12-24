<?php
$settings_q = "SELECT * FROM `settings` WHERE `srno`=?";
$values = [1];
$settings_r = mysqli_fetch_assoc(select($settings_q, $values, 'i'));
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Green</title>
</head>
<style>
    .footer-about {
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
        hyphens: auto;
        max-width: 100%;
    }
</style>

<body>
    <div class="container-fluid bg-light mt-5" id="footer">
        <div class="row">
            <div class="col-lg-4 p-4">
                <h3 class="h-font fw-bold fs-3 mb-2"><?php echo $settings_r['site_title'] ?></h3>
                <div class="footer-about" max-width="20%">
                    <?php echo $settings_r['site_about'] ?>
                </div>
            </div>
            <div class="col-lg-4 p-4">
                <h5 class="mb-3">Links</h5>
                <a href="index.php" class="d-inline-block mb-2 text-dark text-decoration-none">Home</a><br>
                <a href="Rooms.php" class="d-inline-block mb-2 text-dark text-decoration-none">Rooms</a><br>
                <a href="#facilities" class="d-inline-block mb-2 text-dark text-decoration-none">Facilities</a><br>
                <a href="#contactus" class="d-inline-block mb-2 text-dark text-decoration-none">Contact us</a><br>
            </div>
            <div class="col-lg-4 p-4">
                <h5 class="mb-3">Follow us</h5>
                <?php
                if ($contact_r['x'] != '') {
                    echo <<<data
                            <a href="$contact_r[x]" class="d-inline-block mb-2 text-decoration-none text-dark">
                                <i class="bi bi-twitter-x me-1 "></i>Twitter
                            </a><br>
                        data;
                }
                ?>

                <a href="<?php echo $contact_r['fb'] ?>" class="d-inline-block mb-2 text-decoration-none text-dark">
                    <i class="bi bi-facebook me-1 "></i>Facebook
                </a><br>
                <a href="<?php echo $contact_r['insta'] ?>" class="d-inline-block mb-2 text-decoration-none text-dark">
                    <i class="bi bi-instagram me-1 "></i>Instagram
                </a><br>
            </div>
        </div>
    </div>
    <h6 class="text-center bg-dark text-white p-3 m-0">Designed and Developed by Sujal Devmurari & Divyesh Prajapati</h6>
</body>

<script>
    function alert(type, msg, position = 'body') {

        let existingAlerts = document.getElementsByClassName('alert');
        while (existingAlerts.length > 0) {
            existingAlerts[0].remove();
        }

        let bs_class = (type == 'success') ? 'alert-success' : 'alert-danger';
        let element = document.createElement('div');
        element.innerHTML = `
        <div class="alert ${bs_class} alert-dismissible fade show custom-alert" role="alert">
            <strong class="me-3">${msg}</strong>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>   
    `;

        if (position == 'body') {
            document.body.appendChild(element);
        } else {
            document.getElementById(position).appendChild(element);
        }

        setTimeout(() => {
            let alerts = document.getElementsByClassName('alert');
            if (alerts[0]) {
                alerts[0].remove();
            }
        }, 5000);
    }

    function remAlert() {
        document.getElementsByClassName('alert')[0].remove();
    }


    function setActive() {
        let navbar = document.getElementById('nav-bar');
        let a_tags = navbar.getElementsByTagName('a');

        for (i = 0; i < a_tags.length; i++) {
            let file = a_tags[i].href.split('/').pop();
            let file_name = file.split('.')[0];

            if (document.location.href.indexOf(file_name) >= 0) {
                a_tags[i].classList.add('active');
            }
        }
    }

    let register_form = document.getElementById('register-form');

    register_form.addEventListener('submit', (e) => {
        e.preventDefault();

        let data = new FormData();
        data.append('name', register_form.elements['name'].value);
        data.append('email', register_form.elements['email'].value);
        data.append('phonenum', register_form.elements['phonenum'].value);
        data.append('address', register_form.elements['address'].value);
        data.append('pincode', register_form.elements['pincode'].value);
        data.append('dob', register_form.elements['dob'].value);
        data.append('pass', register_form.elements['pass'].value);
        data.append('cpass', register_form.elements['cpass'].value);
        data.append('profile', register_form.elements['profile'].files[0]);
        data.append('register', '');

        var myModal = document.getElementById('registerModal');
        var modal = bootstrap.Modal.getInstance(myModal) || new bootstrap.Modal(myModal);



        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/login_register.php", true);
        xhr.onload = function() {

            if (this.responseText.trim() == 'pass_mismatch') {
                alert('error', 'Passwords do not match!');
                return;
            } else if (this.responseText.trim() == 'email_already') {
                alert('error', 'Email is already registered');
                return;
            } else if (this.responseText.trim() == 'phone_already') {
                alert('error', 'Phone number is already registered');
                return;
            } else if (this.responseText.trim() == 'inv_img') {
                alert('error', 'Only jpg, webp and png images are allowed');
                return;
            } else if (this.responseText.trim() == 'upd_failed') {
                alert('error', 'Image upload failed');
                return;
            } else if (this.responseText.trim() == 'mail_failed') {
                alert('error', 'Cannot send confirmation email');
                return;
            } else if (this.responseText.trim() == 'ins_failed') {
                alert('error', 'Registration Failed, Server Down!');
                return;
            } else {
                alert('success', 'Registration Successful. Confirmation link sent to email');
                register_form.reset();
                modal.hide();
            }
        }
        xhr.send(data);
    })

    let login_form = document.getElementById('login-form');

    login_form.addEventListener('submit', (e) => {
        e.preventDefault();

        let data = new FormData();

        data.append('emailmob', login_form.elements['emailmob'].value);
        data.append('pass', login_form.elements['pass'].value);
        data.append('login', '');

        var myModal = document.getElementById('loginModal');
        var modal = bootstrap.Modal.getInstance(myModal) || new bootstrap.Modal(myModal);



        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/login_register.php", true);
        xhr.onload = function() {

            if (this.responseText.trim() == 'inv_email_mob') {
                alert('error', 'Invalid Email or Phone number');
                return;
            } else if (this.responseText.trim() == 'not_verified') {
                alert('error', 'Email is not verified');
                return;
            } else if (this.responseText.trim() == 'inactive') {
                alert('error', 'Please contact admmin');
                return;
            } else if (this.responseText.trim() == 'invalid_pass') {
                alert('error', 'Incorrect password');
                return;
            } else {
                window.location = window.location.pathname;
                modal.hide();
            }
        }
        xhr.send(data);
    })

    let forgot_form = document.getElementById('forgot-form');
    forgot_form.addEventListener('submit', (e) => {
        e.preventDefault();

        let data = new FormData();

        data.append('email', forgot_form.elements['email'].value);
        data.append('forgot_pass', '');

        var myModal = document.getElementById('forgotModal');
        var modal = bootstrap.Modal.getInstance(myModal) || new bootstrap.Modal(myModal);



        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/login_register.php", true);
        xhr.onload = function() {

            if (this.responseText.trim() == 'inv_email') {
                alert('error', 'Invalid Email or Phone number');
                return;
            } else if (this.responseText.trim() == 'not_verified') {
                alert('error', 'Email is not verified');
                return;
            } else if (this.responseText.trim() == 'inactive') {
                alert('error', 'Please contact admmin');
                return;
            } else if (this.responseText.trim() == 'mail_failed') {
                alert('error', 'Cannot send email!');
                return;
            } else if (this.responseText.trim() == 'upd_failed') {
                alert('error', 'Password reset failed');
                return;
            } else {
                alert('success', 'Reset Link sent to email');
                forgot_form.reset();
                modal.hide();
            }
        }
        xhr.send(data);
    })
</script>

</html>