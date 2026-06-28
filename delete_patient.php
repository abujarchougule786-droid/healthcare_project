<?php
include("db.php");

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $sql = "DELETE FROM patients WHERE id='$id'";

    if(mysqli_query($conn,$sql))
    {
        echo "<script>
        alert('Patient Deleted Successfully');
        window.location='patient.php';
        </script>";
    }
    else
    {
        echo "Error: ".mysqli_error($conn);
    }
}
?>