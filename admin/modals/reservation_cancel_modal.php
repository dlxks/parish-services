<!-- Reservation Modal -->
<div class="modal fade" id="cancelReservationModal<?= $id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <form action="actions/cancel_request_action.php" method="POST" enctype="multipart/form-data">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Cancel Reservation: <?= $row['transaction_id']; ?></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="eventName" class="form-label">Service</label>
                            <div class="form-group input-group">
                                <span class="input-group-text"> <i class="bi bi-info-square"></i> </span>
                                <input type="text" class="form-control d-none" id="data_id" name="data_id" value="<?= $id; ?>" required readonly>
                                <input type="text" class="form-control d-none" id="transaction_id" name="transaction_id" value="<?= $row['transaction_id']; ?>" required readonly>
                                <input type="text" class="form-control text-secondary" id="eventName" name="eventName" value="<?= $row['event_name']; ?>" required readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="toPay" class="form-label">To Pay (Php)</label>
                            <div class="form-group input-group">
                                <span class="input-group-text"> <i class="bi bi-cash"></i> </span>
                                <input type="number" class="form-control text-secondary" id="toPay" name="toPay" value="<?= $row['price']; ?>" required readonly>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="eventDate" class="form-label">Desired Schedule Date</label>
                            <div class="form-group input-group">
                                <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
                                <input type="date" class="form-control text-secondary" id="eventDate" name="eventDate" value="<?= $formattedDate; ?>" required readonly>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="startTime" class="form-label">Start Time</label>
                            <div class="form-group input-group">
                                <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
                                <input type="time" class="form-control text-secondary" id="startTime" name="startTime" value="<?= $row['start_time']; ?>" required readonly>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label for="endTime" class="form-label">End Time</label>
                            <div class="form-group input-group">
                                <span class="input-group-text"> <i class="bi bi-calendar"></i> </span>
                                <input type="time" class="form-control text-secondary" id="endTime" name="endTime" value="<?= $row['end_time']; ?>" required readonly>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label for="reservationInfo" class="form-label">Reservation Additional Information</label>
                            <div class="form-group input-group">
                                <span class="input-group-text"> <i class="bi bi-info-circle"></i> </span>
                                <textarea name="reservationInfo" id="reservationInfo" class="form-control text-secondary" required readonly><?= $row['additional_info']; ?></textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <h5>Client Information</h5>
                        </div>

                        <div class="col-md-12">
                            <label for="clientName" class="form-label">Requestor Name</label>
                            <div class="form-group input-group">
                                <span class="input-group-text"> <i class="bi bi-person-circle"></i> </span>
                                <input type="text" class="form-control text-secondary" id="clientName" name="clientName" value="<?= $row['client_name']; ?>" required readonly>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="clientPhone" class="form-label">Contact Number</label>
                            <div class="form-group input-group">
                                <span class="input-group-text"> <i class="bi bi-telephone"></i> </span>
                                <input type="text" class="form-control text-secondary" id="clientPhone" name="clientPhone" value="<?= $row['phone_number']; ?>" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label for="clientEmail" class="form-label">Email <span class="text-secondary">(optional)</span></label>
                            <div class="form-group input-group">
                                <span class="input-group-text"> <i class="bi bi-envelope-at"></i> </span>
                                <input type="text" class="form-control text-secondary" id="clientEmail" name="clientEmail" value="<?= $row['email']; ?>" readonly>
                            </div>
                        </div>

                        <div class="col-md-12">
                            <label for="clientAddress" class="form-label">Address</label>
                            <div class="form-group input-group">
                                <span class="input-group-text"> <i class="bi bi-geo-alt"></i> </span>
                                <textarea name="clientAddress" id="clientAddress" class="form-control text-secondary" rows="5" required readonly><?= $row['address']; ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Close</button>
                    <input type="submit" class="btn btn-danger rounded-pill" name="cancel_reservation" value="Confirm Cancellation">
                </div>
            </div>
        </form>
    </div>
</div>