<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="page-header-bar">
  <div>
    <div class="page-header-title"><i class="fas fa-user-tie" style="color:#4caf50;margin-right:8px;"></i>Trainers Management</div>
    <div class="page-header-meta">
      Total: <?php echo $data['total']; ?> trainers
      &nbsp;|&nbsp; Page <?php echo $data['page']; ?> of <?php echo max(1,$data['totalPages']); ?>
    </div>
  </div>
  <a href="<?php echo URLROOT; ?>/admin/trainers_add" class="btn-excel-primary"><i class="fas fa-plus"></i> Add Trainer</a>
</div>

<div class="excel-table-wrap">
  <div class="excel-table-scroll">
    <table class="excel-table">
      <thead>
        <tr>
          <th class="row-num-header">#</th>
          <th>Name</th>
          <th>Specialty</th>
          <th>Email</th>
          <th>Phone</th>
          <th style="text-align:center;">Exp</th>
          <th>Bio</th>
          <th style="text-align:center;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $startNum = ($data['page'] - 1) * $data['perPage'] + 1;
          $rn = $startNum;
          foreach($data['trainers'] as $trainer):
        ?>
        <tr>
          <td class="row-num"><?php echo $rn++; ?></td>
          <td style="font-weight:700;color:#1b5e20;white-space:nowrap;"><?php echo htmlspecialchars($trainer->name); ?></td>
          <td><span class="badge-active"><?php echo htmlspecialchars($trainer->specialty); ?></span></td>
          <td style="font-size:12px;color:#444;"><?php echo $trainer->email; ?></td>
          <td style="font-size:12px;color:#666;white-space:nowrap;"><?php echo $trainer->phone; ?></td>
          <td style="text-align:center;font-weight:700;color:#1b5e20;"><?php echo $trainer->experience_years; ?>yr</td>
          <td style="font-size:11px;color:#888;max-width:180px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo htmlspecialchars($trainer->bio); ?></td>
          <td style="text-align:center;white-space:nowrap;">
            <a href="<?php echo URLROOT; ?>/admin/trainers_edit/<?php echo $trainer->id; ?>" class="btn-excel-edit"><i class="fas fa-edit"></i> Edit</a>
            <a href="<?php echo URLROOT; ?>/admin/trainers_delete/<?php echo $trainer->id; ?>" class="btn-excel-danger" onclick="return confirm('Delete this trainer?')"><i class="fas fa-trash"></i> Del</a>
          </td>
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
      of <?php echo $data['total']; ?> trainers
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
