<?php
// Start session, include necessary files, and handle authentication/authorization
session_start();

// Placeholder for authentication check
// if (!isset($_SESSION["user_id"]) || $_SESSION["user_role"] !== "admin") {
//     header("Location: ../login.php");
//     exit();
// }
require_once '../config/database.php';

class Category {
    private $conn;
    private $table_name = "categories";

    public $id;
    public $name_en;
    public $name_ar;
    public $created_at;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll($from_record_num, $records_per_page, $search_term = "") {
        $query = "SELECT id, name_en, name_ar, created_at FROM " . $this->table_name;
        $conditions = [];
        if (!empty($search_term)) {
            $conditions[] = "name_en LIKE :search_term OR name_ar LIKE :search_term";
        }
        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND ", $conditions);
        }
        $query .= " ORDER BY created_at DESC LIMIT ?, ?";

        $stmt = $this->conn->prepare($query);

        $param_index = 1;
        if (!empty($search_term)) {
            $stmt->bindValue(":search_term", "%" . $search_term . "%");
            $param_index++;
        }

        $stmt->bindParam($param_index++, $from_record_num, PDO::PARAM_INT);
        $stmt->bindParam($param_index++, $records_per_page, PDO::PARAM_INT);

        $stmt->execute();
        return $stmt;
    }

    public function countAll($search_term = "") {
        $query = "SELECT COUNT(*) as total_rows FROM " . $this->table_name;
        $conditions = [];
        if (!empty($search_term)) {
            $conditions[] = "name_en LIKE :search_term OR name_ar LIKE :search_term";
        }
        if (!empty($conditions)) {
            $query .= " WHERE " . implode(" AND " , $conditions);
        }

        $stmt = $this->conn->prepare($query);

        if (!empty($search_term)) {
            $stmt->bindValue(":search_term", "%" . $search_term . "%");
        }

        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row["total_rows"];
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET name_en=:name_en, name_ar=:name_ar";
        $stmt = $this->conn->prepare($query);

        $this->name_en = htmlspecialchars(strip_tags($this->name_en));
        $this->name_ar = htmlspecialchars(strip_tags($this->name_ar));

        $stmt->bindParam(":name_en", $this->name_en);
        $stmt->bindParam(":name_ar", $this->name_ar);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function readOne() {
        $query = "SELECT id, name_en, name_ar, created_at FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->name_en = $row["name_en"];
            $this->name_ar = $row["name_ar"];
            $this->created_at = $row["created_at"];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET name_en=:name_en, name_ar=:name_ar WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->name_en = htmlspecialchars(strip_tags($this->name_en));
        $this->name_ar = htmlspecialchars(strip_tags($this->name_ar));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(":name_en", $this->name_en);
        $stmt->bindParam(":name_ar", $this->name_ar);
        $stmt->bindParam(":id", $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(1, $this->id);

        if ($stmt->execute()) {
            return true;
        }
        return false;
    }
}

$database = new Database();
$db = $database->getConnection();

$category = new Category($db);

// Handle CRUD operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'create':
                $category->name_en = $_POST['name_en'];
                $category->name_ar = $_POST['name_ar'];
                if ($category->create()) {
                    echo json_encode(array('message' => 'Category created.'));
                } else {
                    echo json_encode(array('message' => 'Unable to create category.'));
                }
                break;
            case 'update':
                $category->id = $_POST['id'];
                $category->name_en = $_POST['name_en'];
                $category->name_ar = $_POST['name_ar'];
                if ($category->update()) {
                    echo json_encode(array('message' => 'Category updated.'));
                } else {
                    echo json_encode(array('message' => 'Unable to update category.'));
                }
                break;
            case 'delete':
                $category->id = $_POST['id'];
                if ($category->delete()) {
                    echo json_encode(array('message' => 'Category deleted.'));
                } else {
                    echo json_encode(array('message' => 'Unable to delete category.'));
                }
                break;
            case 'read_one':
                $category->id = $_POST['id'];
                if ($category->readOne()) {
                    echo json_encode(array('id' => $category->id, 'name_en' => $category->name_en, 'name_ar' => $category->name_ar));
                } else {
                    echo json_encode(array('message' => 'Category not found.'));
                }
                break;
            case 'read_all':
                $page = isset($_POST['page']) ? $_POST['page'] : 1;
                $search_term = isset($_POST['search']) ? $_POST['search'] : '';
                $records_per_page = 5; // You can adjust this value
                $from_record_num = ($records_per_page * $page) - $records_per_page;

                $stmt = $category->readAll($from_record_num, $records_per_page, $search_term);
                $num = $stmt->rowCount();

                $total_rows = $category->countAll($search_term);
                $total_pages = ceil($total_rows / $records_per_page);

                $categories_arr = array();
                $categories_arr["records"] = array();
                $categories_arr["paging"] = array(
                    "total_rows" => $total_rows,
                    "total_pages" => $total_pages,
                    "current_page" => $page,
                    "records_per_page" => $records_per_page
                );

                if ($num > 0) {
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        extract($row);
                        $category_item = array(
                            'id' => $id,
                            'name_en' => $name_en,
                            'name_ar' => $name_ar,
                            'created_at' => $created_at
                        );
                        array_push($categories_arr["records"], $category_item);
                    }
                }
                echo json_encode($categories_arr);
                break;
        }
        exit(); // Stop further execution for AJAX requests
    }
}

// Language switching logic
$lang = isset($_GET['lang']) ? $_GET['lang'] : 'en'; // Default to English

$page_title = ($lang == 'en') ? "Category Management" : "إدارة الفئات";
$direction = ($lang == 'en') ? "ltr" : "rtl";
?>
<!DOCTYPE html>
<html lang="<?php echo $lang; ?>" dir="<?php echo $direction; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?> - PrintHub Egypt</title>
    <!-- Placeholder for existing CSS files -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin.css"> <!-- Assuming an admin-specific CSS -->
    <!-- Add other necessary CSS files here -->
</head>
<body class="<?php echo $direction; ?>">
    <header>
        <!-- Placeholder for consistent header content (e.g., logo, site title, language switcher) -->
        <nav>
            <ul>
                <li><a href="dashboard.php?lang=<?php echo $lang; ?>"><?php echo ($lang == 'en') ? "Dashboard" : "لوحة التحكم"; ?></a></li>
                <li><a href="categories.php?lang=<?php echo $lang; ?>"><?php echo ($lang == 'en') ? "Categories" : "الفئات"; ?></a></li>
                <li><a href="products.php?lang=<?php echo $lang; ?>"><?php echo ($lang == 'en') ? "Products" : "المنتجات"; ?></a></li>
                <!-- Add other admin navigation links -->
            </ul>
            <div class="language-switcher">
                <a href="?lang=en" class="<?php echo ($lang == 'en') ? 'active' : ''; ?>">English</a>
                <a href="?lang=ar" class="<?php echo ($lang == 'ar') ? 'active' : ''; ?>">العربية</a>
            </div>
        </nav>
    </header>

    <main class="container">
        <h1><?php echo $page_title; ?></h1>

        <!-- Category List Section -->
        <section class="category-list">
            <h2><?php echo ($lang == 'en') ? "Existing Categories" : "الفئات الحالية"; ?></h2>
            <div class="search-bar">
                <input type="text" id="categorySearch" placeholder="<?php echo ($lang == 'en') ? "Search categories..." : "البحث عن فئات..."; ?>" class="form-control">
                <button class="btn btn-primary" id="searchButton"><?php echo ($lang == 'en') ? "Search" : "بحث"; ?></button>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th><?php echo ($lang == 'en') ? "ID" : "الرقم التعريفي"; ?></th>
                            <th><?php echo ($lang == 'en') ? "Category Name (EN)" : "اسم الفئة (الإنجليزية)"; ?></th>
                            <th><?php echo ($lang == 'en') ? "Category Name (AR)" : "اسم الفئة (العربية)"; ?></th>
                            <th><?php echo ($lang == 'en') ? "Actions" : "الإجراءات"; ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Dynamic category data will be loaded here by AJAX -->
                    </tbody>
                </table>
            </div>
            <!-- Placeholder for pagination -->
            <div class="pagination">
                <!-- Pagination links here -->
            </div>
        </section>

        <!-- Add/Edit Category Form Section -->
        <section class="category-form">
            <h2><?php echo ($lang == 'en') ? "Add New Category" : "إضافة فئة جديدة"; ?></h2>
            <form id="categoryForm">
                <input type="hidden" id="categoryId" name="id">
                <div class="form-group">
                    <label for="categoryNameEn"><?php echo ($lang == 'en') ? "Category Name (English)" : "اسم الفئة (الإنجليزية)"; ?>:</label>
                    <input type="text" id="categoryNameEn" name="name_en" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="categoryNameAr"><?php echo ($lang == 'en') ? "Category Name (Arabic)" : "اسم الفئة (العربية)"; ?>:</label>
                    <input type="text" id="categoryNameAr" name="name_ar" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success"><?php echo ($lang == 'en') ? "Save Category" : "حفظ الفئة"; ?></button>
                <button type="button" class="btn btn-secondary" id="cancelEdit" style="display:none;"><?php echo ($lang == 'en') ? "Cancel Edit" : "إلغاء التعديل"; ?></button>
            </form>
        </section>
    </main>

    <footer>
        <!-- Placeholder for consistent footer content -->
        <p>&copy; <?php echo date("Y"); ?> PrintHub Egypt. All rights reserved.</p>
    </footer>

    <!-- Placeholder for existing JavaScript files -->
    <script src="../assets/js/jquery.min.js"></script> <!-- Assuming jQuery is used -->
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/admin.js"></script> <!-- Assuming an admin-specific JS -->
    <script>
        function renderPagination(totalPages, currentPage, recordsPerPage, search) {
            let paginationHtml = 
                `<nav aria-label="Page navigation example">
                    <ul class="pagination justify-content-center">
                `;

            // Previous button
            if (currentPage > 1) {
                paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${currentPage - 1}"><?php echo ($lang == 'en') ? 'Previous' : 'السابق'; ?></a></li>`;
            }

            // Page numbers
            for (let i = 1; i <= totalPages; i++) {
                paginationHtml += `<li class="page-item ${i == currentPage ? 'active' : ''}"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
            }

            // Next button
            if (currentPage < totalPages) {
                paginationHtml += `<li class="page-item"><a class="page-link" href="#" data-page="${currentPage + 1}"><?php echo ($lang == 'en') ? 'Next' : 'التالي'; ?></a></li>`;
            }

            paginationHtml += `
                    </ul>
                </nav>`;
            $(".pagination").html(paginationHtml);

            $(".pagination .page-link").on("click", function(e) {
                e.preventDefault();
                const page = $(this).data("page");
                loadCategories(page, search);
            });
        }

        $(document).ready(function() {
            // Load categories via AJAX
            function loadCategories(page = 1, search = '') {
                $.ajax({
                    url: 'categories.php',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'read_all',
                        page: page,
                        search: search
                    },
                    success: function(response) {
                        let tableRows = '';
                        if (response.records.length > 0) {
                            $.each(response.records, function(key, category) {
                                tableRows += `
                                    <tr>
                                        <td>${category.id}</td>
                                        <td>${category.name_en}</td>
                                        <td>${category.name_ar}</td>
                                        <td>
                                            <button class="btn btn-sm btn-primary edit-category" data-id="${category.id}" data-name-en="${category.name_en}" data-name-ar="${category.name_ar}"><?php echo ($lang == 'en') ? "Edit" : "تعديل"; ?></button>
                                            <button class="btn btn-sm btn-danger delete-category" data-id="${category.id}"><?php echo ($lang == 'en') ? "Delete" : "حذف"; ?></button>
                                        </td>
                                    </tr>
                                `;
                            });
                        } else {
                            tableRows = `<tr><td colspan="4"><?php echo ($lang == 'en') ? "No categories found." : "لم يتم العثور على فئات."; ?></td></tr>`;
                        }
                        $(".category-list tbody").html(tableRows);
                        renderPagination(response.paging.total_pages, response.paging.current_page, response.paging.records_per_page, search);
                    },
                    error: function(xhr, status, error) {
                        console.error("Error loading categories:", status, error);
                        $(".category-list tbody").html(`<tr><td colspan="4"><?php echo ($lang == 'en') ? "Error loading categories." : "خطأ في تحميل الفئات."; ?></td></tr>`);
                    }
                });
            }

            // Handle form submission for add/edit
            $("#categoryForm").on("submit", function(e) {
                e.preventDefault();
                const categoryId = $("#categoryId").val();
                const action = categoryId ? "update" : "create";
                const formData = {
                    action: action,
                    id: categoryId,
                    name_en: $("#categoryNameEn").val(),
                    name_ar: $("#categoryNameAr").val()
                };

                $.ajax({
                    url: "categories.php",
                    type: "POST",
                    dataType: "json",
                    data: formData,
                    success: function(response) {
                        alert(response.message);
                        $("#categoryForm")[0].reset();
                        $("#categoryId").val("");
                        $("#cancelEdit").hide();
                        loadCategories();
                    },
                    error: function(xhr, status, error) {
                        console.error("Error saving category:", status, error);
                        alert("<?php echo ($lang == 'en') ? 'Error saving category.' : 'خطأ في حفظ الفئة.'; ?>");
                    }
                });
            });

            // Handle edit button click
            $(".category-list").on("click", ".edit-category", function() {
                const id = $(this).data("id");
                const nameEn = $(this).data("name-en");
                const nameAr = $(this).data("name-ar");

                $("#categoryId").val(id);
                $("#categoryNameEn").val(nameEn);
                $("#categoryNameAr").val(nameAr);
                $("#cancelEdit").show();
            });

            // Handle cancel edit button click
            $("#cancelEdit").on("click", function() {
                $("#categoryForm")[0].reset();
                $("#categoryId").val("");
                $(this).hide();
            });

            // Handle delete button click
            $(".category-list").on("click", ".delete-category", function() {
                const id = $(this).data("id");
                if (confirm("<?php echo ($lang == 'en') ? "Are you sure you want to delete this category?" : "هل أنت متأكد أنك تريد حذف هذه الفئة؟"; ?>")) {
                    $.ajax({
                        url: "categories.php",
                        type: "POST",
                        dataType: "json",
                        data: {
                            action: "delete",
                            id: id
                        },
                        success: function(response) {
                            alert(response.message);
                            loadCategories();
                        },
                        error: function(xhr, status, error) {
                            console.error("Error deleting category:", status, error);
                            alert("<?php echo ($lang == 'en') ? 'Error deleting category.' : 'خطأ في حذف الفئة.'; ?>");
                        }
                    });
                }
            });

            // Search functionality
            $("#searchButton").on("click", function() {
                const searchTerm = $("#categorySearch").val();
                loadCategories(1, searchTerm);
            });

            $("#categorySearch").on("keyup", function(e) {
                if (e.key === "Enter") {
                    const searchTerm = $(this).val();
                    loadCategories(1, searchTerm);
                }
            });

            loadCategories(); // Initial load
        });
    </script>
</body>
</html>
