<!-- Add Modal -->
<div class="modal fade" id="addEvent" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <form action="actions/events_actions.php" method="post" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Create Event</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="event_name" class="form-label">Event Name</label>
                            <input type="text" class="form-control" id="event_name" name="event_name" required>
                        </div>
                        <div class="col-md-12">
                            <label for="event_desc" class="form-label">Description</label>
                            <textarea name="event_desc" id="event_desc" rows="5" class="form-control" required></textarea>
                        </div>
                        <div class="col-md-12">
                            <label for="event_rates" class="form-label">Pricing/Rates</label>
                            <input type="number" class="form-control" id="event_rates" name="event_rates" placeholder="00.00" required>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-success rounded-pill" name="create_event" value="Create">
                </div>
            </div>
        </form>
    </div>
</div>