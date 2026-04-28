<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="page-header-bar">
  <div>
    <div class="page-header-title"><i class="fas fa-users" style="color:#4caf50;margin-right:8px;"></i>Members Management</div>
    <div class="page-header-meta">
      Total: <?php echo $data['total']; ?> records
      &nbsp;|&nbsp; Page <?php echo $data['page']; ?> of <?php echo max(1,$data['totalPages']); ?>
    </div>
  </div>
  <a href="<?php echo URLROOT; ?>/admin/members_add" class="btn-excel-primary">
    <i class="fas fa-user-plus"></i> Add Member
  </a>
</div>

<!-- Search / Filter bar -->
<div class="excel-card" style="margin-bottom:14px;">
  <div style="padding:8px 12px;display:flex;gap:8px;align-items:center;flex-wrap:wrap;background:#f9fdf9;border-bottom:1px solid #c8e6c9;">
    <div style="display:flex;align-items:stretch;flex:1;min-width:160px;">
      <span style="background:#1b5e20;color:#fff;padding:0 10px;font-size:12px;display:flex;align-items:center;border:1px solid #1b5e20;">
        <i class="fas fa-search"></i>
      </span>
      <input type="text" id="memberSearch" placeholder="Search name, email, ID..." onkeyup="filterTable()"
        class="excel-input" style="flex:1;border-left:none;padding:7px 10px;">
    </div>
    <select id="statusFilter" onchange="filterTable()" class="excel-input" style="width:130px;padding:7px 10px;">
      <option value="">All Status</option>
      <option value="active">Active</option>
      <option value="expired">Expired</option>
      <option value="suspended">Suspended</option>
    </select>
    <div style="font-size:11px;color:#888;font-weight:600;white-space:nowrap;align-self:center;">
      Showing <span id="rowCount"><?php echo count($data['members']); ?></span> of <?php echo $data['total']; ?>
    </div>
  </div>
</div>

<!-- Members Table -->
<div class="excel-table-wrap">
  <div class="excel-table-scroll">
    <table class="excel-table" id="membersTable">
      <thead>
        <tr>
          <th class="row-num-header">#</th>
          <th>Full Name</th>
          <th>Member ID</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Status</th>
          <th>Joined</th>
          <th style="text-align:center;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
          $startNum = ($data['page'] - 1) * $data['perPage'] + 1;
          $rn = $startNum;
          foreach($data['members'] as $member):
        ?>
        <tr>
          <td class="row-num"><?php echo $rn++; ?></td>
          <td style="font-weight:700;color:#1b5e20;"><?php echo htmlspecialchars($member->name); ?></td>
          <td style="font-family:monospace;font-size:11px;color:#555;"><?php echo $member->member_id; ?></td>
          <td style="font-size:12px;color:#444;max-width:180px;overflow:hidden;text-overflow:ellipsis;"><?php echo $member->email; ?></td>
          <td style="font-size:12px;color:#666;white-space:nowrap;"><?php echo $member->phone; ?></td>
          <td>
            <?php
              if($member->status=='Active') echo '<span class="badge-active">&#9679; Active</span>';
              elseif($member->status=='Expired') echo '<span class="badge-expired">&#9679; Expired</span>';
              else echo '<span class="badge-suspended">&#9679; '.htmlspecialchars($member->status).'</span>';
            ?>
          </td>
          <td style="font-size:11px;color:#888;white-space:nowrap;"><?php echo date('d M Y', strtotime($member->created_at)); ?></td>
          <td style="text-align:center;white-space:nowrap;">
            <a href="<?php echo URLROOT; ?>/admin/members_edit/<?php echo $member->id; ?>" class="btn-excel-edit">
              <i class="fas fa-edit"></i> Edit
            </a>
            <a href="<?php echo URLROOT; ?>/admin/members_delete/<?php echo $member->id; ?>" class="btn-excel-danger"
               onclick="return confirm('Delete this member?')">
              <i class="fas fa-trash"></i> Del
            </a>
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
      of <?php echo $data['total']; ?> members
    </div>
    <div class="pagination-links">
      <!-- First -->
      <?php if($data['page'] > 1): ?>
        <a href="<?php echo $data['baseUrl']; ?>?page=1" class="page-btn"><i class="fas fa-angle-double-left"></i></a>
        <a href="<?php echo $data['baseUrl']; ?>?page=<?php echo $data['page']-1; ?>" class="page-btn"><i class="fas fa-angle-left"></i> Prev</a>
      <?php else: ?>
        <span class="page-btn disabled"><i class="fas fa-angle-double-left"></i></span>
        <span class="page-btn disabled"><i class="fas fa-angle-left"></i> Prev</span>
      <?php endif; ?>

      <!-- Page numbers (show up to 5 around current) -->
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

      <!-- Next / Last -->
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

<script>
function filterTable(){
  var s = document.getElementById('memberSearch').value.toLowerCase();
  var f = document.getElementById('statusFilter').value.toLowerCase();
  var rows = document.querySelectorAll('#membersTable tbody tr');
  var count = 0;
  rows.forEach(function(row){
    var t = row.textContent.toLowerCase();
    if(t.includes(s) && (f==='' || t.includes(f))){ row.style.display=''; count++; }
    else row.style.display='none';
  });
  document.getElementById('rowCount').textContent = count;
}
</script>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
