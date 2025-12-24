<?php 
    require('../inc/essentials.php');
    require('../inc/db-config.php');
    adminLogin();

    if (isset($_POST['get_general'])) {
        $q = "SELECT * FROM `settings` WHERE `srno`=?";
        $values= [1];
        $res = select($q, $values,"i");
        $data = mysqli_fetch_assoc($res);
        $json_data = json_encode($data);
        echo $json_data;
    }

    if (isset($_POST['upd_general'])) {
        $frm_data = filteration($_POST);
        $q= "UPDATE `settings` SET `site_title`=?, `site_about`=? WHERE `srno`=?";
        $values = [$frm_data['site_title'],$frm_data['site_about'],1];
        $res = update($q, $values,'ssi');
        echo $res;
    }

    if (isset($_POST['get_contacts'])) {
        $q = "SELECT * FROM `contact_details` WHERE `srno`=?";
        $values= [1];
        $res = select($q, $values,"i");
        $data = mysqli_fetch_assoc($res);
        $json_data = json_encode($data);
        echo $json_data;
    }

    if (isset($_POST['upd_contacts'])) {
        $frm_data = filteration($_POST);
        $q= "UPDATE `contact_details` SET `address`=?,`gmap`=?,`pn1`=?,`pn2`=?,`email`=?,`x`=?,`insta`=?,`fb`=?,`iframe`=? WHERE `srno`=?";
        $values = [$frm_data['address'],$frm_data['gmap'],$frm_data['pn1'],$frm_data['pn2'],$frm_data['email'],$frm_data['x'],$frm_data['insta'],$frm_data['fb'],$frm_data['iframe'],1];
        $res = update($q, $values,'sssssssssi');
        echo $res;
    }
?>