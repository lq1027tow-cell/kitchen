<?php

function completeOrder(array $orders, string $id): array
{
    return array_values(array_filter($orders, function ($order) use ($id) {
        return (string) ($order['id'] ?? '') !== $id;
    }));
}

function renderKitchenDashboard(array $orders): void
{
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Kitchen Staff Dashboard</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f4f4f4;
                margin: 0;
            }

            h1 {
                text-align: center;
                margin: 24px 0;
            }

            .container {
                display: flex;
                flex-wrap: wrap;
                gap: 15px;
                padding: 20px;
            }

            .ticket {
                background: #fff;
                padding: 15px;
                border-radius: 10px;
                width: 250px;
                box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            }

            .ticket h3 {
                margin: 0 0 10px;
            }

            .ticket ul {
                padding-left: 18px;
            }

            .ticket button {
                background: #d33;
                color: #fff;
                border: none;
                padding: 8px;
                cursor: pointer;
                border-radius: 5px;
                width: 100%;
                margin-top: 10px;
            }
        </style>
    </head>
    <body>
        <h1>Kitchen Staff Dashboard</h1>
        <div class="container">
            <?php foreach ($orders as $order): ?>
                <div class="ticket">
                    <h3>Order #<?php echo htmlspecialchars((string) ($order['id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?></h3>
                    <p><strong>Table:</strong> <?php echo !empty($order['table']) ? htmlspecialchars((string) $order['table'], ENT_QUOTES, 'UTF-8') : 'Takeaway'; ?></p>
                    <p><strong>Total:</strong> RM <?php echo number_format((float) ($order['price'] ?? 0), 2); ?></p>
                    <p><strong>Items:</strong></p>
                    <ul>
                        <?php foreach (($order['items'] ?? []) as $item): ?>
                            <li><?php echo htmlspecialchars((string) $item, ENT_QUOTES, 'UTF-8'); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <form method="post">
                        <input type="hidden" name="complete_id" value="<?php echo htmlspecialchars((string) ($order['id'] ?? ''), ENT_QUOTES, 'UTF-8'); ?>">
                        <button type="submit">Delete</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </body>
    </html>
    <?php
}

?>