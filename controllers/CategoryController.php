<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/CategoryModel.php';

class CategoryController
{
    private CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    /**
     * Hiển thị danh sách category.
     *
     * URL:
     * index.php?controller=category&action=index
     */
    public function index(): void
    {
        $categories = $this->categoryModel->all();

        $flash = $this->getFlash();

        $this->view('category/index', [
            'categories' => $categories,
            'flash' => $flash,
        ]);
    }

    /**
     * GET: Hiển thị form thêm mới.
     * POST: Xử lý thêm mới.
     *
     * URL:
     * index.php?controller=category&action=create
     */
    public function create(): void
    {
        $name = '';
        $description = '';
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');

            $errors = $this->validateCategory($name);

            if (empty($errors)) {
                $descriptionValue = $description !== ''
                    ? $description
                    : null;

                try {
                    $this->categoryModel->create(
                        $name,
                        $descriptionValue
                    );

                    $this->setFlash(
                        'success',
                        'Thêm danh mục thành công.'
                    );

                    $this->redirect(
                        'index.php?controller=category&action=index'
                    );
                } catch (Throwable $exception) {
                    $errors[] = 'Không thể thêm danh mục. Vui lòng thử lại.';
                }
            }
        }

        $this->view('category/create', [
            'name' => $name,
            'description' => $description,
            'errors' => $errors,
        ]);
    }

    /**
     * GET: Hiển thị form sửa.
     * POST: Xử lý cập nhật.
     *
     * URL:
     * index.php?controller=category&action=edit&id=1
     */
    public function edit(): void
    {
        $id = $this->getCategoryId();

        if ($id === null) {
            $this->setFlash(
                'error',
                'ID danh mục không hợp lệ.'
            );

            $this->redirect(
                'index.php?controller=category&action=index'
            );
        }

        $category = $this->categoryModel->find($id);

        if ($category === null) {
            $this->setFlash(
                'error',
                'Không tìm thấy danh mục.'
            );

            $this->redirect(
                'index.php?controller=category&action=index'
            );
        }

        $name = (string) $category['name'];
        $description = (string) ($category['description'] ?? '');
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');

            $errors = $this->validateCategory($name);

            if (empty($errors)) {
                $descriptionValue = $description !== ''
                    ? $description
                    : null;

                try {
                    $this->categoryModel->update(
                        $id,
                        $name,
                        $descriptionValue
                    );

                    $this->setFlash(
                        'success',
                        'Cập nhật danh mục thành công.'
                    );

                    $this->redirect(
                        'index.php?controller=category&action=index'
                    );
                } catch (Throwable $exception) {
                    $errors[] = 'Không thể cập nhật danh mục. Vui lòng thử lại.';
                }
            }
        }

        $this->view('category/edit', [
            'id' => $id,
            'name' => $name,
            'description' => $description,
            'errors' => $errors,
        ]);
    }

    /**
     * Xóa danh mục bằng phương thức POST.
     *
     * URL:
     * index.php?controller=category&action=delete
     */
    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->setFlash(
                'error',
                'Phương thức gửi yêu cầu không hợp lệ.'
            );

            $this->redirect(
                'index.php?controller=category&action=index'
            );
        }

        $idValue = $_POST['id'] ?? null;

        $id = filter_var(
            $idValue,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                ],
            ]
        );

        if ($id === false) {
            $this->setFlash(
                'error',
                'ID danh mục không hợp lệ.'
            );

            $this->redirect(
                'index.php?controller=category&action=index'
            );
        }

        $category = $this->categoryModel->find((int) $id);

        if ($category === null) {
            $this->setFlash(
                'error',
                'Không tìm thấy danh mục cần xóa.'
            );

            $this->redirect(
                'index.php?controller=category&action=index'
            );
        }

        try {
            $this->categoryModel->delete((int) $id);

            $this->setFlash(
                'success',
                'Xóa danh mục thành công.'
            );
        } catch (Throwable $exception) {
            $this->setFlash(
                'error',
                'Không thể xóa danh mục. Danh mục có thể đang được sử dụng.'
            );
        }

        $this->redirect(
            'index.php?controller=category&action=index'
        );
    }

    /**
     * Kiểm tra dữ liệu category.
     */
    private function validateCategory(string $name): array
    {
        $errors = [];

        if ($name === '') {
            $errors[] = 'Tên danh mục không được để trống.';
        }

        $nameLength = function_exists('mb_strlen')
            ? mb_strlen($name)
            : strlen($name);

        if ($nameLength > 255) {
            $errors[] = 'Tên danh mục không được vượt quá 255 ký tự.';
        }

        return $errors;
    }

    /**
     * Lấy ID từ GET hoặc POST.
     */
    private function getCategoryId(): ?int
    {
        $idValue = $_POST['id'] ?? $_GET['id'] ?? null;

        $id = filter_var(
            $idValue,
            FILTER_VALIDATE_INT,
            [
                'options' => [
                    'min_range' => 1,
                ],
            ]
        );

        if ($id === false) {
            return null;
        }

        return (int) $id;
    }

    /**
     * Nạp một View và truyền dữ liệu sang View.
     */
    private function view(string $viewPath, array $data = []): void
    {
        extract($data, EXTR_SKIP);

        $fullPath = __DIR__
            . '/../views/'
            . $viewPath
            . '.php';

        if (!file_exists($fullPath)) {
            http_response_code(500);

            exit('Không tìm thấy View.');
        }

        require $fullPath;
    }

    /**
     * Chuyển hướng sang URL khác.
     */
    private function redirect(string $url): never
    {
        header('Location: ' . $url);

        exit;
    }

    /**
     * Lưu flash message vào Session.
     */
    private function setFlash(string $type, string $message): void
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
        ];
    }

    /**
     * Lấy flash message và xóa ngay khỏi Session.
     *
     * Vì xóa sau khi lấy nên flash chỉ xuất hiện một lần.
     */
    private function getFlash(): ?array
    {
        if (!isset($_SESSION['flash'])) {
            return null;
        }

        $flash = $_SESSION['flash'];

        unset($_SESSION['flash']);

        return $flash;
    }
}
