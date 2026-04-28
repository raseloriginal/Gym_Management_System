<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="page-header-bar">
  <div style="display:flex;align-items:center;gap:10px;">
    <a href="<?php echo URLROOT; ?>/admin/schedules" class="btn-excel-secondary" style="padding:6px 11px;"><i class="fas fa-arrow-left"></i></a>
    <div>
      <div class="page-header-title"><i class="fas fa-plus-circle" style="color:#4caf50;margin-right:8px;"></i>Add New Class</div>
      <div class="page-header-meta">Schedule a new training class</div>
    </div>
  </div>
</div>

<div style="max-width:740px;">
  <div class="excel-card">
    <div class="excel-card-header"><i class="fas fa-clock" style="margin-right:6px;"></i> Class Schedule Configuration</div>
    <form action="<?php echo URLROOT; ?>/admin/schedules_add" method="POST">
      <div class="form-grid-2">
        <div class="form-cell" style="border-right:none;border-bottom:none;">
          <label class="excel-label">* Class Name</label>
          <input type="text" name="name" class="excel-input" placeholder="e.g. Morning Yoga" required>
        </div>
        <div class="form-cell" style="border-bottom:none;">
          <label class="excel-label">* Assign Trainer</label>
          <select name="trainer_id" class="excel-input" required>
            <option value="" disabled selected>— Select Trainer —</option>
            <?php foreach($data['trainers'] as $trainer): ?>
            <option value="<?php echo $trainer->id; ?>"><?php echo htmlspecialchars($trainer->name); ?> (<?php echo htmlspecialchars($trainer->specialty); ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="form-grid-2">
        <div class="form-cell" style="border-right:none;border-bottom:none;">
          <label class="excel-label">* Day of Week</label>
          <select name="day" class="excel-input" required>
            <?php foreach(['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $d): ?>
            <option value="<?php echo $d; ?>"><?php echo $d; ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-cell" style="border-bottom:none;">
          <label class="excel-label">* Capacity (Members)</label>
          <input type="number" name="capacity" value="20" class="excel-input" min="1" required>
        </div>
      </div>
      <div class="form-grid-2">
        <div class="form-cell" style="border-right:none;">
          <label class="excel-label">* Start Time</label>
          <input type="time" name="start_time" class="excel-input" required>
        </div>
        <div class="form-cell">
          <label class="excel-label">* End Time</label>
          <input type="time" name="end_time" class="excel-input" required>
        </div>
      </div>
      <div style="padding:12px 14px;background:#f9fdf9;border-top:2px solid #4caf50;display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;">
        <a href="<?php echo URLROOT; ?>/admin/schedules" class="btn-excel-secondary"><i class="fas fa-times"></i> Cancel</a>
        <button type="submit" class="btn-excel-primary"><i class="fas fa-save"></i> Create Schedule</button>
      </div>
    </form>
  </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
