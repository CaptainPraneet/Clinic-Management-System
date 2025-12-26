<?php

require_once("include/config.php");



    if(strlen($_POST["password"]) < 6)
    {
            echo "<span style='color:red'>Please enter at least 6 characters.</span>";
            echo "<script>$('#submit').prop('disabled',true);</script>";
    }
    else{
	
            echo "<span style='display: none'>.</span>";
            echo "<script>$('#submit').prop('disabled',false);</script>";
    }


?>
