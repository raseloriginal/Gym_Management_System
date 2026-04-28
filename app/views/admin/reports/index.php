<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="page-header-bar">
  <div>
    <div class="page-header-title"><i class="fas fa-chart-bar" style="color:#4caf50;margin-right:8px;"></i>Business Reports</div>
    <div class="page-header-meta">Generated: <?php echo date('D, d M Y — H:i'); ?></div>
  </div>
  <button onclick="window.print()" class="btn-excel-secondary"><i class="fas fa-print"></i> Print</button>
</div>

<!-- KPI Strip -->
<div style="display:grid;grid-template-columns:repeat(4,1fr);border:2px solid #4caf50;margin-bottom:18px;">
  <?php
    $rate = ($data['stats']->total_members > 0)
      ? round(($data['stats']->today_attendance / $data['stats']->total_members) * 100, 1)
      : 0;
    $kpis = [
      ['Monthly Revenue',    '$'.number_format($data['stats']->monthly_revenue,2), '+18%'],
      ['Active Memberships', $data['stats']->active_memberships,                   '+5%'],
      ["Today's Attendance", $data['stats']->today_attendance,                     $rate.'% rate'],
      ['Total Members',      $data['stats']->total_members,                        '+12%'],
    ];
    $last = count($kpis)-1;
    foreach($kpis as $i=>$kpi):
  ?>
  <div style="padding:18px 16px;background:<?php echo ($i%2==0)?'#fff':'#f9fdf9'; ?>;<?php echo ($i<$last)?'border-right:1px solid #4caf50;':''; ?>">
    <div style="font-size:9px;font-weight:700;text-transform:uppercase;letter-spacing:1.5px;color:#388e3c;margin-bottom:5px;"><?php echo $kpi[0]; ?></div>
    <div style="font-size:22px;font-weight:800;color:#1b5e20;line-height:1.1;"><?php echo $kpi[1]; ?></div>
    <div style="font-size:10px;color:#888;margin-top:3px;"><?php echo $kpi[2]; ?></div>
  </div>
  <?php endforeach; ?>
</div>

<!-- Two-column report tables -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:18px;">
  <div class="excel-card" style="margin-bottom:0;">
    <div class="excel-card-header"><i class="fas fa-dollar-sign" style="margin-right:6px;"></i> Revenue Breakdown</div>
    <div class="excel-table-scroll">
      <table class="excel-table" style="min-width:unset;">
        <thead><tr><th>Metric</th><th>Value</th><th>Change</th></tr></thead>
        <tbody>
          <tr>
            <td style="font-weight:600;color:#1b5e20;">Monthly Revenue</td>
            <td style="font-weight:800;color:#2e7d32;">$<?php echo number_format($data['stats']->monthly_revenue,2); ?></td>
            <td><span class="badge-active">+18%</span></td>
          </tr>
          <tr>
            <td style="font-weight:600;color:#1b5e20;">Per Member</td>
            <td style="font-weight:800;color:#2e7d32;">
              $<?php echo ($data['stats']->total_members>0) ? number_format($data['stats']->monthly_revenue/$data['stats']->total_members,2) : '0.00'; ?>
            </td>
            <td><span class="badge-active">Stable</span></td>
          </tr>
          <tr>
            <td style="font-weight:600;color:#1b5e20;">Active Plans</td>
            <td style="font-weight:800;color:#2e7d32;"><?php echo $data['stats']->active_memberships; ?></td>
            <td><span class="badge-active">+5%</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="excel-card" style="margin-bottom:0;">
    <div class="excel-card-header"><i class="fas fa-walking" style="margin-right:6px;"></i> Attendance Analysis</div>
    <div class="excel-table-scroll">
      <table class="excel-table" style="min-width:unset;">
        <thead><tr><th>Metric</th><th>Value</th><th>Rate</th></tr></thead>
        <tbody>
          <tr>
            <td style="font-weight:600;color:#1b5e20;">Today Check-ins</td>
            <td style="font-weight:800;color:#2e7d32;"><?php echo $data['stats']->today_attendance; ?></td>
            <td style="font-size:11px;color:#888;"><?php echo $rate; ?>% turnout</td>
          </tr>
          <tr>
            <td style="font-weight:600;color:#1b5e20;">Total Members</td>
            <td style="font-weight:800;color:#2e7d32;"><?php echo $data['stats']->total_members; ?></td>
            <td><span class="badge-active">+12%</span></td>
          </tr>
          <tr>
            <td style="font-weight:600;color:#1b5e20;">Peak Hours</td>
            <td style="font-weight:800;color:#2e7d32;">07:00–10:00</td>
            <td style="font-size:11px;color:#888;">AM session</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>

<!-- Trainer Performance -->
<div class="excel-card">
  <div class="excel-card-header" style="background:#2e7d32;">
    <span><i class="fas fa-user-tie" style="margin-right:6px;"></i> Trainer Performance</span>
    <span style="font-size:10px;color:#a5d6a7;font-weight:400;">Current month</span>
  </div>
  <div style="display:grid;grid-template-columns:repeat(3,1fr);">
    <div style="padding:16px;text-align:center;border-right:1px solid #c8e6c9;">
      <div style="font-size:9px;color:#388e3c;font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Classes Taught</div>
      <div style="font-size:24px;font-weight:800;color:#1b5e20;">142</div>
    </div>
    <div style="padding:16px;text-align:center;border-right:1px solid #c8e6c9;">
      <div style="font-size:9px;color:#388e3c;font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Avg. Class Size</div>
      <div style="font-size:24px;font-weight:800;color:#1b5e20;">18</div>
    </div>
    <div style="padding:16px;text-align:center;">
      <div style="font-size:9px;color:#388e3c;font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Member Rating</div>
      <div style="font-size:24px;font-weight:800;color:#1b5e20;">4.8 &#9733;</div>
    </div>
  </div>
  <div style="padding:10px 14px;background:#f9fdf9;border-top:1px solid #c8e6c9;font-size:11px;color:#888;">
    <i class="fas fa-info-circle" style="color:#4caf50;margin-right:5px;"></i>
    Visit individual trainer profiles for full breakdowns and session-level reporting.
  </div>
</div>

<style>
@media(max-width:800px){ div[style*="grid-template-columns:repeat(4,1fr)"],div[style*="grid-template-columns:1fr 1fr"],div[style*="grid-template-columns:repeat(3,1fr)"]{ grid-template-columns:1fr 1fr!important; } }
@media(max-width:500px){ div[style*="grid-template-columns:1fr 1fr"]{ grid-template-columns:1fr!important; } }
@media print{ #admin-sidebar,#admin-topbar,.btn-excel-secondary,.page-header-bar button{ display:none!important; } #admin-main{ margin-left:0!important; } }
</style>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
