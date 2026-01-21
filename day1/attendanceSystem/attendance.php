<?php
  $totalDays = 90;
  function calculateAttendance(){
    $attendedDays = 72;
    return 100*$attendedDays/$totalDays;
    echo "<h1>Total working days: $totalDays;</h1>"
    echo "<h1>Attended days: $attendedDays;</h1>"
    echo "<h1>Attendance Percentage : calculateAttendance();</h1>"
  }

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>
<body>
    
</body>
</html>