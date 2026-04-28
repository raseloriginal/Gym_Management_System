<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="page-header-bar">
  <div style="display:flex;align-items:center;gap:10px;">
    <a href="<?php echo URLROOT; ?>/admin/members" class="btn-excel-secondary" style="padding:6px 11px;"><i class="fas fa-arrow-left"></i></a>
    <div>
      <div class="page-header-title"><i class="fas fa-user-edit" style="color:#4caf50;margin-right:8px;"></i>Edit Member</div>
      <div class="page-header-meta">ID: <?php echo $data['member']->member_id; ?> — <?php echo htmlspecialchars($data['member']->name); ?></div>
    </div>
  </div>
</div>

<div style="max-width:860px;">
  <div class="excel-card">
    <div class="excel-card-header"><i class="fas fa-user-edit" style="margin-right:6px;"></i> Edit Member Record</div>
    <form action="<?php echo URLROOT; ?>/admin/members_edit/<?php echo $data['member']->id; ?>" method="POST">
      <div class="form-grid-2">
        <div class="form-cell" style="border-right:none;border-bottom:none;">
          <label class="excel-label">* Full Name</label>
          <input type="text" name="name" value="<?php echo htmlspecialchars($data['member']->name); ?>" class="excel-input" required>
        </div>
        <div class="form-cell" style="border-bottom:none;">
          <label class="excel-label">Email Address</label>
          <input type="email" name="email" value="<?php echo $data['member']->email; ?>" class="excel-input">
        </div>
      </div>
      <div class="form-grid-2">
        <div class="form-cell" style="border-right:none;border-bottom:none;">
          <label class="excel-label">Phone Number</label>
          <input type="text" name="phone" value="<?php echo $data['member']->phone; ?>" class="excel-input">
        </div>
        <div class="form-cell" style="border-bottom:none;">
          <label class="excel-label">Date of Birth</label>
          <input type="date" name="dob" value="<?php echo $data['member']->dob; ?>" class="excel-input">
        </div>
      </div>
      <div class="form-grid-2">
        <div class="form-cell" style="border-right:none;border-bottom:none;">
          <label class="excel-label">Status</label>
          <select name="status" class="excel-input">
            <option value="Active"    <?php echo ($data['member']->status=='Active')    ? 'selected' : ''; ?>>Active</option>
            <option value="Expired"   <?php echo ($data['member']->status=='Expired')   ? 'selected' : ''; ?>>Expired</option>
            <option value="Suspended" <?php echo ($data['member']->status=='Suspended') ? 'selected' : ''; ?>>Suspended</option>
          </select>
        </div>
        <div class="form-cell" style="border-bottom:none;">
          <label class="excel-label">Member ID (Read-only)</label>
          <input type="text" value="<?php echo $data['member']->member_id; ?>" class="excel-input" disabled>
        </div>
      </div>
      <div class="form-grid-1">
        <div class="form-cell" style="border-bottom:none;">
          <label class="excel-label">Address</label>
          <input type="text" name="address" value="<?php echo htmlspecialchars($data['member']->address); ?>" class="excel-input">
        </div>
      </div>
      <div class="form-grid-1">
        <div class="form-cell">
          <label class="excel-label">Health Notes</label>
          <textarea name="health_notes" rows="3" class="excel-input" style="height:80px;"><?php echo htmlspecialchars($data['member']->health_notes); ?></textarea>
        </div>
      </div>
      <div style="padding:12px 14px;background:#f9fdf9;border-top:2px solid #4caf50;display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;">
        <a href="<?php echo URLROOT; ?>/admin/members" class="btn-excel-secondary"><i class="fas fa-times"></i> Cancel</a>
        <button type="submit" class="btn-excel-primary"><i class="fas fa-save"></i> Update Member</button>
      </div>
    </form>
  </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
