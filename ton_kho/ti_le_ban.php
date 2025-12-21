<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_login();
$page_title = 'Tỉ lệ bán hàng';

$tu_ngay = get_str('tu_ngay', date('Y-m-01')); // Default to first day of current month
$den_ngay = get_str('den_ngay', date('Y-m-d'));

$q = get_str('q', '');
$page = (int) get_str('page', '1');
if ($page < 1)
    $page = 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// SQL to calculate Sales Ratio: (Sold) / (Sold + Current Stock) * 100
// We use a specific date range for "Sold" to make it more meaningful
$sql = "
SELECT * FROM (
    SELECT sp.id, sp.ma_san_pham, sp.ten_san_pham, sp.don_vi_tinh,
           COALESCE(nhap_all.tong_nhap, 0) - COALESCE(ban_all.tong_ban, 0) AS ton_hien_tai,
           COALESCE(ban_range.tong_ban_range, 0) AS ban_trong_ky
    FROM san_pham sp
    -- Total stock ever entered (for current stock calculation)
    LEFT JOIN (
      SELECT pnct.san_pham_id, SUM(pnct.so_luong) AS tong_nhap
      FROM phieu_nhap_ct pnct
      JOIN phieu_nhap pn ON pn.id = pnct.phieu_nhap_id
      WHERE pn.trang_thai <> 'da_huy'
      GROUP BY pnct.san_pham_id
    ) nhap_all ON nhap_all.san_pham_id = sp.id
    -- Total sales ever made (for current stock calculation)
    LEFT JOIN (
      SELECT hdct.san_pham_id, SUM(hdct.so_luong) AS tong_ban
      FROM hoa_don_ct hdct
      JOIN hoa_don hd ON hd.id = hdct.hoa_don_id
      WHERE hd.trang_thai <> 'da_huy'
      GROUP BY hdct.san_pham_id
    ) ban_all ON ban_all.san_pham_id = sp.id
    -- Sales specifically in the selected date range
    LEFT JOIN (
      SELECT hdct.san_pham_id, SUM(hdct.so_luong) AS tong_ban_range
      FROM hoa_don_ct hdct
      JOIN hoa_don hd ON hd.id = hdct.hoa_don_id
      WHERE hd.trang_thai <> 'da_huy' 
        AND hd.ngay_lap >= ? AND hd.ngay_lap <= ?
      GROUP BY hdct.san_pham_id
    ) ban_range ON ban_range.san_pham_id = sp.id
    WHERE sp.trang_thai = 1
) sub
WHERE 1=1
";

$params = [$tu_ngay . " 00:00:00", $den_ngay . " 23:59:59"];

if ($q !== '') {
    $sql .= " AND (sub.ma_san_pham LIKE ? OR sub.ten_san_pham LIKE ?)";
    $params[] = "%{$q}%";
    $params[] = "%{$q}%";
}

// Get total count for pagination
$count_sql = "SELECT COUNT(*) FROM (" . $sql . ") AS total_filtered";
$count_st = $pdo->prepare($count_sql);
$count_st->execute($params);
$total_items = (int) $count_st->fetchColumn();
$total_pages = ceil($total_items / $limit);

$sql .= " ORDER BY sub.ban_trong_ky DESC LIMIT $limit OFFSET $offset";
$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <div class="page-header" style="border:none; margin:0; padding:0;">
        <h2><i class="fas fa-chart-pie" style="color: var(--primary);"></i> Tỉ lệ bán hàng</h2>
    </div>
    <div class="muted" style="margin: 8px 0 16px;">
        Hiệu suất bán hàng: <code>(Bán trong kỳ) / (Bán trong kỳ + Tồn hiện tại)</code>. Giúp đánh giá tốc độ tiêu thụ
        sản phẩm.
    </div>

    <div class="actions" style="flex-wrap: wrap; gap: 16px;">
        <form method="get" style="display:flex; gap:12px; align-items:flex-end; flex-wrap:wrap;">
            <div>
                <label style="display:block; margin-bottom:4px; font-size:0.9em;">Từ ngày</label>
                <input type="date" name="tu_ngay" value="<?php echo e($tu_ngay); ?>" style="width:160px;">
            </div>
            <div>
                <label style="display:block; margin-bottom:4px; font-size:0.9em;">Đến ngày</label>
                <input type="date" name="den_ngay" value="<?php echo e($den_ngay); ?>" style="width:160px;">
            </div>
            <div>
                <input name="q" placeholder="Tìm mã/tên sản phẩm" value="<?php echo e($q); ?>" style="width:200px;">
            </div>
            <button class="btn btn-outline" type="submit"><i class="fas fa-search"></i> Xem kết quả</button>
        </form>
    </div>
</div>

<table class="table" style="margin-top: 20px;">
    <thead>
        <tr>
            <th>Mã SP</th>
            <th>Tên sản phẩm</th>
            <th style="text-align: center;">Đã bán (kỳ)</th>
            <th style="text-align: center;">Tồn hiện tại</th>
            <th style="width: 300px;">Tỉ lệ tiêu thụ</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($rows as $r): ?>
            <?php
            $sold = (int) $r['ban_trong_ky'];
            $stock = (int) $r['ton_hien_tai'];
            $total = $sold + $stock;
            $ratio = ($total > 0) ? ($sold / $total) * 100 : 0;

            $bar_color = 'var(--success)';
            if ($ratio < 30)
                $bar_color = 'var(--danger)';
            elseif ($ratio < 70)
                $bar_color = 'var(--warning)';
            ?>
            <tr>
                <td><code><?php echo e($r['ma_san_pham']); ?></code></td>
                <td><strong><?php echo e($r['ten_san_pham']); ?></strong></td>
                <td style="text-align: center;"><span class="badge badge-ok"><?php echo e((string) $sold); ?></span></td>
                <td style="text-align: center;"><span class="badge badge-info"><?php echo e((string) $stock); ?></span></td>
                <td>
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div
                            style="flex-grow: 1; height: 12px; background: #eee; border-radius: 6px; overflow: hidden; position: relative;">
                            <div
                                style="width: <?php echo $ratio; ?>%; height: 100%; background: <?php echo $bar_color; ?>; transition: width 0.5s ease;">
                            </div>
                        </div>
                        <strong style="min-width: 50px; text-align: right;"><?php echo round($ratio, 1); ?>%</strong>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if ($total_pages > 1): ?>
    <div class="pagination">
        <a href="<?php echo url('ton_kho/ti_le_ban.php?' . http_build_query(array_merge($_GET, ['page' => $page - 1]))); ?>"
            class="pagination-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
            <i class="fas fa-chevron-left"></i>
        </a>
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="<?php echo url('ton_kho/ti_le_ban.php?' . http_build_query(array_merge($_GET, ['page' => $i]))); ?>"
                class="pagination-item <?php echo $i === $page ? 'active' : ''; ?>">
                <?php echo $i; ?>
            </a>
        <?php endfor; ?>
        <a href="<?php echo url('ton_kho/ti_le_ban.php?' . http_build_query(array_merge($_GET, ['page' => $page + 1]))); ?>"
            class="pagination-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
            <i class="fas fa-chevron-right"></i>
        </a>
    </div>
<?php endif; ?>

<style>
    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 24px;
        padding-bottom: 24px;
    }

    .pagination-item {
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 14px;
        border-radius: 8px;
        background: var(--panel);
        border: 1px solid var(--border);
        color: var(--text-secondary);
        font-size: 14px;
        font-weight: 500;
        transition: var(--transition);
        text-decoration: none;
    }

    .pagination-item:hover {
        background: rgba(99, 102, 241, 0.1);
        border-color: var(--primary-light);
        color: var(--primary-light);
    }

    .pagination-item.active {
        background: var(--gradient-primary);
        border-color: transparent;
        color: white;
        box-shadow: var(--shadow-glow);
    }

    .pagination-item.disabled {
        opacity: 0.5;
        cursor: not-allowed;
        pointer-events: none;
    }
</style>

<?php include __DIR__ . '/../includes/footer.php'; ?>