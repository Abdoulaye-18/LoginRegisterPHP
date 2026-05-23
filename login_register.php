<?php
session_start();
require_once "config.php";

if(isset($_POST['register'])){
    $name= $_POST['name'];
    $prenom= $_POST['surname'];
    $email =$_POST['email'];
    $password = password_hash($_POST['password'],PASSWORD_DEFAULT);
    $role =$_POST['role'];

    $checkEmail = $conn->query("SELECT email FROM users WHERE email= '$email'");

    if($checkEmail->num_rows > 0){
        $_SESSION['register_errors'] = 'Email already exists';
        $_SESSION['active_form'] = 'register';
    }
    else{
        $conn->query("INSERT INTO users (name, surname, email, password, role) VALUES ('$name', '$prenom', '$email', '$password', '$role')");
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['role'] = $role;

        if($role == 'admin'){
            header("location: page_admin.php");
        } else {
            header("location: page_user.php");
        }
        exit();
    } 
    header("location: index.php");
    exit();
}

if(isset($_POST['login'])){
    $email =$_POST['email'];
    $password = $_POST['password'];
    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    
    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            if($user['role'] == 'admin'){
                header("location: page_admin.php");
            }
            else{
                header("location: page_user.php");
            }
            exit();
        }
    }
        
    $_SESSION['login_errors'] = 'Email ou Mot de passe incorrect';
    $_SESSION['active_form'] = 'login';
    header("location: index.php");
    exit();
        
}

?>