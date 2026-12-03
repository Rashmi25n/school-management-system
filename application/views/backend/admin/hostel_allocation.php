<div class="row">
    <div class="col-md-12">
        <div class="panel panel-primary">
            <div class="panel-heading">
                <h3 class="panel-title">Allocate Student to Hostel</h3>
            </div>
            <div class="panel-body">
                <?php echo form_open(base_url() . 'index.php/admin/hostel_allocation/create'); ?>

                <div class="form-group">
                    <label>Student</label>
                    <select name="student_id" class="form-control" required>
                        <option value="">Select Student</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?php echo $student['student_id']; ?>">
                                <?php echo $student['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Hostel Room</label>
                    <select name="room_id" class="form-control" required>
                        <option value="">Select Room</option>
                        <?php foreach ($rooms as $room): ?>
                            <option value="<?php echo $room['id']; ?>">
                                <?php echo $room['room_no']; ?> - Beds: <?php echo $room['no_of_bed']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Allocation Date</label>
                    <input type="date" name="allocation_date" class="form-control"
                           value="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">Allocate Student</button>

                <?php echo form_close(); ?>
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">
                <h3 class="panel-title">Hostel Allocation Records</h3>
            </div>
            <div class="panel-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Hostel</th>
                            <th>Room</th>
                            <th>Allocation Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($allocations)): ?>
                            <?php foreach ($allocations as $allocation): ?>
                                <tr>
                                    <td><?php echo $allocation['student_name']; ?></td>
                                    <td><?php echo $allocation['hostel_name']; ?></td>
                                    <td><?php echo $allocation['room_no']; ?></td>
                                    <td><?php echo $allocation['allocation_date']; ?></td>
                                    <td><?php echo $allocation['status']; ?></td>
                                    <td>
                                        <?php if ($allocation['status'] == 'Active'): ?>
                                            <a class="btn btn-danger btn-sm"
                                               href="<?php echo base_url(); ?>index.php/admin/hostel_allocation/vacate/<?php echo $allocation['id']; ?>"
                                               onclick="return confirm('Vacate this student?');">
                                                Vacate
                                            </a>
                                        <?php else: ?>
                                            Vacated
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No allocation records found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>