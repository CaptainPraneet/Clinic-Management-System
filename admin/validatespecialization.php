<?php 
require_once("include/config.php");

$specialization = $_POST["doctorspecilization"];
                
            $sql=mysqli_query($con,"select specilization from doctorspecilization");
            if($sql){
                while ($row = mysqli_fetch_array($sql)) {
                    if( $row['specilization'] == $specialization ){
                        
                        echo "<span style='color:red'>It already Exists.</span>";
                        echo "<script>$('#submit').prop('disabled',true);</script>";
                        break;
                    }
                    else{
                        echo "<span style='display: none'>.</span>";
                        echo "<script>$('#submit').prop('disabled',false);</script>";
                       }
                    
                }
                
       }
      
?>
