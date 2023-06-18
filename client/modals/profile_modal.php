<!-- Edit Modal -->
<div class="modal fade" id="updateProfile<?= $fetch['id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form method="POST" action="actions/profile_actions.php" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <h6>Details</h6>
                        </div>
                        <div class="col-md-4">
                            <input type="hidden" id="data_id" name="data_id" class="form-control form-control" value="<?= $fetch['id']; ?>" required readonly />
                            <label for="firstName" class="form-label">First Name</label>
                            <input type="text" class="form-control" id="firstName" name="firstName" value="<?= $fetch['first_name']; ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label for="middleName" class="form-label">Middle Name <span class="font-xs text-secondary">(optional)</span></label>
                            <input type="text" class="form-control" id="middleName" name="middleName" value="<?= $fetch['middle_name']; ?>">
                        </div>

                        <div class="col-md-4">
                            <label for="lastName" class="form-label">Last Name</label>
                            <input type="text" class="form-control" id="lastName" name="lastName" value="<?= $fetch['last_name']; ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label for="userEmail" class="form-label">Email</label>
                            <input type="email" class="form-control" id="userEmail" name="userEmail" value="<?= $fetch['email']; ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label for="userPhone" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="userPhone" name="userPhone" placeholder="639123456789" pattern="[6]{1}[3]{1}[0-9]{10}" value="<?= $fetch['phone_number']; ?>" required>
                        </div>

                        <div class="col-md-12">
                            <label for="userAddress" class="form-label">Address</label>
                            <textarea name="userAddress" id="userAddress" rows="2" class="form-control" required><?php echo $fetch['address']; ?></textarea>
                        </div>
                    </div>

                    <div class="row pt-2">
                        <div class="col-md-12 d-flex">
                            <h6>Password Change</h6>
                            <span class="font-xs text-secondary">(optional)</span>
                        </div>
                        <div class="col-6 col-auto">
                            <label for="oldPassword" class="form-label">Old Password</label>
                            <input type="password" class="form-control" id="oldPassword" name="oldPassword">
                        </div>
                    </div>

                    <div class="row pt-2">

                        <div class="col-md-6">
                            <label for="userPassword" class="form-label">New Password</label>
                            <input type="password" class="form-control" id="userPassword" name="userPassword">
                        </div>

                        <div class="col-md-6">
                            <label for="confirmPassword" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirmPassword" name="confirmPassword">
                            <span id="message"></span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-success rounded-pill ms-1" name="update_profile" value="Update">
                </div>
            </div>
        </form>
    </div>
</div>