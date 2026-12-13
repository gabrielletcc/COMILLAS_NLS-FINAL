<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <?php
        session_start();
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

    <div class="dashboard-h2p">
        <h2>Your Clinic at a Glance</h2>
        <p>Welcome, <?php echo "Dentist <strong>$nlsusername</strong>" ?> - Here's your overview</p>
    </div>

    <div class="cards">

        <div class="c-left">

            <div class="cl-top"> 
                <img src="imgsrc/t-users.png">

                <?php
                    require_once "dbaseconnect.php";

                    $totalPatients = 0;
                    $sql = "SELECT COUNT(*) AS total FROM tbl_patients";
                    $result = $nlsconn->query($sql);

                    if ($result && $row = $result->fetch_assoc()) {
                        $totalPatients = $row['total'];
                    }
                ?>

                <div class="cl-top-text">
                    <h5>Total Patients</h5>
                    <h3><?php echo $totalPatients; ?></h3> 
                    <p>All registered patients</p>
                </div>
                
            </div>

            <div class="cl-bot">
                <h2>Key Records</h2>

                <div class="tp">
                    <i class="fa-solid fa-hospital-user"></i>

                    <div class="tp-text">
                        <h5>Total Patients</h5>

                        <div class="tp-row">
                            <p>All registered patients</p>
                            <button class="arrow-btn" onclick="window.location.href='patient-table.php'">
                                <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>

                    </div>

                </div>

                <div class="td">
                    <i class="fa-solid fa-user-doctor"></i>

                    <div class="td-text">
                        <h5>Total Dentists</h5>

                        <div class="td-row">
                            <p>Active clinic dentists</p>
                            <button class="arrow-btn" onclick="accessDenied()" style="cursor:pointer;">
                                <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>

                    </div>

                </div>

                <div class="tr">
                    <i class="fa-solid fa-file-medical"></i>

                    <div class="tr-text">
                        <h5>Total Records</h5>

                        <div class="tr-row">
                            <p>Stored dental records</p>
                            <button class="arrow-btn" onclick="window.location.href='record-table.php'">
                                <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>

                    </div>

                </div>

                <div class="ta">
                    <i class="fa-solid fa-calendar-check"></i>

                    <div class="ta-text">
                        <h5>Total Appointment</h5>

                        <div class="ta-row">
                            <p>Scheduled visits</p>
                            <button class="arrow-btn" onclick="accessDenied()" style="cursor:pointer;">
                                <i class="fa fa-arrow-right"></i>
                            </button>
                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="c-right">

            <div class="cr-top">
                <?php
                    require_once "dbaseconnect.php";

                    $todayAppointments = 0;
                    $today = date('Y-m-d');
                    $sql = "SELECT COUNT(*) AS total FROM tbl_appointments WHERE DATE(appointment_date) = '$today'";
                    $result = $nlsconn->query($sql);

                    if ($result && $row = $result->fetch_assoc()) {
                        $todayAppointments = $row['total'];
                    }
                ?>

                <div class="cr-top-left">
                    <h5>Today's Appointment</h5>
                    <div class="dashboard-date" id="dateDisplay">Loading date...</div>
                    <p><?php echo $todayAppointments; ?></p>
                </div>

                <div class="cr-top-right">
                    <h2>User Settings</h2>

                    <div class="c-settings">
                        <!-- Manage Users Row -->
                            <div class="settings-row" onclick="accessDenied()" style="cursor:pointer;">
                                <div class="icon-wrapper">
                                    <i class="fa-solid fa-users-gear" onclick="accessDenied()"></i>
                                </div>
                                
                                <div class="manage-settings">
                                    <h5>Manage Users</h5>
                                    <p>Handle user accounts</p>
                                </div>
                                <button type="button" class="arrow-btn" onclick="accessDenied()" style="cursor:pointer;">
                                        <i class="fa fa-arrow-right"></i>
                                </button>
                            </div>

                            <!-- Activity Log Row -->
                            <div class="settings-row" onclick="accessDenied()" style="cursor:pointer;">
                                <div class="icon-wrapper">
                                    <i class="fa-solid fa-list-check"  onclick="accessDenied()"></i>
                                </div>
                                <div class="log-settings">
                                    <h5>Activity Log</h5>
                                    <p>Track user activities</p>
                                </div>
                                <button class="arrow-btn">
                                    <i class="fa fa-arrow-right"  onclick="accessDenied()"></i>
                                </button>
                                </div>
                            </div>
                </div>

            </div>

            <div class="cr-bottom">
                <h2>Log New Entry</h2>

                <div class="np">
                    <p>New Patient</p>
                    <button class="add-btn" onclick="window.location.href='patient-form.php'">
                        <i class="fa fa-plus"></i>
                    </button>
                </div>

                <div class="nd">
                    <p>New Dentist</p>
                    <button class="add-btn" onclick="accessDenied()" style="cursor:pointer;">
                        <i class="fa fa-plus"  onclick="accessDenied()" style="cursor:pointer;"></i>
                    </button>
                </div>

                <div class="ntr">
                    <p>New Treatment Record</p>
                    <button class="add-btn" onclick="window.location.href='record-form.php'">
                        <i class="fa fa-plus"></i>
                    </button>
                </div>

                <div class="na">
                    <p>New Appointment</p>
                    <button class="add-btn" onclick="accessDenied()" style="cursor:pointer;">
                        <i class="fa fa-plus"></i>
                    </button>
                </div>
            </div>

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
            <a href="#" onclick="accessDenied(); return false;"><i class="fas fa-user-md"></i><span>Dentists</span></a>
            <a href="#" onclick="accessDenied(); return false;"><i class="fas fa-calendar-check"></i><span>Appointments</span></a>
            <a href="record-table.php"><i class="fas fa-file-medical"></i><span>Treatment Records</span></a>
           <a href="#" onclick="accessDenied(); return false;"><i class="fas fa-history"></i><span>History</span></a>
        </nav>

        <button class="logout-button" onclick="logout()">Log Out</button>
    </div>

    <div class="footer">
        <p>Next Level Smiles – Where Your Best Smile Begins.</p>
    </div>

    <script>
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

        const dateElement = document.getElementById('dateDisplay');
        const today = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            timeZone: 'Asia/Manila'
        };
        dateElement.textContent = today.toLocaleDateString('en-PH', options);

        // logout
        function logout() {
            window.location.href = "logout.php";
        }

        // not accessible
        function accessDenied() {
            Swal.fire({
            position: "center",
            icon: "error",
            title: "Access Denied: <br>This section is not accessible for dentists.",
            showConfirmButton: false,
            timer: 4000,
            customClass: {
                title: 'custom-font'
            }
            })
        }

    </script>
    
    <script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>
</html>
