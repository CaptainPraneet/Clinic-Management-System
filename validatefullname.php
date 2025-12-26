<?php 
require_once("include/config.php");

$fullname = $_POST["full_name"];
    // if(!empty($_POST["full_name"])) {
                
            $invalidChar = 0;
            for($i = 0; $i < strlen($fullname); $i++ ){
                
                if( !((($fullname[$i] >= 'a' && $fullname[$i] <= 'z') || ($fullname[$i] >= 'A' && $fullname[$i] <= 'Z') ) || ($fullname[$i] == ' '))){
                    
                        $invalidChar++;
                        break;
                }
            }
            if($invalidChar>0)
            {
                echo "<span style='color:red'> Invalid Name. Numbers and Symbols are not allowed.</span>";
                echo "<script>$('#submit').prop('disabled',true);</script>";
            }
            else{
	
                echo "<span style='display: none'>.</span>";
             echo "<script>$('#submit').prop('disabled',false);</script>";
            }
    // }
?>
