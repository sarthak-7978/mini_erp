<?php
require_once __DIR__ . "/config/db.php";

$conn = get_connection();

if($conn){
    echo "Connected Successfully";
}
?>