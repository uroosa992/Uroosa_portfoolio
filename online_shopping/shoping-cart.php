<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include_once "session.php";
include_once "header.php";
include_once "code.php";

// ======== AJAX Quantity Update (same file me rakha hai) =========
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajax_qty_update'])) {
    $cart_id = $_POST['cart_id'];
    $qty = $_POST['quantity'];

    if ($qty < 1) $qty = 1;

    $update = mysqli_query($connection, "UPDATE add_to_cart SET products_qty='$qty' WHERE cart_id='$cart_id'");

    if ($update) {
        echo "ok";
    } else {
        echo "error: " . mysqli_error($connection);
    }
    exit(); // ajax ke liye yahi return karna hai
}
?>

<br><br><br>

<style>
    .hov-btn3 {
        background-color: #7c402eff;
        color: white;
    }
    .hov-btn3:hover {
        background-color: #964630ff !important;
        color: #fff !important;
        transition: 0.3s;
    }
    .qty-form {
        display:flex;
        align-items:center;
        gap:5px;
    }
    .qty-btn {
        padding:5px 10px;
        cursor:pointer;
        background:#eee;
        border:1px solid #ccc;
    }
</style>

<form class="bg0 p-t-75 p-b-85" action="code.php" method="post">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 col-xl-7 m-lr-auto m-b-50">
                <div class="m-l-25 m-r--38 m-lr-0-xl">
                    <div class="wrap-table-shopping-cart">
                        <table class="table-shopping-cart">
                            <tr class="table_head">
                                <th class="column-1">Product</th>
                                <th class="column-2"></th>
                                <th class="column-3">Price</th>
                                <th class="column-4">Quantity</th>
                                <th class="column-5">Total</th>
                            </tr>

                            <?php
                            $_SESSION['grand_total'] = 0;

                            if (isset($_SESSION['userID'])) {
                                $cart_data = mysqli_query($connection, "SELECT products.*, add_to_cart.* 
                                    FROM products
                                    INNER JOIN add_to_cart 
                                    ON products.p_id = add_to_cart.products_id 
                                    WHERE add_to_cart.customer_id = '" . $_SESSION['userID'] . "' ");

                                if (mysqli_num_rows($cart_data) > 0) {
                                    foreach ($cart_data as $cart_data_shop) {
                                        $sub_total = $cart_data_shop['products_qty'] * $cart_data_shop['products_price'];
                                        $_SESSION['grand_total'] += $sub_total;
                            ?>
                                        <tr class="table_row" data-cart-id="<?php echo $cart_data_shop['cart_id']; ?>">
                                            <td class="column-1">
                                                <div class="how-itemcart1">
                                                    <img src="image/<?php echo $cart_data_shop['p_image'] ?>" alt="IMG">
                                                </div>
                                            </td>
                                            <td class="column-2"><?php echo $cart_data_shop['p_name'] ?></td>
                                            <td class="column-3 price" data-price="<?php echo $cart_data_shop['products_price']; ?>">
                                                $<?php echo $cart_data_shop['products_price'] ?>
                                            </td>

                                            <td class="column-4">
                                                <div class="qty-form">
                                                    <button type="button" class="qty-btn decrease">-</button>
                                                    <input type="text" class="qty-input" value="<?php echo $cart_data_shop['products_qty']; ?>" 
                                                        style="width:40px; text-align:center;" readonly>
                                                    <button type="button" class="qty-btn increase">+</button>
                                                </div>
                                            </td>

                                            <td class="column-5 subtotal">$<?php echo $sub_total ?></td>
                                        </tr>
                            <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='5' style='text-align:center;'>Your cart is empty!</td></tr>";
                                }
                            }
                            ?>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Cart totals -->
            <div class="col-sm-10 col-lg-7 col-xl-5 m-lr-auto m-b-50">
                <div class="bor10 p-lr-40 p-t-30 p-b-40 m-l-63 m-r-40 m-lr-0-xl p-lr-15-sm">
                    <h4 class="mtext-109 cl2 p-b-30">Cart Totals</h4>

                    <div class="flex-w flex-t p-t-27 p-b-33">
                        <div class="size-208">
                            <span class="mtext-101 cl2">Total:</span>
                        </div>
                        <div class="size-209 p-t-1">
                            <span class="mtext-110 cl2" id="grand-total">
                                $<?php echo $_SESSION['grand_total']; ?>
                            </span>
                        </div>
                    </div>

                    <label>Choose Payment Method:</label><br>
                    <input type="radio" name="payment_method" value="Credit Card" required> Credit Card <br>
                    <input type="radio" name="payment_method" value="Cheque"> Cheque <br>
                    <input type="radio" name="payment_method" value="VPP"> Cash on Delivery (VPP) <br><br>

                    <button type="submit" name="checkout" class="flex-c-m stext-101 cl0 size-116 bg3 bor14 hov-btn3 p-lr-15 trans-04 pointer">
                        Proceed to Checkout
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.querySelectorAll(".qty-btn").forEach(btn => {
    btn.addEventListener("click", function(e) {
        e.preventDefault();

        let row = this.closest("tr");
        let cartId = row.dataset.cartId;
        let qtyInput = row.querySelector(".qty-input");
        let price = parseFloat(row.querySelector(".price").dataset.price);
        let subtotalEl = row.querySelector(".subtotal");

        let qty = parseInt(qtyInput.value);

        if (this.classList.contains("increase")) {
            qty++;
        } else if (this.classList.contains("decrease") && qty > 1) {
            qty--;
        }

        // frontend update
        qtyInput.value = qty;
        subtotalEl.textContent = "$" + (qty * price);

        // grand total recalc
        let grandTotal = 0;
        document.querySelectorAll(".subtotal").forEach(st => {
            grandTotal += parseFloat(st.textContent.replace("$",""));
        });
        document.getElementById("grand-total").textContent = "$" + grandTotal;

        // DB update via AJAX
        fetch("cart.php", {
            method: "POST",
            headers: { "Content-Type": "application/x-www-form-urlencoded" },
            body: "ajax_qty_update=1&cart_id=" + encodeURIComponent(cartId) + "&quantity=" + encodeURIComponent(qty)
        })
        .then(res => res.text())
        .then(data => {
            if (data.trim() !== "ok") {
                console.error("DB update error: " + data);
            }
        })
        .catch(err => {
            console.error("AJAX error: " + err);
        });
    });
});
</script>

<?php include_once "footer.php"; ?>
