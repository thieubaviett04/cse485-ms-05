<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Danh mục</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="brand">Quản lý Danh mục</div>
        </nav>

        <!-- Flash Message -->
        <?php if (!empty($flash)): ?>
            <div class="alert-<?= ($flash['type'] ?? '') === 'success' ? 'success' : 'error' ?>">
                <?= htmlspecialchars($flash['message'] ?? '') ?>
            </div>
        <?php endif; ?>

        <!-- Table Card -->
        <div class="table-card">
            <div class="table-title">
                <span>Danh sách danh mục</span>
                <a href="index.php?controller=category&action=create" class="btn-submit">+ Thêm mới</a>
            </div>

            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên danh mục</th>
                            <th>Mô tả</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($categories)): ?>
                            <tr>
                                <td colspan="4" style="text-align: center; color: var(--text-secondary); padding: 2rem;">
                                    Chưa có danh mục nào được tạo.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td><?= htmlspecialchars((string) $category['id']) ?></td>
                                    <td><strong><?= htmlspecialchars((string) $category['name']) ?></strong></td>
                                    <td><?= htmlspecialchars((string) ($category['description'] ?? '')) ?></td>
                                    <td>
                                        <div style="display: flex; gap: 8px;">
                                            <a href="index.php?controller=category&action=edit&id=<?= $category['id'] ?>" class="btn-warning">Sửa</a>
                                            <form action="index.php?controller=category&action=delete" method="POST" style="display: inline;" onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này không?');">
                                                <input type="hidden" name="id" value="<?= $category['id'] ?>">
                                                <button type="submit" class="btn-danger">Xóa</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
