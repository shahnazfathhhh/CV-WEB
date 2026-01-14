<?php
require 'db.php';

#Profile
$stmt = $pdo->query("SELECT * FROM profile ORDER BY id DESC LIMIT 1");
$profile = $stmt->fetch();
if (!$profile) {
    die("No profile found. Please insert one row into profile table or use the upload form.");
}

#HTML
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>CV - <?= htmlspecialchars($profile['name']) ?></title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="container">
    <aside class="side">
      <div class="photo-wrap">
        <?php if (!empty($profile['photo_path']) && file_exists($profile['photo_path'])): ?>
          <img src="<?= htmlspecialchars($profile['photo_path']) ?>" alt="Foto <?= htmlspecialchars($profile['name']) ?>">
        <?php else: ?>
          <div class="photo-placeholder">No Photo</div>
        <?php endif; ?>
      </div>

      <h1 class="name"><?= htmlspecialchars($profile['name']) ?></h1>
      <p class="title"><?= htmlspecialchars($profile['title']) ?></p>

      <div class="contact">
        <?php if ($profile['location']): ?><div>📍 <?= htmlspecialchars($profile['location']) ?></div><?php endif; ?>
        <?php if ($profile['email']): ?><div>✉️ <a href="mailto:<?= htmlspecialchars($profile['email']) ?>"><?= htmlspecialchars($profile['email']) ?></a></div><?php endif; ?>
        <?php if ($profile['phone']): ?><div>📞 <?= htmlspecialchars($profile['phone']) ?></div><?php endif; ?>
        <?php if ($profile['linkedin']): ?><div>🔗 <a href="<?= htmlspecialchars($profile['linkedin']) ?>" target="_blank">LinkedIn</a></div><?php endif; ?>
      </div>

      <hr>
      <h2>About</h2>
      <p><?= nl2br(htmlspecialchars($profile['about'])) ?></p>
      <h2>Skills</h2>
      <p><strong>Hard Skill:</strong> <?= nl2br(htmlspecialchars($profile['hard_skill'])) ?></p>
      <p><strong>Soft Skill:</strong> <?= nl2br(htmlspecialchars($profile['soft_skill'])) ?></p>
      <p><strong>Language:</strong> <?= nl2br(htmlspecialchars($profile['language'])) ?></p>

      <hr>
      <p style="font-size:1rem">Upload file: <a href="upload.php">Upload Page</a></p>
    </aside>

    <main class="main">
      <section class="section">
        <h2>Organization</h2>
        <div class="item">
          <h4>Student Intern</h4>
          <p><strong>Taiwan Center Universitas Airlangga</strong> (2025 – Now)</p>
        </div>
        <div class="item">
          <h4>Public Relation</h4>
          <p><strong>BSO IRIS FTMM</strong> (2025 – Now)</p>
        </div>
        <div class="item">
          <h4>Core Team</h4>
          <p><strong>Google Developer UNAIR</strong> (2024 – 2025)</p>

        <h2>Education</h2>
          <p class="school"><strong>Universitas Airlangga</strong> — Teknologi Sains Data (2024 – Now)</p>
          <ul>
            <li>Gold Medal ICT Category International Competition WYIE 2025</li>
            <li>Finalist Turnamen Sains Data Nasional 2024</li>
            <li>1st Runner Up Duta FTMM 2024</li>
          </ul>

          <p class="school"><strong>SMA Muhammadiyah 2 Surabaya</strong> — MIPA (2021 – 2024)</p>
          <ul>
            <li>Wisudawan Terbaik</li>
            <li>Grade: 93.06</li>
        </ul>

          <p class="school"><strong>SMP Muhammadiyah 5 Surabaya</strong> — (2018 – 2021)</p>
          <ul>
            <li>Wisudawan Terbaik</li>
            <li>Ketua Ikatan Pelajar Muhammadiyah (IPM) SPEMMA</li>
        </div>
      </section>

      <section class="section">
        <h2>Resume (PDF)</h2>
        <?php if (!empty($profile['pdf_path']) && file_exists($profile['pdf_path'])): ?>
          <div class="pdf-wrap">
            <!-- PDF -->
            <iframe src="<?= htmlspecialchars($profile['pdf_path']) ?>" frameborder="0"></iframe>
          </div>
          <p><a href="<?= htmlspecialchars($profile['pdf_path']) ?>" target="_blank" download>Download PDF</a></p>
        <?php else: ?>
          <p>Tidak ada file PDF CV di database. Silakan upload di <a href="upload.php">halaman upload</a>.</p>
        <?php endif; ?>
      </section>

    </main>
  </div>
</body>
</html>
