<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <link rel="stylesheet" href="style-lao.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    
   <div class="container-otp">
        <img src="imgsrc/logo-default.png" alt="Logo">
        
        <div class="row">
            <div class="col">
                <h2>OTP Verification</h2>
            </div>
        </div>

        <form action="otpver.php" method="post">
            <div class="form-outline otp-center">
                <label for="otp" class="form-label">Enter the OTP number to verify.</label>
                <input type="text" name="otp" id="otp" class="form-control" required>
            </div>
            <input type="submit" value="Verify" name="ver" class="btn-custom">
        </form>
    </div>

</body>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</html>

<?php

    require_once "dbaseconnect.php";

    if (isset($_POST['ver'])) {
        $nlsinputotp = $_POST['otp'];

        $nlsotpsql = "Select * from tbl_accountdetails where otp = '".$nlsinputotp."'";
        $nlsresult = $nlsconn->query($nlsotpsql);

        if ($nlsresult -> num_rows == 1) {
            $nlsupdatesql = "Update tbl_accountdetails set status = 'Active', otp = NULL where otp = '".$nlsinputotp."'";
            $nlsconn->query($nlsupdatesql);

            ?>
            <script>
                Swal.fire({
                position: "center",
                icon: "success",
                title: "Account activated.",
                showConfirmButton: false,
                timer: 3000
                }).then(() => {
                    window.location.href = "login.php";
                });
            </script>
            <?php
        } else {
           ?>
           <script>
                Swal.fire({
                position: "center",
                icon: "error",
                title: "Invalid OTP number.",
                showConfirmButton: false,
                timer: 3000
                });
           </script>
           <?php
        }
        
    }
?>