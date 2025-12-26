<?php 

$age = $_POST['patage'];
$invalidAge = 0; 
  
         if(strlen($age) <=3){
            
                        for($i = 0; $i < strlen($age); $i++ ){
                            if( !(($age[$i] >= 0) && ($age[$i] <= 9))){
                                    $invalidAge++;
                                    break;
                            }
                        }
                        if($invalidAge>0)
                        {
                            echo "<span style='color:red'>Invalid Age..</span>";
                            echo "<script>$('#submit').prop('disabled',true);</script>";
                        }
                    else{
        
                            echo "<span style='display: none'>.</span>";
                            echo "<script>$('#submit').prop('disabled',false);</script>";
                        }
             }
             else{
               
                echo "<span style='color:red'>Invalid Age..</span>";
                echo "<script>$('#submit').prop('disabled',true);</script>";
             }

?>
