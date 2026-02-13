<?php
    echo "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Document</title>
            <script src='https://cdn.tailwindcss.com'></script>
        </head>
        <body>
            <div class='text-4xl py-8 text-center w-full border'>Register for Event</div>
            <form class='p-8 border mx-auto inline-block'>
                <label for='fullname' class='mx-4 block'>Name: 
                    <input type='text' name='fullname' id='fullname' class='border'>
                </label> <br>
                <label for='email' class='mx-4 block'>Email: 
                    <input type='email' name='email' id='email' class='border'>
                </label> <br>
                <label for='number' class='mx-4 block'>Contact No:  
                    <input type='number' name='number' id='number' class='border'>
                </label><br>
                <label for='session' class='mx-4 block'>Session:  
                    <select>
                        <option name='session' value='something' class='border'>something</option>
                    </select>
                </label><br>
                <legend class='mx-4'>Experience: 
                    <label for='beg' class='mx-4 block'><input type='radio' name='beg' id='beg' class='mx-4'>Begginer</label>
                    <label for='int' class='mx-4 block'><input type='radio' name='int' id='int' class='mx-4'>Intermediate</label>
                    <label for='exp' class='mx-4 block'><input type='radio' name='exp' id='exp' class='mx-4'>Expert</label>
                <legend>
            </form>
        </body>
        </html>
    "
?>