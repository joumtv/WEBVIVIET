<?php
include "connect.php";

// Chỉ lấy about, link, contact (không lấy social, policy)
$sql = "SELECT section, title, content, url
        FROM footer_content
        WHERE section IN ('about','link','contact')
        ORDER BY FIELD(section,'about','link','contact'), sort_order";

$rs = $conn->query($sql);

// Kiểm tra lỗi truy vấn
if (!$rs) {
    die("Lỗi truy vấn SQL: " . $conn->error);
}

$footer = [];
while ($r = $rs->fetch_assoc()) {
    $footer[$r['section']][] = $r;
}
?>

<!-- Kiểm tra và nhúng footer.css nếu chưa nhúng -->
<?php if (!isset($css_included) || !$css_included): ?>
    <link rel="stylesheet" href="/webviviet/footer.css?v=<?= time() ?>">
    <?php $css_included = true; ?>
<?php endif; ?>

<footer class="site-footer bg-dark text-light pt-5">
  <div class="container">
    <div class="row">
      <!-- About -->
      <?php if (!empty($footer['about'])): ?>
        <div class="col-md-4 mb-4">
          <h5><?= htmlspecialchars($footer['about'][0]['title']) ?></h5>
          <p><?= nl2br(htmlspecialchars($footer['about'][0]['content'])) ?></p>
        </div>
      <?php endif; ?>

      <!-- Liên Kết -->
      <?php if (!empty($footer['link'])): ?>
        <div class="col-md-4 mb-4">
          <h5>Liên Kết</h5>
          <ul class="list-unstyled">
            <?php foreach($footer['link'] as $lnk): ?>
              <li><a href="<?= htmlspecialchars($lnk['url']) ?>" class="text-light"><?= htmlspecialchars($lnk['content']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <!-- Liên Hệ -->
      <?php if (!empty($footer['contact'])): ?>
        <div class="col-md-4 mb-4">
          <h5>Liên Hệ</h5>
          <?php foreach($footer['contact'] as $ct): ?>
            <p><?= nl2br(htmlspecialchars($ct['content'])) ?></p>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>

    <hr class="border-secondary">
    <p class="text-center mb-0">© <?= date('Y') ?> Vị Việt. All Rights Reserved.</p>
  </div>
</footer>