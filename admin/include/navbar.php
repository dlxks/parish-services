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
                <?php
                if ($fetch['role'] == "staff") {
                ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Manage Transactions
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                            <li class="my-1">
                                <a class="dropdown-item position-relative" href="pending_transactions.php">
                                    <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger">
                                        <?= $totalPending; ?>
                                        <span class="visually-hidden">Pending Transactions</span>
                                    </span>
                                    Pending
                                </a>
                            </li>
                            <li class="my-1">
                                <a class="dropdown-item position-relative" href="approved_transactions.php">
                                    <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger">
                                        <?= $totalApproved; ?>
                                        <span class="visually-hidden">Approved Transactions</span>
                                    </span>
                                    Approved
                                </a>
                            </li>
                            <li class="my-1">
                                <a class="dropdown-item position-relative" href="verified_transactions.php">
                                    <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger">
                                        <?= $totalVerified; ?>
                                        <span class="visually-hidden">Verified Transactions</span>
                                    </span>
                                    Verified
                                </a>
                            </li>
                            <li class="my-1">
                                <a class="dropdown-item position-relative" href="cancellation_requests.php">
                                    <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger">
                                        <?= $totalCancellationRequest; ?>
                                        <span class="visually-hidden">Cancellation Request</span>
                                    </span>
                                    Cancellation Request
                                </a>
                            </li>
                            <li class="my-1">
                                <a class="dropdown-item position-relative" href="cancelled_transactions.php">
                                    <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-danger">
                                        <?= $totalCancelled; ?>
                                        <span class="visually-hidden">Cancelled Transactions</span>
                                    </span>
                                    Cancelled
                                </a>
                            </li>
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
                <?php
                }
                ?>

                <!-- Auth Check -->
                <?php
                if ($fetch['role'] == "admin") {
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


                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="history.php">Transaction History</a>
                    </li>
                <?php
                }
                ?>
                <?php
                if ($fetch['role'] == "staff") {
                ?>
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="announcements.php">Announcements</a>
                    </li>
                <?php
                }
                ?>
            </ul>
        </div>

        <!-- Start Profile Nav -->
        <div class="nav-item dropdown">

            <!-- Profile icon -->
            <a class="nav-link nav-profile" href="#" data-bs-toggle="dropdown">
                <div class="d-flex justify-content-center align-items-center">
                    <span class="d-none d-md-block dropdown-toggle">
                        <?= $fetch['name']; ?>
                    </span>
                    <img src="<?= $fetch['img_path']; ?>" alt="Profile" class="rounded-circle profile-image">
                </div>
            </a>

            <!-- Start Profile Dropdown Items -->
            <ul class=" dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                <li class="dropdown-header">
                    <h6><?= $fetch['name']; ?> </h6>
                    <span><?= $fetch['role']; ?> </span>
                </li>

                <li>
                    <hr class="dropdown-divider">
                </li>

                <li>
                    <a class="dropdown-item d-flex align-items-center" href="profile.php">
                        <i class="bi bi-person-circle me-1"></i>
                        <span>Profile Settings</span>
                    </a>
                </li>

                <?php
                if ($fetch['role'] == "admin") {
                ?>

                    <li>
                        <hr class="dropdown-divider">
                    </li>

                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="parish.php">
                            <i class="bi bi-info-circle me-1"></i>
                            <span>Parish Information</span>
                        </a>
                    </li>
                <?php
                }
                ?>
                <li>
                    <hr class="dropdown-divider">
                </li>

                <li>
                    <a class="dropdown-item d-flex align-items-center" href="logout/logout.php?id=<?php echo $id; ?>">
                        <i class="bi bi-box-arrow-left me-1"></i>
                        <span>Sign Out</span>
                    </a>
                </li>
            </ul>
            <!-- End Profile Dropdown Items -->
        </div>
        <!-- End Profile Nav -->

    </div>
</nav>