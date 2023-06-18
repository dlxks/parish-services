<!-- Edit Modal -->
<div class="modal fade" id="editService<?= $id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form action="actions/services_actions.php" method="POST" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Update Event Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="service_name" class="form-label">Service Name</label>
                            <input type="text" class="form-control d-none" id="data_id" name="data_id" value="<?= $id; ?>" required>
                            <input type="text" class="form-control" id="service_name" name="service_name" value="<?php echo $row['service_name']; ?>" required>
                        </div>
                        <div class="col-md-12">
                            <label for="service_desc" class="form-label">Description</label>
                            <textarea name="service_desc" id="service_desc" rows="5" class="form-control" required><?php echo $row['service_desc']; ?></textarea>
                        </div>
                        <div class="col-md-12">
                            <label for="service_rates" class="form-label">Pricing/Rates</label>
                            <input type="number" class="form-control" id="service_rates" name="service_rates" placeholder="00.00" value="<?php echo $row['price']; ?>" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-success rounded-pill" name="update_service" value="Update">
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="removeService<?= $id; ?>" tabindex="-1" aria-labelledby="branchModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="branchModalTitle">Delete this record?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="actions/services_actions.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="data_id" name="data_id" value="<?= $row['id']; ?>" required />
                    <h4 class="text-danger">Are you sure you want to remove this record?</h4>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="remove_service" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>