<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="page-header-bar">
  <div style="display:flex;align-items:center;gap:10px;">
    <a href="<?php echo URLROOT; ?>/admin/plans" class="btn-excel-secondary" style="padding:6px 11px;"><i class="fas fa-arrow-left"></i></a>
    <div>
      <div class="page-header-title"><i class="fas fa-edit" style="color:#4caf50;margin-right:8px;"></i>Edit Plan</div>
      <div class="page-header-meta">Editing: <?php echo htmlspecialchars($data['plan']->name); ?></div>
    </div>
  </div>
</div>

<div style="max-width:680px;">
  <div class="excel-card">
    <div class="excel-card-header"><i class="fas fa-list-alt" style="margin-right:6px;"></i> Plan Configuration</div>
    <form action="<?php echo URLROOT; ?>/admin/plans_edit/<?php echo $data['plan']->id; ?>" method="POST">
      <div class="form-grid-2">
        <div class="form-cell" style="border-right:none;border-bottom:none;">
          <label class="excel-label">* Plan Name</label>
          <input type="text" name="name" value="<?php echo htmlspecialchars($data['plan']->name); ?>" class="excel-input" required>
        </div>
        <div class="form-cell" style="border-bottom:none;">
          <label class="excel-label">* Amount (USD)</label>
          <div style="display:flex;">
            <span style="background:#1b5e20;color:#fff;padding:0 10px;font-size:13px;font-weight:700;display:flex;align-items:center;border:1px solid #1b5e20;flex-shrink:0;">$</span>
            <input type="number" step="0.01" name="amount" class="excel-input" value="<?php echo $data['plan']->amount; ?>" required style="border-left:none;">
          </div>
        </div>
      </div>
      <div class="form-grid-2">
        <div class="form-cell" style="border-right:none;border-bottom:none;">
          <label class="excel-label">* Duration (Months)</label>
          <input type="number" name="duration_months" value="<?php echo $data['plan']->duration_months; ?>" class="excel-input" min="1" required>
        </div>
        <div class="form-cell" style="border-bottom:none;">
          <label class="excel-label">Plan ID (Read-only)</label>
          <input type="text" value="#<?php echo $data['plan']->id; ?>" class="excel-input" disabled>
        </div>
      </div>
      <div class="form-grid-1">
        <div class="form-cell">
          <label class="excel-label">Description</label>
          <textarea name="description" rows="3" class="excel-input" style="height:80px;"><?php echo htmlspecialchars($data['plan']->description); ?></textarea>
        </div>
      </div>
      <div style="padding:12px 14px;background:#f9fdf9;border-top:2px solid #4caf50;display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;">
        <a href="<?php echo URLROOT; ?>/admin/plans" class="btn-excel-secondary"><i class="fas fa-times"></i> Cancel</a>
        <button type="submit" class="btn-excel-primary"><i class="fas fa-save"></i> Update Plan</button>
      </div>
    </form>
  </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
