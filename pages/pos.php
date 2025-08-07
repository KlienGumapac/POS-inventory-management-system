<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>
        POS SYSTEM
    </title>
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
    <!-- Nucleo Icons -->
    <link href="https://demos.creative-tim.com/soft-ui-dashboard/assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="https://demos.creative-tim.com/soft-ui-dashboard/assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- CSS Files -->
    <link id="pagestyle" href="../assets/css/soft-ui-dashboard.css?v=1.1.0" rel="stylesheet" />
    <script defer data-site="YOUR_DOMAIN_HERE" src="https://api.nepcha.com/js/nepcha-analytics.js"></script>
</head>
<style>
    .card-img-top.product-img {
        height: 100px;
        width: 100%;
        object-fit: contain;
        padding: 10px;
    }

    .card-body p {
        font-size: 0.85rem;
        margin-bottom: 4px;
    }

    .card-body {
        padding: 10px;
    }

    .btn-sm {
        padding: 2px 8px;
        font-size: 0.75rem;
    }
</style>

<body class="g-sidenav-show  bg-gray-100">
    <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 " id="sidenav-main">
        <div class="sidenav-header">
            <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
            <a class="navbar-brand m-0" href="pos.php">
                <span class="ms-1 font-weight-bold">POINT OF SALE SYSTEM</span>
            </a>
        </div>
        <hr class="horizontal dark mt-0">
        <div class="collapse navbar-collapse  w-auto " id="sidenav-collapse-main">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link  active" href="../pages/pos.php">
                        <div class="icon icon-shape icon-sm shadow border-radius-md bg-white text-center me-2 d-flex align-items-center justify-content-center">
                            <svg width="12px" height="12px" viewBox="0 0 43 36" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <title>credit-card</title>
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <g transform="translate(-2169.000000, -745.000000)" fill="#FFFFFF" fill-rule="nonzero">
                                        <g transform="translate(1716.000000, 291.000000)">
                                            <g transform="translate(453.000000, 454.000000)">
                                                <path class="color-background opacity-6" d="M43,10.7482083 L43,3.58333333 C43,1.60354167 41.3964583,0 39.4166667,0 L3.58333333,0 C1.60354167,0 0,1.60354167 0,3.58333333 L0,10.7482083 L43,10.7482083 Z"></path>
                                                <path class="color-background" d="M0,16.125 L0,32.25 C0,34.2297917 1.60354167,35.8333333 3.58333333,35.8333333 L39.4166667,35.8333333 C41.3964583,35.8333333 43,34.2297917 43,32.25 L43,16.125 L0,16.125 Z M19.7083333,26.875 L7.16666667,26.875 L7.16666667,23.2916667 L19.7083333,23.2916667 L19.7083333,26.875 Z M35.8333333,26.875 L28.6666667,26.875 L28.6666667,23.2916667 L35.8333333,23.2916667 L35.8333333,26.875 Z"></path>
                                            </g>
                                        </g>
                                    </g>
                                </g>
                            </svg>
                        </div>
                        <span class="nav-link-text ms-1">BILLING</span>
                    </a>
                </li>
                <br>
                <li class="nav-item">
                    <a class="nav-link text-danger" href="../controller/logout.php">
                        Logout
                    </a>
                </li>
            </ul>
        </div>
    </aside>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">

        <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
            <div class="container-fluid py-1 px-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                        <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a></li>
                        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">BILLING</li>
                    </ol>
                    <h6 class="font-weight-bolder mb-0">BILLING</h6>
                </nav>
            </div>
        </nav>

        <div class="container-fluid py-4">
            <div class="row">
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-md-12">
                            <?php
                            include '../database.php';

                            $query = "SELECT * FROM products";
                            $result = mysqli_query($conn, $query);
                            ?>

                            <div class="card mt-4">
                                <div class="card-header pb-0 p-3">
                                    <h6 class="mb-0">All Products</h6>
                                </div>
                                <div class="card-body p-3" style="max-height: 600px; overflow-y: auto;">
                                    <div class="row row-cols-1 row-cols-md-5 g-4">
                                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                            <div class="col">
                                                <div class="card h-100 shadow-sm product-card"
                                                    onclick="addToCart(this)"
                                                    data-id="<?= $row['id'] ?>"
                                                    data-name="<?= htmlspecialchars($row['product_name']) ?>"
                                                    data-price="<?= $row['price'] ?>"
                                                    data-image="<?= htmlspecialchars($row['product_image']) ?>"
                                                    data-quantity="<?= $row['quantity'] ?>">

                                                    <img src="../uploads/<?= htmlspecialchars($row['product_image']); ?>" class="card-img-top product-img" alt="Product Image">
                                                    <div class="card-body">
                                                        <h6 class="card-title mb-2"><?= htmlspecialchars($row['product_name']); ?></h6>
                                                        <p class="card-text mb-1"><strong>Brand:</strong> <?= htmlspecialchars($row['brand']); ?></p>
                                                        <p class="card-text mb-1"><strong>Category:</strong> <?= htmlspecialchars($row['category']); ?></p>
                                                        <p class="card-text mb-1"><strong>Qty:</strong> <?= $row['quantity']; ?></p>
                                                        <p class="card-text mb-0"><strong>₱</strong> <?= number_format($row['price'], 2); ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header pb-0 p-3">
                            <h6 class="mb-0">Selected Products</h6>
                        </div>
                        <div class="card-body p-3 pb-0">
                            <ul class="list-group" id="cart-list">

                            </ul>
                            <hr>
                            <div class="mt-4">
                                <label for="payment-method" class="form-label">Payment Method</label>
                                <select class="form-select" id="payment-method" onchange="togglePaymentFields()">
                                    <option value="">Select Method</option>
                                    <option value="credit">Credit Card</option>
                                    <option value="debit">Debit Card</option>
                                    <option value="gcash">GCash</option>
                                </select>
                            </div>
                            <!-- Credit/Debit Fields -->
                            <div id="card-fields" class="mt-3" style="display: none;">
                                <div class="mb-2">
                                    <input type="text" class="form-control" id="card-number" placeholder="Card Number" required>
                                </div>
                                <div class="mb-2">
                                    <input type="password" class="form-control" id="card-password" placeholder="Card Password" required>
                                </div>
                                <div class="mb-2">
                                    <input type="text" class="form-control" id="card-ccv" placeholder="CCV" required>
                                </div>
                            </div>

                            <!-- GCash Fields -->
                            <div id="gcash-fields" class="mt-3" style="display: none;">
                                <div class="mb-2">
                                    <input type="text" class="form-control" id="gcash-number" placeholder="GCash Number" required>
                                </div>
                                <div class="mb-2">
                                    <input type="password" class="form-control" id="gcash-password" placeholder="GCash Password" required>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mt-2">
                                <strong>Total:</strong>
                                <strong id="total-price">₱0.00</strong>
                            </div>
                            <button class="btn btn-primary w-100 mt-3" onclick="checkout()">Checkout</button>

                            <script>
                                function togglePaymentFields() {
                                    const method = document.getElementById('payment-method').value;
                                    document.getElementById('card-fields').style.display = (method === 'credit' || method === 'debit') ? 'block' : 'none';
                                    document.getElementById('gcash-fields').style.display = (method === 'gcash') ? 'block' : 'none';
                                }

                                function checkout() {
                                    if (Object.keys(cart).length === 0) {
                                        alert("Cart is empty!");
                                        return;
                                    }

                                    const method = document.getElementById('payment-method').value;
                                    if (!method) {
                                        alert("Please select a payment method.");
                                        return;
                                    }

                                    let paymentDetails = {
                                        method
                                    };

                                    if (method === 'credit' || method === 'debit') {
                                        const cardNumber = document.getElementById('card-number').value.trim();
                                        const cardPassword = document.getElementById('card-password').value.trim();
                                        const cardCCV = document.getElementById('card-ccv').value.trim();

                                        if (!cardNumber || !cardPassword || !cardCCV) {
                                            alert("Please fill in all credit/debit card details.");
                                            return;
                                        }

                                        paymentDetails.cardNumber = cardNumber;
                                        paymentDetails.cardPassword = cardPassword;
                                        paymentDetails.cardCCV = cardCCV;

                                    } else if (method === 'gcash') {
                                        const gcashNumber = document.getElementById('gcash-number').value.trim();
                                        const gcashPassword = document.getElementById('gcash-password').value.trim();

                                        if (!gcashNumber || !gcashPassword) {
                                            alert("Please fill in all GCash details.");
                                            return;
                                        }

                                        paymentDetails.gcashNumber = gcashNumber;
                                        paymentDetails.gcashPassword = gcashPassword;
                                    }

                                    if (!confirm("Are you sure you want to checkout?")) return;

                                    fetch('../controller/checkout.php', {
                                            method: 'POST',
                                            headers: {
                                                'Content-Type': 'application/json'
                                            },
                                            body: JSON.stringify({
                                                cart: Object.values(cart),
                                                payment: paymentDetails
                                            })
                                        })
                                        .then(res => res.json())
                                        .then(data => {
                                            if (data.status === 'success') {
                                                alert("Checkout successful!");
                                                window.location.href = "../pages/pos.php";
                                            } else {
                                                alert("Checkout failed: " + data.message);
                                            }
                                        })
                                        .catch(err => {
                                            alert("Error during checkout");
                                            console.error(err);
                                        });
                                }
                            </script>


                        </div>
                    </div>
                </div>




                <script>
                    let cart = {};
                    let total = 0;

                    function addToCart(card) {
                        const id = card.dataset.id;
                        const name = card.dataset.name;
                        const price = parseFloat(card.dataset.price);
                        const maxQty = parseInt(card.dataset.quantity);

                        if (!cart[id]) {
                            cart[id] = {
                                id,
                                name,
                                price,
                                qty: 1,
                                maxQty
                            };
                        } else {
                            if (cart[id].qty >= maxQty) {
                                alert("Maximum quantity reached!");
                                return;
                            }
                            cart[id].qty += 1;
                        }

                        updateCartUI();
                    }

                    function updateCartUI() {
                        const cartList = document.getElementById('cart-list');
                        const totalPriceDisplay = document.getElementById('total-price');
                        cartList.innerHTML = '';
                        total = 0;

                        Object.values(cart).forEach(item => {
                            const subtotal = item.qty * item.price;
                            total += subtotal;

                            const li = document.createElement('li');
                            li.className = 'list-group-item d-flex justify-content-between align-items-center flex-wrap';

                            li.innerHTML = `
            <div class="d-flex flex-column">
                <strong>${item.name}</strong>
                <div class="d-flex align-items-center mt-1">
                    <button class="btn btn-sm btn-outline-secondary me-1" onclick="decreaseQty('${item.id}')">−</button>
                    <span class="mx-1">${item.qty}</span>
                    <button class="btn btn-sm btn-outline-secondary ms-1" onclick="increaseQty('${item.id}')">+</button>
                    <button class="btn btn-sm btn-danger ms-3" onclick="removeItem('${item.id}')">Remove</button>
                </div>
            </div>
            <div>₱${subtotal.toFixed(2)}</div>
        `;

                            cartList.appendChild(li);
                        });

                        totalPriceDisplay.textContent = `₱${total.toFixed(2)}`;
                    }

                    function increaseQty(id) {
                        if (cart[id].qty < cart[id].maxQty) {
                            cart[id].qty += 1;
                        } else {
                            alert("Maximum quantity reached!");
                        }
                        updateCartUI();
                    }

                    function decreaseQty(id) {
                        if (cart[id].qty > 1) {
                            cart[id].qty -= 1;
                        } else {
                            removeItem(id);
                        }
                        updateCartUI();
                    }

                    function removeItem(id) {
                        delete cart[id];
                        updateCartUI();
                    }
                </script>

            </div>

            <div class="modal fade" id="productImageModal" tabindex="-1" aria-labelledby="productImageModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="productImageModalLabel">Product Image</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body text-center">
                            <img id="productImage" src="" alt="Product Image" class="img-fluid">
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-5 mt-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-gradient-primary text-white rounded-top px-4 py-3">
                            <h6 class="mb-0">🧾 Transaction History</h6>
                        </div>
                        <div class="card-body p-4" style="max-height: 600px; overflow-y: auto;">
                            <?php
                            include '../database.php';

                            $limit = 5;
                            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                            $offset = ($page - 1) * $limit;

                            $transaction_query = "SELECT * FROM transactions ORDER BY created_at DESC LIMIT $limit OFFSET $offset";
                            $transactions = $conn->query($transaction_query);

                            if ($transactions->num_rows > 0) {
                                while ($tx = $transactions->fetch_assoc()) {
                                    $tx_id = $tx['id'];
                                    $created = date("F d, Y h:i A", strtotime($tx['created_at']));

                                    echo "<div class='border rounded p-3 mb-4 shadow-sm bg-light'>";
                                    echo "<div class='d-flex justify-content-between align-items-center mb-2'>";
                                    echo "<h6 class='mb-0'>#TXN-$tx_id</h6>";
                                    echo "<small class='text-muted'>$created</small>";
                                    echo "</div>";

                                    echo "<ul class='list-unstyled mb-3 ps-3'>";
                                    $items = $conn->query("
            SELECT p.product_name, ti.quantity, ti.price
            FROM transaction_items ti
            JOIN products p ON ti.product_id = p.id
            WHERE ti.transaction_id = $tx_id
        ");

                                    $receipt_items = [];
                                    $total = 0;

                                    while ($item = $items->fetch_assoc()) {
                                        $subtotal = $item['quantity'] * $item['price'];
                                        $total += $subtotal;
                                        echo "<li>🛒 <strong>" . htmlspecialchars($item['product_name']) . "</strong> × " . $item['quantity'] . "</li>";
                                        $receipt_items[] = [
                                            'name' => $item['product_name'],
                                            'qty' => $item['quantity'],
                                            'price' => $item['price'],
                                            'subtotal' => $subtotal,
                                        ];
                                    }

                                    $json_items = htmlspecialchars(json_encode($receipt_items), ENT_QUOTES, 'UTF-8');

                                    echo "</ul>";
                                    echo "<button class='btn btn-sm btn-outline-primary' onclick='printReceipt($tx_id, \"$created\", $json_items, $total)'>🧾 Generate Receipt</button>";
                                    echo "</div>";
                                }
                            } else {
                                echo "<div class='text-center text-muted'>No transactions yet.</div>";
                            }

                            $total_result = $conn->query("SELECT COUNT(*) as total FROM transactions");
                            $total_transactions = $total_result->fetch_assoc()['total'];
                            $total_pages = ceil($total_transactions / $limit);
                            ?>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </main>
    <script>
        function printReceipt(txnId, date, items, total) {
            let content = `
        <style>
            body { font-family: Arial, sans-serif; padding: 20px; }
            .receipt-box { border: 1px dashed #000; padding: 20px; max-width: 400px; margin: auto; }
            h2, p { text-align: center; margin: 0; }
            table { width: 100%; margin-top: 20px; border-collapse: collapse; }
            th, td { border-bottom: 1px solid #ccc; padding: 8px; text-align: left; }
            .total { font-weight: bold; text-align: right; }
        </style>

        <div class="receipt-box">
            <h2>Official Receipt</h2>
            <p>Transaction #: TXN-${txnId}</p>
            <p>Date: ${date}</p>

            <table>
                <thead>
                    <tr><th>Item</th><th>Qty</th><th>Price</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
    `;

            items.forEach(item => {
                content += `
            <tr>
                <td>${item.name}</td>
                <td>${item.qty}</td>
                <td>₱${parseFloat(item.price).toFixed(2)}</td>
                <td>₱${parseFloat(item.subtotal).toFixed(2)}</td>
            </tr>
        `;
            });

            content += `
                </tbody>
            </table>
            <p class="total">Total: ₱${parseFloat(total).toFixed(2)}</p>
            <p style="margin-top: 30px; text-align: center;">Thank you for your purchase!</p>
        </div>
    `;

            const win = window.open('', '', 'width=600,height=700');
            win.document.write(content);
            win.document.close();
            win.focus();
            win.print();
        }
    </script>


    <script src="../assets/js/core/popper.min.js"></script>
    <script src="../assets/js/core/bootstrap.min.js"></script>
    <script src="../assets/js/plugins/perfect-scrollbar.min.js"></script>
    <script src="../assets/js/plugins/smooth-scrollbar.min.js"></script>
    <script>
        var win = navigator.platform.indexOf('Win') > -1;
        if (win && document.querySelector('#sidenav-scrollbar')) {
            var options = {
                damping: '0.5'
            }
            Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
        }
    </script>

    <script async defer src="https://buttons.github.io/buttons.js"></script>
    <script src="../assets/js/soft-ui-dashboard.min.js?v=1.1.0"></script>
</body>

</html>