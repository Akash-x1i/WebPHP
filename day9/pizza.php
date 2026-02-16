<?php
    function pizza($friends, $pizza){
        echo floor($pizza/$friends);
        echo " for each firend and ";
        echo $pizza%$friends;
        echo " pizza left\n ";
    }
    pizza(4, 9)
?>