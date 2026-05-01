<?php
if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = $_POST['password'];

    $q = $conn->query("SELECT * FROM users WHERE username='$u' AND password='$p'");

    if($q->num_rows > 0){
        $row = $q->fetch_assoc();

        $_SESSION['user'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['name'] = $row['name'];

        // System decides role automatically
        if($row['role'] == "teacher"){
            header("Location: teacher_dashboard.php");
        } else {
            header("Location: student_dashboard.php");
        }

    } else {
        echo "Invalid Login!";
    }
}
?>