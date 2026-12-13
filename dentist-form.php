<?php
session_start();
$nlsid = $_SESSION['id'];
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dentist Form</title>
    <link rel="stylesheet" href="style-form.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <style>
            body {
                background-color: #F4FFE0;
            }
        </style>
</head>
<body>

    <?php
        $nlsusername = $_SESSION['uname'];
        $nlsfullname = $_SESSION['fullname'];
        $nlsprofile = $_SESSION['image'];
    ?>

    <div class="header">

        <div class="header-content">
            <div class="menu-icon" onclick="toggleSidebar()">
                <img src="<?php echo $nlsprofile?>" alt="Profile Picture"> /**BAGUHIN UNG PATH */
            </div>

            <div class="h-logo">
                <a href="admin.php">
                    <img src="imgsrc/logo-default.png" alt="Next Level Smiles">
                </a>
            </div>
        </div>

    </div>

    <hr class="h-ul">
    
    <!-- ---------------- body ----------------- -->

    <div class="container my-5">

        <div class="register-card">
            <h2>Register New Dentist</h2>
            <p>Please fill out the form below to register a new dentist in the system.</p>

            <form action="dentist-form.php" method="post">
                
                <div class="mb-3">
                    <label for="fullName" class="form-label">Full Name</label>
                    <input type="text" class="form-control" id="fullName" name="dentist_name" placeholder="Enter dentist's full name.">
                </div>

                <div class="mb-3">
                    <label for="specialization" class="form-label">Specialization</label>
                    <select class="form-select" id="specialization" name="specialization">
                        <option selected disabled>Select dentist’s area of expertise.</option>
                        <option>General Dentist (DDS/DMD)</option>
                        <option>General Dentist with Cosmetic Training</option>
                        <option>Prosthodontist/Trained General Dentist</option>
                        <option>Orthodontist</option>
                        <option>Pediatric Dentist</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="contactInfo" class="form-label">Contact Information</label>
                    <input type="text" class="form-control" id="contactInfo" name="contact_info" placeholder="09*********">
                </div>

                <button type="submit" class="btn-custom" name="reg-d">REGISTER NEW DENTIST</button>

            </form>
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
            
        if (isset($_POST['reg-d'])) {
            $nlsdname = $_POST['dentist_name'];
            $nlsdspecialization = $_POST['specialization'];
            $nlsdcontact = $_POST['contact_info'];
            
            $nlsinsertsql = "Insert into tbl_dentists (dentist_name, specialization, contact_info) values ('$nlsdname', '$nlsdspecialization', '$nlsdcontact')";

            $nlsresult = $nlsconn->query($nlsinsertsql);

            $nlslogssql = "Insert into tbl_logs (user_id, action, datetime) values ('".$nlsid."', 'Dentist record created successfully!', NOW())";
            $nlsconn->query($nlslogssql);    
    
            if($nlsresult == TRUE) {

                // send_verification($nlsfullname, $nlsemail, $nlsotp);
                ?>

                <script>
                    Swal.fire({
                    position: "center",
                    icon: "success",
                    title: "Dentist record saved.",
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