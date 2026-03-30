<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết sản phẩm - <?php echo htmlspecialchars($product['name']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <a href="/techshop/" class="btn btn-link">← Quay lại danh sách</a>
    <div class="row g-4">
        <div class="col-md-5">
            <?php
                $imgPath = '/techshop/public/images/' . ($product['image'] ?: 'placeholder.png');
                $filePath = __DIR__ . '/../../public/images/' . $product['image'];
                if (empty($product['image']) || !file_exists($filePath)) {
                    $imgPath = 'https://via.placeholder.com/500x500.png?text=No+Image';
                }

                $baseImageName = pathinfo($product['image'], PATHINFO_FILENAME);
                $baseImageExt = pathinfo($product['image'], PATHINFO_EXTENSION);
                $baseImageUrl = '/techshop/public/images/' . ($product['image'] ?: 'placeholder.png');

                $colorImageSuffix = [
                    'Xanh Đậm' => 'xanhdam',
                    'Cam Vũ Trụ' => 'camvutru',
                    'Bạc' => 'bac',
                ];

                function colorImageUrl($baseImageName, $baseImageExt, $suffix, $fallbackUrl) {
                    $candidatePath = __DIR__ . '/../../public/images/' . $baseImageName . '_' . $suffix . '.' . $baseImageExt;
                    if (!empty($baseImageName) && file_exists($candidatePath)) {
                        return '/techshop/public/images/' . $baseImageName . '_' . $suffix . '.' . $baseImageExt;
                    }
                    return $fallbackUrl;
                }
            ?>
            <img id="product-image" src="<?php echo htmlspecialchars($imgPath); ?>" class="img-fluid rounded-3" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
        <div class="col-md-7">
            <h1 class="mb-3"><?php echo htmlspecialchars($product['name']); ?></h1>
            <p class="text-muted">Thương hiệu: <?php echo htmlspecialchars($product['brand']); ?></p>
            <p class="fs-4 text-danger fw-bold" id="product-price"><?php echo number_format($product['price']); ?> VNĐ</p>
            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

            <div class="card mb-3">
                <div class="card-header">Thông số kỹ thuật</div>
                <div class="card-body">
                    <?php
                    $specText = trim($product['specs'] ?? '');
                    if (!empty($specText)):
                        // Chuẩn hoá newline/tab và khoảng trắng
                        $specText = str_replace(["\r", "\t"], ['', ': '], $specText);
                        $specText = preg_replace('/\s+/', ' ', $specText);
                        $specText = preg_replace('/\n\s*/', "\n", $specText);

                        $lines = array_values(array_filter(array_map('trim', explode("\n", $specText)), fn($line) => $line !== ''));
                        $specRows = [];
                        $currentGroup = null;
                        $count = count($lines);

                        for ($i = 0; $i < $count; $i++) {
                            $line = $lines[$i];

                            if (str_starts_with($line, '-')) {
                                $value = trim(substr($line, 1));
                                if ($currentGroup !== null) {
                                    $currentGroup['sub'][] = $value;
                                } else {
                                    $specRows[] = ['type' => 'plain', 'value' => $value];
                                }
                                continue;
                            }

                            $parts = explode(':', $line, 2);
                            if (count($parts) === 2) {
                                $key = trim($parts[0]);
                                $val = trim($parts[1]);
                                if ($val === '') {
                                    $currentGroup = ['type' => 'group', 'key' => $key, 'sub' => []];
                                    $specRows[] = &$currentGroup;
                                } else {
                                    // Tách giá trị nối liền nhiều mục (đặc biệt dòng cũ hợp nhất không xuống dòng)
                                    $candidateSubs = preg_split('/(?<=\p{L})(?=\p{Lu})/u', $val);
                                    $candidateSubs = array_values(array_filter(array_map('trim', $candidateSubs), fn($x) => $x !== ''));

                                    if (count($candidateSubs) > 1 && !str_contains($val, ',') && !str_contains($val, ';') && !str_contains($val, '-')) {
                                        $specRows[] = ['type' => 'group', 'key' => $key, 'sub' => $candidateSubs];
                                        $currentGroup = null;
                                    } else {
                                        $specRows[] = ['type' => 'kv', 'key' => $key, 'value' => $val];
                                        $currentGroup = null;
                                    }
                                }
                                continue;
                            }

                            // Kiểm tra cặp key/value 2 dòng (key dòng hiện tại, value dòng kế tiếp)
                            if ($i + 1 < $count && strpos($lines[$i + 1], ':') === false && !str_starts_with($lines[$i + 1], '-')) {
                                // Tập hợp các dòng liệt kê nếu sau key có nhiều dòng không key-value (dành cho nhóm)
                                $subLines = [];
                                for ($j = $i + 1; $j < $count; $j++) {
                                    if (str_starts_with($lines[$j], '-') || strpos($lines[$j], ':') !== false) {
                                        break;
                                    }
                                    $subLines[] = $lines[$j];
                                }

                                if (count($subLines) > 1) {
                                    $currentGroup = ['type' => 'group', 'key' => $line, 'sub' => $subLines];
                                    $specRows[] = $currentGroup;
                                    $i += count($subLines);
                                    continue;
                                }

                                // Cặp key-value 2 dòng
                                $specRows[] = ['type' => 'kv', 'key' => $line, 'value' => $lines[$i + 1]];
                                $i++;
                                $currentGroup = null;
                                continue;
                            }

                            if ($currentGroup !== null) {
                                $currentGroup['sub'][] = $line;
                            } else {
                                $specRows[] = ['type' => 'plain', 'value' => $line];
                            }
                        }
                    ?>
                        <table class="table table-bordered mb-0">
                            <tbody>
                                <?php foreach ($specRows as $row): ?>
                                    <?php if ($row['type'] === 'kv'): ?>
                                        <tr>
                                            <th style="width: 30%;"><?php echo htmlspecialchars($row['key']); ?></th>
                                            <td><?php echo htmlspecialchars($row['value']); ?></td>
                                        </tr>
                                    <?php elseif ($row['type'] === 'group'): ?>
                                        <tr>
                                            <th><?php echo htmlspecialchars($row['key']); ?></th>
                                            <td>
                                                <?php if (!empty($row['sub'])): ?>
                                                    <ul class="mb-0 ps-3">
                                                        <?php foreach ($row['sub'] as $subItem): ?>
                                                            <li><?php echo htmlspecialchars($subItem); ?></li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                <?php else: ?>
                                                    <span class="text-muted">(Không có thông tin chi tiết)</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="2"><?php echo htmlspecialchars($row['value']); ?></td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="text-muted mb-0">Chưa có thông số kỹ thuật. Admin vui lòng cập nhật ở trang quản trị sản phẩm.</p>
                    <?php endif; ?>
                </div>
            </div>

            <form action="/techshop/cart/add" method="POST" id="product-variant-form" class="mb-3">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="hidden" name="price" id="selected-price" value="<?php echo $product['price']; ?>">
                <input type="hidden" name="variant" id="selected-variant" value="1TB">
                <input type="hidden" name="color" id="selected-color" value="Xanh Đậm">

                <div class="mb-3">
                    <label class="form-label fw-bold">Phiên bản</label>
                    <div id="variant-buttons" class="btn-group" role="group" aria-label="Phiên bản">
                        <button type="button" class="btn btn-outline-secondary active" data-variant="1TB" data-offset="0">1TB</button>
                        <button type="button" class="btn btn-outline-secondary" data-variant="512GB" data-offset="-500000">512GB</button>
                        <button type="button" class="btn btn-outline-secondary" data-variant="256GB" data-offset="-1000000">256GB</button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Màu sắc</label>
                    <div id="color-buttons" class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary d-flex align-items-center p-2 active" data-color="Xanh Đậm" data-offset="0">
                            <img src="<?php echo htmlspecialchars(colorImageUrl($baseImageName, $baseImageExt, 'xanhdam', $baseImageUrl)); ?>" style="width: 45px; height:45px; object-fit:cover; margin-right:6px;" alt="Xanh Đậm">
                            Xanh Đậm
                        </button>
                        <button type="button" class="btn btn-outline-secondary d-flex align-items-center p-2" data-color="Cam Vũ Trụ" data-offset="300000">
                            <img src="<?php echo htmlspecialchars(colorImageUrl($baseImageName, $baseImageExt, 'camvutru', $baseImageUrl)); ?>" style="width: 45px; height:45px; object-fit:cover; margin-right:6px;" alt="Cam Vũ Trụ">
                            Cam Vũ Trụ
                        </button>
                        <button type="button" class="btn btn-outline-secondary d-flex align-items-center p-2" data-color="Bạc" data-offset="700000">
                            <img src="<?php echo htmlspecialchars(colorImageUrl($baseImageName, $baseImageExt, 'bac', $baseImageUrl)); ?>" style="width: 45px; height:45px; object-fit:cover; margin-right:6px;" alt="Bạc">
                            Bạc
                        </button>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Số lượng</label>
                    <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?php echo intval($product['stock']); ?>">
                </div>

                <button type="submit" class="btn btn-primary">Thêm vào giỏ</button>
            </form>

            <p><small>Kho hiện có: <?php echo intval($product['stock']); ?> sản phẩm</small></p>
        </div>
    </div>
</div>

<script>
    const basePrice = <?php echo floatval($product['price']); ?>;
    const priceDisplay = document.getElementById('product-price');
    const selectedPriceInput = document.getElementById('selected-price');
    const productImage = document.getElementById('product-image');

    function updateSelectedPrice() {
        const variantButton = document.querySelector('#variant-buttons button.active');
        const colorButton = document.querySelector('#color-buttons button.active');
        const variantOffset = parseFloat(variantButton?.dataset.offset || 0);
        const colorOffset = parseFloat(colorButton?.dataset.offset || 0);
        const newPrice = Math.max(0, basePrice + variantOffset + colorOffset);

        priceDisplay.textContent = new Intl.NumberFormat('vi-VN').format(newPrice) + ' VNĐ';
        selectedPriceInput.value = newPrice.toFixed(2);
        selectedVariantInput.value = variantButton?.dataset.variant || '1TB';
        selectedColorInput.value = colorButton?.dataset.color || 'Xanh Đậm';
    }

    function updateSelectedImage(color) {
        const colorCode = colorImageMap[color] || null;
        if (!colorCode) {
            productImage.src = defaultImage;
            return;
        }

        const imageCandidate = `/techshop/public/images/${baseImageName}_${colorCode}.${baseImageExt}`;
        const defaultColorImage = `/techshop/public/images/${baseImageName}.${baseImageExt}`;
        const testImg = new Image();
        testImg.onload = function() {
            productImage.src = imageCandidate;
        };
        testImg.onerror = function() {
            if (baseImageName && baseImageExt) {
                productImage.src = defaultColorImage;
                return;
            }
            productImage.src = defaultImage;
        };
        testImg.src = imageCandidate;
    }

    const variantButtons = document.querySelectorAll('#variant-buttons button');
    const colorButtons = document.querySelectorAll('#color-buttons button');
    const selectedVariantInput = document.getElementById('selected-variant');
    const selectedColorInput = document.getElementById('selected-color');

    variantButtons.forEach(b => {
        b.addEventListener('click', () => {
            variantButtons.forEach(x => x.classList.remove('active'));
            b.classList.add('active');
            selectedVariantInput.value = b.dataset.variant;
            updateSelectedPrice();
        });
    });

    colorButtons.forEach(b => {
        b.addEventListener('click', () => {
            colorButtons.forEach(x => x.classList.remove('active'));
            b.classList.add('active');
            selectedColorInput.value = b.dataset.color;
            updateSelectedPrice();
            updateSelectedImage(b.dataset.color);
        });
    });

    // set map and default image metadata
    const colorImageMap = <?php echo json_encode($colorImageSuffix); ?>;
    const defaultImage = productImage.src;
    const baseImageName = '<?php echo addslashes($baseImageName); ?>';
    const baseImageExt = '<?php echo addslashes($baseImageExt); ?>';

    updateSelectedPrice();
    updateSelectedImage(selectedColorInput.value);
</script>
</body>
</html>