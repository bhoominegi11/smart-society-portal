<?php include 'db.php'; ?>

<h2>Attendance Records</h2>

<table border="1">
<tr>
    <th>Name</th>
    <th>Session</th>
    <th>Date</th>
    <th>Time</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM attendance ORDER BY id DESC");

while($row = $result->fetch_assoc()){
    echo "<tr>
        <td>{$row['student_name']}</td>
        <td>{$row['session_code']}</td>
        <td>{$row['date']}</td>
        <td>{$row['time']}</td>
    </tr>";
}
?>
</table>