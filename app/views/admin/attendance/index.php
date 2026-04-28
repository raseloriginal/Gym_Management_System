<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="page-header-bar">
  <div>
    <div class="page-header-title"><i class="fas fa-calendar-check" style="color:#4caf50;margin-right:8px;"></i>Attendance Log</div>
    <div class="page-header-meta">
      Total records: <?php echo $data['total']; ?>
      &nbsp;|&nbsp; Page <?php echo $data['page']; ?> of <?php echo max(1,$data['totalPages']); ?>
    </div>
  </div>
  <a href="<?php echo URLROOT; ?>/admin/attendance_mark" class="btn-excel-primary">
    <i class="fas fa-id-badge"></i> Mark Attendance
  </a>
</div>

<?php if(function_exists('flash')) flash('attendance_message'); ?>

<div class="excel-table-wrap">
  <div class="excel-table-scroll">
    <table class="excel-table">
      <thead>
        <tr>
          <th class="row-num-header">#</th>
          <th>Member Name</th>
          <th>Member ID</th>
          <th>Date</th>
          <th>Check-in Time</th>
          <th style="text-align:center;">Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if(empty($data['attendance'])): ?>
        <tr>
          <td colspan="6" style="text-align:center;padding:40px 20px;color:#888;font-size:13px;">
            <i class="fas fa-calendar-times" style="font-size:28px;color:#c8e6c9;display:block;margin-bottom:10px;"></i>
            No attendance records found.
          </td>
        </tr>
        <?php endif; ?>
        <?php
          $startNum = ($data['page'] - 1) * $data['perPage'] + 1;
          $rn = $startNum;
          foreach($data['attendance'] as $row):
        ?>
        <tr>
          <td class="row-num"><?php echo $rn++; ?></td>
          <td style="font-weight:700;color:#1b5e20;"><?php echo htmlspecialchars($row->name); ?></td>
          <td style="font-family:monospace;font-size:11px;color:#555;"><?php echo $row->member_id; ?></td>
          <td style="font-size:12px;color:#444;white-space:nowrap;"><?php echo date('d M Y', strtotime($row->date)); ?></td>
          <td>
            <span style="background:#e8f5e9;color:#1b5e20;border:1px solid #4caf50;padding:2px 9px;font-size:11px;font-weight:700;font-family:monospace;display:inline-block;">
              <i class="fas fa-clock" style="font-size:10px;margin-right:3px;"></i>
              <?php echo date('h:i A', strtotime($row->time_in)); ?>
            </span>
          </td>
          <td style="text-align:center;"><span class="badge-active">&#9679; Present</span></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination Bar -->
  <?php if($data['totalPages'] > 1): ?>
  <div class="pagination-bar">
    <div class="pagination-info">
      Showing rows <?php echo ($data['page']-1)*$data['perPage']+1; ?>–<?php echo min($data['page']*$data['perPage'], $data['total']); ?>
      of <?php echo $data['total']; ?> records
    </div>
    <div class="pagination-links">
      <?php if($data['page'] > 1): ?>
        <a href="<?php echo $data['baseUrl']; ?>?page=1" class="page-btn"><i class="fas fa-angle-double-left"></i></a>
        <a href="<?php echo $data['baseUrl']; ?>?page=<?php echo $data['page']-1; ?>" class="page-btn"><i class="fas fa-angle-left"></i> Prev</a>
      <?php else: ?>
        <span class="page-btn disabled"><i class="fas fa-angle-double-left"></i></span>
        <span class="page-btn disabled"><i class="fas fa-angle-left"></i> Prev</span>
      <?php endif; ?>
      <?php
        $range = 2;
        $start = max(1, $data['page'] - $range);
        $end   = min($data['totalPages'], $data['page'] + $range);
        if($start > 1) echo '<span class="page-btn disabled">…</span>';
        for($p = $start; $p <= $end; $p++):
      ?>
        <a href="<?php echo $data['baseUrl']; ?>?page=<?php echo $p; ?>"
           class="page-btn<?php echo ($p == $data['page']) ? ' active' : ''; ?>">
          <?php echo $p; ?>
        </a>
      <?php endfor;
        if($end < $data['totalPages']) echo '<span class="page-btn disabled">…</span>';
      ?>
      <?php if($data['page'] < $data['totalPages']): ?>
        <a href="<?php echo $data['baseUrl']; ?>?page=<?php echo $data['page']+1; ?>" class="page-btn">Next <i class="fas fa-angle-right"></i></a>
        <a href="<?php echo $data['baseUrl']; ?>?page=<?php echo $data['totalPages']; ?>" class="page-btn"><i class="fas fa-angle-double-right"></i></a>
      <?php else: ?>
        <span class="page-btn disabled">Next <i class="fas fa-angle-right"></i></span>
        <span class="page-btn disabled"><i class="fas fa-angle-double-right"></i></span>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
