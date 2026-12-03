<div class="content-w">
    <div class="os-tabs-w menu-shad">
        <div class="os-tabs-controls">
            <ul class="nav nav-tabs upper">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#room_types">
                        <i class="os-icon picons-thin-icon-thin-0047_home_flat"></i><span>Room Types</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#new">
                        <i class="os-icon picons-thin-icon-thin-0001_compose_write_pencil_new"></i>
                        <span><?php echo !empty($edit_room_type) ? 'Edit Room Type' : 'Add Room Type'; ?></span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="content-i">
        <div class="content-box">
            <div class="tab-content">
                <div class="tab-pane active" id="room_types">
                    <div class="col-lg-12">
                        <div class="element-wrapper">
                            <div class="element-box lined-primary shadow">
                                <h5 class="form-header">Room Types</h5><br>
                                <div class="table-responsive">
                                    <table id="dataTable1" width="100%" class="table table-striped table-lightfont">
                                        <thead>
                                            <tr><th>Room Type</th><th>Description</th><th class="text-center">Options</th></tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($room_types as $room_type): ?>
                                            <tr>
                                                <td><?php echo html_escape($room_type['room_type']); ?></td>
                                                <td><?php echo html_escape($room_type['description']); ?></td>
                                                <td class="row-actions text-center">
                                                    <a href="<?php echo base_url(); ?>admin/room_types/edit/<?php echo (int)$room_type['id']; ?>" title="Edit">
                                                        <i class="picons-thin-icon-thin-0002_write_pencil_new_edit"></i>
                                                    </a>
                                                    <a class="danger" onclick="return confirm('Are you sure you want to delete this room type?')" href="<?php echo base_url(); ?>admin/room_types/delete/<?php echo (int)$room_type['id']; ?>" title="Delete">
                                                        <i class="picons-thin-icon-thin-0056_bin_trash_recycle_delete_garbage_empty"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tab-pane" id="new">
                    <div class="col-lg-12">
                        <div class="element-wrapper">
                            <div class="element-box lined-primary shadow">
                                <?php
                                $editing = !empty($edit_room_type);
                                $action = $editing ? 'admin/room_types/update/' . (int)$edit_room_type['id'] : 'admin/room_types/create/';
                                echo form_open(base_url() . $action);
                                ?>
                                <h5 class="form-header"><?php echo $editing ? 'Edit Room Type' : 'New Room Type'; ?></h5><br>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Room Type</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" name="room_type" type="text" required maxlength="200"
                                            value="<?php echo $editing ? html_escape($edit_room_type['room_type']) : ''; ?>"
                                            placeholder="Enter room type">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Description</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" name="description" rows="4" placeholder="Enter description"><?php echo $editing ? html_escape($edit_room_type['description']) : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="form-buttons-w">
                                    <button class="btn btn-rounded btn-primary" type="submit"><?php echo $editing ? 'Update' : 'Save'; ?></button>
                                    <?php if ($editing): ?>
                                        <a class="btn btn-rounded btn-secondary" href="<?php echo base_url(); ?>admin/room_types/">Cancel</a>
                                    <?php endif; ?>
                                </div>
                                <?php echo form_close(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
