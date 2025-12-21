<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';

require_role(['quan_ly', 'chu']);
$page_title = 'Tao phieu nhap';

$err = '';
$nha_cung_cap_id = 0;
$ghi_chu = '';

$ncc = $pdo->query("SELECT id, ten_nha_cung_cap FROM nha_cung_cap ORDER BY ten_nha_cung_cap")->fetchAll();
$sp = $pdo->query("SELECT id, ma_san_pham, ten_san_pham, gia_nhap_mac_dinh FROM san_pham WHERE trang_thai=1 ORDER BY ten_san_pham")->fetchAll();

if (is_post()) {
  csrf_validate();

  $nha_cung_cap_id = (int) ($_POST['nha_cung_cap_id'] ?? 0);
  $ghi_chu = post_str('ghi_chu');

  $sp_ids = $_POST['san_pham_id'] ?? [];
  $so_luong = $_POST['so_luong'] ?? [];
  $don_gia = $_POST['don_gia'] ?? [];

  $items = [];
  $tong = 0;

  for ($i = 0; $i < count($sp_ids); $i++) {
    $sid = (int) $sp_ids[$i];
    $qty = (int) ($so_luong[$i] ?? 0);
    $price = (float) ($don_gia[$i] ?? 0);

    if ($sid <= 0)
      continue;
    if ($qty <= 0)
      continue;

    // kiem tra san pham ton tai va dang hoat dong
    $chk = $pdo->prepare("SELECT id FROM san_pham WHERE id=? AND trang_thai=1");
    $chk->execute([$sid]);
    if (!$chk->fetchColumn()) {
      $err = 'Co san pham khong hop le. Vui long kiem tra lai.';
      break;
    }

    $line = $qty * $price;
    $items[] = ['san_pham_id' => $sid, 'so_luong' => $qty, 'don_gia' => $price, 'thanh_tien' => $line];
    $tong += $line;
  }

  if ($err === '') {
    if (count($items) === 0) {
      $err = 'Vui long them it nhat 1 dong hang (san pham + so luong).';
    } else {
      $user = current_user();
      $nguoi_tao_id = (int) $user['id'];

      try {
        $pdo->beginTransaction();

        $st = $pdo->prepare("
          INSERT INTO phieu_nhap(ngay_nhap, nha_cung_cap_id, nguoi_tao_id, ghi_chu, trang_thai, tong_tien)
          VALUES (CURRENT_TIMESTAMP, ?, ?, ?, 'da_nhap', ?)
        ");
        $st->execute([
          $nha_cung_cap_id > 0 ? $nha_cung_cap_id : null,
          $nguoi_tao_id,
          $ghi_chu !== '' ? $ghi_chu : null,
          $tong
        ]);
        $phieu_id = (int) $pdo->lastInsertId();

        $st2 = $pdo->prepare("
          INSERT INTO phieu_nhap_ct(phieu_nhap_id, san_pham_id, so_luong, don_gia, thanh_tien)
          VALUES (?,?,?,?,?)
        ");
        foreach ($items as $it) {
          $st2->execute([$phieu_id, $it['san_pham_id'], $it['so_luong'], $it['don_gia'], $it['thanh_tien']]);
        }

        $pdo->commit();

        log_action($pdo, 'Tạo phiếu nhập', $phieu_id, 'Tổng tiền: ' . money($tong));

        flash_set('success', 'Da tao phieu nhap #' . $phieu_id);
        redirect('nhap_hang/xem_phieu.php?id=' . $phieu_id);
      } catch (Throwable $e) {
        if ($pdo->inTransaction())
          $pdo->rollBack();
        $err = 'Loi khi tao phieu nhap.';
      }
    }
  }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card">
  <h2>Tao phieu nhap</h2>
  <div class="muted">Nhap hang vao kho (chi phi nhap).</div>
  <?php if ($err !== ''): ?>
    <div class="alert alert-danger"><?php echo e($err); ?></div><?php endif; ?>

  <form method="post">
    <?php echo csrf_input(); ?>

    <div class="form-row">
      <div class="form-group">
        <label>Nha cung cap (tuy chon)</label>
        <select name="nha_cung_cap_id">
          <option value="0">-- Khong chon --</option>
          <?php foreach ($ncc as $n): ?>
            <option value="<?php echo (int) $n['id']; ?>" <?php echo ($nha_cung_cap_id == (int) $n['id']) ? 'selected' : ''; ?>>
              <?php echo e($n['ten_nha_cung_cap']); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group">
        <label>Ghi chu</label>
        <input name="ghi_chu" value="<?php echo e($ghi_chu); ?>">
      </div>
    </div>

    <div class="card" style="margin-top:12px;">
      <div class="actions" style="justify-content:space-between;">
        <h3>Danh sach hang nhap</h3>
        <button id="add_item_btn" class="btn btn-outline">+ Them dong</button>
      </div>

      <table id="items_table" class="table" style="margin-top:10px;">
        <thead>
          <tr>
            <th style="width:40%;">San pham</th>
            <th style="width:12%;">So luong</th>
            <th style="width:16%;">Don gia</th>
            <th style="width:16%;">Thanh tien</th>
            <th style="width:10%;">Xoa</th>
          </tr>
        </thead>
        <tbody>
          <!-- Mac dinh 1 dong -->
          <tr>
            <td>
              <select class="sp_select" name="san_pham_id[]">
                <option value="0">-- Chon san pham --</option>
                <?php foreach ($sp as $p): ?>
                  <option value="<?php echo (int) $p['id']; ?>" data-gia="<?php echo (float) $p['gia_nhap_mac_dinh']; ?>">
                    <?php echo e($p['ma_san_pham'] . ' - ' . $p['ten_san_pham']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </td>
            <td><input name="so_luong[]" type="number" min="0" step="1" value="1"></td>
            <td><input name="don_gia[]" type="number" min="0" step="0.01" value="0"></td>
            <td class="line_total">0</td>
            <td><a href="#" class="btn btn-small btn-danger remove_row_btn">X</a></td>
          </tr>
        </tbody>
      </table>

      <template id="item_row_tpl">
        <tr>
          <td>
            <select class="sp_select" name="san_pham_id[]">
              <option value="0">-- Chon san pham --</option>
              <?php foreach ($sp as $p): ?>
                <option value="<?php echo (int) $p['id']; ?>" data-gia="<?php echo (float) $p['gia_nhap_mac_dinh']; ?>">
                  <?php echo e($p['ma_san_pham'] . ' - ' . $p['ten_san_pham']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </td>
          <td><input name="so_luong[]" type="number" min="0" step="1" value="1"></td>
          <td><input name="don_gia[]" type="number" min="0" step="0.01" value="0"></td>
          <td class="line_total">0</td>
          <td><a href="#" class="btn btn-small btn-danger remove_row_btn">X</a></td>
        </tr>
      </template>

      <div class="hr"></div>
      <div style="display:flex; justify-content:flex-end; gap:18px; font-size:16px;">
        <div><b>Tong tien:</b> <span id="tong_tien">0</span></div>
      </div>
    </div>

    <div class="actions">
      <button class="btn" type="submit">Luu phieu nhap</button>
      <a class="btn btn-outline" href="<?php echo e(url('nhap_hang/danh_sach.php')); ?>">Quay lai</a>
    </div>
  </form>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>