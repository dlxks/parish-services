<!-- Edit Modal -->
<div class="modal fade" id="editClient<?= $id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form action="actions/clients_actions.php" method="POST" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Information</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">

                            <div class="form-outline">
                                <label class="form-label" for="firstname">First Name</label>
                                <input type="hidden" id="client_id" name="client_id" class="form-control" value="<?= $row['id']; ?>" required />
                                <input type="text" id="firstname" name="firstname" class="form-control" value="<?= $row['first_name']; ?>" required />
                            </div>

                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-outline">
                                <label class="form-label" for="middlename">Middle Name <span class="text-secondary">(optional)</span></label>
                                <input type="text" id="middlename" name="middlename" class="form-control" value="<?= $row['middle_name']; ?>" />
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-outline">
                                <label class="form-label" for="lastname">Last Name</label>
                                <input type="text" id="lastname" name="lastname" class="form-control" value="<?= $row['last_name'];; ?>" required />
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">

                            <div class="form-outline">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" id="email" name="email" class="form-control" value="<?= $row['email'];; ?>" />
                            </div>

                        </div>
                        <div class="col-md-6 mb-3">

                            <div class="form-outline">
                                <label class="form-label" for="email">Phone Number</label>
                                <input type="tel" id="phonenumber" name="phonenumber" placeholder="639123456789" pattern="[6]{1}[3]{1}[0-9]{10}" class="form-control" value="<?= $row['phone_number'];; ?>" required />
                            </div>

                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label" for="address">Current Address</label>
                            <textarea id="address" name="address" class="form-control" value="<?php if (isset($_POST['address'])) echo $_POST['address']; ?>" required><?= htmlspecialchars($row['address']); ?></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <span class="text-secondary fst-italic">New password will be firstname + "." + lastname in lowercase at reset .</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-warning rounded-pill" name="client_reset_password" data-bs-dismiss="modal">Reset Password</button>
                    <input type="submit" class="btn btn-success rounded-pill" name="edit_client" value="Update">
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="removeClient<?= $id; ?>" tabindex="-1" aria-labelledby="branchModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="branchModalTitle">Delete this record?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="actions/clients_actions.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="user_id" name="user_id" value="<?= $row['id']; ?>" required />
                    <h4 class="text-danger">Are you sure you want to remove this user?</h4>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="remove_client" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>