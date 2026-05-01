<?php include 'db.php'; ?>

<?php
if(!isset($_GET['session'])){
    die("Invalid QR");
}

$session = $_GET['session'];
?>

<form method="POST">
    <h2>Mark Attendance</h2>
    <input type="text" name="name" placeholder="Enter Name" required>
    <button name="submit">Submit</button>
</form>

<?php
if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $date = date("Y-m-d");
    $time = date("H:i:s");

    // Prevent duplicate attendance
    $check = $conn->query("SELECT * FROM attendance WHERE student_name='$name' AND session_code='$session'");
    
    if($check->num_rows > 0){
        echo "Already Marked!";
    } else {
        $conn->query("INSERT INTO attendance (student_name, session_code, date, time)
        VALUES ('$name','$session','$date','$time')");
        echo "Attendance Marked!";
    }
}
?>