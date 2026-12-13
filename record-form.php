<?php
session_start();
require_once "dbaseconnect.php";
$nlsid = $_SESSION['id'];

$allowed_roles = ['Admin', 'Dentist', 'Employee']; 

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $allowed_roles)) {
    header("Location: login.php?error=unauthorized");
    exit();
}

$patients = $nlsconn->query("SELECT * FROM tbl_patients");
$dentists = $nlsconn->query("SELECT * FROM tbl_dentists");
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Treatment Record Form</title>
    <link rel="stylesheet" href="style-form.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        body {
            background-color: #EBFAFF;
        }

        .mb-4 {
            margin-top: 4.5vh;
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

    <div class="container my-5">
        <div class="register-card">
            <h2 class="text-center">Create Patient’s Treatment Record</h2>
            <p class="text-center">Enter details of the patient's treatment. This record will help track the patient's progress and ensure continuity of care.</p>

            <form action="record-form.php" method="post">
               <div class="mb-3">
                    <label class="form-label">Dentist</label>
                        <select class="form-control" name="dentist_id" required>
                            <option disabled selected>Select Dentist</option>
                            <?php
                            $dentists = $nlsconn->query("SELECT * FROM tbl_dentists");
                            while ($row = $dentists->fetch_assoc()) {
                                echo "<option value='{$row['dentist_id']}'>{$row['dentist_name']}</option>";
                            }
                            ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Patient</label>
                        <select class="form-control" name="patient_id" required>
                            <option disabled selected>Select Patient</option>
                            <?php
                            $patients = $nlsconn->query("SELECT * FROM tbl_patients");
                            while ($row = $patients->fetch_assoc()) {
                                echo "<option value='{$row['patient_id']}'>{$row['patient_name']}</option>";
                            }
                            ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="treatmentType" class="form-label">Treatment Type</label>
                    <select class="form-select" id="treatmentType" name="treatment">
                    <option selected disabled>Select type of treatment done.</option>
                        <optgroup label="General Dentistry">
                            <option>Dental Prophylaxis (Cleaning)</option>
                            <option>Basic Dental Exam</option>
                            <option>Full-Mouth Diagnostic X-Rays</option>
                            <option>Oral Cancer & Periodontal Screening</option>
                        </optgroup>
                        <optgroup label="Cosmetic Dentistry">
                            <option>Tooth Preparation for Veneers</option>
                            <option>Impressions or Digital Scans for Lab Fabrication</option>
                            <option>In-Office Whitening Application</option>
                            <option>Shade Assessment (Before & After)</option>
                        </optgroup>
                        <optgroup label="Restorative Dentistry">
                            <option>Oral Evaluation with Diagnostic Imaging (X-rays/CBCT)</option>
                            <option>Treatment Planning for Fillings, Crowns, or Implants</option>
                            <option>Denture Insertion/Try-In</option>
                            <option>Bite or Pressure Point Adjustment</option>
                        </optgroup>
                        <optgroup label="Orthodontics">
                            <option>Wire Replacement or Tightening</option>
                            <option>Bracket Positioning or Elastic Adjustment</option>
                            <option>Retainer Fit Evaluation</option>
                            <option>Retainer Adjustment or Replacement Impressions</option>
                        </optgroup>
                        <optgroup label="Pediatric Dentistry">
                            <option>Pediatric Prophylaxis (Cleaning)</option>
                            <option>Topical Fluoride Treatment</option>
                            <option>Infant Oral Exam (Visual & Manual)</option>
                            <option>Parental Guidance on Oral Care & Teething</option>
                        </optgroup>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="treatmentDetails" class="form-label">Treatment Details</label>
                    <textarea name="treatment_details" id="treatment_details" class="form-control" rows="4" cols="50" required></textarea>
                </div>

                <div class="mb-4">
                    <label for="treatmentDate" class="form-label">Treatment Date</label>
                    <input type="datetime-local" class="form-control" id="treatmentDate" name="t_date" >
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn-custom" name="reg-r">ADD PATIENT RECORD</button>
                </div>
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
        //     // echo "Connection Success";
        // }

        if (isset($_POST['reg-r'])) {
            $nlstreatment_type = $_POST['treatment'];
            $nlstreatment_details = $_POST['treatment_details'];
            $nlstreatment_date = $_POST['t_date'];
            $nlsdentist_id = $_POST['dentist_id'];
            $nlspatient_id = $_POST['patient_id'];
            
            $nlsinsertsql = "INSERT INTO tbl_records (patient_id, dentist_id, treatment_type, treatment_details, treatment_date) 
            VALUES ('$nlspatient_id', '$nlsdentist_id', '$nlstreatment_type', '$nlstreatment_details', '$nlstreatment_date')";

            $nlsresult = $nlsconn->query($nlsinsertsql);

            $nlslogssql = "Insert into tbl_logs (user_id, action, datetime) values ('".$nlsid."', 'Patient treatment record created successfully!', NOW())";
            $nlsconn->query($nlslogssql);    
    
            if($nlsresult == TRUE) {

                // send_verification($nlsfullname, $nlsemail, $nlsotp);
                ?>

                <script>
                    Swal.fire({
                    position: "center",
                    icon: "success",
                    title: "Patient treatment record saved.",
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
                    // echo $nlsconn -> error;
                    }
                }

                // if ($result == TRUE) {
                //     echo "Account Created Successfully!";
                // }
                // else {
                //     echo $conn -> error;
                // }

                // debug insert
                // echo $nlsconn -> error;
?>