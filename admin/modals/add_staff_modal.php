<!-- Add Modal -->
<div class="modal fade" id="addStaff" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form action="actions/staff_actions.php" method="post" enctype="multipart/form-data" id="addStaffForm">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Staff</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Staff ID</label>
                            <input type="text" class="form-control" id="staff_id" name="staff_id" required>
                        </div>
                        <div class="col-md-6">
                            <label for="staff_role" class="form-label">Role</label>
                            <select id="staff_role" class="form-select" name="staff_role">
                                <option disabled>Choose role...</option>
                                <?php
                                $role_stmt = "SELECT * FROM roles WHERE role != 'client'";
                                $role_qry = mysqli_query($conn, $role_stmt) or die(mysqli_error($conn));

                                while ($role_row = mysqli_fetch_assoc($role_qry)) {
                                ?>
                                    <option value="<?= $role_row['role'] ?>" <?php if (isset($_POST['role'])) echo "selected"; ?>><?= $role_row['role'] ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label for="staff_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="staff_name" name="staff_name" required>
                        </div>
                        <div class="col-md-12">
                            <label for="staff_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="staff_email" name="staff_email" required>
                        </div>
                        <div class="col-md-12">
                            <label for="staff_phone" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control" id="staff_phone" name="staff_phone" placeholder="639123456789" pattern="[6]{1}[3]{1}[0-9]{10}" required>
                        </div>
                        <div class="col-md-12">
                            <label for="staff_password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="staff_password" name="staff_password" required>
                            <span id="password_message"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-success rounded-pill" name="add_staff" value="Add">
                </div>
            </div>
        </form>
    </div>
</div>