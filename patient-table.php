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
    <title>Patients Table</title>
    <link rel="stylesheet" href="style-table.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .table-header th {
            font-family: "Onest", sans-serif;
            background-color: #E4E03A;
            color: #E84797;
            font-size: 1.25rem;
        }

        .table tr {
            font-family: "Marcellus", sans-serif;
            font-size: 1.05rem;
        }

        .table .bold-id {
            font-weight: bold;
        }

        .table td, 
        .table th {
            text-align: center;     
            vertical-align: middle; 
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

                <div class="h-search">
                    <form method="POST">
                        <input type="text" placeholder="Search" name="searchinput"/>
                        <button type="submit" name="search"><i class="fa fa-search"></i></button>
                    </form>
                </div>
            </div>

        </div>

        <hr class="h-ul">

        <div class="content">

            <!-- ---------------- body ----------------- -->

            <div class="add-patient-label">
                <div class="patient-label">
                    <h2>Registered Patients</h2>
                    <p>Add, update, and manage all registered patients.</p>
                </div>
                <a href="patient-form.php" class="patient-btn">
                    <span class="patient-btn-text">Add Patient</span>
                    <span class="patient-btn-icon"><i class="fa fa-plus"></i></span>
                </a>
            </div>

            <?php
            
                require_once "dbaseconnect.php";

                if($nlsconn->connect_error) {
                    echo "Connection Success!";
                }

                if(isset($_POST['search'])) {
                    $nlssearchinput = $_POST['searchinput'];

                    $nlsselectsql = "Select * from tbl_patients where patient_name like '%".$nlssearchinput."%'";
                }   else {
                    $nlsselectsql = "Select * from tbl_patients";
                    $nlssearchinput = NULL;
                }

                $nlsresult = $nlsconn->query($nlsselectsql);

                if ($nlsresult->num_rows > 0) {
                ?>

                    <div class="d-flex justify-content-center mt-5">
                        <table class="table w-75 text-center">
                            <thead class="table-header">
                                <tr>
                                    <th>Patient ID</th>
                                    <th>Name</th>
                                    <th>Birthday</th>
                                    <th>Gender</th>
                                    <th>Contact Information</th>
                                    <th>Address</th>
                                </tr>
                            </thead>

                            <?php
                                foreach ($nlsresult as $nlsfielddata) {
                                    echo "<tr>";
                                    echo "<td class='bold-id'>".$nlsfielddata['patient_id']."</td>";
                                    echo "<td>".$nlsfielddata['patient_name']."</td>";
                                    echo "<td>".$nlsfielddata['patient_bday']."</td>";
                                    echo "<td>".$nlsfielddata['gender']."</td>";
                                    echo "<td>".$nlsfielddata['contact']."</td>";
                                    echo "<td>".$nlsfielddata['address']."</td>";
                                    echo "</tr>";
                                }
                            ?>

                        </table>
                    </div>

                    <?php
                } else {
                    ?>
                        <table>
                            <tr>
                                <th>Patient ID</th>
                                <th>Name</th>
                                <th>Birthday</th>
                                <th>Gender</th>
                                <th>Contact Information</th>
                                <th>Address</th>
                            </tr>
                            <tr>
                                <td colspan="6" class="text-center">No patient found.</td>
                            </tr>
                        </table>
                    <?php
                }
            ?>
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
    <script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>

</body>
</html>