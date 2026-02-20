<?php

function penulty($days){
    $penulty  = 2*$days;
    return $penulty;
}

$finalPenulty = function($penulty){
    return ($penulty>15)? 15 : $penulty;
};

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = htmlspecialchars($_POST['name'] ?? '');
        $marks = htmlspecialchars($_POST['marks'] ?? '');
        $days = htmlspecialchars($_POST['days'] ?? '');
        
        if (!empty($name) && !empty($marks) && !empty($days)) {
            $result = penulty($days);
            $result = $finalPenulty($result);

        } else {
            $result="";
        }
}
{
    echo $result;
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Document</title>
        <style>
        input{
            
        }
        w-full{
            width: 100%;
        }
        form {
            display: block;
            margin: auto;
        }
        label {
            margin-block: 1rem;    
        }
        button{
            margin: 2rem;
            padding-inline: 1rem;
            padding-block: 1rem;
            background-color: #593bff;
            display: inline;
            color: white;
        }
        .total{
            margin: 2rem;
            padding-inline: 1rem;
            padding-block: 1rem;
            color: #593bff;
            display: inline-block;
            border: 1px solid #593bff;
        }
    </style>
    </head>
    <body>
        <div class='w-full'>
            <form action='lateSubmission.php' method='POST'>
            <label for='marks'>Name:
                <input type='text'></input>
            </label>
            <br>
            <label for='marks'>Marks: 
                <input type='number' name='marks' id='marks'></input>
            </label>
            <br>
            <label for='days'>Late Days: 
                <input type='number' for='days' id='days'></input>
            </label>
            <br>
            <button type='submit'>Calculate Total</button>
                $result
            </form>
        </div>
    </body>
    </html>";
    }      
?>