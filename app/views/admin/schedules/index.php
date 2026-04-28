<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="page-header-bar">
  <div>
    <div class="page-header-title"><i class="fas fa-clock" style="color:#4caf50;margin-right:8px;"></i>Class Schedules</div>
    <div class="page-header-meta">Total: <?php echo count($data['schedules']); ?> classes scheduled</div>
  </div>
  <a href="<?php echo URLROOT; ?>/admin/schedules_add" class="btn-excel-primary"><i class="fas fa-plus"></i> Add Class</a>
</div>

<div class="excel-table-wrap">
  <div class="excel-table-scroll">
    <table class="excel-table">
      <thead>
        <tr>
          <th class="row-num-header">#</th>
          <th>Class Name</th>
          <th>Trainer</th>
          <th>Day</th>
          <th>Start</th>
          <th>End</th>
          <th style="text-align:center;">Capacity</th>
          <th style="text-align:center;">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($data['schedules'])): ?>
        <tr>
          <td colspan="8" style="text-align:center;padding:40px 20px;color:#888;font-size:13px;">
            <i class="fas fa-calendar-times" style="font-size:28px;color:#c8e6c9;display:block;margin-bottom:10px;"></i>
            No classes scheduled yet.
          </td>
        </tr>
        <?php endif; ?>
        <?php $rn=1; foreach($data['schedules'] as $schedule): ?>
        <tr>
          <td class="row-num"><?php echo $rn++; ?></td>
          <td style="font-weight:700;color:#1b5e20;"><?php echo htmlspecialchars($schedule->name); ?></td>
          <td style="font-size:12px;color:#444;"><?php echo htmlspecialchars($schedule->trainer_name); ?></td>
          <td><span class="badge-active"><?php echo htmlspecialchars($schedule->day); ?></span></td>
          <td style="font-family:monospace;font-size:12px;color:#444;white-space:nowrap;"><?php echo date('h:i A', strtotime($schedule->start_time)); ?></td>
          <td style="font-family:monospace;font-size:12px;color:#444;white-space:nowrap;"><?php echo date('h:i A', strtotime($schedule->end_time)); ?></td>
          <td style="text-align:center;font-weight:700;color:#1b5e20;"><?php echo $schedule->capacity; ?></td>
          <td style="text-align:center;">
            <a href="<?php echo URLROOT; ?>/admin/schedules_delete/<?php echo $schedule->id; ?>" class="btn-excel-danger" onclick="return confirm('Delete this schedule?')">
              <i class="fas fa-trash"></i> Del
            </a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
