<?php

function calculateCartTotal(array $cart): float
{
    $total = 0.0;

    foreach ($cart as $item) {
        $price = isset($item['price']) ? (float) $item['price'] : 0.0;
        $quantity = isset($item['quantity']) ? (int) $item['quantity'] : 0;
        $total += $price * $quantity;
    }

    return $total;
}

function buildCustomerOrder(array $cart, string $tableNumber): array
{
    if ($tableNumber === '') {
        throw new InvalidArgumentException('Table number is required.');
    }

    return [
        'table' => $tableNumber,
        'items' => $cart,
        'total' => calculateCartTotal($cart),
        'time' => date('Y-m-d H:i:s'),
    ];
}

function renderCustomerCart(array $cart): void
{
    $total = calculateCartTotal($cart);
    ?>
    <h2>Your Cart</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>Item</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Remark</th>
                <th>Line Total</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($cart as $item): ?>
            <?php
            $name = $item['name'] ?? '-';
            $price = isset($item['price']) ? (float) $item['price'] : 0.0;
            $quantity = isset($item['quantity']) ? (int) $item['quantity'] : 0;
            $remark = $item['remark'] ?? '-';
            $lineTotal = $price * $quantity;
            ?>
            <tr>
                <td><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></td>
                <td>RM<?php echo number_format($price, 2); ?></td>
                <td><?php echo $quantity; ?></td>
                <td><?php echo htmlspecialchars($remark, ENT_QUOTES, 'UTF-8'); ?></td>
                <td>RM<?php echo number_format($lineTotal, 2); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <h3>Total Price: RM <?php echo number_format($total, 2); ?></h3>
    <?php
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kitchen Staff Dashboard</title>
  <style>
    body {
      font-family: Arial;
      background: #f4f4f4;
    }
    h1 {
      text-align: center;
    }
    .container {
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
      padding: 20px;
    }
    .ticket {
      background: white;
      padding: 15px;
      border-radius: 10px;
      width: 250px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    .ticket h3 {
      margin: 0 0 10px;
    }
    button {
      background: red;
      color: white;
      border: none;
      padding: 8px;
      cursor: pointer;
      border-radius: 5px;
      width: 100%;
    }
  </style>
</head>
<body>

<h1>Kitchen Staff Dashboard</h1>

<div class="container" id="orderContainer"></div>

<script>
  let orders = [
    {
      id: 101,
      table: 5,
      price: 25.50,
      items: ["Fried Rice x1", "Chicken Chop x2"]
    },
    {
      id: 102,
      table: "",
      price: 12.00,
      items: ["Burger x1", "Fries x1"]
    }
  ];

  function displayOrders() {
    let container = document.getElementById("orderContainer");
    container.innerHTML = "";

    orders.forEach((order, index) => {
      let ticket = document.createElement("div");
      ticket.className = "ticket";

      ticket.innerHTML = `
        <h3>Order #${order.id}</h3>
        <p><strong>Table:</strong> ${order.table || "Takeaway"}</p>
        <p><strong>Total:</strong> RM ${order.price}</p>
        <p><strong>Items:</strong></p>
        <ul>
          ${order.items.map(item => `<li>${item}</li>`).join("")}
        </ul>
        <button onclick="deleteOrder(${index})">Delete</button>
      `;

      container.appendChild(ticket);
    });
  }

  function deleteOrder(index) {
    orders.splice(index, 1);
    displayOrders();
  }

  displayOrders();
</script>

</body>
</html>
<div class="menu-item">
  <h3>Chicken Chop</h3>
  <p>Delicious fried chicken</p>
  <p>Price: RM10</p>

  <input type="number" placeholder="Quantity">
  <input type="text" placeholder="Remarks">

  <button>Add to Cart</button>
</div>
<script>

    document.querySelectorAll('.menu-item button').forEach(button => {
        button.addEventListener('click', () => {
        const menuItem = button.closest('.menu-item');
        const name = menuItem.querySelector('h3').textContent;
        const priceText = menuItem.querySelector('p:nth-child(3)').textContent;
        const price = parseFloat(priceText.replace('Price: RM', ''));
        const quantityInput = menuItem.querySelector('input[type="number"]');
        const remarkInput = menuItem.querySelector('input[type="text"]');
        const quantity = parseInt(quantityInput.value) || 0;
        const remark = remarkInput.value.trim();
    
        if (quantity > 0) {
            // Add item to cart (this is just a placeholder, you would need to implement cart logic)
            console.log(`Added to cart: ${name} x${quantity} - Remark: ${remark}`);
            // Clear inputs
            quantityInput.value = '';
            remarkInput.value = '';
        } else {
            alert('Please enter a valid quantity.');
        }
        });
    });