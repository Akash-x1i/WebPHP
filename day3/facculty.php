<?php
    $totalFaculty = 40;
    $minRequired = 35;
    $approvedleave = 20;
    $externalDuty = 10;

    $facultyPresent = $totalFaculty - $approvedleave - $externalDuty;

    if($facultyPresent == $totalFaculty){
        echo "Department is fully operational with complete staff availability.";
    } elseif ($facultyPresent<=$minRequired) {
        echo "Department is operating normally, but staff availability is not full.";
    } else {
        echo "Department operations may be impactedd due to insufficient staff.";
    }

    echo "\n";
?>