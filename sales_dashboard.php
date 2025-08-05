<?php
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'salesperson') {
  header("Location: ../index.php");
  exit;
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Sales Dashboard</title>
  <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>
  <header class="dashboard-header" style="background-color: #005eff; display: flex; align-items: center; justify-content: space-between; padding: 10px 20px;">
  <div style="display: flex; align-items: center;">
    <img src="../images/company_logo.jpeg" alt="Company Logo" style="height: 100px; width: auto; margin-right: 15px;">
    <span style="color: white; font-size: 20px; font-weight: bold;">
      Sales Tracking System
    </span>
  </div>

  <div style="display: flex; align-items: center;">
    <span style="color: white; font-size: 16px; margin-right: 20px;">
      Welcome, <?= htmlspecialchars(ucfirst($username)); ?> (Salesperson)
    </span>
    <nav>
      <a href="../index.php" style="color: white; margin-right: 15px; text-decoration: none; font-size:20px;">Home</a>
      <a href="logout.php" style="color: white; text-decoration: none; font-size:20px;">Logout</a>
    </nav>
  </div>
</header>

  <main class="dashboard-main">
    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert success">
        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
      </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
      <div class="alert error">
        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
      </div>
    <?php endif; ?>

    <!-- 🧾 Invoice Creation -->
    <section class="card">
      <h3>Create New Invoice</h3>
      <form id="invoiceForm" action="add_invoice.php" method="POST">
        <input type="text" name="customer_name" placeholder="Customer Name" required>
        <input type="date" name="date" required>

        <label>Payment Method:</label>
        <select name="payment_method" required>
          <option value="cash">Cash</option>
          <option value="mpesa">Mpesa</option>
          <option value="bank">Bank Transfer</option>
          <option value="card">Card</option>
        </select>

        <table id="productTable" border="1" width="100%" style="margin-top:10px;">
          <thead>
            <tr>
              <th>Product</th>
              <th>Description</th>
              <th>Model</th>
              <th>Stock Left</th>
              <th>Qty</th>
              <th>Price</th>
              <th>Warranty</th>
              <th>Subtotal</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="itemsBody"></tbody>
        </table>

        <button type="button" onclick="addRow()">➕ Add Product</button>
        <h4>Total: Ksh <span id="totalAmount">0.00</span></h4>
        <input type="hidden" name="total_amount" id="totalAmountInput" value="0">
        <button type="submit">🧾 Submit Invoice</button>
      </form>
    </section>

    <!-- 📊 Sales History -->
    <section class="card">
      <h3>Your Sales History</h3>
      <iframe src="fetch_sales.php?salesperson=<?= urlencode($username) ?>" style="width:100%; height:300px; border:none;"></iframe>
    </section>
  </main>

  <script>
    let products = [];

    fetch('get_products.php')
      .then(res => res.json())
      .then(data => {
        products = data;
        addRow();
      });

    function addRow() {
      const tbody = document.getElementById("itemsBody");
      const row = document.createElement("tr");

      const uniqueNames = [...new Set(products.map(p => p.name))];
      const nameOptions = uniqueNames.map(name => `<option value="${name}">${name}</option>`).join("");

      row.innerHTML = `
        <td>
          <select onchange="filterDescriptions(this)" class="product-name" required>
            <option value="">Select</option>
            ${nameOptions}
          </select>
        </td>
        <td>
          <select class="description-select" onchange="fillProductDetails(this)" required>
            <option value="">--</option>
          </select>
        </td>
        <td><input type="text" name="model[]" class="model" readonly></td>
        <td><span class="stock-remaining">-</span></td>
        <td><input type="number" name="quantity[]" class="qty" value="1" min="1" required></td>
        <td><input type="number" name="price[]" class="price" readonly></td>
        <td><input type="text" name="warranty_period[]" class="warranty" readonly></td>
        <td><input type="number" name="subtotal[]" class="subtotal" readonly></td>
        <td><button type="button" onclick="removeRow(this)">❌</button></td>
        <input type="hidden" name="product_id[]" class="product-id" />
        <input type="hidden" name="description[]" class="description-hidden" />
      `;
      tbody.appendChild(row);
    }

    function filterDescriptions(select) {
      const row = select.closest("tr");
      const descriptionSelect = row.querySelector(".description-select");
      const selectedName = select.value;

      const filtered = products.filter(p => p.name === selectedName);
      descriptionSelect.innerHTML = '<option value="">--</option>';
      filtered.forEach(p => {
        const disabled = p.stock === 0 ? 'disabled' : '';
        const badge = p.stock === 0 ? '🔴 Out of Stock' : `🟢 ${p.stock} in stock`;
        descriptionSelect.innerHTML += `<option value="${p.id}" ${disabled}
          data-stock="${p.stock}"
          data-model="${p.model}"
          data-price="${p.price}"
          data-warranty="${p.warranty_period}"
          data-description="${p.description}">${p.description} (${badge})</option>`;
      });

      row.querySelector(".model").value = '';
      row.querySelector(".price").value = '';
      row.querySelector(".warranty").value = '';
      row.querySelector(".subtotal").value = '';
      row.querySelector(".product-id").value = '';
      row.querySelector(".description-hidden").value = '';
      row.querySelector(".stock-remaining").textContent = '-';
    }

    function fillProductDetails(select) {
      const row = select.closest("tr");
      const option = select.selectedOptions[0];

      const price = parseFloat(option.dataset.price);
      const warranty = option.dataset.warranty;
      const model = option.dataset.model;
      const desc = option.dataset.description;
      const stock = parseInt(option.dataset.stock);
      const qtyInput = row.querySelector(".qty");

      if (stock === 0) {
        qtyInput.disabled = true;
        qtyInput.value = 0;
        row.querySelector(".subtotal").value = '0.00';
      } else {
        qtyInput.disabled = false;
        if (parseInt(qtyInput.value) > stock) {
          qtyInput.value = stock;
        }
        row.querySelector(".subtotal").value = (qtyInput.value * price).toFixed(2);
      }

      row.querySelector(".model").value = model;
      row.querySelector(".price").value = price;
      row.querySelector(".warranty").value = warranty;
      row.querySelector(".product-id").value = select.value;
      row.querySelector(".description-hidden").value = desc;
      row.querySelector(".stock-remaining").textContent = stock;

      updateTotals();
    }

    function removeRow(btn) {
      btn.closest("tr").remove();
      updateTotals();
    }

    document.addEventListener("input", function (e) {
      if (e.target.classList.contains("qty")) {
        const row = e.target.closest("tr");
        const price = parseFloat(row.querySelector(".price").value) || 0;
        const qty = parseFloat(e.target.value) || 0;
        const stock = parseInt(row.querySelector(".stock-remaining").textContent) || 0;
        if (qty > stock) {
          e.target.value = stock;
        }
        row.querySelector(".subtotal").value = (e.target.value * price).toFixed(2);
        updateTotals();
      }
    });

    function updateTotals() {
      let total = 0;
      document.querySelectorAll(".subtotal").forEach(input => {
        total += parseFloat(input.value) || 0;
      });
      document.getElementById("totalAmount").textContent = total.toFixed(2);
      document.getElementById("totalAmountInput").value = total.toFixed(2);
    }
  </script>
</body>
</html>
