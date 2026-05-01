<?php include 'db.php'; 

$session_code = uniqid("CLASS_");
$conn->query("INSERT INTO sessions (session_code) VALUES ('$session_code')");
?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

<h2>Scan QR for Attendance</h2>
<div id="qrcode"></div>

<script>
var link = "http://localhost/qr_attendance/mark_attendance.php?session=<?php echo $session_code; ?>";

new QRCode(document.getElementById("qrcode"), link);
</script>