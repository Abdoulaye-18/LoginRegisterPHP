<?php

session_start();
$errors = [
    'login' => $_SESSION['login_errors'] ?? '',  
    'register' => $_SESSION['register_errors'] ?? ''
];

$activeForm = $_SESSION['active_form'] ?? 'login';
session_unset();

function showError($error){
    return !empty($error)? "<p class='error-message'> $error </p>" : '';
}

function isActiveForm($formName, $activeForm){
    return $formName === $activeForm ? 'active' : '';
}



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Full-Stack Login & Register</title>
</head>
<body>
    <div>
        <div class="form-box <?= isActiveForm('login',$activeForm); ?>" id="login-form">
            <form action="login_register.php" method="POST">
                <h2>Login</h2>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
                <p>Vous n'avez pas de compte? <a href="#" onclick="showForm('register-form')"> Register</a></p>
            </form>
        </div>

        <div class="form-box <?= isActiveForm('register',$activeForm); ?>" id="register-form">
            <form action="login_register.php" method="POST">
                <h2>Register</h2>
                <input type="text" name="name" placeholder="nom" required>
                <input type="text" name="surname" placeholder="Prenom" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <select name="role" required>
                    <option value="">--Selectionnez un role--</option>
                    <option value="user">Utilisateur</option>
                    <option value="admin">Administrateur</option>
                </select>

                <button type="submit" name="register">Register</button>
                <p>Vous avez deja un compte? <a href="#" onclick="showForm('login-form')"> Login</a></p>
            </form>
        </div>



    </div>
    <script src="script.js"></script>
</body>
</html>