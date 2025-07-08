<?php
    //DON'T FORGET TO CLOSE CONNECTION
    require 'connection.php';

    if ($conn){
        //echo "connected";
        //create admin table
        /*CREATE TABLE `rugs-for-pugs`.`admin` (`admin_id` CHAR(9) NOT NULL , `name` VARCHAR(30) NOT NULL , `surname` VARCHAR(30) NOT NULL , `password` CHAR(255) NOT NULL , `email` VARCHAR(50) NOT NULL , `phone` CHAR(10) NOT NULL , PRIMARY KEY (`admin_id`), UNIQUE (`email`))
         */


        //create vet table


        //create volunteer table



        //create animal table


        //create client table




        //create donation table



        //create kennel table
        //CREATE TABLE `rugs-for-pugs`.`kennel` (`kennel_id` INT NOT NULL , `type` VARCHAR(20) NOT NULL , `capacity` INT NOT NULL , `num_occupants` INT NOT NULL , PRIMARY KEY (`kennel_id`))


        //create crueltyReport table

        //CLOSE CONNECTION
        $conn->close();

    }
    else{
        echo 'connection failed';
    }





    
?>

