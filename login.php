<?php
session_start();
require_once "dbaseconnect.php";

if (isset($_POST['login'])) {
    $nlsusername = $_POST['uname'];
    $nlspassword = md5($_POST['pword']);

    $nlsloginsql = "SELECT * FROM tbl_accountdetails WHERE (username = '".$nlsusername."' OR email = '".$nlsusername."') AND password = '".$nlspassword."' AND status = 'Active'";

    $nlsresult = $nlsconn->query($nlsloginsql);

    if ($nlsresult->num_rows == 1) {
        
        $nlsfield = $nlsresult->fetch_assoc();

        $_SESSION['uname'] = $nlsfield['username'];
        $_SESSION['fullname'] = $nlsfield['fname'] . " " . $nlsfield['lname'];
        $_SESSION['role'] = $nlsfield['account_type'];
        $_SESSION['image'] = $nlsfield['img_path'];
        $_SESSION['id'] = $nlsfield['account_id'];

        // Log the login
        $nlslogssql = "INSERT INTO tbl_logs (user_id, action, datetime) VALUES ('".$nlsfield['account_id']."', 'Logged in!', NOW())";
        $nlsconn->query($nlslogssql);

        if ($nlsfield['account_type'] == "Admin") {
            header("Location: admin.php");
            exit();
        } elseif ($nlsfield['account_type'] == "Dentist") {
            header("Location: dentist.php");
            exit();
        } elseif ($nlsfield['account_type'] == "Employee") {
            header("Location: employee.php");
            exit();
        } 
        else {
            header("Location: login.php?error=unknownrole");
            exit();
        }

    } else {
        header("Location: login.php?error=invalid");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Next Level Smiles</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Onest:wght@100..900&display=swap" rel="stylesheet">
</head>
<body>
    
    <div class="login-container">

        <div class="login-left">
            <img src="imgsrc/login-left.jpg" alt="Next Level Smiles">
        </div>

        <div class="login-right">

            <div class="login-box">
                <img src="imgsrc/logo-default.png" alt="Next Level Smiles">

                <h2>Welcome back!</h2>
                <p>Enter your login details.</p>

                <form action="login.php" method="post">

                    <div class="form-group">
                        <input type="text" name="uname" class="form-control" placeholder="Enter your username." required>
                    </div>

                    <div class="form-group">
                        <input type="password" name="pword" class="form-control" placeholder="Enter your password." required>
                    </div>

                    <input type="submit" value="LOGIN" name="login" class="login-button">

                    <div class="signup-text">
                        <span>Don’t have an account yet?</span><a href="signup.php">Sign up.</a>
                    </div>

                </form>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php
    if (isset($_GET['error'])) {
        if ($_GET['error'] == "invalid") {
            echo "<script>
                Swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: 'Incorrect username or password.',
                    showConfirmButton: false,
                    timer: 4000,
                    customClass: {
                        title: 'custom-font'
                    }
                });
            </script>";
        } elseif ($_GET['error'] == "unknownrole") {
            echo "<script>
                Swal.fire({
                    position: 'center',
                    icon: 'error',
                    title: 'Account role not recognized.',
                    showConfirmButton: false,
                    timer: 4000,
                    customClass: {
                        title: 'custom-font'
                    }
                });
            </script>";
        }
    }
    ?>

</body>
</html>
