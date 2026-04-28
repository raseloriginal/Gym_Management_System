<?php require APPROOT . '/views/inc/admin_header.php'; ?>

<div class="page-header-bar">
  <div>
    <div class="page-header-title"><i class="fas fa-list-alt" style="color:#4caf50;margin-right:8px;"></i>Membership Plans</div>
    <div class="page-header-meta">Total: <?php echo count($data['plans']); ?> plans configured</div>
  </div>
  <a href="<?php echo URLROOT; ?>/admin/plans_add" class="btn-excel-primary"><i class="fas fa-plus"></i> Add Plan</a>
</div>

<div class="excel-table-wrap">
  <div class="excel-table-scroll">
    <table class="excel-table">
      <thead>
        <tr>
          <th class="row-num-header">#</th>
          <th>Plan Name</th>
          <th>Amount (USD)</th>
          <th style="text-align:center;">Duration</th>
          <th>Description</th>
          <th>Created</th>
          <th style="text-align:center;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php $rn=1; foreach($data['plans'] as $plan): ?>
        <tr>
          <td class="row-num"><?php echo $rn++; ?></td>
          <td style="font-weight:700;color:#1b5e20;"><?php echo htmlspecialchars($plan->name); ?></td>
          <td style="font-weight:800;color:#2e7d32;font-size:14px;">$<?php echo number_format($plan->amount, 2); ?></td>
          <td style="text-align:center;">
            <span class="badge-active"><?php echo $plan->duration_months; ?> MO</span>
          </td>
          <td style="font-size:12px;color:#666;max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?php echo htmlspecialchars($plan->description); ?></td>
          <td style="font-size:11px;color:#888;white-space:nowrap;"><?php echo date('d M Y', strtotime($plan->created_at)); ?></td>
          <td style="text-align:center;white-space:nowrap;">
            <a href="<?php echo URLROOT; ?>/admin/plans_edit/<?php echo $plan->id; ?>" class="btn-excel-edit"><i class="fas fa-edit"></i> Edit</a>
            <a href="<?php echo URLROOT; ?>/admin/plans_delete/<?php echo $plan->id; ?>" class="btn-excel-danger" onclick="return confirm('Delete this plan?')"><i class="fas fa-trash"></i> Del</a>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="2" style="padding:9px 13px;font-weight:700;color:#1b5e20;font-size:12px;">TOTAL PLANS: <?php echo count($data['plans']); ?></td>
          <td style="padding:9px 13px;font-weight:800;color:#2e7d32;font-size:13px;">
            $<?php echo number_format(array_sum(array_column(array_map('get_object_vars', $data['plans']), 'amount')), 2); ?>
          </td>
          <td colspan="4" style="padding:9px 13px;color:#888;font-size:11px;">Combined value of all plans</td>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<?php require APPROOT . '/views/inc/admin_footer.php'; ?>
