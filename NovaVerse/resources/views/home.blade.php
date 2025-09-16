<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Digital Library</title>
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

        .search-section {
            margin-bottom: 2rem;
        }

        .search-box {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .search-input {
            flex: 1;
            padding: 0.75rem;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            background: var(--card-bg);
            color: var(--text-color);
        }

        .filter-tabs {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .tab {
            padding: 0.5rem 1rem;
            background: var(--card-bg);
            border: 2px solid var(--border-color);
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .tab.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .books-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .book-card {
            background: var(--card-bg);
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .book-card:hover {
            transform: translateY(-5px);
        }

        .book-cover {
            width: 100%;
            height: 200px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            position: relative;
        }

        .book-cover img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .book-info {
            padding: 1.5rem;
        }

        .book-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
            color: var(--text-color);
        }

        .book-author {
            color: var(--text-color);
            opacity: 0.7;
            margin-bottom: 1rem;
        }

        .book-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .stars {
            display: flex;
            gap: 2px;
        }

        .star {
            color: #fbbf24;
        }

        .book-actions {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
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

            .search-box {
                flex-direction: column;
            }

            .books-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">📚 Digital Library</div>
        <div class="nav-menu">
            <a href="#" class="nav-link active" onclick="showTab('books')">Books</a>
            <a href="#" class="nav-link" onclick="showTab('favorites')">Favorites</a>
            <a href="#" class="nav-link" onclick="showTab('borrows')">My Borrows</a>
        </div>
        <div class="user-menu">
            <button class="theme-toggle" onclick="toggleTheme()">🌓</button>
            <span id="userName"></span>
            <button class="btn btn-secondary" onclick="logout()">Logout</button>
        </div>
    </nav>

    <div class="container">
        <div id="alert" class="alert"></div>

        <!-- Books Tab -->
        <div id="booksTab" class="tab-content">
            <div class="search-section">
                <div class="search-box">
                    <input type="text" class="search-input" id="searchInput" placeholder="Search books...">
                    <button class="btn btn-primary" onclick="searchBooks()">🔍 Search</button>
                </div>
                <div class="filter-tabs">
                    <div class="tab active" onclick="filterBooks('all')">All Books</div>
                    <div class="tab" onclick="filterBooks('Fiction')">Fiction</div>
                    <div class="tab" onclick="filterBooks('Historical Fiction')">Historical</div>
                    <div class="tab" onclick="filterBooks('available')">Available</div>
                </div>
            </div>
            <div id="booksGrid" class="books-grid">
                <div class="loading">
                    <div class="spinner"></div>
                    Loading books...
                </div>
            </div>
        </div>

        <!-- Favorites Tab -->
        <div id="favoritesTab" class="tab-content" style="display: none;">
            <h2>My Favorite Books</h2>
            <div id="favoritesGrid" class="books-grid">
                <div class="loading">
                    <div class="spinner"></div>
                    Loading favorites...
                </div>
            </div>
        </div>

        <!-- Borrows Tab -->
        <div id="borrowsTab" class="tab-content" style="display: none;">
            <h2>My Borrowed Books</h2>
            <div id="borrowsGrid" class="books-grid">
                <div class="loading">
                    <div class="spinner"></div>
                    Loading borrowed books...
                </div>
            </div>
        </div>
    </div>

    <!-- Book Detail Modal -->
    <div id="bookModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Book Details</h3>
                <span class="close" onclick="closeModal()">&times;</span>
            </div>
            <div id="modalBody"></div>
        </div>
    </div>

    <!-- Rating Modal -->
    <div id="ratingModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Rate Book</h3>
                <span class="close" onclick="closeRatingModal()">&times;</span>
            </div>
            <div class="form-group">
                <label>Your Rating:</label>
                <div class="rating-stars" id="ratingStars">
                    <span class="star" data-rating="1">⭐</span>
                    <span class="star" data-rating="2">⭐</span>
                    <span class="star" data-rating="3">⭐</span>
                    <span class="star" data-rating="4">⭐</span>
                    <span class="star" data-rating="5">⭐</span>
                </div>
            </div>
            <button class="btn btn-primary" onclick="submitRating()">Submit Rating</button>
        </div>
    </div>

    <script>
        let currentUser = null;
        let allBooks = [];
        let filteredBooks = [];
        let currentTab = 'books';
        let selectedRating = 0;
        let currentBookId = null;

        function getAuthHeaders() {
            const token = localStorage.getItem('token');
            return {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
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

            currentTab = tab;

            // Load content based on tab
            if (tab === 'books') {
                loadBooks();
            } else if (tab === 'favorites') {
                loadFavorites();
            } else if (tab === 'borrows') {
                loadBorrows();
            }
        }

        async function loadBooks() {
            try {
                const response = await fetch('/api/books');
                const books = await response.json();
                allBooks = books;
                filteredBooks = books;
                displayBooks(books, 'booksGrid');
            } catch (error) {
                showAlert('Failed to load books');
            }
        }

        async function loadFavorites() {
            try {
                const response = await fetch('/api/favorites', {
                    headers: getAuthHeaders()
                });
                const favorites = await response.json();
                const books = favorites.map(f => f.book);
                displayBooks(books, 'favoritesGrid');
            } catch (error) {
                showAlert('Failed to load favorites');
            }
        }

        async function loadBorrows() {
            try {
                const response = await fetch('/api/my-borrows', {
                    headers: getAuthHeaders()
                });
                const borrows = await response.json();
                displayBorrows(borrows);
            } catch (error) {
                showAlert('Failed to load borrowed books');
            }
        }

        function displayBooks(books, containerId) {
            const container = document.getElementById(containerId);

            if (books.length === 0) {
                container.innerHTML = '<p style="text-align: center; padding: 2rem;">No books found.</p>';
                return;
            }

            container.innerHTML = books.map(book => `
                <div class="book-card">
                    <div class="book-cover">
                        ${book.cover_image ?
                            `<img src="/storage/${book.cover_image}" alt="${book.title}">` :
                            '📚'
                        }
                    </div>
                    <div class="book-info">
                        <div class="book-title">${book.title}</div>
                        <div class="book-author">by ${book.author}</div>
                        <div class="book-rating">
                            <div class="stars">
                                ${generateStars(book.average_rating || 0)}
                            </div>
                            <span>(${book.total_ratings || 0} reviews)</span>
                        </div>
                        <div style="margin-bottom: 1rem;">
                            <small>Available: ${book.available_quantity}/${book.quantity}</small>
                        </div>
                        <div class="book-actions">
                            <button class="btn btn-primary" onclick="viewBook(${book.id})">View Details</button>
                            ${book.available_quantity > 0 ?
                                `<button class="btn btn-success" onclick="borrowBook(${book.id})">Borrow</button>` :
                                `<button class="btn btn-secondary" disabled>Not Available</button>`
                            }
                            <button class="btn btn-warning" onclick="toggleFavorite(${book.id})">❤️</button>
                            <button class="btn btn-secondary" onclick="openRatingModal(${book.id})">Rate</button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function displayBorrows(borrows) {
            const container = document.getElementById('borrowsGrid');

            if (borrows.length === 0) {
                container.innerHTML = '<p style="text-align: center; padding: 2rem;">No borrowed books.</p>';
                return;
            }

            container.innerHTML = borrows.map(borrow => `
                <div class="book-card">
                    <div class="book-cover">
                        ${borrow.book.cover_image ?
                            `<img src="/storage/${borrow.book.cover_image}" alt="${borrow.book.title}">` :
                            '📚'
                        }
                    </div>
                    <div class="book-info">
                        <div class="book-title">${borrow.book.title}</div>
                        <div class="book-author">by ${borrow.book.author}</div>
                        <div style="margin-bottom: 1rem;">
                            <p><strong>Borrowed:</strong> ${new Date(borrow.borrowed_at).toLocaleDateString()}</p>
                            <p><strong>Due:</strong> ${new Date(borrow.due_date).toLocaleDateString()}</p>
                            <p><strong>Status:</strong>
                                <span class="badge ${borrow.status === 'returned' ? 'badge-success' :
                                    new Date(borrow.due_date) < new Date() ? 'badge-error' : 'badge-warning'}">${borrow.status}</span>
                            </p>
                        </div>
                        <div class="book-actions">
                            ${borrow.status === 'borrowed' ?
                                `<button class="btn btn-primary" onclick="returnBook(${borrow.id})">Return Book</button>` :
                                `<button class="btn btn-secondary" disabled>Returned</button>`
                            }
                            <button class="btn btn-warning" onclick="openRatingModal(${borrow.book.id})">Rate</button>
                        </div>
                    </div>
                </div>
            `).join('');
        }

        function generateStars(rating) {
            let stars = '';
            for (let i = 1; i <= 5; i++) {
                stars += `<span class="star">${i <= rating ? '⭐' : '☆'}</span>`;
            }
            return stars;
        }

        function searchBooks() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            filteredBooks = allBooks.filter(book =>
                book.title.toLowerCase().includes(searchTerm) ||
                book.author.toLowerCase().includes(searchTerm) ||
                book.description?.toLowerCase().includes(searchTerm)
            );
            displayBooks(filteredBooks, 'booksGrid');
        }

        function filterBooks(category) {
            // Update active tab
            document.querySelectorAll('.filter-tabs .tab').forEach(t => t.classList.remove('active'));
            event.target.classList.add('active');

            if (category === 'all') {
                filteredBooks = allBooks;
            } else if (category === 'available') {
                filteredBooks = allBooks.filter(book => book.available_quantity > 0);
            } else {
                filteredBooks = allBooks.filter(book => book.category === category);
            }

            displayBooks(filteredBooks, 'booksGrid');
        }

        async function viewBook(bookId) {
            try {
                const response = await fetch(`/api/books/${bookId}`);
                const book = await response.json();

                document.getElementById('modalTitle').textContent = book.title;
                document.getElementById('modalBody').innerHTML = `
                    <div style="text-align: center; margin-bottom: 1rem;">
                        ${book.cover_image ?
                            `<img src="/storage/${book.cover_image}" alt="${book.title}" style="max-width: 200px; border-radius: 10px;">` :
                            '<div style="width: 200px; height: 250px; background: var(--primary-color); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-size: 3rem; margin: 0 auto;">📚</div>'
                        }
                    </div>
                    <h3>${book.title}</h3>
                    <p><strong>Author:</strong> ${book.author}</p>
                    <p><strong>Category:</strong> ${book.category || 'N/A'}</p>
                    <p><strong>Available:</strong> ${book.available_quantity}/${book.quantity}</p>
                    <div class="book-rating" style="margin: 1rem 0;">
                        <div class="stars">${generateStars(book.average_rating || 0)}</div>
                        <span>(${book.total_ratings || 0} reviews)</span>
                    </div>
                    <p><strong>Description:</strong></p>
                    <p>${book.description || 'No description available.'}</p>

                    <div style="margin-top: 2rem;">
                        <h4>Comments:</h4>
                        <div id="commentsSection">
                            <div class="loading">
                                <div class="spinner"></div>
                                Loading comments...
                            </div>
                        </div>
                        <div class="form-group" style="margin-top: 1rem;">
                            <textarea id="newComment" placeholder="Add a comment..." rows="3"></textarea>
                            <button class="btn btn-primary" onclick="addComment(${book.id})" style="margin-top: 0.5rem;">Add Comment</button>
                        </div>
                    </div>
                `;

                document.getElementById('bookModal').style.display = 'flex';
                loadComments(bookId);
            } catch (error) {
                showAlert('Failed to load book details');
            }
        }

        async function loadComments(bookId) {
            try {
                const response = await fetch(`/api/comments/${bookId}`, {
                    headers: getAuthHeaders()
                });
                const comments = await response.json();

                const commentsSection = document.getElementById('commentsSection');
                if (comments.length === 0) {
                    commentsSection.innerHTML = '<p>No comments yet.</p>';
                    return;
                }

                commentsSection.innerHTML = comments.map(comment => `
                    <div style="border-bottom: 1px solid var(--border-color); padding: 1rem 0;">
                        <strong>${comment.user.name}</strong>
                        <small style="opacity: 0.7;"> - ${new Date(comment.created_at).toLocaleDateString()}</small>
                        <p style="margin: 0.5rem 0;">${comment.comment}</p>
                        <div style="display: flex; gap: 1rem; align-items: center;">
                            <button class="btn btn-secondary" onclick="likeComment(${comment.id}, 'like')" style="padding: 0.25rem 0.5rem;">
                                👍 ${comment.likes}
                            </button>
                            <button class="btn btn-secondary" onclick="likeComment(${comment.id}, 'dislike')" style="padding: 0.25rem 0.5rem;">
                                👎 ${comment.dislikes}
                            </button>
                        </div>
                    </div>
                `).join('');
            } catch (error) {
                document.getElementById('commentsSection').innerHTML = '<p>Failed to load comments.</p>';
            }
        }

        async function addComment(bookId) {
            const comment = document.getElementById('newComment').value;
            if (!comment.trim()) return;

            try {
                const response = await fetch('/api/comments', {
                    method: 'POST',
                    headers: getAuthHeaders(),
                    body: JSON.stringify({ book_id: bookId, comment })
                });

                if (response.ok) {
                    document.getElementById('newComment').value = '';
                    loadComments(bookId);
                    showAlert('Comment added successfully!', 'success');
                } else {
                    showAlert('Failed to add comment');
                }
            } catch (error) {
                showAlert('Failed to add comment');
            }
        }

        async function likeComment(commentId, type) {
            try {
                const response = await fetch(`/api/comments/${commentId}/like`, {
                    method: 'POST',
                    headers: getAuthHeaders(),
                    body: JSON.stringify({ type })
                });

                if (response.ok) {
                    // Reload comments to show updated likes/dislikes
                    const bookId = currentBookId; // You'll need to store this when opening modal
                    loadComments(bookId);
                } else {
                    showAlert('Failed to update comment');
                }
            } catch (error) {
                showAlert('Failed to update comment');
            }
        }

        async function borrowBook(bookId) {
            try {
                const response = await fetch('/api/borrow', {
                    method: 'POST',
                    headers: getAuthHeaders(),
                    body: JSON.stringify({ book_id: bookId })
                });

                const data = await response.json();

                if (response.ok) {
                    showAlert('Book borrowed successfully!', 'success');
                    loadBooks(); // Refresh books
                } else {
                    showAlert(data.error || 'Failed to borrow book');
                }
            } catch (error) {
                showAlert('Failed to borrow book');
            }
        }

        async function returnBook(borrowId) {
            try {
                const response = await fetch(`/api/return/${borrowId}`, {
                    method: 'PUT',
                    headers: getAuthHeaders()
                });

                const data = await response.json();

                if (response.ok) {
                    showAlert('Book returned successfully!', 'success');
                    loadBorrows(); // Refresh borrowed books
                } else {
                    showAlert(data.error || 'Failed to return book');
                }
            } catch (error) {
                showAlert('Failed to return book');
            }
        }

        async function toggleFavorite(bookId) {
            try {
                const response = await fetch('/api/favorites/toggle', {
                    method: 'POST',
                    headers: getAuthHeaders(),
                    body: JSON.stringify({ book_id: bookId })
                });

                const data = await response.json();

                if (response.ok) {
                    showAlert(data.message, 'success');
                    if (currentTab === 'favorites') {
                        loadFavorites();
                    }
                } else {
                    showAlert('Failed to update favorites');
                }
            } catch (error) {
                showAlert('Failed to update favorites');
            }
        }

        function openRatingModal(bookId) {
            currentBookId = bookId;
            selectedRating = 0;

            // Reset stars
            document.querySelectorAll('#ratingStars .star').forEach(star => {
                star.style.opacity = '0.3';
            });

            document.getElementById('ratingModal').style.display = 'flex';
        }

        function closeRatingModal() {
            document.getElementById('ratingModal').style.display = 'none';
        }

        async function submitRating() {
            if (selectedRating === 0) {
                showAlert('Please select a rating');
                return;
            }

            try {
                const response = await fetch('/api/rate', {
                    method: 'POST',
                    headers: getAuthHeaders(),
                    body: JSON.stringify({ book_id: currentBookId, rating: selectedRating })
                });

                if (response.ok) {
                    showAlert('Rating submitted successfully!', 'success');
                    closeRatingModal();
                    loadBooks(); // Refresh books to show updated rating
                } else {
                    showAlert('Failed to submit rating');
                }
            } catch (error) {
                showAlert('Failed to submit rating');
            }
        }

        function closeModal() {
            document.getElementById('bookModal').style.display = 'none';
        }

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
            document.getElementById('userName').textContent = currentUser.name;

            // Load saved theme
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.body.setAttribute('data-theme', savedTheme);

            // Load initial data
            loadBooks();

            // Add rating click handlers
            document.querySelectorAll('#ratingStars .star').forEach(star => {
                star.addEventListener('click', function() {
                    selectedRating = parseInt(this.getAttribute('data-rating'));

                    // Update star display
                    document.querySelectorAll('#ratingStars .star').forEach((s, index) => {
                        s.style.opacity = index < selectedRating ? '1' : '0.3';
                    });
                });
            });
        });

        // Close modals when clicking outside
        window.addEventListener('click', function(event) {
            const bookModal = document.getElementById('bookModal');
            const ratingModal = document.getElementById('ratingModal');

            if (event.target === bookModal) {
                bookModal.style.display = 'none';
            }
            if (event.target === ratingModal) {
                ratingModal.style.display = 'none';
            }
        });
    </script>
</body>
</html>