<div class="content-w">
    <div class="os-tabs-w menu-shad"><div class="os-tabs-controls"><ul class="nav nav-tabs upper">
        <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#rooms"><span>Hostel Rooms</span></a></li>
        <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#new"><span><?php echo !empty($edit_hostel_room) ? 'Edit Room' : 'Add Room'; ?></span></a></li>
    </ul></div></div>
    <div class="content-i"><div class="content-box"><div class="tab-content">
        <div class="tab-pane active" id="rooms"><div class="col-lg-12"><div class="element-wrapper"><div class="element-box lined-primary shadow">
            <h5 class="form-header">Hostel Rooms Management</h5><br>
            <div class="table-responsive"><table id="dataTable1" width="100%" class="table table-striped table-lightfont">
                <thead><tr><th>Hostel</th><th>Room No.</th><th>Room Type</th><th>Beds</th><th>Cost per Bed</th><th>Title</th><th>Options</th></tr></thead>
                <tbody><?php foreach ($hostel_rooms as $room): ?><tr>
                    <td><?php echo html_escape($room['hostel_name']); ?></td>
                    <td><?php echo html_escape($room['room_no']); ?></td>
                    <td><?php echo html_escape($room['room_type']); ?></td>
                    <td><?php echo (int)$room['no_of_bed']; ?></td>
                    <td><?php echo html_escape($room['cost_per_bed']); ?></td>
                    <td><?php echo html_escape($room['title']); ?></td>
                    <td class="row-actions">
                        <a href="<?php echo base_url(); ?>admin/hostel_rooms/edit/<?php echo (int)$room['id']; ?>" title="Edit"><i class="picons-thin-icon-thin-0002_write_pencil_new_edit"></i></a>
                        <a class="danger" onclick="return confirm('Delete this room?')" href="<?php echo base_url(); ?>admin/hostel_rooms/delete/<?php echo (int)$room['id']; ?>" title="Delete"><i class="picons-thin-icon-thin-0056_bin_trash_recycle_delete_garbage_empty"></i></a>
                    </td>
                </tr><?php endforeach; ?></tbody>
            </table></div>
        </div></div></div></div>
        <div class="tab-pane" id="new"><div class="col-lg-12"><div class="element-wrapper"><div class="element-box lined-primary shadow">
            <?php $editing = !empty($edit_hostel_room); $action = $editing ? 'admin/hostel_rooms/update/'.$edit_hostel_room['id'] : 'admin/hostel_rooms/create/'; echo form_open(base_url().$action); ?>
            <h5 class="form-header"><?php echo $editing ? 'Edit Hostel Room' : 'Add Hostel Room'; ?></h5><br>
            <div class="form-group row"><label class="col-sm-3 col-form-label">Hostel</label><div class="col-sm-9"><select class="form-control" name="hostel_id" required><option value="">Select Hostel</option>
                <?php foreach ($hostels as $hostel): ?><option value="<?php echo (int)$hostel['id']; ?>" <?php echo ($editing && (int)$edit_hostel_room['hostel_id']===(int)$hostel['id']) ? 'selected' : ''; ?>><?php echo html_escape($hostel['hostel_name']); ?></option><?php endforeach; ?>
            </select></div></div>
            <div class="form-group row"><label class="col-sm-3 col-form-label">Room Type</label><div class="col-sm-9"><select class="form-control" name="room_type_id" required><option value="">Select Room Type</option>
                <?php foreach ($room_types as $type): ?><option value="<?php echo (int)$type['id']; ?>" <?php echo ($editing && (int)$edit_hostel_room['room_type_id']===(int)$type['id']) ? 'selected' : ''; ?>><?php echo html_escape($type['room_type']); ?></option><?php endforeach; ?>
            </select></div></div>
            <div class="form-group row"><label class="col-sm-3 col-form-label">Room Number</label><div class="col-sm-9"><input class="form-control" name="room_no" required maxlength="200" value="<?php echo $editing ? html_escape($edit_hostel_room['room_no']) : ''; ?>"></div></div>
            <div class="form-group row"><label class="col-sm-3 col-form-label">Number of Beds</label><div class="col-sm-9"><input class="form-control" type="number" name="no_of_bed" min="1" required value="<?php echo $editing ? (int)$edit_hostel_room['no_of_bed'] : '1'; ?>"></div></div>
            <div class="form-group row"><label class="col-sm-3 col-form-label">Cost per Bed</label><div class="col-sm-9"><input class="form-control" type="number" name="cost_per_bed" min="0" step="0.01" required value="<?php echo $editing ? html_escape($edit_hostel_room['cost_per_bed']) : '0.00'; ?>"></div></div>
            <div class="form-group row"><label class="col-sm-3 col-form-label">Title</label><div class="col-sm-9"><input class="form-control" name="title" maxlength="200" value="<?php echo $editing ? html_escape($edit_hostel_room['title']) : ''; ?>" placeholder="Optional"></div></div>
            <div class="form-group row"><label class="col-sm-3 col-form-label">Description</label><div class="col-sm-9"><textarea class="form-control" name="description" rows="3"><?php echo $editing ? html_escape($edit_hostel_room['description']) : ''; ?></textarea></div></div>
            <div class="form-buttons-w"><button class="btn btn-rounded btn-primary" type="submit"><?php echo $editing ? 'Update' : 'Save'; ?></button>
                <?php if ($editing): ?><a class="btn btn-rounded btn-secondary" href="<?php echo base_url(); ?>admin/hostel_rooms/">Cancel</a><?php endif; ?>
            </div><?php echo form_close(); ?>
        </div></div></div></div>
    </div></div></div>
</div>
