<?php 

    function checkEligibility(int $attendance){
        if ($attendance >= 75) {
            return 1;
        }
        return 0;
    }

     function checkMarks($name, int $attendance, int $marks ){
        echo "
            <div class='row'><h1> Attendance and Result Report </h1></div>
            <hr>
        ";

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
    
    $name = readline("name: ");
    $attendance = readline("attendance: ");
    $marks = readline("marks: ");
    checkMarks($name, $attendance, $marks);

?>