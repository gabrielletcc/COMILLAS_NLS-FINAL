<?php
session_start();
require_once "dbaseconnect.php";

$nlsid = $_SESSION['id'] ?? null;  // safeguard in case not set

// Fetch patients and dentists BEFORE HTML output
$nlspatients = $nlsconn->query("SELECT * FROM tbl_patients");
$nlsdentists = $nlsconn->query("SELECT * FROM tbl_dentists");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Appointment Form</title>
    <link rel="stylesheet" href="style-form.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Onest:wght@100..900&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        body {
            background-color: #FDEFFF;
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

    <hr class="h-ul" />

    <div class="container my-5">
        <div class="register-card">
            <h2 class="text-center">Add Patient Appointment</h2>
            <p class="text-center text-muted">
                <small>Note: Only authorized users (Admin, Dentist, Employee) can manage appointment details.</small>
            </p>

        <form action="appointment-form.php" method="post">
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
                <label for="appointmentDate" class="form-label">Appointment Date and Time</label>
                <input type="datetime-local" class="form-control" id="appointmentDate" name="appointmentDate" required step="900" />
            </div>

            <div class="mb-4">
                <label for="appointmentPurpose" class="form-label">Purpose of Appointment</label>
                <select class="form-select" id="appointmentPurpose" name="appointmentPurpose" required>
                    <option selected disabled>Select purpose of appointment.</option>
                    <optgroup label="General Dentistry">
                        <option>Routine Cleaning & Check-Up</option>
                        <option>Comprehensive Dental Exam</option>
                    </optgroup>
                    <optgroup label="Cosmetic Dentistry">
                        <option>Veneer Planning & Prep</option>
                        <option>Teeth Whitening Session</option>
                    </optgroup>
                    <optgroup label="Restorative Dentistry">
                        <option>Restorative Treatment Consultation</option>
                        <option>Denture Fitting & Adjustment</option>
                    </optgroup>
                    <optgroup label="Orthodontics">
                        <option>Braces Adjustment Visit</option>
                        <option>Retainer Check & Follow-Up</option>
                    </optgroup>
                    <optgroup label="Pediatric Dentistry">
                        <option>Kid’s Dental Cleaning & Check-Up</option>
                        <option>First Dental Visit (Age 1+)</option>
                    </optgroup>
                </select>
            </div>

            <div class="text-center">
                <button type="submit" name="reg-a" class="btn-custom">ADD APPOINTMENT</button>
            </div>
        </form>
    </div>
</div>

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


// Process form submission
if (isset($_POST['reg-a'])) {
    $nlsdentist_id = $_POST['dentist_id'];
    $nlspatient_id = $_POST['patient_id'];
    $nlsappointment_date_time = $_POST['appointmentDate'];
    $nlsappointment_purpose = $_POST['appointmentPurpose'];
    
    $nlsappointment_date = date('Y-m-d', strtotime($nlsappointment_date_time));
    $nlsappointment_time = date('H:i:s', strtotime($nlsappointment_date_time));

    $nlsinsertsql = "INSERT INTO tbl_appointments (dentist_id, patient_id, appointment_date, appointment_time, purpose)
            VALUES ('$nlsdentist_id', '$nlspatient_id', '$nlsappointment_date', '$nlsappointment_time', '$nlsappointment_purpose')";

    $nlsresult = $nlsconn->query($nlsinsertsql);

    $nlslogssql = "Insert into tbl_logs (user_id, action, datetime) values ('".$nlsid."', 'Patient appointment created successfully!', NOW())";
    $nlsconn->query($nlslogssql);    

     if($nlsresult == TRUE) {

                // send_verification($nlsfullname, $nlsemail, $nlsotp);
                ?>

                <script>
                    Swal.fire({
                    position: "center",
                    icon: "success",
                    title: "Patient appointment created.",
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

