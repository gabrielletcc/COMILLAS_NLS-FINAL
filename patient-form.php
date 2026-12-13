<?php
session_start();
$nlsid = $_SESSION['id'];

$allowed_roles = ['Admin', 'Dentist', 'Employee']; 

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: login.php?error=unauthorized");
    exit();
}

?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Form</title>
    <link rel="stylesheet" href="style-form.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #FFFEE5;
        }
    </style>
</head>
<body>
    
    <?php
        $nlsusername = $_SESSION['uname'];
        $nlsfullname = $_SESSION['fullname'];
        $nlsprofile = $_SESSION['image'];
    ?>

    <div class="page-container">

        <div class="header">

            <div class="header-content">
                <div class="menu-icon" onclick="toggleSidebar()">
                    <img src="<?php echo $nlsprofile?>" alt="Profile Picture">
                </div>

                <div class="h-logo">
                    <a href="<?php
                        if ($_SESSION['role'] == 'Dentist') {
                            echo 'dentist.php';
                        } elseif ($_SESSION['role'] == 'Admin') {
                            echo 'admin.php';
                        } elseif ($_SESSION['role'] == 'Employee') {
                            echo 'employee.php';
                        } else {
                            echo 'login.php?error=unauthorized';
                        }
                    ?>">                        
                    <img src="imgsrc/logo-default.png" alt="Next Level Smiles">
                    </a>                
                </div>
            </div>

        </div>

        <hr class="h-ul">

        <!-- ---------------- body ----------------- -->


        <div class="container my-5">
            <div class="register-card">
                <h2>Register New Patient</h2>
                <p>Please fill out the form below to register a new patient in the system.</p>

                <form action="patient-form.php" method="post">
                
                    <div class="mb-3">
                        <label for="patient-name" class="form-label">Full Name</label>
                        <input type="text" name="patient_name" id="patient-name" placeholder="Enter patient's full name." class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="patient-birthday" class="form-label">Birthday</label>
                        <input type="date" name="patient_bday" id="patient-birthday" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label d-block">Gender</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="female" value="Female">
                            <label class="form-check-label" for="Female">Female</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="male" value="Male">
                            <label class="form-check-label" for="Male">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="others" value="Others">
                            <label class="form-check-label" for="Others">Others</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="contact" class="form-label">Contact Information</label>
                        <input type="text" name="contact" id="contact" placeholder="09*********" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" name="address" id="address" placeholder="Enter patient's address." class="form-control">
                    </div>

                    <button type="submit" class="btn-custom" name="reg-p">REGISTER NEW PATIENT</button>
                </form>
            </div>
        </div>
    </div>

    <!-- ---------------- sidebar and footer ----------------- -->

    <div class="sidebar" id="sidebar">

        <div class="profile-section">
            <div class="profile-pic">
                <img src="<?php echo $nlsprofile; ?>" alt="Profile Picture">
            </div>

            <div class="name">
                <p><?php echo $nlsfullname; ?></p>
            </div>
        </div>

        <nav class="nav-links">
            <a href="admin.php"><i class="iconify" data-icon="mdi:view-dashboard" data-inline="false"></i><span>Dashboard</span></a>
            <a href="patient-table.php"><i class="fas fa-hospital-user"></i><span>Patients</span></a>
            <a href="dentist-table.php"><i class="fas fa-user-md"></i><span>Dentists</span></a>
            <a href="appointment-table.php"><i class="fas fa-calendar-check"></i><span>Appointments</span></a>
            <a href="record-table.php"><i class="fas fa-file-medical"></i><span>Treatment Records</span></a>
            <a href="log-table.php"><i class="fas fa-history"></i><span>History</span></a>
        </nav>

        <button class="logout-button" onclick="logout()">Log Out</button>
    </div>

    <div class="footer">
        <p>Next Level Smiles – Where Your Best Smile Begins.</p>
    </div>


    <script>

        // sidebar
        function toggleSidebar() {
        const sidebar = document.getElementById("sidebar");
        sidebar.classList.toggle("active");

        if (sidebar.classList.contains("active")) {
            document.addEventListener("click", closeSidebarOnClickOutside);
        } else {
            document.removeEventListener("click", closeSidebarOnClickOutside);
        }
        }

        function closeSidebarOnClickOutside(event) {
        const sidebar = document.getElementById("sidebar");
        const menuIcon = document.querySelector(".menu-icon");

        if (!sidebar.contains(event.target) && !menuIcon.contains(event.target)) {
            sidebar.classList.remove("active");
            document.removeEventListener("click", closeSidebarOnClickOutside);
        }
        }

        // logout
        function logout() {
            window.location.href = "logout.php";
        }
    </script>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>

</body>
</html>

<?php

    require_once "dbaseconnect.php";

    // if (!$nlsconn -> connect_error) {
    //     echo "Connection Success";
    // }

    if (isset($_POST['reg-p'])) {
        $nlspname = $_POST['patient_name'];
        $nlspbday = $_POST['patient_bday'];
        $nlspgender = $_POST['gender'];
        $nlspcontact = $_POST['contact'];
        $nlspaddress = $_POST['address'];

        $nlsinsertsql = "Insert into tbl_patients (patient_name, patient_bday, gender, contact, address) values ('$nlspname', '$nlspbday', '$nlspgender', '$nlspcontact', '$nlspaddress')";

        $nlsresult = $nlsconn->query($nlsinsertsql);

        $nlslogssql = "Insert into tbl_logs (user_id, action, datetime) values ('".$nlsid."', 'Patient record created successfully!', NOW())";
        $nlsconn->query($nlslogssql);    
   
        if($nlsresult == TRUE) {

            // send_verification($nlsfullname, $nlsemail, $nlsotp);
            ?>

            <script>
                Swal.fire({
                position: "center",
                icon: "success",
                title: "Patient record saved.",
                showConfirmButton: false,
                timer: 4000,
                customClass: {
                    title: 'custom-font'
                }                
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