<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="page-header-bar">
  <div style="display:flex;align-items:center;gap:10px;">
    <a href="<?php echo URLROOT; ?>/admin/members" class="btn-excel-secondary" style="padding:6px 11px;"><i class="fas fa-arrow-left"></i></a>
    <div>
      <div class="page-header-title"><i class="fas fa-user-plus" style="color:#4caf50;margin-right:8px;"></i>Add New Member</div>
      <div class="page-header-meta">Fields marked * are required</div>
    </div>
  </div>
</div>

<div style="max-width:860px;">
  <div class="excel-card">
    <div class="excel-card-header"><i class="fas fa-user" style="margin-right:6px;"></i> Member Information</div>
    <form action="<?php echo URLROOT; ?>/admin/members_add" method="POST">
      <div class="form-grid-2">
        <div class="form-cell" style="border-right:none;border-bottom:none;">
          <label class="excel-label">* Full Name</label>
          <input type="text" name="name" class="excel-input" placeholder="John Doe" required>
        </div>
        <div class="form-cell" style="border-bottom:none;">
          <label class="excel-label">Email Address</label>
          <input type="email" name="email" class="excel-input" placeholder="john@example.com">
        </div>
      </div>
      <div class="form-grid-2">
        <div class="form-cell" style="border-right:none;border-bottom:none;">
          <label class="excel-label">Phone Number</label>
          <input type="text" name="phone" class="excel-input" placeholder="+1234567890">
        </div>
        <div class="form-cell" style="border-bottom:none;">
          <label class="excel-label">Date of Birth</label>
          <input type="date" name="dob" class="excel-input">
        </div>
      </div>
      <div class="form-grid-1">
        <div class="form-cell" style="border-bottom:none;">
          <label class="excel-label">Address</label>
          <input type="text" name="address" class="excel-input" placeholder="123 Gym Street, City">
        </div>
      </div>
      <div class="form-grid-1">
        <div class="form-cell">
          <label class="excel-label">Health Notes</label>
          <textarea name="health_notes" rows="3" class="excel-input" placeholder="Any health conditions or goals..." style="height:80px;"></textarea>
        </div>
      </div>
      <div style="padding:12px 14px;background:#f9fdf9;border-top:2px solid #4caf50;display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;">
        <a href="<?php echo URLROOT; ?>/admin/members" class="btn-excel-secondary"><i class="fas fa-times"></i> Cancel</a>
        <button type="submit" class="btn-excel-primary"><i class="fas fa-save"></i> Save Member</button>
      </div>
    </form>
  </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
