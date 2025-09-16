<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Digital Library</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --text-color: #333;
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --error-color: #ef4444;
        }

        [data-theme="dark"] {
            --text-color: #f1f5f9;
            --bg-color: #0f172a;
            --card-bg: #1e293b;
            --border-color: #334155;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            transition: all 0.3s ease;
        }

        .navbar {
            background: var(--card-bg);
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .nav-menu {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-link {
            color: var(--text-color);
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            background: var(--primary-color);
            color: white;
        }

        .user-menu {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .theme-toggle {
            background: var(--card-bg);
            border: 2px solid var(--border-color);
            color: var(--text-color);
            padding: 0.5rem;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
        }

        .btn-secondary {
            background: transparent;
            color: var(--text-color);
            border: 2px solid var(--border-color);
        }

        .btn-success {
            background: var(--success-color);
            color: white;
        }

        .btn-warning {
            background: var(--warning-color);
            color: white;
        }

        .btn-error {
            background: var(--error-color);
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .data-table {
            background: var(--card-bg);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            margin-bottom: 2rem;
        }

        .table-header {
            background: var(--primary-color);
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-content {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            background: var(--bg-color);
            font-weight: 600;
        }

        tr:hover {
            background: var(--bg-color);
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: var(--card-bg);
            padding: 2rem;
            border-radius: 10px;
            max-width: 500px;
            width: 90%;
            max-height: 80vh;
            overflow-y: auto;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .close {
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-color);
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-color);
            font-weight: 500;
        }

        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            background: var(--bg-color);
            color: var(--text-color);
        }

        .alert {
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: none;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
            border: 1px solid var(--success-color);
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: var(--error-color);
            border: 1px solid var(--error-color);
        }

        .loading {
            text-align: center;
            padding: 2rem;
            color: var(--text-color);
        }

        .spinner {
            border: 3px solid var(--border-color);
            border-top: 3px solid var(--primary-color);
            border-radius: 50%;
            width: 40px;
            height: 40px;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .badge {
            padding: 0.25rem 0.5rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .badge-success {
            background: var(--success-color);
            color: white;
        }

        .badge-warning {
            background: var(--warning-color);
            color: white;
        }

        .badge-error {
            background: var(--error-color);
            color: white;
        }

        .book-cover-preview {
            max-width: 150px;
            max-height: 200px;
            border-radius: 8px;
            margin: 0.5rem 0;
        }

        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                gap: 1rem;
            }

            .nav-menu {
                flex-direction: column;
                gap: 1rem;
            }

            .container {
                padding: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .table-header {
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">📚 Admin Dashboard</div>
        <div class="nav-menu">
            <a href="#" class="nav-link active" onclick="showTab('dashboard')">Dashboard</a>
            <a href="#" class="nav-link" onclick="showTab('books')">Manage Books</a>
            <a href="#" class="nav-link" onclick="showTab('borrows')">Borrowings</a>
        </div>
        <div class="user-menu">
            <button class="theme-toggle" onclick="toggleTheme()">🌓</button>
            <span id="userName"></span>
            <button class="btn btn-secondary" onclick="logout()">Logout</button>
        </div>
    </nav>

    <div class="container">
        <div id="alert" class="alert"></div>

        <!-- Dashboard Tab -->
        <div id="dashboardTab" class="tab-content">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon">📚</div>
                    <div class="stat-number" id="totalBooks">0</div>
                    <div>Total Books</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📖</div>
                    <div class="stat-number" id="borrowedBooks">0</div>
                    <div>Currently Borrowed</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">👥</div>
                    <div class="stat-number" id="activeUsers">0</div>
                    <div>Active Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⚠️</div>
                    <div class="stat-number" id="overdueBooks">0</div>
                    <div>Overdue Books</div>
                </div>
            </div>

            <div class="data-table">
                <div class="table-header">
                    <h3>Recent Borrowings</h3>
                </div>
                <div class="table-content">
                    <div id="recentBorrows" class="loading">
                        <div class="spinner"></div>
                        Loading recent borrowings...
                    </div>
                </div>
            </div>
        </div>

        <!-- Books Tab -->
        <div id="booksTab" class="tab-content" style="display: none;">
            <div class="data-table">
                <div class="table-header">
                    <h3>Books Management</h3>
                    <button class="btn btn-primary" onclick="openAddBookModal()">+ Add New Book</button>
                </div>
                <div class="table-content">
                    <div id="booksTable" class="loading">
                        <div class="spinner"></div>
                        Loading books...
                    </div>
                </div>
            </div>
        </div>

        <!-- Borrows Tab -->
        <div id="borrowsTab" class="tab-content" style="display: none;">
            <div class="data-table">
                <div class="table-header">
                    <h3>All Borrowings</h3>
                </div>
                <div class="table-content">
                    <div id="borrowsTable" class="loading">
                        <div class="spinner"></div>
                        Loading borrowings...
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Book Modal -->
    <div id="bookModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Add New Book</h3>
                <span class="close" onclick="closeBookModal()">&times;</span>
            </div>
            <form id="bookForm" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Title *</label>
                    <input type="text" id="title" name="title" required>
                </div>
                <div class="form-group">
                    <label for="author">Author *</label>
                    <input type="text" id="author" name="author" required>
                </div>
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category">
                        <option value="">Select Category</option>
                        <option value="Fiction">Fiction</option>
                        <option value="Non-Fiction">Non-Fiction</option>
                        <option value="Historical Fiction">Historical Fiction</option>
                        <option value="Science">Science</option>
                        <option value="Technology">Technology</option>
                        <option value="Biography">Biography</option>
                        <option value="Romance">Romance</option>
                        <option value="Mystery">Mystery</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="quantity">Quantity *</label>
                    <input type="number" id="quantity" name="quantity" min="1" required>
                </div>
                <div class="form-group">
                    <label for="cover_image">Cover Image</label>
                    <input type="file" id="cover_image" name="cover_image" accept="image/*" onchange="previewImage(this)">
                    <img id="imagePreview" class="book-cover-preview" style="display: none;">
                </div>
                <div style="display: flex; gap: 1rem;">
                    <button type="submit" class="btn btn-primary" id="submitBtn">Save Book</button>
                    <button type="button" class="btn btn-secondary" onclick="closeBookModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentUser = null;
        let currentBookId = null;
        let isEditMode = false;

        function getAuthHeaders() {
            const token = localStorage.getItem('token');
            return {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json'
            };
        }

        function toggleTheme() {
            const body = document.body;
            const currentTheme = body.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';

            body.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        }

        function showAlert(message, type = 'error') {
            const alert = document.getElementById('alert');
            alert.textContent = message;
            alert.className = `alert alert-${type}`;
            alert.style.display = 'block';

            setTimeout(() => {
                alert.style.display = 'none';
            }, 3000);
        }

        function showTab(tab) {
            // Hide all tabs
            document.querySelectorAll('.tab-content').forEach(t => t.style.display = 'none');
            document.querySelectorAll('.nav-link').forEach(l => l.classList.remove('active'));

            // Show selected tab
            document.getElementById(tab + 'Tab').style.display = 'block';
            event.target.classList.add('active');

            // Load content based on tab
            if (tab === 'dashboard') {
                loadDashboard();
            } else if (tab === 'books') {
                loadBooks();
            } else if (tab === 'borrows') {
                loadBorrows();
            }
        }

        async function loadDashboard() {
            try {
                const response = await fetch('/api/admin/dashboard', {
                    headers: getAuthHeaders()
                });

                if (!response.ok) {
                    throw new Error('Failed to fetch dashboard data');
                }

                const data = await response.json();

                // Update stats
                document.getElementById('totalBooks').textContent = data.stats.totalBooks;
                document.getElementById('borrowedBooks').textContent = data.stats.borrowedBooks;
                document.getElementById('activeUsers').textContent = data.stats.activeUsers;
                document.getElementById('overdueBooks').textContent = data.stats.overdueBooks;

                // Display recent borrowings
                displayRecentBorrows(data.recentBorrows);
            } catch (error) {
                console.error('Dashboard error:', error);
                showAlert('Failed to load dashboard data');
            }
        }

        function displayRecentBorrows(borrows) {
            const container = document.getElementById('recentBorrows');

            if (borrows.length === 0) {
                container.innerHTML = '<p style="text-align: center; padding: 2rem;">No recent borrowings.</p>';
                return;
            }

            container.innerHTML = `
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Book</th>
                            <th>Borrowed Date</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${borrows.map(borrow => `
                            <tr>
                                <td>${borrow.user.name}</td>
                                <td>${borrow.book.title}</td>
                                <td>${new Date(borrow.borrowed_at).toLocaleDateString()}</td>
                                <td>${new Date(borrow.due_date).toLocaleDateString()}</td>
                                <td>
                                    <span class="badge ${getBadgeClass(borrow.status, borrow.due_date)}">
                                        ${borrow.status}
                                    </span>
                                </td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            `;
        }

        async function loadBooks() {
            try {
                const response = await fetch('/api/admin/books', {
                    headers: getAuthHeaders()
                });

                if (!response.ok) {
                    throw new Error('Failed to fetch books');
                }

                const books = await response.json();
                displayBooksTable(books);
            } catch (error) {
                console.error('Books error:', error);
                showAlert('Failed to load books');
            }
        }

        function displayBooksTable(books) {
            const container = document.getElementById('booksTable');

            if (books.length === 0) {
                container.innerHTML = '<p style="text-align: center; padding: 2rem;">No books found.</p>';
                return;
            }

            container.innerHTML = `
                <table>
                    <thead>
                        <tr>
                            <th>Cover</th>
                            <th>Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Available/Total</th>
                            <th>Rating</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${books.map(book => `
                            <tr>
                                <td>
                                    ${book.cover_image ?
                                        `<img src="/storage/${book.cover_image}" alt="${book.title}" style="width: 50px; height: 70px; object-fit: cover; border-radius: 5px;">` :
                                        '<div style="width: 50px; height: 70px; background: var(--primary-color); display: flex; align-items: center; justify-content: center; color: white; border-radius: 5px;">📚</div>'
                                    }
                                </td>
                                <td>${book.title}</td>
                                <td>${book.author}</td>
                                <td>${book.category || 'N/A'}</td>
                                <td>${book.available_quantity}/${book.quantity}</td>
                                <td>${(book.average_rating || 0).toFixed(1)} ⭐ (${book.total_ratings || 0})</td>
                                <td>
                                    <button class="btn btn-warning" onclick="editBook(${book.id})" style="padding: 0.25rem 0.5rem; margin-right: 0.5rem; font-size: 0.8rem;">Edit</button>
                                    <button class="btn btn-error" onclick="deleteBook(${book.id})" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">Delete</button>
                                </td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            `;
        }

        async function loadBorrows() {
            try {
                const response = await fetch('/api/admin/borrows', {
                    headers: getAuthHeaders()
                });

                if (!response.ok) {
                    throw new Error('Failed to fetch borrowings');
                }

                const borrows = await response.json();
                displayBorrowsTable(borrows);
            } catch (error) {
                console.error('Borrows error:', error);
                showAlert('Failed to load borrowings');
            }
        }

        function displayBorrowsTable(borrows) {
            const container = document.getElementById('borrowsTable');

            if (borrows.length === 0) {
                container.innerHTML = '<p style="text-align: center; padding: 2rem;">No borrowings found.</p>';
                return;
            }

            container.innerHTML = `
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Book</th>
                            <th>Borrowed Date</th>
                            <th>Due Date</th>
                            <th>Returned Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${borrows.map(borrow => `
                            <tr>
                                <td>${borrow.user.name}</td>
                                <td>${borrow.user.email}</td>
                                <td>${borrow.book.title}</td>
                                <td>${new Date(borrow.borrowed_at).toLocaleDateString()}</td>
                                <td>${new Date(borrow.due_date).toLocaleDateString()}</td>
                                <td>${borrow.returned_at ? new Date(borrow.returned_at).toLocaleDateString() : '-'}</td>
                                <td>
                                    <span class="badge ${getBadgeClass(borrow.status, borrow.due_date)}">
                                        ${borrow.status}
                                    </span>
                                </td>
                                <td>
                                    ${borrow.status === 'borrowed' ?
                                        `<button class="btn btn-success" onclick="adminReturnBook(${borrow.id})" style="padding: 0.25rem 0.5rem; font-size: 0.8rem;">Mark Returned</button>` :
                                        '<span style="color: var(--text-color); opacity: 0.5;">No actions</span>'
                                    }
                                </td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            `;
        }

        function getBadgeClass(status, dueDate) {
            if (status === 'returned') return 'badge-success';
            if (status === 'borrowed' && new Date(dueDate) < new Date()) return 'badge-error';
            return 'badge-warning';
        }

        function openAddBookModal() {
            isEditMode = false;
            currentBookId = null;
            document.getElementById('modalTitle').textContent = 'Add New Book';
            document.getElementById('submitBtn').textContent = 'Save Book';
            document.getElementById('bookForm').reset();
            document.getElementById('imagePreview').style.display = 'none';
            document.getElementById('bookModal').style.display = 'flex';
        }

        async function editBook(bookId) {
            try {
                const response = await fetch(`/api/admin/books/${bookId}`, {
                    headers: getAuthHeaders()
                });

                if (!response.ok) {
                    throw new Error('Failed to fetch book details');
                }

                const book = await response.json();

                isEditMode = true;
                currentBookId = bookId;
                document.getElementById('modalTitle').textContent = 'Edit Book';
                document.getElementById('submitBtn').textContent = 'Update Book';

                // Fill form with book data
                document.getElementById('title').value = book.title;
                document.getElementById('author').value = book.author;
                document.getElementById('description').value = book.description || '';
                document.getElementById('category').value = book.category || '';
                document.getElementById('quantity').value = book.quantity;

                // Show current cover image if exists
                const imagePreview = document.getElementById('imagePreview');
                if (book.cover_image) {
                    imagePreview.src = `/storage/${book.cover_image}`;
                    imagePreview.style.display = 'block';
                } else {
                    imagePreview.style.display = 'none';
                }

                document.getElementById('bookModal').style.display = 'flex';
            } catch (error) {
                console.error('Edit book error:', error);
                showAlert('Failed to load book details');
            }
        }

        async function deleteBook(bookId) {
            if (!confirm('Are you sure you want to delete this book?')) return;

            try {
                const response = await fetch(`/api/admin/books/${bookId}`, {
                    method: 'DELETE',
                    headers: getAuthHeaders()
                });

                if (response.ok) {
                    showAlert('Book deleted successfully!', 'success');
                    loadBooks();
                } else {
                    const data = await response.json();
                    showAlert(data.error || 'Failed to delete book');
                }
            } catch (error) {
                console.error('Delete book error:', error);
                showAlert('Failed to delete book');
            }
        }

        async function adminReturnBook(borrowId) {
            if (!confirm('Mark this book as returned?')) return;

            try {
                const response = await fetch(`/api/admin/borrows/${borrowId}/return`, {
                    method: 'PUT',
                    headers: getAuthHeaders()
                });

                if (response.ok) {
                    showAlert('Book marked as returned successfully!', 'success');
                    loadBorrows();
                } else {
                    const data = await response.json();
                    showAlert(data.error || 'Failed to return book');
                }
            } catch (error) {
                console.error('Return book error:', error);
                showAlert('Failed to return book');
            }
        }

        function previewImage(input) {
            const preview = document.getElementById('imagePreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }

        function closeBookModal() {
            document.getElementById('bookModal').style.display = 'none';
            document.getElementById('bookForm').reset();
            document.getElementById('imagePreview').style.display = 'none';
        }

        document.getElementById('bookForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Saving...';

            try {
                const url = isEditMode
                    ? `/api/admin/books/${currentBookId}`
                    : '/api/admin/books';

                const method = isEditMode ? 'PUT' : 'POST';

                let body, headers;

                if (isEditMode && !formData.get('cover_image').name) {
                    // No file upload in edit mode, send as JSON
                    const data = {};
                    for (let [key, value] of formData.entries()) {
                        if (key !== 'cover_image') {
                            data[key] = value;
                        }
                    }

                    headers = {
                        ...getAuthHeaders(),
                        'Content-Type': 'application/json'
                    };
                    body = JSON.stringify(data);
                } else {
                    // File upload, send as FormData
                    headers = getAuthHeaders();
                    delete headers['Content-Type']; // Let browser set Content-Type for FormData
                    body = formData;
                }

                const response = await fetch(url, {
                    method,
                    headers,
                    body
                });

                const data = await response.json();

                if (response.ok) {
                    showAlert(`Book ${isEditMode ? 'updated' : 'added'} successfully!`, 'success');
                    closeBookModal();
                    loadBooks();
                } else {
                    showAlert(data.message || data.error || `Failed to ${isEditMode ? 'update' : 'add'} book`);
                }
            } catch (error) {
                console.error('Form submit error:', error);
                showAlert(`Failed to ${isEditMode ? 'update' : 'add'} book`);
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = isEditMode ? 'Update Book' : 'Save Book';
            }
        });

        function logout() {
            localStorage.removeItem('token');
            localStorage.removeItem('user');
            window.location.href = '/';
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            // Check authentication
            const token = localStorage.getItem('token');
            const user = localStorage.getItem('user');

            if (!token || !user) {
                window.location.href = '/login';
                return;
            }

            currentUser = JSON.parse(user);

            // Check if user is admin
            if (currentUser.role !== 'admin') {
                window.location.href = '/home';
                return;
            }

            document.getElementById('userName').textContent = currentUser.name;

            // Load saved theme
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.body.setAttribute('data-theme', savedTheme);

            // Load initial data
            loadDashboard();
        });

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('bookModal');
            if (event.target === modal) {
                modal.style.display = 'none';
            }
        });
    </script>
</body>
</html>