<!-- Add Modal -->
<div class="modal fade" id="createAnnouncement" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form action="actions/announcements_actions.php" method="post">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Create Announcement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="announcement_title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="announcement_title" name="announcement_title" value="<?php if (isset($_POST['announcement_title'])) echo $_POST['announcement_title']; ?>" required>
                        </div>
                        <div class="col-md-12">
                            <label for="details" class="form-label">Details</label>
                            <textarea class="form-control" name="details" id="editor"><?php if (isset($_POST['details'])) echo $_POST['details']; ?></textarea>
                        </div>
                        <div class="col-md-12">
                            <label for="attachment" class="form-label">Attachment <span class="text-secondary"> (You can only attach one file (JPG, PNG, GIF))</span></label>
                            <input type="file" class="form-control" id="attachment" name="attachment" accept="image/*">
                        </div>
                        <div class="col-md-6">
                            <label for="a_date" class="form-label">Expire Date and Time<span class="text-secondary"> (optional)</span></label>
                            <input type="datetime-local" class="form-control" id="a_date" name="a_date" value="<?php if (isset($_POST['a_date'])) echo $_POST['a_date']; ?>">
                        </div>

                        <div class="col-md-6">
                            <label for="announcement_status" class="form-label">Status</label>
                            <select id="announcement_status" class="form-select" name="announcement_status">
                                <option disabled>Choose status...</option>
                                <?php
                                $sts_stmt = "SELECT * FROM status";
                                $sts_qry = mysqli_query($conn, $sts_stmt) or die(mysqli_error($conn));

                                while ($sts_row = mysqli_fetch_assoc($sts_qry)) {
                                ?>
                                    <option value="<?= $sts_row['status'] ?>" <?php if (isset($_POST['status'])) echo "selected"; ?>><?= $sts_row['status'] ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-success rounded-pill" name="create_announcement" value="Create">
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="removeAnnouncement<?= $id; ?>" tabindex="-1" aria-labelledby="branchModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="branchModalTitle">Delete this record?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="actions/staff_actions.php" method="POST">
                <div class="modal-body">
                    <input type="hidden" id="user_id" name="user_id" value="<?= $row['id']; ?>" required />
                    <h4 class="text-danger">Are you sure you want to remove this post?</h4>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="remove_staff" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>