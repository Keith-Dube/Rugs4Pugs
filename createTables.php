<?php
    //DON'T FORGET TO CLOSE CONNECTION
    require 'connection.php';

    if ($conn){
        //echo "connected";
        //create admin table
        /*CREATE TABLE `rugs-for-pugs`.`admin` (`admin_id` CHAR(9) NOT NULL , `name` VARCHAR(30) NOT NULL , `surname` VARCHAR(30) NOT NULL , `password` CHAR(255) NOT NULL , `email` VARCHAR(50) NOT NULL , `phone` CHAR(10) NOT NULL , PRIMARY KEY (`admin_id`), UNIQUE (`email`))
         */


        //create vet table
        //CREATE TABLE `rugs-for-pugs`.`veterinarian` (`vet_id` CHAR(9) NOT NULL , `name` VARCHAR(30) NOT NULL , `surname` VARCHAR(30) NOT NULL , `email` CHAR(50) NOT NULL , `phone` CHAR(10) NOT NULL , `license_number` VARCHAR(8) NOT NULL , `password` CHAR(255) NOT NULL , PRIMARY KEY (`vet_id`), UNIQUE (`email`), UNIQUE (`phone`), UNIQUE (`license_number`))

        //create volunteer table
        //CREATE TABLE `rugs-for-pugs`.`volunteer` (`volunteer_id` CHAR(9) NOT NULL , `name` VARCHAR(30) NOT NULL , `surname` VARCHAR(30) NOT NULL , `email` VARCHAR(50) NOT NULL , `phone` CHAR(10) NOT NULL , `password` CHAR(255) NOT NULL , PRIMARY KEY (`volunteer_id`), UNIQUE (`phone`), UNIQUE (`email`))


        //create animal table
        //CREATE TABLE `rugs-for-pugs`.`animal` (`animal_id` CHAR(9) NOT NULL , `species` VARCHAR(30) NOT NULL , `medically_cleared` BOOLEAN NOT NULL , `vaccinated` BOOLEAN NOT NULL , `sterilised` BOOLEAN NOT NULL , `sex` CHAR(1) NOT NULL , `name` VARCHAR(50) NOT NULL , `kennel_id` INT NOT NULL , PRIMARY KEY (`animal_id`))

        //create client table
        //CREATE TABLE `rugs-for-pugs`.`client` (`client_id` CHAR(9) NOT NULL , `name` VARCHAR(30) NOT NULL , `surname` VARCHAR(30) NOT NULL , `email` VARCHAR(50) NOT NULL , `phone` CHAR(10) NOT NULL , `password` CHAR(255) NOT NULL , PRIMARY KEY (`client_id`), UNIQUE (`email`), UNIQUE (`phone`)) 



        //create donation table
        //CREATE TABLE `rugs-for-pugs`.`donation` (`donation_id` VARCHAR(10) NOT NULL , `donor_id` CHAR(9) NOT NULL , `amount` FLOAT NOT NULL , `date` DATETIME NOT NULL , `acknowledged` BOOLEAN NOT NULL , PRIMARY KEY (`donation_id`))


        //create kennel table
        //CREATE TABLE `rugs-for-pugs`.`kennel` (`kennel_id` INT NOT NULL , `type` VARCHAR(20) NOT NULL , `capacity` INT NOT NULL , `num_occupants` INT NOT NULL , PRIMARY KEY (`kennel_id`))


        //create crueltyReport table
        //CREATE TABLE `rugs-for-pugs`.`cruelty_report` (`report_id` VARCHAR NOT NULL , `date` DATE NOT NULL , `time` TIME NOT NULL , `description` VARCHAR NOT NULL , `location` VARCHAR(60) NOT NULL , `animal_id` CHAR(9) NOT NULL , `volunteer_id` CHAR(9) NOT NULL , PRIMARY KEY (`report_id`))
        //CLOSE CONNECTION
        $conn->close();

    }
    else{
        echo 'connection failed';
    }





    
?>

