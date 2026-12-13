<?php
session_start();
$nlsid = $_SESSION['id'] ?? null;
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Your Account | Next Level Smiles</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Onest:wght@100..900&display=swap" rel="stylesheet">
</head>
<body>

    <div class="signup-logo">
        <a href="login.php">
            <img src="imgsrc/logo-default.png" alt="Next Level Smiles">
        </a>
    </div>

    <div class="container my-5">

        <div class=" form-card">
            <h2 class="text-center">Register your account.</h2>
        
        <form action="signup.php" method="post" enctype="multipart/form-data">

            <div class="mb-3 text-center">
                <img src="" alt="Image Preview" id="preview_img" width="200" height="200" class="img-thumbnail mx-auto d-block">
            </div>

            <div class="mb-4 text-center">
                <input type="file" name="upload_img" class="form-control w-50 mx-auto" onchange="previewImage(event)">
            </div>

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" class="form-control" name="fname" placeholder="Enter your first name.">
                </div>
                <div class="mb-3 col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" class="form-control" name="lname" placeholder="Enter your last name.">
                </div>
            </div>


            <div class="mb-4">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" placeholder="Enter your email.">
            </div>

            <div class="row">
                <div class="mb-3 col-md-6">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" placeholder="Enter your username.">
                </div>

                <div class="mb-3 col-md-6">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" placeholder="Enter your password.">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select class="form-select" name="role">
                    <option selected disabled>Select your role</option>
                    <option value="Admin">Admin</option>
                    <option value="Dentist">Dentist</option>
                    <option value="Employee">Employee</option>
                </select>
            </div>

            <div class="d-grid">
                <button type="submit" name="reg" class="btn-custom">REGISTER ACCOUNT</button>
            </div>
        </form>
    </div>

       <div class="signup-footer">
        <p>Next Level Smiles – Where Your Best Smile Begins.</p>
        </div>
    </div>

    <div class="teeth-float">
        <img src="imgsrc/t-float.png" alt="Tooth Icon">
    </div>

    <script>
        function previewImage(event) {
            // variable that will handle img tag

            var displayimg = document.getElementById("preview_img");
            // console.log(displayimg);
            displayimg.src = URL.createObjectURL(event.target.files[0]);

        }
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    

</body>
</html>

<?php
    require_once "dbaseconnect.php";
    include "emailver.php";
    // if (!$nlsconn -> connect_error) {
    //     echo "Connection Success";
    // }

    if (isset($_POST['reg'])) {

        $nlsfirst = $_POST['fname'];
        $nlslast= $_POST['lname'];
        $nlsfullname = $nlsfirst." ".$nlslast;
        $nlsemail = $_POST['email'];
        $nlsusername = $_POST['username'];
        $nlspassword = md5($_POST['password']);
        $nlsrole = $_POST['role'];

        $nlsimagepath = "imguser/".basename($_FILES['upload_img']['name']);
        //previoustemploc, new loca
        move_uploaded_file($_FILES['upload_img']['tmp_name'],$nlsimagepath);

        $nlsotp = rand(000000,999999);
        $nlsstatus = "Pending";    

        $nlsinsertsql = "INSERT INTO tbl_accountdetails (fname, lname, email, username, password, account_type, img_path, otp, status) 
        VALUES ('$nlsfirst', '$nlslast', '$nlsemail', '$nlsusername', '$nlspassword', '$nlsrole', '$nlsimagepath', '$nlsotp', '$nlsstatus')";


        $nlsresult = $nlsconn->query($nlsinsertsql);

        $nlslogssql = "Insert into tbl_logs (user_id, action, datetime) values ('".$nlsid."', 'Account created successfully!', NOW())";
        $nlsconn->query($nlslogssql);

        if($nlsresult == TRUE) {

            send_verification($nlsfullname, $nlsemail, $nlsotp);
            ?>

            <script>
                Swal.fire({
                position: "center",
                icon: "success",
                title: "Your account has been saved",
                showConfirmButton: false,
                timer: 3000
                }).then(() => {
                    window.location.href = "otpver.php";
                });
            </script>
            
            <?php
            }
            else {
                echo $nlsconn -> error;
                }
            }

            // if ($result == TRUE) {
            //     echo "Account Created Successfully!";
            // }
            // else {
            //     echo $conn -> error;
            // }

            // debug insert
            echo $nlsconn -> error;

?>