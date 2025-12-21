<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';

require_login();
$page_title = 'Cảnh báo tồn kho';

$q = get_str('q', '');
$page = (int) get_str('page', '1');
if ($page < 1)
    $page = 1;
$limit = 10;
$offset = ($page - 1) * $limit;

// SQL to find products where current stock <= alert threshold
$sql = "
SELECT * FROM (
    SELECT sp.id, sp.ma_san_pham, sp.ten_san_pham, sp.don_vi_tinh, sp.canh_bao_ton,
           (COALESCE(nhap.tong_nhap, 0) - COALESCE(ban.tong_ban, 0)) AS ton
    FROM san_pham sp
    LEFT JOIN (
      SELECT pnct.san_pham_id, SUM(pnct.so_luong) AS tong_nhap
      FROM phieu_nhap_ct pnct
      JOIN phieu_nhap pn ON pn.id = pnct.phieu_nhap_id
      WHERE pn.trang_thai <> 'da_huy'
      GROUP BY pnct.san_pham_id
    ) nhap ON nhap.san_pham_id = sp.id
    LEFT JOIN (
      SELECT hdct.san_pham_id, SUM(hdct.so_luong) AS tong_ban
      FROM hoa_don_ct hdct
      JOIN hoa_don hd ON hd.id = hdct.hoa_don_id
      WHERE hd.trang_thai <> 'da_huy'
      GROUP BY hdct.san_pham_id
    ) ban ON ban.san_pham_id = sp.id
    WHERE sp.trang_thai = 1
) sub
WHERE sub.ton <= sub.canh_bao_ton
";

$params = [];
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

$sql .= " ORDER BY sub.ton ASC LIMIT $limit OFFSET $offset";
$st = $pdo->prepare($sql);
$st->execute($params);
$rows = $st->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
    <div class="page-header" style="border:none; margin:0; padding:0;">
        <h2><i class="fas fa-exclamation-triangle" style="color: var(--danger);"></i> Cảnh báo tồn kho</h2>
    </div>
    <div class="muted" style="margin: 8px 0 16px;">
        Danh sách sản phẩm có số lượng tồn kho chạm hoặc thấp hơn ngưỡng cảnh báo.
    </div>

    <div class="actions">
        <form method="get" style="display:flex; gap:8px; align-items:center;">
            <input name="q" placeholder="Tìm mã/tên sản phẩm" value="<?php echo e($q); ?>" style="width:260px;">
            <button class="btn btn-outline" type="submit"><i class="fas fa-search"></i> Lọc</button>
        </form>
        <a class="btn btn-outline" href="<?php echo e(url('ton_kho/tong_quan.php')); ?>"><i
                class="fas fa-warehouse"></i> Xem tất cả kho</a>
    </div>
</div>

<?php if (empty($rows)): ?>
    <div class="alert alert-ok" style="margin-top: 20px;">
        <i class="fas fa-check-circle"></i> Hiện tại không có sản phẩm nào ở mức tồn kho thấp.
    </div>
<?php else: ?>
    <table class="table" style="margin-top: 20px;">
        <thead>
            <tr>
                <th>Mã SP</th>
                <th>Tên sản phẩm</th>
                <th>ĐVT</th>
                <th style="text-align: center;">Ngưỡng cảnh báo</th>
                <th style="text-align: center;">Tồn hiện tại</th>
                <th style="text-align: center;">Mức độ</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $r): ?>
                <?php
                $ton = (int) $r['ton'];
                $threshold = (int) $r['canh_bao_ton'];
                $percent = ($threshold > 0) ? ($ton / $threshold) : 0;

                $badge_class = 'badge-danger';
                $level = 'Cực thấp';
                if ($ton > $threshold * 0.5) {
                    $badge_class = 'badge-warn';
                    $level = 'Sắp hết';
                }
                ?>
                <tr>
                    <td><code><?php echo e($r['ma_san_pham']); ?></code></td>
                    <td><strong><?php echo e($r['ten_san_pham']); ?></strong></td>
                    <td><?php echo e($r['don_vi_tinh']); ?></td>
                    <td style="text-align: center;"><span class="badge"
                            style="background: #eee; color: #666;"><?php echo e((string) $threshold); ?></span></td>
                    <td style="text-align: center;">
                        <span class="badge <?php echo $badge_class; ?>" style="font-size: 1.1em; font-weight: 700;">
                            <?php echo e((string) $ton); ?>
                        </span>
                    </td>
                    <td style="text-align: center;">
                        <span class="badge <?php echo $badge_class; ?>"><?php echo $level; ?></span>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if ($total_pages > 1): ?>
        <div class="pagination">
            <a href="<?php echo url('ton_kho/canh_bao.php?' . http_build_query(array_merge($_GET, ['page' => $page - 1]))); ?>"
                class="pagination-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                <i class="fas fa-chevron-left"></i>
            </a>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="<?php echo url('ton_kho/canh_bao.php?' . http_build_query(array_merge($_GET, ['page' => $i]))); ?>"
                    class="pagination-item <?php echo $i === $page ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            <a href="<?php echo url('ton_kho/canh_bao.php?' . http_build_query(array_merge($_GET, ['page' => $page + 1]))); ?>"
                class="pagination-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    <?php endif; ?>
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