<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $num1 = htmlspecialchars($_POST['num1'] ?? '');
        $num2 = htmlspecialchars($_POST['num2'] ?? '');
        $opr = htmlspecialchars($_POST['opr'] ?? '');
        
        
        if (!empty($num1) && !empty($num2) && !empty($opr)) {
            if($opr=="add"){
                $result= $num1+$num2;
            }
            else if($opr=="substraction"){
                $result= $num1-$num2;
            }
            else if($opr=="multiplication"){
                $result= $num1*$num2;
            }
            else if($opr=="division"){
                $result= $num1/$num2;
            }
            echo "Result: $result";
        } else {
            echo "Please fill in all fields.";
        }
} else {
    echo 

    "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Document</title>
        <style>
        select, label input{
            margin-top: 1rem;
        }
        w-full{
            width: 100%;
        }
        form {
            display: block;
            margin: auto;
        }
    </style>
    </head>
    <body>
        <div class='w-full'>
            <form action='calculator.php' method='POST'>
                <label for='num1'>
                    <input type='number' name='num1' id='num1'>
                </label>
                </br>
                <select name='opr'>
                    <option value=''>select operator</option>
                    <option value='add'>+</option>
                    <option value='substraction'>-</option>
                    <option value='division'>/</option>
                    <option value='multiplication'>*</option>
                </select>
                </br>
                <label for='num2'>
                <input type='number' name='num2' id='num2'>
                </label>
                <input type='submit' value='submit'>
            </form>
        </div>
    </body>
    </html>";
    }
        
?>