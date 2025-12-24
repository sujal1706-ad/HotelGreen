<?php 

    $hname= 'localhost';
    $uname= 'root';
    $pass= '';
    $db= 'hotelgreen';

    $con = mysqli_connect($hname,$uname,$pass,$db);

    if(!$con){
        die("cannot connect to Database".mysqli_connect_error());
    }

    function filteration($data){
        foreach($data as $key => $value){
            $data[$key]= trim($value);
            $data[$key] = htmlspecialchars($value);
            $data[$key] = stripslashes($value);
            $data[$key] = strip_tags($value);
        }
        return $data;
    }

    function selectAll($table){
        $con =$GLOBALS['con'];
        $res = mysqli_query($con,"SELECT * FROM $table");
        return $res;
    }

    function select($sql,$values,$datatype)
    {
        $con = $GLOBALS['con'];
        if($stmt = mysqli_prepare($con,$sql))
        {
            mysqli_stmt_bind_param($stmt,$datatype,...$values);

            if(mysqli_stmt_execute($stmt)){
                $res = mysqli_stmt_get_result($stmt);
                mysqli_stmt_close($stmt);
                return $res;
            }
            else
            {
                mysqli_stmt_close($stmt);
                die("Query cannot be executed - Select");
            }
        }
        else
        {
            die("Query cannot be prepared - Select");
        }
    }
    
function update($sql, $values, $datatypes) {
    global $con;
    if ($stmt = mysqli_prepare($con, $sql)) {
        mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
        if (mysqli_stmt_execute($stmt)) {
            $affected_rows = mysqli_stmt_affected_rows($stmt);
            mysqli_stmt_close($stmt);
            return $affected_rows;
        } else {
            error_log("MySQLi Execute Error: " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            return false;
        }
    } else {
        error_log("MySQLi Prepare Error: " . mysqli_error($con));
        return false;
    }
}

function delete($sql, $values, $datatypes) {
    global $con;
    if ($stmt = mysqli_prepare($con, $sql)) {
        mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
        if (mysqli_stmt_execute($stmt)) {
            $affected_rows = mysqli_stmt_affected_rows($stmt);
            mysqli_stmt_close($stmt);
            return $affected_rows; 
        } else {
            error_log("MySQLi Delete Execute Error: " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            return false;
        }
    } else {
        error_log("MySQLi Delete Prepare Error: " . mysqli_error($con));
        return false;
    }
}

function insert($sql, $values, $datatypes)
{
    global $con;
    if ($stmt = mysqli_prepare($con, $sql)) {
        mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
        if (mysqli_stmt_execute($stmt)) {
            $last_id = mysqli_insert_id($con); 
            mysqli_stmt_close($stmt);
            return $last_id; 
        } else {
            error_log("Insert Query Execution Failed: " . mysqli_stmt_error($stmt));
            mysqli_stmt_close($stmt);
            return false; 
        }
    } else {
        error_log("Insert Query Preparation Failed: " . mysqli_error($con));
        die("Query cannot be prepared - Insert"); 
    }
}
?> 