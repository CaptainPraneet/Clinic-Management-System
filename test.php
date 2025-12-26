<?php
        include('include/config.php');
        $query=mysqli_query($con,"insert into appointment(doctorSpecialization,doctorId,userId,consultancyFees,appointmentDate,appointmentTime,userStatus,doctorStatus,fullName) values('Physician','111','1','1000','23','23','1','1','Ompal')");
        if($query){
             echo "done";
        }
        else{
            echo "Failed";
        }
?>