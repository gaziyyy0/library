<?php
session_start();
$title = "CREATE BOOK";
require_once "views/template/header.php";

// Mulai session untuk menyimpan data buku
session_start();

// Inisialisasi array buku jika belum ada
if (!isset($_SESSION['books'])) {
    $_SESSION['books'] = [];
}

// Proses submit form (tambah atau edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newBook = [
        'category_id' => $_POST['category_id'],
        'category_name' => '',
        'title' => $_POST['title'],
        'author' => $_POST['author'],
        'year' => $_POST['year'],
        'qty' => $_POST['qty'],
    ];

    // Cari nama kategori berdasarkan id
    foreach ($data as $book) {
        if ($book['id'] == $newBook['category_id']) {
            $newBook['category_name'] = $book['category_name'];
            break;
        }
    }

    // Jika edit, update data
    if (isset($_POST['edit_index']) && $_POST['edit_index'] !== '') {
        $_SESSION['books'][$_POST['edit_index']] = $newBook;
    } else {
        $_SESSION['books'][] = $newBook;
    }
    // Redirect setelah submit
    header("Location: create_book.php");
    exit;
}

// Proses hapus data
if (isset($_GET['delete'])) {
    $deleteIndex = $_GET['delete'];
    if (isset($_SESSION['books'][$deleteIndex])) {
        array_splice($_SESSION['books'], $deleteIndex, 1);
    }
    // Redirect setelah delete
    header("Location: create_book.php");
    exit;
}

// Proses ambil data untuk edit
$editBook = null;
if (isset($_GET['edit'])) {
    $editIndex = $_GET['edit'];
    if (isset($_SESSION['books'][$editIndex])) {
        $editBook = $_SESSION['books'][$editIndex];
    }
}
?>

<div class="container mt-5 shadow p-3">
    <div class="d-flex justify-content-between">
        <a href="/dashboard">Back To Dashboard</a>
        <p>Create Book</p>
    </div>
    <form method="POST">
        <input type="hidden" name="edit_index" value="<?= isset($editBook) ? $editIndex : '' ?>">
        <div class="row">
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="category_id">Choose Category</label>
                    <select class="form-control" name="category_id" required>
                        <option value="">-- Choose Category --</option>
                        <?php foreach ($data as $book) : ?>
                            <option value="<?= $book['id'] ?>"
                                <?= isset($editBook) && $editBook['category_id'] == $book['id'] ? 'selected' : '' ?>>
                                <?= $book['category_name'] ?>
                            </option>
                        <?php endforeach ?>
                    </select>
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="title">Title</label>
                    <input
                        class="form-control"
                        name="title"
                        placeholder="Title"
                        required
                        value="<?= isset($editBook) ? htmlspecialchars($editBook['title']) : '' ?>" />
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="Author">Author</label>
                    <input
                        class="form-control"
                        name="author"
                        placeholder="Author"
                        required
                        value="<?= isset($editBook) ? htmlspecialchars($editBook['author']) : '' ?>" />
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="year">Year</label>
                    <input
                        type="number"
                        class="form-control"
                        name="year"
                        placeholder="Year"
                        required
                        value="<?= isset($editBook) ? htmlspecialchars($editBook['year']) : '' ?>" />
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <div class="form-group mb-3">
                    <label for="Qty">Qty</label>
                    <input
                        type="number"
                        class="form-control"
                        name="qty"
                        placeholder="Qty"
                        required
                        value="<?= isset($editBook) ? htmlspecialchars($editBook['qty']) : '' ?>" />
                </div>
            </div>
            <div class="col-12 col-lg-6">
                <button class="btn btn-success" type="submit"><?= isset($editBook) ? 'Update' : 'Submit' ?></button>
                <?php if (isset($editBook)): ?>
                    <a href="create_book.php" class="btn btn-secondary">Cancel</a>
                <?php endif ?>
            </div>
        </div>
    </form>

    <!-- Tabel Data Buku -->
    <div class="mt-5">
        <h5>Daftar Buku</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Year</th>
                    <th>Qty</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($_SESSION['books'])): ?>
                    <?php foreach ($_SESSION['books'] as $index => $book): ?>
                        <tr>
                            <td><?= htmlspecialchars($book['category_name']) ?></td>
                            <td><?= htmlspecialchars($book['title']) ?></td>
                            <td><?= htmlspecialchars($book['author']) ?></td>
                            <td><?= htmlspecialchars($book['year']) ?></td>
                            <td><?= htmlspecialchars($book['qty']) ?></td>
                            <td>
                                <a href="?edit=<?= $index ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="?delete=<?= $index ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this book?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No books found.</td>
                    </tr>
                <?php endif ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once "views/template/footer.php" ?>