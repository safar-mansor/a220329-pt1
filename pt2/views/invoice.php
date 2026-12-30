
<?php
ob_start();
?>

<style>
  @media print {
    #mySidebar, #myBurger, .navbar, .btn {
      display: none !important;
    }
    .card {
      border: none !important;
      box-shadow: none !important;
    }
    body {
      background-color: #ffffff !important;
    }
  }
</style>

<div class="col p-4">
  <div class="card shadow-sm border-0 border-start border-4 border-primary mb-4">
    <div class="card-body d-flex justify-content-between align-items-center p-3">
      <div>
        <h3 class="fw-bold mb-0">Invoice</h3>
        <small class="text-muted">Order #<?php echo htmlspecialchars($order['fld_order_num']); ?></small>
      </div>
      <button onclick="window.print()" class="btn btn-primary">
        <i class="bi bi-printer me-1"></i> Print
      </button>
    </div>
  </div>

  <div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
      <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
          <h4 class="fw-bold mb-1">Flora Paper Hub</h4>
          <p class="text-muted mb-0">Sales Invoice</p>
        </div>
        <div class="text-end">
          <p class="mb-0"><strong>Invoice No.:</strong> <?php echo htmlspecialchars($order['fld_order_num']); ?></p>
          <p class="text-muted mb-0"><strong>Date:</strong> <?php echo htmlspecialchars($order['fld_order_date']); ?></p>
        </div>
      </div>

      <hr>

      <div class="d-flex justify-content-between mb-4">
        <div>
          <h6 class="fw-bold mb-1">Customer</h6>
          <p class="mb-0"><?php echo htmlspecialchars($order['fld_customer_name'] ?? $order['fld_customer_num'] ?? ''); ?></p>
          <p class="text-muted mb-0"><?php echo htmlspecialchars($order['fld_customer_phone'] ?? ''); ?></p>
        </div>
        <div class="text-end">
          <h6 class="fw-bold mb-1">Staff</h6>
          <p class="mb-0"><?php echo htmlspecialchars($order['fld_staff_name'] ?? $order['fld_staff_num'] ?? ''); ?></p>
          <p class="text-muted mb-0"><?php echo htmlspecialchars($order['fld_staff_email'] ?? ''); ?></p>
        </div>
      </div>

      <div class="table-responsive mb-3">
        <table class="table table-bordered align-middle">
          <thead class="table-dark">
            <tr>
              <th style="width: 50px;">#</th>
              <th>Product</th>
              <th class="text-center" style="width: 160px;">Unit Price</th>
              <th class="text-center" style="width: 120px;">Quantity</th>
              <th class="text-end" style="width: 160px;">Amount</th>
            </tr>
          </thead>
          <tbody>
            <?php $grandTotal = 0; ?>

            <?php if (!empty($orderdetails)): ?>
              <?php $no = 1; ?>

              <?php foreach ($orderdetails as $detail): ?>
                <?php
                $amount = (float)($detail['fld_product_price'] ?? 0) * (int)$detail['fld_order_detail_quantity'];
                $grandTotal += $amount;
                ?>

                <tr>
                  <td><?php echo $no++; ?></td>

                  <td><?php echo htmlspecialchars($detail['fld_product_name'] ?? $detail['fld_product_num']); ?></td>

                  <td class="text-center">RM<?php echo number_format((float)($detail['fld_product_price'] ?? 0), 2); ?></td>

                  <td class="text-center"><?php echo htmlspecialchars($detail['fld_order_detail_quantity']); ?></td>

                  <td class="text-end">RM<?php echo number_format($amount, 2); ?></td>
                </tr>

              <?php endforeach; ?>

            <?php else: ?>

              <tr>
                <td colspan="5" class="text-center">No items found</td>
              </tr>

            <?php endif; ?>

            <tr>
              <td colspan="4" class="text-end fw-bold">Grand Total</td>
              <td class="text-end fw-bold">RM<?php echo number_format($grandTotal, 2); ?></td>
            </tr>
          </tbody>
        </table>
      </div>

      <div>
        <a href="<?php echo BASE_URL; ?>orderdetailcontroller/index/<?php echo htmlspecialchars($order['fld_order_num']); ?>" class="btn btn-secondary">
          <i class="bi bi-arrow-left"></i> Back to Details
        </a>
      </div>
    </div>
  </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
