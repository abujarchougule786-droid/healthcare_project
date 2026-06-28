<?php
$conn = mysqli_connect("localhost", "root", "", "healthcare");

if ($conn) {
    echo "<h2 style='color:green;'>Database Connected Successfully!</h2>";
} else {
    echo "<h2 style='color:red;'>Connection Failed!</h2>";
    echo mysqli_connect_error();
}
?>