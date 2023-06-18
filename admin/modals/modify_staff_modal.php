<!-- Edit Modal -->
<div class="modal fade" id="editStaff<?= $id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form action="actions/staff_actions.php" method="POST" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <!-- Data ID -->
                            <input type="hidden" id="staff_data_id" name="staff_data_id" class="form-control form-control" value="<?= $row['id']; ?>" required />

                            <!-- Staff ID -->
                            <label for="edit_staff_id" class="form-label">Staff ID</label>
                            <input type="text" class="form-control" id="edit_staff_id" name="edit_staff_id" value="<?= $row['staff_id']; ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="edit_staff_role" class="form-label">Role</label>
                            <select name="edit_staff_role" id="edit_staff_role" class="form-control" required>
                                <option value="" disabled>Choose role...</option>
                                <?php
                                $role_stmt = "SELECT * FROM roles WHERE role != 'client'";
                                $role_qry = mysqli_query($conn, $role_stmt) or die(mysqli_error($conn));

                                while ($role_row = mysqli_fetch_assoc($role_qry)) {
                                ?>
                                    <option value="<?= $role_row['role'] ?>" <?php if ($role_row['role'] == $row['role']) echo "selected"; ?>><?= $role_row['role'] ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label for="edit_staff_name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="edit_staff_name" name="edit_staff_name" value="<?= $row['name']; ?>" required>
                        </div>
                        <div class="col-md-12">
                            <label for="edit_staff_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_staff_email" name="edit_staff_email" value="<?= $row['email']; ?>" required>
                        </div>
                        <div class="col-md-12">
                            <label for="edit_staff_phone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="edit_staff_phone" name="edit_staff_phone" placeholder="639123456789" pattern="[6]{1}[3]{1}[0-9]{10}" value="<?= $row['phone_number']; ?>" required>
                        </div>
                        <div class="col-md-12">
                            <label for="edit_staff_password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="edit_staff_password" name="edit_staff_password">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning rounded-pill" name="staff_reset_password" data-bs-dismiss="modal">Reset Password</button>
                    <input type="submit" class="btn btn-success rounded-pill" name="edit_staff" value="Update">
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="removeStaff<?= $id; ?>" tabindex="-1" aria-labelledby="branchModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="branchModalTitle">Delete this record?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="actions/staff_actions.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="user_id" name="user_id" value="<?= $row['id']; ?>" required />
                    <h4 class="text-danger">Are you sure you want to remove this user?</h4>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="remove_staff" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>