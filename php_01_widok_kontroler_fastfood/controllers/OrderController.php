<?php
declare(strict_types=1);

final class OrderController
{
    public function form(): void
    {
        $menu = require __DIR__ . '/../data/menu.php';

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $_SESSION['csrf'] = bin2hex(random_bytes(16));

        include __DIR__ . '/../views/order_form.php';
    }

    public function submit(array $post): void
    {
        $menu = require __DIR__ . '/../data/menu.php';

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $tokenOk = isset($post['csrf'], $_SESSION['csrf'])
            && hash_equals($_SESSION['csrf'], (string)$post['csrf']);
        if (!$tokenOk) {
            http_response_code(419);
            echo 'Nieprawidłowy token formularza.';
            return;
        }

        $clientName  = trim((string)($post['name']  ?? ''));
        $clientPhone = trim((string)($post['phone'] ?? ''));

        $rawQty   = $post['qty'] ?? [];
        $items    = [];
        $subtotal = 0.0;

        foreach ($menu as $id => [$label, $price]) {
            $qty = $rawQty[$id] ?? null;
            $q = filter_var($qty, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
            if ($q === false || $q === null) $q = 0;

            if ($q > 0) {
                $line = $q * (float)$price;
                $items[] = [
                    'id'    => $id,
                    'name'  => $label,
                    'qty'   => $q,
                    'price' => (float)$price,
                    'line'  => round($line, 2),
                ];
                $subtotal += $line;
            }
        }

        $delivery = ($subtotal > 0 && $subtotal < 50.0) ? 9.99 : 0.0;
        $total    = round($subtotal + $delivery, 2);

        $result = [
            'clientName'  => $clientName,
            'clientPhone' => $clientPhone,
            'items'       => $items,
            'subtotal'    => round($subtotal, 2),
            'delivery'    => $delivery,
            'total'       => $total,
        ];

        include __DIR__ . '/../views/order_summary.php';
    }
}
