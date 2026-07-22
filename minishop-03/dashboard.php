<?php

declare(strict_types=1);

session_start();

// Guard: chua dang nhap -> ve login
if (empty($_SESSION['auth'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/data.php';

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// ===== Xu ly POST "dat thu" -> luu vao $_SESSION['orders'] =====
// PRG pattern: POST -> redirect -> GET, tranh F5 submit lai
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'order') {
    $sku = trim($_POST['sku'] ?? '');
    $qty = (int) ($_POST['qty'] ?? 0);

    $validSku = false;
    foreach ($productObjects as $p) {
        if ($p->sku === $sku) {
            $validSku = true;
            break;
        }
    }

    if ($validSku && $qty > 0) {
        $_SESSION['orders'][] = [
            'sku' => $sku,
            'qty' => $qty,
            'at' => date('H:i:s'),
        ];
    }

    header('Location: dashboard.php');
    exit;
}

$orders = $_SESSION['orders'] ?? [];
$total = inventoryValueFromObjects($productObjects);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<title>MiniShop — Dashboard (Buoi 3)</title>
<style>
  body { font-family: system-ui, Arial, sans-serif; max-width: 960px; margin: 40px auto; padding: 0 16px; color: #222; }
  h1 { font-size: 1.4rem; }
  .topbar { display: flex; justify-content: space-between; align-items: center; }
  .topbar a { color: #dc2626; text-decoration: none; font-weight: 600; }
  table { border-collapse: collapse; width: 100%; margin-top: 16px; }
  th, td { border: 1px solid #ccc; padding: .5rem .75rem; text-align: left; font-size: .95rem; }
  th { background: #f3f4f6; }
  .box { background: #f9f9f9; border: 1px solid #ddd; padding: 16px; border-radius: 6px; margin-top: 28px; }
  .box select, .box input { padding: 6px 8px; margin-right: 8px; }
  .box button { padding: 8px 16px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
  .box button:hover { background: #1d4ed8; }
  .total { font-size: 1.05rem; }
</style>
</head>
<body>

<div class="topbar">
    <h1>MiniShop Dashboard (OOP)</h1>
    <a href="logout.php">Dang xuat</a>
</div>

<p>Xin chao, <strong><?= h($_SESSION['username']) ?></strong>.</p>
<p>So san pham: <?= count($productObjects) ?></p>
<p class="total">Tong gia tri kho: <strong><?= $total ?></strong></p>

<table>
    <thead>
        <tr>
            <th>SKU</th>
            <th>Ten</th>
            <th>Danh muc</th>
            <th>Gia</th>
            <th>SL</th>
            <th>Thanh tien</th>
            <th>Muc ton</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($productObjects as $p): ?>
            <tr>
                <td><?= h($p->sku) ?></td>
                <td><?= h($p->name) ?></td>
                <td><?= h($categoryMap[$p->categoryId] ?? '—') ?></td>
                <td><?= $p->price ?></td>
                <td><?= $p->qty ?></td>
                <td><?= $p->lineTotal() ?></td>
                <td><?= h($p->stockLevel()) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="box">
    <h2 style="margin-top:0;">Dat thu (luu Session)</h2>
    <form method="post" action="dashboard.php">
        <input type="hidden" name="action" value="order">
        <select name="sku" required>
            <?php foreach ($productObjects as $p): ?>
                <option value="<?= h($p->sku) ?>"><?= h($p->sku . ' — ' . $p->name) ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="qty" min="1" value="1" required>
        <button type="submit">Dat thu</button>
    </form>
</div>

<div class="box">
    <h2 style="margin-top:0;">Danh sach order (Session)</h2>
    <?php if (empty($orders)): ?>
        <p>Chua co order nao. Thu them 1 order roi F5 de kiem tra Session con giu.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>SKU</th>
                    <th>So luong</th>
                    <th>Thoi gian</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $i => $order): ?>
                    <tr>
                        <td><?= $i + 1 ?></td>
                        <td><?= h($order['sku']) ?></td>
                        <td><?= (int) $order['qty'] ?></td>
                        <td><?= h($order['at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>
