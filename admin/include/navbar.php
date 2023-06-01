<nav class="navbar navbar-expand-xl navbar-light bg-light shadow-sm">
    <div class="container-fluid">
        <!-- <a class="navbar-brand" href="index.php"><img src="assets/images/parish-logo.png" alt="Parish Logo" class="w-25"></a> -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavDropdown">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="index.php">Dashboard</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Manage Bookings
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                        <li><a class="dropdown-item" href="pending_transactions">Pending Transactions</a></li>
                        <li><a class="dropdown-item" href="approved_transactions">Approved Reservations</a></li>
                        <li><a class="dropdown-item" href="cancelled_transactions">Cancelled Reservations</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Manage Services
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                        <li><a class="dropdown-item" href="events.php">Events</a></li>
                        <li><a class="dropdown-item" href="services.php">Services</a></li>
                    </ul>
                </li>

                <!-- Auth Check -->
                <?php
                if ($row['role'] == "admin") {
                ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            User Management
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                            <li><a class="dropdown-item" href="staff.php">Staff</a></li>
                            <li><a class="dropdown-item" href="clients.php">Clients</a></li>
                        </ul>
                    </li>
                <?php
                }
                ?>

                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="announcements.php">Announcements</a>
                </li>
            </ul>
        </div>


        <div class="dropdown">
            <button class="btn dropdown-toggle" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                <span><?= $row['name']; ?> </span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                <li class="dropdown-header">
                    <span class="text-center"><?= $row['name']; ?> </span>
                </li>

                <li>
                    <hr class="dropdown-divider">
                </li>

                <li>
                    <a class="dropdown-item d-flex align-items-center" href="profile.php">
                        <i class="fa fa-user"></i>
                        <span>Profile Settings</span>
                    </a>
                </li>

                <li>
                    <hr class="dropdown-divider">
                </li>

                <li>
                    <a class="dropdown-item d-flex align-items-center" href="logout/logout.php?id=<?php echo $id; ?>">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Sign Out</span>
                    </a>
                </li>
            </ul><!-- End Profile Dropdown Items -->
        </div>
    </div>
</nav>