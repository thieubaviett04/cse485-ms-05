<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa Danh mục</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="login-card-wrapper">
            <div class="login-card">
                <div class="login-header">
                    <h1>Sửa Danh mục</h1>
                </div>

                <?php if (!empty($errors)): ?>
                    <div class="alert-error">
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="index.php?controller=category&action=edit&id=<?= htmlspecialchars((string)($id ?? $_GET['id'] ?? '')) ?>" method="POST">
                    <input type="hidden" name="id" value="<?= htmlspecialchars((string)($id ?? $_GET['id'] ?? '')) ?>">

                    <div class="form-group">
                        <label for="name">Tên danh mục (*)</label>
                        <input type="text" id="name" name="name" value="<?= htmlspecialchars($name ?? '') ?>" placeholder="Nhập tên danh mục..." required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="description">Mô tả</label>
                        <textarea id="description" name="description" rows="4" placeholder="Nhập mô tả danh mục (tùy chọn)..."><?= htmlspecialchars($description ?? '') ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">Cập nhật</button>
                        <a href="index.php?controller=category&action=index" class="btn-secondary">Quay lại</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
