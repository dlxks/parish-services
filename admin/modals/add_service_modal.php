<!-- Add Modal -->
<div class="modal fade" id="addService" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form action="actions/services_actions.php" method="post" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Create Service</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="service_name" class="form-label">Service Name</label>
                            <input type="text" class="form-control" id="service_name" name="service_name" required>
                        </div>
                        <div class="col-md-12">
                            <label for="service_desc" class="form-label">Description</label>
                            <textarea name="service_desc" id="service_desc" rows="5" class="form-control" required></textarea>
                        </div>
                        <div class="col-md-12">
                            <label for="service_rates" class="form-label">Pricing/Rates</label>
                            <input type="number" class="form-control" id="service_rates" name="service_rates" placeholder="00.00" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-success rounded-pill" name="create_service" value="Create">
                </div>
            </div>
        </form>
    </div>
</div>