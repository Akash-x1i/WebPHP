<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $num1 = htmlspecialchars($_POST['pa'] ?? '');
        $num2 = htmlspecialchars($_POST['pb'] ?? '');
        $num3 = htmlspecialchars($_POST['pc'] ?? '');
        
        
        if (!empty($num1) && !empty($num2) && !empty($num3)) {
                $total= $num1*100+$num2*200+$num3*300;
                $result = "<div class='total'>$total<div>"; 
        } else {
            $result="";
        }
}
{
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
        table, td{
            border: 1px solid black;
        }
        td {
            padding-inline: 1rem;
            padding-inline: 0.5rem;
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
            <form action='shoppingCart.php' method='POST'>
                <table>
                        <td>Product</td>
                        <td>Price (INR)</td>
                        <td>Quantity</td>
                    <tr>
                        <td>Product A</td>
                        <td>100</td>
                        <td><input type='number' id='pa' name='pa'></td>
                    </tr>
                    <tr>
                        <td>Product B</td>
                        <td>200</td>
                        <td><input type='number' id='pb' name='pb'></td>
                    </tr>
                    <tr>
                        <td>Product C</td>
                        <td>300</td>
                        <td><input type='number' id='pc' name='pc'></td>
                    </tr>
                </table>
                <button type='submit'>Calculate Total</button>
                $result
            </form>
        </div>
    </body>
    </html>";
    }      
?>