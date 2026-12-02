<?php
require_once 'config/config.php';

if(isset($_SESSION['user_id'])){
    header('Location' . BASE_URL . '/app/' . $_SESSION['user_role'] . '/index.php');
}

$error='';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    requireCsrftoken();

    $login = trim($_POST['login'] ?? '' );
    $password = $_POST['password'] ?? '';

    

    $error = 'Invalid Login Credentials';

    if ($login=== '' || $password ===''){

        // Log Incomplete
        logActivity($pdo,null,$login,'login','failed');

    }else{

    $result = loginUser($pdo,$login,$password);

    if($result===true){
        logActivity(
            $pdo,$_SESSION['user_id'],
            $_SESSION['user_email'],
            'login',
            'success'
        );
        
        header('Location:' . BASE_URL . '/app/' . $_SESSION['user_role'] . '/index.php');
        exit;



    }elseif($result=== 'active_session'){
        echo 'This Account is already logged in on another device';
        $error = 'This Account is already logged in on another device';
        

    }else{

        $error = 'Invalid login credentials';
    }
    }

}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    
<form method="POST">
    <label>Username or Email</label>

    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCsrfToken()); ?>">
    <input type="text"
            name="login"
            >
    <br>
    <br>
    <label>Password</label>
    <input type="password"
            name="password"
            >
    <br>
    <button type="submit">Sign In</button>
</form>

<!-- ADD THIS OUTSIDE THE FORM -->
    <hr>
    <a href="<?= BASE_URL ?>/auth/google-redirect.php"
       style="display:inline-block;padding:10px 16px;background:#4285F4;color:#fff;
              text-decoration:none;border-radius:4px;">
        Sign in with Google
    </a>

    <!-- Show error if Google login failed -->
    <?php if (($_GET['error'] ?? '') === 'oauth'): ?>
        <p style="color:red;">Google sign-in failed. Please try again.</p>
    <?php endif; ?>

<?php if (isset($_GET['timeout'])): ?>
    
    <p>Your session has timed out due to inactivity. Please log in again.</p>

    <?php endif; ?>


</body>
</html>