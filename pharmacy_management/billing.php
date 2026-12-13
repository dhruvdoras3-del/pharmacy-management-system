<?php
require_once 'includes/config.php';
require_login();
$page_title = "New Sale / Billing";

// Handle checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
    $customer_id = $_POST['customer_id'] ?: NULL;
    $payment_method = $_POST['payment_method'];
    $discount = floatval($_POST['discount'] ?? 0);
    $items = json_decode($_POST['cart_data'], true);

    if (!empty($items)) {
        $subtotal = 0;
        foreach ($items as $it) { $subtotal += $it['price'] * $it['qty']; }
        $tax = round($subtotal * 0.05, 2); // 5% tax
        $grand_total = round($subtotal - $discount + $tax, 2);

        $conn->begin_transaction();

        $stmt = $conn->prepare("INSERT INTO sales (customer_id, user_id, total_amount, discount, tax, grand_total, payment_method) VALUES (?,?,?,?,?,?,?)");
        $stmt->bind_param("iidddds", $customer_id, $_SESSION['user_id'], $subtotal, $discount, $tax, $grand_total, $payment_method);
        $stmt->execute();
        $sale_id = $conn->insert_id;

        $itemStmt = $conn->prepare("INSERT INTO sale_items (sale_id, medicine_id, quantity, unit_price, subtotal) VALUES (?,?,?,?,?)");
        $stockStmt = $conn->prepare("UPDATE medicines SET stock_quantity = stock_quantity - ? WHERE medicine_id = ?");

        foreach ($items as $it) {
            $line_total = $it['price'] * $it['qty'];
            $itemStmt->bind_param("iiidd", $sale_id, $it['id'], $it['qty'], $it['price'], $line_total);
            $itemStmt->execute();

            $stockStmt->bind_param("ii", $it['qty'], $it['id']);
            $stockStmt->execute();
        }
        $conn->commit();

        header("Location: sales.php?success=1&sale_id=$sale_id");
        exit();
    }
}

$medicines = $conn->query("SELECT medicine_id, medicine_name, unit_price, stock_quantity FROM medicines WHERE stock_quantity > 0 ORDER BY medicine_name");
$customers = $conn->query("SELECT * FROM customers ORDER BY customer_name");

include 'includes/header.php';
?>

<div class="row g-3">
    <div class="col-md-7">
        <div class="card-custom">
            <h5><i class="fa-solid fa-magnifying-glass me-2" style="color:#0f9b8e;"></i>Search Medicine</h5>
            <input type="text" id="medSearch" class="form-control mb-3" placeholder="Type medicine name...">
            <div class="row g-2" id="medGrid" style="max-height:500px; overflow-y:auto;">
                <?php while ($m = $medicines->fetch_assoc()): ?>
                <div class="col-md-6 med-card-wrap" data-name="<?= strtolower($m['medicine_name']) ?>">
                    <div class="card-custom p-3 mb-0 med-card" style="cursor:pointer;"
                         onclick='addToCart(<?= json_encode($m) ?>)'>
                        <strong><?= htmlspecialchars($m['medicine_name']) ?></strong>
                        <div class="d-flex justify-content-between mt-2">
                            <span class="text-success fw-bold">₹<?= number_format($m['unit_price'],2) ?></span>
                            <span class="text-muted small">Stock: <?= $m['stock_quantity'] ?></span>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card-custom">
            <h5><i class="fa-solid fa-cart-shopping me-2" style="color:#0f9b8e;"></i>Current Bill</h5>
            <div class="mb-3">
                <label>Customer</label>
                <select id="customerSelect" class="form-select">
                    <option value="">Walk-in Customer</option>
                    <?php while ($c = $customers->fetch_assoc()): ?>
                        <option value="<?= $c['customer_id'] ?>"><?= htmlspecialchars($c['customer_name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <table class="table table-custom" id="cartTable">
                <thead><tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th><th></th></tr></thead>
                <tbody id="cartBody">
                    <tr id="emptyRow"><td colspan="5" class="text-center text-muted py-3">Cart is empty</td></tr>
                </tbody>
            </table>

            <div class="mb-3">
                <label>Discount (₹)</label>
                <input type="number" id="discount" class="form-control" value="0" min="0" onchange="renderTotals()">
            </div>
            <div class="mb-3">
                <label>Payment Method</label>
                <select id="paymentMethod" class="form-select">
                    <option value="Cash">Cash</option>
                    <option value="Card">Card</option>
                    <option value="UPI">UPI</option>
                    <option value="Insurance">Insurance</option>
                </select>
            </div>

            <hr>
            <div class="d-flex justify-content-between"><span>Subtotal</span><strong id="subtotalVal">₹0.00</strong></div>
            <div class="d-flex justify-content-between"><span>Tax (5%)</span><strong id="taxVal">₹0.00</strong></div>
            <div class="d-flex justify-content-between"><span>Discount</span><strong id="discVal">-₹0.00</strong></div>
            <div class="d-flex justify-content-between fs-5 mt-2"><span>Grand Total</span><strong id="grandVal" style="color:#0f9b8e;">₹0.00</strong></div>

            <form method="POST" id="checkoutForm">
                <input type="hidden" name="checkout" value="1">
                <input type="hidden" name="customer_id" id="customer_id_input">
                <input type="hidden" name="payment_method" id="payment_method_input">
                <input type="hidden" name="discount" id="discount_input">
                <input type="hidden" name="cart_data" id="cart_data_input">
                <button type="submit" class="btn btn-primary-custom w-100 mt-3" id="checkoutBtn" disabled>
                    <i class="fa-solid fa-receipt me-2"></i>Complete Sale
                </button>
            </form>
        </div>
    </div>
</div>

<script>
let cart = [];

function addToCart(med) {
    let existing = cart.find(i => i.id === med.medicine_id);
    if (existing) {
        if (existing.qty < med.stock_quantity) existing.qty++;
    } else {
        cart.push({ id: med.medicine_id, name: med.medicine_name, price: parseFloat(med.unit_price), qty: 1, maxStock: med.stock_quantity });
    }
    renderCart();
}

function changeQty(id, delta) {
    let item = cart.find(i => i.id === id);
    if (!item) return;
    item.qty += delta;
    if (item.qty <= 0) cart = cart.filter(i => i.id !== id);
    else if (item.qty > item.maxStock) item.qty = item.maxStock;
    renderCart();
}

function removeItem(id) {
    cart = cart.filter(i => i.id !== id);
    renderCart();
}

function renderCart() {
    const body = document.getElementById('cartBody');
    if (cart.length === 0) {
        body.innerHTML = '<tr id="emptyRow"><td colspan="5" class="text-center text-muted py-3">Cart is empty</td></tr>';
        document.getElementById('checkoutBtn').disabled = true;
    } else {
        body.innerHTML = cart.map(i => `
            <tr>
                <td>${i.name}</td>
                <td>
                    <button class="btn btn-sm btn-outline-secondary" onclick="changeQty(${i.id},-1)">-</button>
                    <span class="mx-2">${i.qty}</span>
                    <button class="btn btn-sm btn-outline-secondary" onclick="changeQty(${i.id},1)">+</button>
                </td>
                <td>₹${i.price.toFixed(2)}</td>
                <td>₹${(i.price*i.qty).toFixed(2)}</td>
                <td><button class="btn-action btn-delete" onclick="removeItem(${i.id})"><i class="fa-solid fa-xmark"></i></button></td>
            </tr>`).join('');
        document.getElementById('checkoutBtn').disabled = false;
    }
    renderTotals();
}

function renderTotals() {
    const subtotal = cart.reduce((sum,i) => sum + i.price*i.qty, 0);
    const discount = parseFloat(document.getElementById('discount').value) || 0;
    const tax = subtotal * 0.05;
    const grand = Math.max(subtotal - discount + tax, 0);

    document.getElementById('subtotalVal').innerText = '₹' + subtotal.toFixed(2);
    document.getElementById('taxVal').innerText = '₹' + tax.toFixed(2);
    document.getElementById('discVal').innerText = '-₹' + discount.toFixed(2);
    document.getElementById('grandVal').innerText = '₹' + grand.toFixed(2);
}

document.getElementById('medSearch').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.med-card-wrap').forEach(el => {
        el.style.display = el.dataset.name.includes(q) ? '' : 'none';
    });
});

document.getElementById('checkoutForm').addEventListener('submit', function(e) {
    document.getElementById('customer_id_input').value = document.getElementById('customerSelect').value;
    document.getElementById('payment_method_input').value = document.getElementById('paymentMethod').value;
    document.getElementById('discount_input').value = document.getElementById('discount').value || 0;
    document.getElementById('cart_data_input').value = JSON.stringify(cart);
    if (cart.length === 0) { e.preventDefault(); alert('Cart is empty!'); }
});
</script>

<?php include 'includes/footer.php'; ?>
