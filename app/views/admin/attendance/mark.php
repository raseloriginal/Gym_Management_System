<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="page-header-bar">
  <div style="display:flex;align-items:center;gap:10px;">
    <a href="<?php echo URLROOT; ?>/admin/attendance" class="btn-excel-secondary" style="padding:6px 11px;"><i class="fas fa-arrow-left"></i></a>
    <div>
      <div class="page-header-title"><i class="fas fa-id-badge" style="color:#4caf50;margin-right:8px;"></i>Mark Attendance</div>
      <div class="page-header-meta">Check-in a member by their Member ID</div>
    </div>
  </div>
</div>

<div style="max-width:500px;margin:0 auto;">

  <!-- Check-in Form -->
  <div class="excel-card">
    <div class="excel-card-header" style="justify-content:center;gap:0;">
      <i class="fas fa-id-badge" style="margin-right:6px;"></i> Member Check-in Station
    </div>
    <div style="padding:28px 24px;text-align:center;">
      <div style="width:72px;height:72px;background:#e8f5e9;border:2px solid #4caf50;display:flex;align-items:center;justify-content:center;margin:0 auto 18px;font-size:28px;color:#2e7d32;">
        <i class="fas fa-qrcode"></i>
      </div>
      <div style="font-size:13px;font-weight:700;color:#1b5e20;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px;">Enter Member ID</div>
      <div style="font-size:12px;color:#888;margin-bottom:20px;">Scan QR code or type Member ID to check in.</div>

      <form action="<?php echo URLROOT; ?>/admin/attendance_mark" method="POST">
        <div style="margin-bottom:14px;">
          <input type="text" name="member_id" class="excel-input"
            placeholder="PG-XXXX"
            required autofocus
            style="text-align:center;font-size:20px;font-weight:800;letter-spacing:5px;padding:14px;font-family:monospace;color:#1b5e20;">
        </div>
        <button type="submit" class="btn-excel-primary" style="width:100%;justify-content:center;padding:12px;font-size:13px;">
          <i class="fas fa-check-circle" style="font-size:15px;"></i>&nbsp; Check In Member
        </button>
      </form>

      <div style="margin-top:20px;padding-top:16px;border-top:1px solid #c8e6c9;font-size:11px;color:#aaa;">
        <i class="fas fa-info-circle" style="color:#4caf50;margin-right:4px;"></i>
        Tip: Use a USB barcode/QR scanner for faster check-ins.
      </div>
    </div>
  </div>

  <!-- Today's Summary -->
  <div class="excel-card">
    <div class="excel-card-header"><i class="fas fa-chart-bar" style="margin-right:6px;"></i> Today's Summary</div>
    <div style="display:grid;grid-template-columns:1fr 1fr;">
      <div style="padding:18px;text-align:center;border-right:1px solid #c8e6c9;">
        <div style="font-size:10px;color:#388e3c;font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Today's Check-ins</div>
        <div style="font-size:30px;font-weight:800;color:#1b5e20;"><?php echo isset($data['today_count']) ? $data['today_count'] : '0'; ?></div>
      </div>
      <div style="padding:18px;text-align:center;">
        <div style="font-size:10px;color:#388e3c;font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px;">Date</div>
        <div style="font-size:12px;font-weight:700;color:#1b5e20;line-height:1.6;"><?php echo date('D'); ?><br><?php echo date('d M Y'); ?></div>
      </div>
    </div>
  </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
