<?php 
    require 'db.php';
    if(isset($_POST['btnRegister'])){
        $name = htmlspecialchars($_POST['nameInput']);
        $pass = htmlspecialchars($_POST['passInput']);
        $rePass = htmlspecialchars($_POST['repassInput']);

        if($name != null && $pass != null && $rePass != null){
            if($pass == $rePass){   
                
            }
        }
    }
?>