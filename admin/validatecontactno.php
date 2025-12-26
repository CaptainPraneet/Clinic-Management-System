<?php 
require_once("include/config.php");

$phoneno = $_POST['doccontact']; 
$invalidPhone = 0; 
  
         if(strlen($phoneno) == 10){
            
                        for($i = 0; $i < strlen($phoneno); $i++ ){
                            if( !(($phoneno[$i] >= 0) && ($phoneno[$i] <= 9))){
                                    $invalidPhone++;
                                    break;
                            }
                        }
                        if($invalidPhone>0)
                        {
                            echo "<span style='color:red'>Invalid Phone Number..</span>";
                            echo "<script>$('#submit').prop('disabled',true);</script>";
                        }
                    else{
        
                            echo "<span style='display: none'>.</span>";
                            echo "<script>$('#submit').prop('disabled',false);</script>";
                        }
             }
             else{
               
                echo "<span style='color:red'>Invalid Phone Number..</span>";
                echo "<script>$('#submit').prop('disabled',true);</script>";
             }

          
   
?>
