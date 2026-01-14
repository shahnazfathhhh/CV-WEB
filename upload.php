<?php
require 'db.php';

$err = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // direktori upload
    $photoDir = 'uploads/photos/';
    $pdfDir = 'uploads/pdfs/';

    // photo
    $photo_path = null;
    if (!empty($_FILES['photo']['name'])) {
        $photo = $_FILES['photo'];
        $allowed_img = ['image/jpeg','image/png','image/webp'];
        if ($photo['error'] === 0 && in_array($photo['type'], $allowed_img)) {
            $ext = pathinfo($photo['name'], PATHINFO_EXTENSION);
            $newName = 'photo_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
            if (!is_dir($photoDir)) mkdir($photoDir, 0755, true);
            $target = $photoDir . $newName;
            if (move_uploaded_file($photo['tmp_name'], $target)) {
                $photo_path = $target;
            } else $err .= "Gagal menyimpan foto. ";
        } else {
            $err .= "Format foto tidak valid (harus jpeg/png/webp). ";
        }
    }

    // pdf
    $pdf_path = null;
    if (!empty($_FILES['pdf']['name'])) {
        $pdf = $_FILES['pdf'];
        if ($pdf['error'] === 0 && $pdf['type'] === 'application/pdf') {
            $ext = 'pdf';
            $newName = 'cv_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
            if (!is_dir($pdfDir)) mkdir($pdfDir, 0755, true);
            $target = $pdfDir . $newName;
            if (move_uploaded_file($pdf['tmp_name'], $target)) {
                $pdf_path = $target;
            } else $err .= "Gagal menyimpan PDF. ";
        } else {
            $err .= "File PDF tidak valid (harus berformat PDF). ";
        }
    }

    // jika ada error
    if (empty($err)) {
        // update row terakhir (atau insert jika belum ada)
        $stmt = $pdo->query("SELECT id FROM profile ORDER BY id DESC LIMIT 1");
        $existing = $stmt->fetch();
        if ($existing) {
            // build dynamic update
            $fields = [];
            $params = [];
            if ($photo_path) { $fields[] = "photo_path = :photo_path"; $params[':photo_path'] = $photo_path; }
            if ($pdf_path)   { $fields[] = "pdf_path = :pdf_path"; $params[':pdf_path'] = $pdf_path; }
            $sql = "UPDATE profile SET " . implode(", ", $fields) . " WHERE id = :id";
            $params[':id'] = $existing['id'];
            $u = $pdo->prepare($sql);
            $u->execute($params);
            $success = "Profile berhasil diupdate.";
        } else {
            // insert new
            $sql = "INSERT INTO profile (photo_path, pdf_path)
                    VALUES (:photo_path,:pdf_path)";
            $i = $pdo->prepare($sql);
            $i->execute([
                ':photo_path'=>$photo_path, ':pdf_path'=>$pdf_path
            ]);
            $success = "Profile berhasil ditambahkan.";
        }
    }
}

#HTML
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Upload CV - Admin</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <div class="form-container">
    <h2>Upload File</h2>
    <?php if ($err): ?><div class="alert error"><?= htmlspecialchars($err) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
    <form action="" method="post" enctype="multipart/form-data">
     
      <label>Upload Foto (jpeg/png/webp)</label>
      <input type="file" name="photo" accept="image/*">

      <label>Upload CV (PDF)</label>
      <input type="file" name="pdf" accept="application/pdf">

      <button type="submit">Submit</button>
    </form>

    <p><a href="index.php">Back to CV</a></p>
  </div>
</body>
</html>
