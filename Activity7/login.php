<?php
session_start();

$registeredUsers = ['cute123'=>'password123','user1'=>'secret'];
if ($_SERVER['REQUEST_METHOD']==='POST'){
    $inputUsername = $_POST['username'] ?? '';
    $inputPassword = $_POST['password'] ?? '';
    if(isset($registeredUsers[$inputUsername]) && $registeredUsers[$inputUsername]===$inputPassword){
        $_SESSION['username']=$inputUsername;
        header('Location: index.php'); exit;
    } else { $loginErrorMessage="Invalid username or password."; }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body{font-family: Arial; display:flex; justify-content:center; align-items:center; height:100vh; background:#f0f4f8;}
        .login-box{background:white;padding:20px; border-radius:8px; box-shadow:0 0 10px rgba(0,0,0,0.1);}
        input{width:100%; padding:8px; margin:5px 0; box-sizing: border-box;}
        button{padding:8px 15px; background:#007bff;color:white;border:none;border-radius:4px; width:100%; cursor:pointer;}
        button:hover{background:#0056b3;}
        .error{color:red;}
    </style>
</head>
<body>
<div class="login-box">
    <h2>Login</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <?php if(!empty($loginErrorMessage)) echo "<p class='error'>$loginErrorMessage</p>"; ?>
</div>
</body>
</html>