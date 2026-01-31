<?php 
    $std1_name = "Aman";
    $std1_percent = 72;
    $std1_marks = 88;

    $std2_name = "Kajal";
    $std2_percent = 86;
    $std2_marks = 76;

    $std3_name = "Rohit";
    $std3_percent = 90;
    $std3_marks = 45;

    function checkEligibility(int $attendance){
        if ($attendance >= 75) {
            return 1;
        }
        return 0;
    }

    function checkMarks($name, int $attendance, int $marks ){
        echo "<div class='row text'> Student: $name <br>\n";
        echo "Attendance: $attendance% <br>\n";
        if(checkEligibility($attendance)){
            if ($marks<50) {
                $result = "Fail";
            }
            else if ($marks<70) {
                $result = "Satisfactory";
            }
            else if ($marks<85) {
                $result = "Very Good Performance";
            }
            else if ($marks>85) {
                $result = "Very Good Performance";
            }
            echo "Marks: $marks <br>\n";
        }else{
            $result = "Not elligible due to low attendance";
        }
        echo "Result: $result </div><hr>\n";

    }
    echo "
        <div class='row'><h1> Attendance and Result Report </h1></div>
        <hr>
    ";
    checkMarks($std1_name, $std1_percent, $std1_marks);
    echo "\n\n";
    checkMarks($std2_name, $std2_percent, $std2_marks);
    echo "\n\n";
    checkMarks($std3_name, $std3_percent, $std3_marks);

    echo "
        <style>
            .row {
                width: 100vw;
                padding-inline: 4rem;
                padding-block: 2rem;
            }
            .text{
                font-size: 1.5rem;
            }    
        </style>
    ";
?>