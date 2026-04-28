<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<!-- Page Header -->
<div class="page-header-bar">
  <div>
    <div class="page-header-title"><i class="fas fa-th-large" style="color:#4caf50;margin-right:8px;"></i>Dashboard Overview</div>
    <div class="page-header-meta">Last updated: <?php echo date('D, d M Y — H:i'); ?></div>
  </div>
  <div style="display:flex;gap:8px;flex-wrap:wrap;">
    <a href="<?php echo URLROOT; ?>/admin/members_add" class="btn-excel-primary"><i class="fas fa-plus"></i> Add Member</a>
    <a href="<?php echo URLROOT; ?>/admin/attendance_mark" class="btn-excel-secondary"><i class="fas fa-check"></i> Attendance</a>
  </div>
</div>

<!-- Stat Cards -->
<div class="stats-grid">
  <div class="stat-card">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;">
      <div style="min-width:0;">
        <div class="stat-label"><i class="fas fa-users"></i>&nbsp; Total Members</div>
        <div class="stat-value"><?php echo $data['stats']->total_members; ?></div>
        <div class="stat-change up"><i class="fas fa-arrow-up"></i> +12% this month</div>
      </div>
      <div class="stat-icon"><i class="fas fa-users"></i></div>
    </div>
  </div>
  <div class="stat-card">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;">
      <div style="min-width:0;">
        <div class="stat-label"><i class="fas fa-id-card"></i>&nbsp; Active Plans</div>
        <div class="stat-value"><?php echo $data['stats']->active_memberships; ?></div>
        <div class="stat-change up"><i class="fas fa-arrow-up"></i> +5% this month</div>
      </div>
      <div class="stat-icon"><i class="fas fa-id-card"></i></div>
    </div>
  </div>
  <div class="stat-card">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;">
      <div style="min-width:0;">
        <div class="stat-label"><i class="fas fa-calendar-check"></i>&nbsp; Today Attendance</div>
        <div class="stat-value"><?php echo $data['stats']->today_attendance; ?></div>
        <div class="stat-change down"><i class="fas fa-arrow-down"></i> -2% vs yesterday</div>
      </div>
      <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
    </div>
  </div>
  <div class="stat-card">
    <div style="display:flex;justify-content:space-between;align-items:flex-start;">
      <div style="min-width:0;">
        <div class="stat-label"><i class="fas fa-dollar-sign"></i>&nbsp; Monthly Revenue</div>
        <div class="stat-value" style="font-size:20px;">$<?php echo number_format($data['stats']->monthly_revenue, 0); ?></div>
        <div class="stat-change up"><i class="fas fa-arrow-up"></i> +18% this month</div>
      </div>
      <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
    </div>
  </div>
</div>

<!-- Main grid -->
<div class="dash-grid">

  <!-- Recent Members Table -->
  <div class="excel-card">
    <div class="excel-card-header">
      <span><i class="fas fa-users" style="margin-right:6px;"></i> Recent Members</span>
      <a href="<?php echo URLROOT; ?>/admin/members" style="color:#a5d6a7;font-size:11px;text-decoration:none;font-weight:600;">VIEW ALL &rsaquo;</a>
    </div>
    <div class="excel-table-scroll">
      <table class="excel-table">
        <thead>
          <tr>
            <th class="row-num-header">#</th>
            <th>Name</th>
            <th>Member ID</th>
            <th>Status</th>
            <th>Joined</th>
          </tr>
        </thead>
        <tbody>
          <?php $rn=1; foreach($data['recent_members'] as $member): ?>
          <tr>
            <td class="row-num"><?php echo $rn++; ?></td>
            <td style="font-weight:600;color:#1b5e20;"><?php echo htmlspecialchars($member->name); ?></td>
            <td style="font-family:monospace;font-size:11px;color:#555;"><?php echo $member->member_id; ?></td>
            <td>
              <?php
                if($member->status=='Active') echo '<span class="badge-active">Active</span>';
                elseif($member->status=='Expired') echo '<span class="badge-expired">Expired</span>';
                else echo '<span class="badge-suspended">'.$member->status.'</span>';
              ?>
            </td>
            <td style="color:#888;font-size:11px;white-space:nowrap;"><?php echo date('d M Y', strtotime($member->created_at)); ?></td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Right panel -->
  <div>
    <!-- Quick Actions -->
    <div class="excel-card">
      <div class="excel-card-header"><i class="fas fa-bolt" style="margin-right:6px;"></i> Quick Actions</div>
      <div style="padding:10px;display:flex;flex-direction:column;gap:7px;">
        <a href="<?php echo URLROOT; ?>/admin/members_add"    class="btn-excel-primary"   style="justify-content:flex-start;"><i class="fas fa-user-plus"></i> Add New Member</a>
        <a href="<?php echo URLROOT; ?>/admin/attendance_mark" class="btn-excel-primary"   style="justify-content:flex-start;background:#388e3c;"><i class="fas fa-check-circle"></i> Mark Attendance</a>
        <a href="<?php echo URLROOT; ?>/admin/trainers_add"   class="btn-excel-secondary" style="justify-content:flex-start;"><i class="fas fa-user-tie"></i> Add Trainer</a>
        <a href="<?php echo URLROOT; ?>/admin/plans_add"      class="btn-excel-secondary" style="justify-content:flex-start;"><i class="fas fa-plus-circle"></i> Add Plan</a>
        <a href="<?php echo URLROOT; ?>/admin/reports"        class="btn-excel-secondary" style="justify-content:flex-start;"><i class="fas fa-chart-bar"></i> View Reports</a>
      </div>
    </div>

    <!-- Today's Classes -->
    <div class="excel-card">
      <div class="excel-card-header"><i class="fas fa-calendar-day" style="margin-right:6px;"></i> Today's Classes</div>
      <div class="excel-table-scroll">
        <table class="excel-table" style="min-width:unset;">
          <thead><tr><th>Class</th><th>Time</th></tr></thead>
          <tbody>
            <tr><td style="font-weight:600;color:#1b5e20;">Cardio Blast</td><td style="font-size:11px;color:#666;white-space:nowrap;">09:00–10:00</td></tr>
            <tr><td style="font-weight:600;color:#1b5e20;">Power Lifting</td><td style="font-size:11px;color:#666;white-space:nowrap;">05:00–06:30</td></tr>
            <tr><td style="font-weight:600;color:#1b5e20;">Yoga Flow</td><td style="font-size:11px;color:#666;white-space:nowrap;">07:00–08:00</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- System Info -->
    <div class="excel-card">
      <div class="excel-card-header"><i class="fas fa-info-circle" style="margin-right:6px;"></i> System Info</div>
      <div style="padding:12px;">
        <table style="width:100%;font-size:11px;border-collapse:collapse;">
          <tr><td style="color:#888;padding:3px 0;width:50%;">PHP Version</td><td style="color:#1b5e20;font-weight:700;"><?php echo phpversion(); ?></td></tr>
          <tr><td style="color:#888;padding:3px 0;">Server Date</td><td style="color:#1b5e20;font-weight:700;"><?php echo date('d M Y'); ?></td></tr>
          <tr><td style="color:#888;padding:3px 0;">Admin User</td><td style="color:#1b5e20;font-weight:700;"><?php echo htmlspecialchars($_SESSION['user_name']); ?></td></tr>
          <tr><td style="color:#888;padding:3px 0;">GMS Version</td><td style="color:#1b5e20;font-weight:700;">2.0.0</td></tr>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
