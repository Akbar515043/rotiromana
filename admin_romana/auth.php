<?php

// Cegah session_start dobel

if(session_status() !== PHP_SESSION_ACTIVE){

    session_start();

}


// cek login

function loginCheck(){

    if(!isset($_SESSION['admin'])){

        header("location:login.php");
        exit;

    }

}



// cek super admin

function superAdmin(){

    return (
        isset($_SESSION['role']) 
        &&
        $_SESSION['role']=="super"
    );

}



// cek admin kedua

function staffAdmin(){

    return (
        isset($_SESSION['role']) 
        &&
        $_SESSION['role']=="staff"
    );

}


?>