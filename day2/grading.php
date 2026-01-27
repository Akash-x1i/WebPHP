<?php
    $marks=70;
    $grade = 'F';
    if ($marks>=90) {
        $grade = 'A';
    }
    else if ($marks>=80) {
        $grade = 'B';
    }
    else if ($marks>=70) {
        $grade = 'C';
    }
    echo "$grade\n";
?>