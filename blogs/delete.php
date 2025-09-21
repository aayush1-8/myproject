<?php
include "../db.php";
$id= $_GET['id'];
$sql = "DELETE FROM blog WHERE id = '$id'";
$result = $conn->query($sql);
if($result === TRUE){
    header('location: ./index.php');
    exit();
}else{
    echo 'Error deleting';
}
?>