<!-- Delete Modal -->
<div class="modal fade" id="removeAnnouncement<?= $id; ?>" tabindex="-1" aria-labelledby="branchModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fs-5" id="branchModalTitle">Delete this record?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="actions/announcements_actions.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" id="data_id" name="data_id" value="<?= $row['id']; ?>" required />
                    <h4 class="text-danger">Are you sure you want to remove this user?</h4>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="remove_announcement" class="btn btn-danger">Delete</button>
                </div>
            </form>
        </div>
    </div>
</div>