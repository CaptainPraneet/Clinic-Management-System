<?php 
require_once("include/config.php");

$fees = $_POST["docfees"];
$invalid = 0;

        for($i = 0; $i < strlen($fees); $i++ ){
            if( !(($fees[$i] >= 0 && $fees[$i] <= 9))){
                    $invalid++;
                    break;
            }
        }
    if($invalid>0)
        {
            echo "<span style='color:red'>Only numbers are allowed.</span>";
            echo "<script>$('#submit').prop('disabled',true);</script>";
        }
     else{

            echo "<span style='display: none'>.</span>";
            echo "<script>$('#submit').prop('disabled',false);</script>";
        }
   
?>
