<?php
declare(strict_types=1);

/** Định dạng số tiền; mặc định tương thích cách gọi ban đầu. */
function formatPrice(float|int $price, string $currency = '', int $decimals = 0): string
{
    $formatted = number_format((float) $price, $decimals, ',', '.');
    return $currency === '' ? $formatted : $formatted . ' ' . $currency;
}

function getTotalQuantity(array $products): int
{
    return array_sum(array_map(
        static fn(array $product): int => (int) ($product['quantity'] ?? 0),
        $products
    ));
}

function getTotalPrice(array $products): float
{
    return array_sum(array_map(
        static fn(array $product): float => (int) ($product['quantity'] ?? 0)
            * (float) ($product['price'] ?? 0),
        $products
    ));
}

function showProductTable(array $products, string $tableTitle, string $currency = '', int $decimals = 0): void
{
    ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <caption class="caption-top fw-semibold text-primary">
                <?= htmlspecialchars($tableTitle, ENT_QUOTES, 'UTF-8') ?>
            </caption>
            <thead class="table-light">
                <tr>
                    <th scope="col">Mã</th>
                    <th scope="col">Tên sản phẩm</th>
                    <th scope="col" class="text-end">Số lượng</th>
                    <th scope="col" class="text-end">Giá nhập</th>
                    <th scope="col" class="text-end">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?= htmlspecialchars((string) $product['id'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars((string) $product['proname'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-end"><?= number_format((int) $product['quantity']) ?></td>
                        <td class="text-end text-nowrap">
                            <?= htmlspecialchars(formatPrice($product['price'], $currency, $decimals), ENT_QUOTES, 'UTF-8') ?>
                        </td>
                        <td class="text-end text-nowrap fw-semibold">
                            <?php
                            $total = (int) $product['quantity'] * (float) $product['price'];
                            echo htmlspecialchars(formatPrice($total, $currency, $decimals), ENT_QUOTES, 'UTF-8');
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light">
                <tr>
                    <th colspan="2">Tổng cộng</th>
                    <th class="text-end"><?= number_format(getTotalQuantity($products)) ?></th>
                    <th></th>
                    <th class="text-end text-nowrap">
                        <?= htmlspecialchars(formatPrice(getTotalPrice($products), $currency, $decimals), ENT_QUOTES, 'UTF-8') ?>
                    </th>
                </tr>
            </tfoot>
        </table>
    </div>
    <?php
}
