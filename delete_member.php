<?php
include("db.php");

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $sql = "DELETE FROM members WHERE id='$id'";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
        alert('Member Deleted Successfully');
        window.location='member.php';
        </script>";
    }
    else
    {
        echo mysqli_error($conn);
    }
}
?>