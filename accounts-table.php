<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Accounts</title>
    <link rel="stylesheet" href="style-table.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Onest:wght@100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></head>

    <style>
        .table-header th {
            font-family: "Onest", sans-serif;
            background-color:#203F9A;
            color: rgb(245, 187, 216);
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

        .rounded-shadow {
            border-radius: 0.5vw; 
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2); 
            object-fit: cover; 
        }
    </style>
<body>

    <?php
        session_start();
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
                    <a href="admin.php">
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
            <div class="patient-label text-center">
                <h2>User Account Activity</h2>
                <p>Track and manage all user account activities for dentists, admins, and employees.</p>
            </div>
        </div>

        <?php
            require_once "dbaseconnect.php";

            if($nlsconn->connect_error) {
                echo "Connection Success!";
            }

            if(isset($_POST['search'])) {
                $nlssearchinput = $_POST['searchinput'];

                $nlsselectsql = "Select * from tbl_accountdetails where fname like '%".$nlssearchinput."%' OR lname like '%".$nlssearchinput."%'";
            }   else {
                $nlsselectsql = "Select * from tbl_accountdetails";
                $nlssearchinput = NULL;
            }

            $nlsresult = $nlsconn->query($nlsselectsql);

            if ($nlsresult->num_rows > 0) {
                ?>
                    <div class="d-flex justify-content-center m-5">
                        <table class="table w-75 text-center">
                            <thead class="table-header">
                                <tr>
                                    <th>Account ID</th>
                                    <th>Profile</th>
                                    <th>First Name</th>
                                    <th>Last Name</th>
                                    <th>Email</th>
                                    <th>Username</th>
                                    <th>Account Type</th>
                                    <th>Account Status</th>
                                </tr>
                            </thead>

                            <?php
                                foreach ($nlsresult as $nlsfielddata) {
                                    echo "<tr>";
                                    echo "<td class='bold-id'>".$nlsfielddata['account_id']."</td>";
                                    echo "<td><img src='".$nlsfielddata['img_path']."' width=100 height=100 class='rounded-shadow'></td>";
                                    echo "<td>".$nlsfielddata['fname']."</td>";
                                    echo "<td>".$nlsfielddata['lname']."</td>";
                                    echo "<td>".$nlsfielddata['email']."</td>";
                                    echo "<td>".$nlsfielddata['username']."</td>";
                                    echo "<td>".$nlsfielddata['account_type']."</td>";
                                    echo "<td>".$nlsfielddata['status']."</td>";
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
                            <th>Account ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Username</th>
                            <th>Account Type</th>
                            <th>Account Status</th>
                        </tr>
                    </table>
                <?php
            }
            
        ?>

        <!-- ---------------- sidebar ----------------- -->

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
            </div>


            <div class="footer">
                <p>Next Level Smiles – Where Your Best Smile Begins.</p>
            </div>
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

    <script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
</body>
</html>