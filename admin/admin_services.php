<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Services Management - PrintHub Egypt</title>
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/admin.css"> <!-- Specific admin styles -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        /* Basic styles for demonstration, will be moved to admin.css */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            background-color: #f4f7f6;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        header {
            background-color: #007bff; /* Blue from homepage */
            color: #fff;
            padding: 15px 0;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        header h1 {
            margin: 0;
            font-size: 2em;
        }
        nav {
            background-color: #28a745; /* Green from homepage */
            padding: 10px 0;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        nav ul {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            justify-content: center;
        }
        nav ul li {
            margin: 0 15px;
        }
        nav ul li a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
            padding: 5px 10px;
            transition: background-color 0.3s ease;
        }
        nav ul li a:hover {
            background-color: #218838;
            border-radius: 5px;
        }
        .dashboard-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .widget {
            background-color: #e9ecef;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            text-align: center;
        }
        .widget h3 {
            color: #007bff;
            margin-top: 0;
        }
        .service-management-section h2 {
            color: #007bff;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .add-service-form {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }
        .add-service-form label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        .add-service-form input[type="text"],
        .add-service-form textarea,
        .add-service-form select,
        .add-service-form input[type="number"],
        .add-service-form input[type="file"] {
            width: calc(100% - 22px);
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .add-service-form button {
            background-color: #28a745;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1em;
            transition: background-color 0.3s ease;
        }
        .add-service-form button:hover {
            background-color: #218838;
        }
        .service-table-container {
            overflow-x: auto;
        }
        .service-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .service-table th,
        .service-table td {
            border: 1px solid #dee2e6;
            padding: 12px;
            text-align: left;
        }
        .service-table th {
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
        }
        .service-table tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        .service-table tr:hover {
            background-color: #e9ecef;
        }
        .service-table .actions button {
            background-color: #ffc107;
            color: #333;
            border: none;
            padding: 8px 12px;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 5px;
            transition: background-color 0.3s ease;
        }
        .service-table .actions button.delete {
            background-color: #dc3545;
            color: #fff;
        }
        .service-table .actions button:hover {
            opacity: 0.9;
        }
        footer {
            background-color: #343a40;
            color: #fff;
            text-align: center;
            padding: 20px 0;
            margin-top: 30px;
            box-shadow: 0 -2px 4px rgba(0, 0, 0, 0.1);
        }
        /* RTL support */
        html[dir="rtl"] body {
            direction: rtl;
            text-align: right;
        }
        html[dir="rtl"] .service-table th,
        html[dir="rtl"] .service-table td {
            text-align: right;
        }
        html[dir="rtl"] .service-table .actions button {
            margin-left: 5px;
            margin-right: 0;
        }
        /* Mobile responsiveness */
        @media (max-width: 768px) {
            .container {
                margin: 10px;
                padding: 15px;
            }
            nav ul {
                flex-direction: column;
            }
            nav ul li {
                margin: 5px 0;
            }
            .dashboard-section {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="lang-en">
    <header>
        <h1>Admin Dashboard - Services</h1>
    </header>
    <nav>
        <ul>
            <li><a href="#">Dashboard</a></li>
            <li><a href="#">Orders</a></li>
            <li><a href="#">Products</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Users</a></li>
            <li><a href="#" onclick="toggleLanguage()">العربية / English</a></li>
        </ul>
    </nav>

    <div class="container">
        <section class="dashboard-section">
            <div class="widget">
                <h3>Total Services</h3>
                <p id="totalServices">0</p>
            </div>
            <div class="widget">
                <h3>Active Services</h3>
                <p id="activeServices">0</p>
            </div>
            <div class="widget">
                <h3>Service Categories</h3>
                <p id="serviceCategories">0</p>
            </div>
        </section>

        <section class="service-management-section">
            <h2>Manage Services</h2>

            <div class="add-service-form">
                <h3>Add New Service</h3>
                <form id="addServiceForm" enctype="multipart/form-data">
                    <input type="hidden" id="serviceId" name="serviceId" value="">
                    <label for="serviceNameEn">Service Name (English):</label>
                    <input type="text" id="serviceNameEn" name="serviceNameEn" required>

                    <label for="serviceNameAr">Service Name (Arabic):</label>
                    <input type="text" id="serviceNameAr" name="serviceNameAr" required>

                    <label for="descriptionEn">Description (English):</label>
                    <textarea id="descriptionEn" name="descriptionEn" rows="4" required></textarea>

                    <label for="descriptionAr">Description (Arabic):</label>
                    <textarea id="descriptionAr" name="descriptionAr" rows="4" required></textarea>

                    <label for="categoryId">Category:</label>
                    <select id="categoryId" name="categoryId" required>
                        <option value="">Select a Category</option>
                    </select>

                    <label for="price">Price:</label>
                    <input type="number" id="price" name="price" step="0.01" required>

                    <label for="unit">Unit:</label>
                    <input type="text" id="unit" name="unit" placeholder="e.g., per page, per item" required>

                    <label for="imageUpload">Service Image:</label>
                    <input type="file" id="imageUpload" name="imageUpload" accept="image/*">
                    <input type="hidden" id="current_image_url" name="current_image_url" value="">
                    <div id="currentImagePreview" style="margin-bottom: 15px;"></div>

                    <button type="submit" id="submitServiceBtn">Add Service</button>
                </form>
            </div>

            <div class="service-table-container">
                <h3>Service List</h3>
                <input type="text" id="serviceSearch" placeholder="Search services...">
                <select id="categoryFilter">
                    <option value="all">All Categories</option>
                </select>
                <table class="service-table">
                    <thead>
                        <tr>
                            <th data-sort="service_id">ID <i class="fas fa-sort"></i></th>
                            <th data-sort="service_name_en">Name (EN) <i class="fas fa-sort"></i></th>
                            <th data-sort="service_name_ar">Name (AR) <i class="fas fa-sort"></i></th>
                            <th data-sort="category_name_en">Category <i class="fas fa-sort"></i></th>
                            <th data-sort="price">Price <i class="fas fa-sort"></i></th>
                            <th data-sort="is_active">Active <i class="fas fa-sort"></i></th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="serviceTableBody">
                        <!-- Service rows will be loaded dynamically via AJAX -->
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <footer>
        <p>&copy; 2025 PrintHub Egypt. All rights reserved.</p>
    </footer>

    <script>
        let allServicesData = []; // To store all services for client-side filtering/sorting

        document.addEventListener('DOMContentLoaded', function() {
            loadCategories();
            loadServices();
            loadDashboardStats();

            document.getElementById('addServiceForm').addEventListener('submit', handleAddService);
            document.getElementById('serviceSearch').addEventListener('keyup', filterAndSortServices);
            document.getElementById('categoryFilter').addEventListener('change', filterAndSortServices);

            document.querySelectorAll('.service-table th[data-sort]').forEach(header => {
                header.addEventListener('click', function() {
                    const column = this.dataset.sort;
                    const currentOrder = this.dataset.order = (this.dataset.order === 'asc' ? 'desc' : 'asc');
                    filterAndSortServices(column, currentOrder);
                });
            });
        });

        function toggleLanguage() {
            const html = document.documentElement;
            if (html.lang === 'en') {
                html.lang = 'ar';
                html.dir = 'rtl';
                document.body.classList.remove('lang-en');
                document.body.classList.add('lang-ar');
                updateTextContent('ar');
            } else {
                html.lang = 'en';
                html.dir = 'ltr';
                document.body.classList.remove('lang-ar');
                document.body.classList.add('lang-en');
                updateTextContent('en');
            }
            // Reload services and categories to apply language changes to dynamic content
            loadCategories();
            loadServices();
        }

        function updateTextContent(lang) {
            const texts = {
                'en': {
                    'adminDashboard': 'Admin Dashboard - Services',
                    'dashboard': 'Dashboard',
                    'orders': 'Orders',
                    'products': 'Products',
                    'services': 'Services',
                    'users': 'Users',
                    'totalServices': 'Total Services',
                    'activeServices': 'Active Services',
                    'serviceCategories': 'Service Categories',
                    'manageServices': 'Manage Services',
                    'addNewService': 'Add New Service',
                    'serviceNameEn': 'Service Name (English):',
                    'serviceNameAr': 'Service Name (Arabic):',
                    'descriptionEn': 'Description (English):',
                    'descriptionAr': 'Description (Arabic):',
                    'category': 'Category:',
                    'selectCategory': 'Select a Category',
                    'price': 'Price:',
                    'unit': 'Unit:',
                    'serviceImage': 'Service Image:',
                    'addService': 'Add Service',
                    'serviceList': 'Service List',
                    'searchServices': 'Search services...',
                    'allCategories': 'All Categories',
                    'id': 'ID',
                    'nameEn': 'Name (EN)',
                    'nameAr': 'Name (AR)',
                    'categoryCol': 'Category',
                    'priceCol': 'Price',
                    'activeCol': 'Active',
                    'actions': 'Actions',
                    'edit': 'Edit',
                    'delete': 'Delete',
                    'footer': '&copy; 2025 PrintHub Egypt. All rights reserved.'
                },
                'ar': {
                    'adminDashboard': 'لوحة تحكم المسؤول - الخدمات',
                    'dashboard': 'لوحة القيادة',
                    'orders': 'الطلبات',
                    'products': 'المنتجات',
                    'services': 'الخدمات',
                    'users': 'المستخدمون',
                    'totalServices': 'إجمالي الخدمات',
                    'activeServices': 'الخدمات النشطة',
                    'serviceCategories': 'فئات الخدمات',
                    'manageServices': 'إدارة الخدمات',
                    'addNewService': 'إضافة خدمة جديدة',
                    'serviceNameEn': 'اسم الخدمة (الإنجليزية):',
                    'serviceNameAr': 'اسم الخدمة (العربية):',
                    'descriptionEn': 'الوصف (الإنجليزية):',
                    'descriptionAr': 'الوصف (العربية):',
                    'category': 'الفئة:',
                    'selectCategory': 'اختر فئة',
                    'price': 'السعر:',
                    'unit': 'الوحدة:',
                    'serviceImage': 'صورة الخدمة:',
                    'addService': 'إضافة خدمة',
                    'serviceList': 'قائمة الخدمات',
                    'searchServices': 'البحث عن الخدمات...',
                    'allCategories': 'جميع الفئات',
                    'id': 'الرقم التعريفي',
                    'nameEn': 'الاسم (EN)',
                    'nameAr': 'الاسم (AR)',
                    'categoryCol': 'الفئة',
                    'priceCol': 'السعر',
                    'activeCol': 'نشط',
                    'actions': 'الإجراءات',
                    'edit': 'تعديل',
                    'delete': 'حذف',
                    'footer': '&copy; 2025 PrintHub مصر. جميع الحقوق محفوظة.'
                }
            };

            const currentTexts = texts[lang];
            document.querySelector('header h1').textContent = currentTexts.adminDashboard;
            document.querySelector('nav ul li:nth-child(1) a').textContent = currentTexts.dashboard;
            document.querySelector('nav ul li:nth-child(2) a').textContent = currentTexts.orders;
            document.querySelector('nav ul li:nth-child(3) a').textContent = currentTexts.products;
            document.querySelector('nav ul li:nth-child(4) a').textContent = currentTexts.services;
            document.querySelector('nav ul li:nth-child(5) a').textContent = currentTexts.users;
            document.querySelector('nav ul li:nth-child(6) a').textContent = (lang === 'en' ? 'العربية / English' : 'English / العربية');

            document.querySelector('.dashboard-section .widget:nth-child(1) h3').textContent = currentTexts.totalServices;
            document.querySelector('.dashboard-section .widget:nth-child(2) h3').textContent = currentTexts.activeServices;
            document.querySelector('.dashboard-section .widget:nth-child(3) h3').textContent = currentTexts.serviceCategories;

            document.querySelector('.service-management-section h2').textContent = currentTexts.manageServices;
            document.querySelector('.add-service-form h3').textContent = currentTexts.addNewService;
            document.querySelector('label[for="serviceNameEn"]').textContent = currentTexts.serviceNameEn;
            document.querySelector('label[for="serviceNameAr"]').textContent = currentTexts.serviceNameAr;
            document.querySelector('label[for="descriptionEn"]').textContent = currentTexts.descriptionEn;
            document.querySelector('label[for="descriptionAr"]').textContent = currentTexts.descriptionAr;
            document.querySelector('label[for="categoryId"]').textContent = currentTexts.category;
            document.querySelector('#categoryId option[value=""]').textContent = currentTexts.selectCategory;
            document.querySelector('label[for="price"]').textContent = currentTexts.price;
            document.querySelector('label[for="unit"]').textContent = currentTexts.unit;
            document.querySelector('label[for="imageUpload"]').textContent = currentTexts.serviceImage;
            document.querySelector('#submitServiceBtn').textContent = currentTexts.addService;

            document.querySelector('.service-table-container h3').textContent = currentTexts.serviceList;
            document.querySelector('#serviceSearch').placeholder = currentTexts.searchServices;
            document.querySelector('#categoryFilter option[value="all"]').textContent = currentTexts.allCategories;
            document.querySelector('.service-table thead th:nth-child(1)').childNodes[0].nodeValue = currentTexts.id + ' ';
            document.querySelector('.service-table thead th:nth-child(2)').childNodes[0].nodeValue = currentTexts.nameEn + ' ';
            document.querySelector('.service-table thead th:nth-child(3)').childNodes[0].nodeValue = currentTexts.nameAr + ' ';
            document.querySelector('.service-table thead th:nth-child(4)').childNodes[0].nodeValue = currentTexts.categoryCol + ' ';
            document.querySelector('.service-table thead th:nth-child(5)').childNodes[0].nodeValue = currentTexts.priceCol + ' ';
            document.querySelector('.service-table thead th:nth-child(6)').childNodes[0].nodeValue = currentTexts.activeCol + ' ';
            document.querySelector('.service-table thead th:nth-child(7)').textContent = currentTexts.actions;

            document.querySelector('footer p').innerHTML = currentTexts.footer;
        }

        async function loadServices() {
            try {
                const response = await fetch('api.php?action=getServices');
                const result = await response.json();
                if (result.success) {
                    allServicesData = result.data; // Store data for client-side operations
                    renderServices(allServicesData);
                } else {
                    console.error('Error loading services:', result.message);
                    alert('Error loading services: ' + result.message);
                }
            } catch (error) {
                console.error('Fetch error:', error);
                alert('Network error while loading services.');
            }
        }

        function renderServices(services) {
            const tbody = document.getElementById('serviceTableBody');
            tbody.innerHTML = '';
            const lang = document.documentElement.lang;
            services.forEach(service => {
                const row = tbody.insertRow();
                row.innerHTML = `
                    <td>${service.service_id}</td>
                    <td>${service.service_name_en}</td>
                    <td>${service.service_name_ar}</td>
                    <td>${lang === 'en' ? service.category_name_en : service.category_name_ar}</td>
                    <td>${parseFloat(service.price).toFixed(2)}</td>
                    <td>${service.is_active == 1 ? '<span style="color: green;">Yes</span>' : '<span style="color: red;">No</span>'}</td>
                    <td class="actions">
                        <button onclick="editService(${service.service_id})">${lang === 'en' ? 'Edit' : 'تعديل'}</button>
                        <button class="delete" onclick="deleteService(${service.service_id})">${lang === 'en' ? 'Delete' : 'حذف'}</button>
                    </td>
                `;
            });
        }

        async function loadCategories() {
            try {
                const response = await fetch('api.php?action=getCategories');
                const result = await response.json();
                if (result.success) {
                    const categories = result.data;
                    const categorySelect = document.getElementById('categoryId');
                    const categoryFilter = document.getElementById('categoryFilter');
                    const lang = document.documentElement.lang;

                    categorySelect.innerHTML = '<option value="">' + (lang === 'en' ? 'Select a Category' : 'اختر فئة') + '</option>';
                    categoryFilter.innerHTML = '<option value="all">' + (lang === 'en' ? 'All Categories' : 'جميع الفئات') + '</option>';

                    categories.forEach(category => {
                        const optionSelect = document.createElement('option');
                        optionSelect.value = category.category_id;
                        optionSelect.textContent = lang === 'en' ? category.category_name_en : category.category_name_ar;
                        categorySelect.appendChild(optionSelect);

                        const optionFilter = document.createElement('option');
                        optionFilter.value = category.category_id;
                        optionFilter.textContent = lang === 'en' ? category.category_name_en : category.category_name_ar;
                        categoryFilter.appendChild(optionFilter);
                    });
                } else {
                    console.error('Error loading categories:', result.message);
                }
            } catch (error) {
                console.error('Fetch error:', error);
            }
        }

        async function loadDashboardStats() {
            try {
                const response = await fetch('api.php?action=getDashboardStats');
                const result = await response.json();
                if (result.success) {
                    document.getElementById('totalServices').textContent = result.data.totalServices;
                    document.getElementById('activeServices').textContent = result.data.activeServices;
                    document.getElementById('serviceCategories').textContent = result.data.serviceCategories;
                } else {
                    console.error('Error loading dashboard stats:', result.message);
                }
            } catch (error) {
                console.error('Fetch error:', error);
            }
        }

        async function handleAddService(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);
            const serviceId = document.getElementById('serviceId').value;

            formData.append('action', serviceId ? 'editService' : 'addService');

            try {
                const response = await fetch('api.php', {
                    method: 'POST',
                    body: formData
                });
                const result = await response.json();
                if (result.success) {
                    alert(result.message);
                    form.reset();
                    document.getElementById('serviceId').value = ''; // Clear serviceId after add/edit
                    document.getElementById('submitServiceBtn').textContent = (document.documentElement.lang === 'en' ? 'Add Service' : 'إضافة خدمة');
                    document.getElementById('currentImagePreview').innerHTML = '';
                    loadServices();
                    loadDashboardStats();
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Fetch error:', error);
                alert('Network error while adding/editing service.');
            }
        }

        async function editService(id) {
            try {
                const response = await fetch(`api.php?action=getServiceById&serviceId=${id}`);
                const result = await response.json();
                if (result.success) {
                    const service = result.data;
                    document.getElementById('serviceId').value = service.service_id;
                    document.getElementById('serviceNameEn').value = service.service_name_en;
                    document.getElementById('serviceNameAr').value = service.service_name_ar;
                    document.getElementById('descriptionEn').value = service.description_en;
                    document.getElementById('descriptionAr').value = service.description_ar;
                    document.getElementById('categoryId').value = service.category_id;
                    document.getElementById('price').value = parseFloat(service.price).toFixed(2);
                    document.getElementById('unit').value = service.unit;
                    document.getElementById('current_image_url').value = service.image_url;

                    const imagePreview = document.getElementById('currentImagePreview');
                    if (service.image_url) {
                        imagePreview.innerHTML = `<img src="${service.image_url}" alt="Service Image" style="max-width: 100px; max-height: 100px; margin-top: 10px;">`;
                    } else {
                        imagePreview.innerHTML = '';
                    }

                    document.getElementById('submitServiceBtn').textContent = (document.documentElement.lang === 'en' ? 'Update Service' : 'تحديث الخدمة');
                    window.scrollTo({ top: 0, behavior: 'smooth' }); // Scroll to form
                } else {
                    alert('Error: ' + result.message);
                }
            } catch (error) {
                console.error('Fetch error:', error);
                alert('Network error while fetching service for edit.');
            }
        }

        async function deleteService(id) {
            if (confirm((document.documentElement.lang === 'en' ? 'Are you sure you want to delete service ' : 'هل أنت متأكد أنك تريد حذف الخدمة ') + id + '?')) {
                const formData = new FormData();
                formData.append('action', 'deleteService');
                formData.append('serviceId', id);

                try {
                    const response = await fetch('api.php', {
                        method: 'POST',
                        body: formData
                    });
                    const result = await response.json();
                    if (result.success) {
                        alert(result.message);
                        loadServices();
                        loadDashboardStats();
                    } else {
                        alert('Error: ' + result.message);
                    }
                } catch (error) {
                    console.error('Fetch error:', error);
                    alert('Network error while deleting service.');
                }
            }
        }

        function filterAndSortServices(column = null, order = null) {
            const searchTerm = document.getElementById('serviceSearch').value.toLowerCase();
            const categoryId = document.getElementById('categoryFilter').value;

            let filtered = allServicesData.filter(service => {
                const matchesSearch = service.service_name_en.toLowerCase().includes(searchTerm) || service.service_name_ar.toLowerCase().includes(searchTerm);
                const matchesCategory = categoryId === 'all' || service.category_id == categoryId;
                return matchesSearch && matchesCategory;
            });

            if (column) {
                filtered.sort((a, b) => {
                    let valA = a[column];
                    let valB = b[column];

                    if (typeof valA === 'string') {
                        valA = valA.toLowerCase();
                        valB = valB.toLowerCase();
                    }

                    if (valA < valB) return order === 'asc' ? -1 : 1;
                    if (valA > valB) return order === 'asc' ? 1 : -1;
                    return 0;
                });
            }
            renderServices(filtered);
        }
    </script>
</body>
</html>