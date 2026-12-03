<div class="content-w">
    <div class="os-tabs-w menu-shad">
        <div class="os-tabs-controls">
            <ul class="nav nav-tabs upper">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="tab" href="#hostels">
                        <i class="os-icon picons-thin-icon-thin-0047_home_flat"></i><span>Hostels</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="tab" href="#new">
                        <i class="os-icon picons-thin-icon-thin-0001_compose_write_pencil_new"></i>
                        <span><?php echo !empty($edit_hostel) ? 'Edit Hostel' : 'Add Hostel'; ?></span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="content-i">
        <div class="content-box">
            <div class="tab-content">
                <div class="tab-pane active" id="hostels">
                    <div class="col-lg-12">
                        <div class="element-wrapper">
                            <div class="element-box lined-primary shadow">
                                <h5 class="form-header">Hostel Management</h5><br>
                                <div class="table-responsive">
                                    <table id="dataTable1" width="100%" class="table table-striped table-lightfont">
                                        <thead>
                                            <tr>
                                                <th>Hostel Name</th><th>Type</th><th>Address</th>
                                                <th>Intake</th><th>Status</th><th class="text-center">Options</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($hostels as $hostel): ?>
                                            <tr>
                                                <td><?php echo html_escape($hostel['hostel_name']); ?></td>
                                                <td><?php echo html_escape($hostel['type']); ?></td>
                                                <td><?php echo html_escape($hostel['address']); ?></td>
                                                <td><?php echo html_escape($hostel['intake']); ?></td>
                                                <td><?php echo ((int)$hostel['is_active'] === 1) ? 'Active' : 'Inactive'; ?></td>
                                                <td class="row-actions text-center">
                                                    <a href="<?php echo base_url(); ?>admin/hostel/edit/<?php echo (int)$hostel['id']; ?>" title="Edit"><i class="picons-thin-icon-thin-0002_write_pencil_new_edit"></i></a>
                                                    <a class="danger" onclick="return confirm('Are you sure you want to delete this hostel?')" href="<?php echo base_url(); ?>admin/hostel/delete/<?php echo (int)$hostel['id']; ?>" title="Delete"><i class="picons-thin-icon-thin-0056_bin_trash_recycle_delete_garbage_empty"></i></a>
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
                                    $editing = !empty($edit_hostel);
                                    $action = $editing ? 'admin/hostel/update/'.$edit_hostel['id'] : 'admin/hostel/create/';
                                    echo form_open(base_url().$action);
                                ?>
                                <h5 class="form-header"><?php echo $editing ? 'Edit Hostel' : 'New Hostel'; ?></h5><br>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Hostel Name</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" name="hostel_name" type="text" required maxlength="100" value="<?php echo $editing ? html_escape($edit_hostel['hostel_name']) : ''; ?>" placeholder="Enter hostel name">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Hostel Type</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" name="type" type="text" maxlength="50" value="<?php echo $editing ? html_escape($edit_hostel['type']) : ''; ?>" placeholder="e.g. Boys / Girls">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Address</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" name="address" rows="2" placeholder="Enter address"><?php echo $editing ? html_escape($edit_hostel['address']) : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Student Capacity</label>
                                    <div class="col-sm-9">
                                        <input class="form-control" name="intake" type="number" min="1" value="<?php echo $editing ? html_escape($edit_hostel['intake']) : ''; ?>" placeholder="Enter capacity">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Description</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" name="description" rows="3" placeholder="Enter description"><?php echo $editing ? html_escape($edit_hostel['description']) : ''; ?></textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Status</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="is_active">
                                            <option value="1" <?php echo (!$editing || (int)$edit_hostel['is_active'] === 1) ? 'selected' : ''; ?>>Active</option>
                                            <option value="0" <?php echo ($editing && (int)$edit_hostel['is_active'] === 0) ? 'selected' : ''; ?>>Inactive</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-buttons-w">
                                    <button class="btn btn-rounded btn-primary" type="submit"><?php echo $editing ? 'Update' : 'Save'; ?></button>
                                    <?php if ($editing): ?><a class="btn btn-rounded btn-secondary" href="<?php echo base_url(); ?>admin/hostel/">Cancel</a><?php endif; ?>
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
