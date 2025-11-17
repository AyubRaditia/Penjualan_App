<?php
// Memulai sesi
session_start();

// Cek apakah pengguna sudah login
// Jika tidak, arahkan ke halaman login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.html');
    exit(); // Hentikan eksekusi skrip
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Custom Styles -->
    <style>
        /* Untuk transisi halus saat show/hide */
        .view-transition {
            transition: opacity 0.3s ease-in-out, transform 0.3s ease-in-out;
        }
        .view-hidden {
            opacity: 0;
            transform: translateY(10px);
            display: none;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #888;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
        
        /* Tambahan untuk tampilan yang lebih modern */
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        }
        
        /* Sidebar dengan gradien modern */
        #sidebar {
            background: linear-gradient(180deg, #1a202c 0%, #2d3748 100%);
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        }
        
        /* Efek hover pada sidebar link */
        .sidebar-link {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        
        .sidebar-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: #f97316;
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }
        
        .sidebar-link:hover::before,
        .sidebar-link.bg-gray-800::before {
            transform: translateX(0);
        }
        
        /* Header dengan bayangan modern */
        header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        
        /* Kartu statistik dengan efek modern */
        .stat-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            overflow: hidden;
            position: relative;
        }
        
        .stat-card::after {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, rgba(255,255,255,0) 0%, rgba(255,255,255,0.2) 100%);
            border-radius: 50%;
            transform: translate(30px, -30px);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 16px;
        }
        
        /* Tabel dengan desain modern */
        .modern-table {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        .modern-table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .modern-table tbody tr {
            transition: all 0.2s ease;
        }
        
        .modern-table tbody tr:hover {
            background-color: #f8f9fa;
            transform: scale(1.01);
        }
        
        /* Tombol dengan efek modern */
        .btn-modern {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
            border-radius: 8px;
        }
        
        .btn-modern::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }
        
        .btn-modern:hover::before {
            width: 300px;
            height: 300px;
        }
        
        /* Form dengan desain modern */
        .modern-form {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .form-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 30px;
            font-size: 20px;
            font-weight: 600;
        }
        
        .form-group {
            position: relative;
            margin-bottom: 24px;
        }
        
        .form-input {
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px 16px;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .form-input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            outline: none;
        }
        
        /* Notifikasi dengan desain modern */
        .notification {
            border-radius: 12px;
            padding: 16px 20px;
            color: white;
            font-weight: 500;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            transform: translateX(100%);
            transition: transform 0.3s ease;
        }
        
        .notification.show {
            transform: translateX(0);
        }
        
        /* Animasi untuk gambar produk */
        .product-image {
            transition: all 0.3s ease;
        }
        
        .product-image:hover {
            transform: scale(1.1);
        }
        
        /* Badge untuk kategori */
        .category-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* Loading spinner modern */
        .spinner {
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top: 3px solid white;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Animasi untuk tampilan view */
        .view-enter {
            animation: fadeInUp 0.5s ease forwards;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Tombol aksi dengan efek hover */
        .action-btn {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .edit-btn {
            background: #e0e7ff;
            color: #5a67d8;
        }
        
        .edit-btn:hover {
            background: #5a67d8;
            color: white;
        }
        
        .delete-btn {
            background: #fed7d7;
            color: #e53e3e;
        }
        
        .delete-btn:hover {
            background: #e53e3e;
            color: white;
        }
    </style>
</head>
<body class="bg-gray-50 font-sans antialiased">

    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside id="sidebar" class="w-64 flex-shrink-0 bg-gray-900 text-white flex flex-col transition-all duration-300 ease-in-out">
            <!-- Logo/Brand -->
            <div class="p-6 text-2xl font-bold border-b border-gray-800">
                <i class="fas fa-cube text-orange-500 mr-2"></i>AdminPanel
            </div>
            <!-- Navigation -->
            <nav class="flex-1 px-4 py-6 space-y-2">
                <a href="#" class="sidebar-link flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md transition-colors" data-view="dashboard-overview">
                    <i class="fas fa-tachometer-alt w-5 mr-3"></i> Dashboard Overview
                </a>
                <a href="#" class="sidebar-link flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md transition-colors bg-gray-800 text-white" data-view="manage-products">
                    <i class="fas fa-box w-5 mr-3"></i> Kelola Produk
                </a>
                <a href="#" class="sidebar-link flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md transition-colors" data-view="add-product">
                    <i class="fas fa-plus-circle w-5 mr-3"></i> Tambah Produk
                </a>
                <a href="#" class="sidebar-link flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md transition-colors">
                    <i class="fas fa-users w-5 mr-3"></i> Pelanggan
                </a>
                <a href="#" class="sidebar-link flex items-center px-4 py-3 text-gray-300 hover:bg-gray-800 hover:text-white rounded-md transition-colors">
                    <i class="fas fa-chart-bar w-5 mr-3"></i> Laporan
                </a>
            </nav>
            <!-- Footer Sidebar -->
            <div class="p-4 border-t border-gray-800 text-sm text-gray-400">
                &copy; 2024 YourCompany
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex flex-col flex-1 overflow-hidden">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 z-10">
                <div class="flex items-center justify-between px-6 py-4">
                    <button id="toggle-sidebar" class="text-gray-500 hover:text-gray-700 focus:outline-none lg:hidden">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <div class="flex items-center space-x-4">
                        <!-- Search Bar -->
                        <div class="hidden md:block">
                            <div class="relative">
                                <input type="text" placeholder="Cari..." class="pl-10 pr-4 py-2 border rounded-lg text-sm focus:outline-none focus:border-orange-500 bg-gray-50">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-search text-gray-400"></i>
                                </div>
                            </div>
                        </div>
                        <!-- Notifications -->
                        <button class="relative text-gray-500 hover:text-gray-700 p-2 rounded-full hover:bg-gray-100 transition-colors">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-500"></span>
                        </button>
                        <!-- PERUBAHAN 2: Ganti dropdown profil dengan tombol logout sederhana -->
                        <a href="logout.php" class="flex items-center space-x-2 text-gray-500 hover:text-gray-700 focus:outline-none p-2 rounded-full hover:bg-gray-100 transition-colors">
                            <i class="fas fa-sign-out-alt text-xl"></i>
                            <span class="hidden md:block text-sm font-medium">Keluar</span>
                        </a>
                    </div>
                </div>
            </header>

            <!-- Main Content (Scrollable) -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
                <!-- Notification Container -->
                <div id="notification-container" class="fixed top-20 right-6 z-50 space-y-2"></div>

                <!-- View: Dashboard Overview -->
                <div id="dashboard-overview" class="view view-transition view-hidden">
                    <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard Overview</h1>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Stat Card -->
                        <div class="stat-card p-6">
                            <div class="flex items-center">
                                <div class="stat-icon bg-blue-100 text-blue-500">
                                    <i class="fas fa-box"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">Total Produk</p>
                                    <p class="text-2xl font-bold text-gray-800" id="total-products-stat">0</p>
                                </div>
                            </div>
                        </div>
                        <div class="stat-card p-6">
                            <div class="flex items-center">
                                <div class="stat-icon bg-green-100 text-green-500">
                                    <i class="fas fa-dollar-sign"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">Total Penjualan</p>
                                    <!-- PERUBAHAN 1: Ubah format harga menjadi konsisten dengan index.html -->
                                    <p class="text-2xl font-bold text-gray-800" id="total-sales-stat">Rp 0</p>
                                </div>
                            </div>
                        </div>
                        <div class="stat-card p-6">
                            <div class="flex items-center">
                                <div class="stat-icon bg-yellow-100 text-yellow-500">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">Pelanggan</p>
                                    <p class="text-2xl font-bold text-gray-800">150</p>
                                </div>
                            </div>
                        </div>
                        <div class="stat-card p-6">
                            <div class="flex items-center">
                                <div class="stat-icon bg-red-100 text-red-500">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm font-medium text-gray-500">Pertumbuhan</p>
                                    <p class="text-2xl font-bold text-gray-800">+12%</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Add more dashboard content here like charts, recent orders, etc. -->
                </div>

                <!-- View: Manage Products -->
                <div id="manage-products" class="view view-transition">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-3xl font-bold text-gray-800">Kelola Produk</h1>
                        <button id="add-new-product-btn" class="btn-modern bg-gradient-to-r from-orange-500 to-orange-600 text-white px-6 py-3 rounded-md font-semibold hover:from-orange-600 hover:to-orange-700 transition-all shadow-lg">
                            <i class="fas fa-plus mr-2"></i> Tambah Produk Baru
                        </button>
                    </div>
                    <div class="modern-table bg-white rounded-lg shadow-md overflow-hidden">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gradient-to-r from-purple-500 to-purple-600">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase tracking-wider">Gambar</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase tracking-wider">Nama Produk</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase tracking-wider">Kategori</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase tracking-wider">Harga (USD)</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase tracking-wider">Harga (IDR)</th>
                                    <th class="px-6 py-4 text-left text-xs font-medium text-white uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="product-table-body" class="bg-white divide-y divide-gray-200">
                                <!-- Product rows will be inserted here by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- View: Add/Edit Product Form -->
                <div id="add-product" class="view view-transition view-hidden">
                    <div class="max-w-2xl mx-auto">
                        <div class="modern-form">
                            <div class="form-header">
                                <h1 class="text-xl"><span id="form-title">Tambah</span> Produk</h1>
                            </div>
                            <div class="p-8">
                                <form id="product-form" class="space-y-6">
                                    <input type="hidden" id="product-id" name="id">
                                    <div class="form-group">
                                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Nama Produk</label>
                                        <input type="text" id="title" name="title" required class="form-input">
                                    </div>
                                    <div class="form-group">
                                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Harga (IDR)</label>
                                        <div class="relative">
                                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                <span class="text-gray-500 sm:text-sm">Rp</span>
                                            </div>
                                            <input type="number" id="price" name="price" step="1000" required class="form-input pl-10" placeholder="0">
                                        </div>
                                        <p class="mt-1 text-sm text-gray-500">Harga dalam Rupiah. Akan dikonversi ke USD untuk disimpan di database.</p>
                                    </div>
                                    <div class="form-group">
                                        <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                                        <input type="text" id="category" name="category" required class="form-input" placeholder="e.g., electronics, jewelery">
                                    </div>
                                    <div class="form-group">
                                        <label for="image" class="block text-sm font-medium text-gray-700 mb-2">URL Gambar</label>
                                        <input type="url" id="image" name="image" required class="form-input" placeholder="https://example.com/image.jpg">
                                    </div>
                                    <div class="form-group">
                                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                                        <textarea id="description" name="description" rows="4" required class="form-input"></textarea>
                                    </div>
                                    <div class="flex space-x-4">
                                        <button type="submit" id="submit-btn" class="btn-modern flex-1 bg-gradient-to-r from-orange-500 to-orange-600 text-white py-3 px-4 rounded-md font-semibold hover:from-orange-600 hover:to-orange-700 transition-all shadow-lg flex items-center justify-center">
                                            <span id="submit-text">Simpan Produk</span>
                                            <div id="submit-spinner" class="spinner ml-2 hidden"></div>
                                        </button>
                                        <button type="button" id="cancel-btn" class="flex-1 bg-gray-300 text-gray-700 py-3 px-4 rounded-md font-semibold hover:bg-gray-400 transition-colors">
                                            Batal
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // --- STATE MANAGEMENT ---
            const API_URL = 'api.php?action='; // Base URL untuk API
            const CURRENCY_RATE = 15000; // Konversi dari USD ke IDR
            let products = []; // Akan diisi dari database
            let currentView = 'manage-products';
            let editingProductId = null;

            // --- Fungsi Utilitas ---
            // Fungsi untuk format harga Rupiah yang konsisten dengan index.html
            function formatRupiah(amount, includeDecimal = false) {
                // Pastikan amount adalah angka
                const numAmount = parseFloat(amount);
                
                // Format dengan atau tanpa desimal
                const formattedAmount = includeDecimal 
                    ? numAmount.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ".")
                    : Math.round(numAmount).toLocaleString('id-ID');
                
                // Tambahkan prefix "Rp " (tanpa titik)
                return `Rp ${formattedAmount}`;
            }

            // Fungsi untuk menghapus format Rupiah dan mengembalikan angka
            function parseRupiah(formattedAmount) {
                // Hapus "Rp " dan semua titik
                return parseFloat(formattedAmount.replace(/[Rp.\s]/g, ''));
            }

            // --- DOM ELEMENTS ---
            const sidebarLinks = document.querySelectorAll('.sidebar-link');
            const views = document.querySelectorAll('.view');
            const productTableBody = document.getElementById('product-table-body');
            const productForm = document.getElementById('product-form');
            const submitBtn = document.getElementById('submit-btn');
            const submitText = document.getElementById('submit-text');
            const submitSpinner = document.getElementById('submit-spinner');
            const cancelBtn = document.getElementById('cancel-btn');
            const formTitle = document.getElementById('form-title');
            const addNewProductBtn = document.getElementById('add-new-product-btn');
            const notificationContainer = document.getElementById('notification-container');
            const totalProductsStat = document.getElementById('total-products-stat');
            const totalSalesStat = document.getElementById('total-sales-stat');

            // --- VIEW MANAGEMENT ---
            function showView(viewId) {
                views.forEach(view => {
                    if (view.id === viewId) {
                        view.classList.remove('view-hidden');
                        view.classList.add('view-enter');
                        setTimeout(() => view.style.opacity = '1', 10);
                    } else {
                        view.style.opacity = '0';
                        setTimeout(() => view.classList.add('view-hidden'), 300);
                    }
                });
                currentView = viewId;

                // Update active state in sidebar
                sidebarLinks.forEach(link => {
                    if (link.dataset.view === viewId) {
                        link.classList.add('bg-gray-800', 'text-white');
                        link.classList.remove('text-gray-300');
                    } else {
                        link.classList.remove('bg-gray-800', 'text-white');
                        link.classList.add('text-gray-300');
                    }
                });
            }

            sidebarLinks.forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const viewId = link.dataset.view;
                    if (viewId) {
                        showView(viewId);
                    }
                });
            });

            // --- API COMMUNICATION & PRODUCT CRUD ---
            async function fetchProducts() {
                try {
                    const response = await fetch(`${API_URL}get_products`);
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    products = await response.json();
                    renderProducts();
                    updateStats();
                } catch (error) {
                    console.error("Could not fetch products:", error);
                    showNotification('Gagal memuat data produk.', 'error');
                }
            }

            function updateStats() {
                // Update total products
                totalProductsStat.textContent = products.length;
                
                // Calculate total sales (assuming all products sold once)
                const totalSales = products.reduce((sum, product) => sum + (product.price * CURRENCY_RATE), 0);
                totalSalesStat.textContent = formatRupiah(totalSales);
            }

            function renderProducts() {
                productTableBody.innerHTML = '';
                if (products.length === 0) {
                    productTableBody.innerHTML = `<tr><td colspan="6" class="text-center py-8 text-gray-500">Belum ada produk.</td></tr>`;
                    return;
                }
                products.forEach(product => {
                    const row = document.createElement('tr');
                    // Konversi harga dari USD ke IDR
                    const priceInIDR = Math.round(product.price * CURRENCY_RATE);
                    
                    // Tentukan warna badge kategori
                    let categoryColor = 'bg-blue-100 text-blue-800';
                    if (product.category === 'electronics') categoryColor = 'bg-blue-100 text-blue-800';
                    else if (product.category === 'jewelery') categoryColor = 'bg-purple-100 text-purple-800';
                    else if (product.category === "men's clothing") categoryColor = 'bg-green-100 text-green-800';
                    else if (product.category === "women's clothing") categoryColor = 'bg-pink-100 text-pink-800';
                    
                    row.innerHTML = `
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="h-12 w-12 rounded-lg overflow-hidden shadow-md">
                                <img class="h-full w-full object-cover product-image" src="${product.image}" alt="${product.title}" onerror="this.src='https://picsum.photos/seed/product${product.id}/100/100.jpg'">
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">${product.title}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="category-badge ${categoryColor}">${product.category}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">$${parseFloat(product.price).toFixed(2)}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">${formatRupiah(priceInIDR)}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <button onclick="editProduct(${product.id})" class="action-btn edit-btn">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            <button onclick="deleteProduct(${product.id})" class="action-btn delete-btn">
                                <i class="fas fa-trash"></i> Hapus
                            </button>
                        </td>
                    `;
                    productTableBody.appendChild(row);
                });
            }

            function showForm(product = null) {
                editingProductId = product ? product.id : null;
                formTitle.textContent = product ? 'Edit' : 'Tambah';
                submitText.textContent = product ? 'Update Produk' : 'Simpan Produk';
                
                if (product) {
                    document.getElementById('product-id').value = product.id;
                    document.getElementById('title').value = product.title;
                    // Konversi dari USD ke IDR untuk ditampilkan di form
                    const priceInIDR = Math.round(product.price * CURRENCY_RATE);
                    document.getElementById('price').value = priceInIDR;
                    document.getElementById('category').value = product.category;
                    document.getElementById('image').value = product.image;
                    document.getElementById('description').value = product.description;
                } else {
                    productForm.reset();
                }
                showView('add-product');
            }

            window.editProduct = function(id) {
                const product = products.find(p => p.id === id);
                if (product) {
                    showForm(product);
                }
            };

            window.deleteProduct = async function(id) {
                if (!confirm('Apakah Anda yakin ingin menghapus produk ini?')) {
                    return;
                }

                try {
                    const response = await fetch(`${API_URL}delete_product`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify({ id: id }),
                    });

                    const result = await response.json();

                    if (!response.ok || result.error) {
                        throw new Error(result.error || 'Gagal menghapus produk.');
                    }

                    showNotification(result.success || 'Produk berhasil dihapus.', 'success');
                    fetchProducts(); // Refresh list
                } catch (error) {
                    console.error("Error deleting product:", error);
                    showNotification(error.message, 'error');
                }
            };

            // --- FORM HANDLING ---
            productForm.addEventListener('submit', async (e) => {
                e.preventDefault();
                submitSpinner.classList.remove('hidden');
                submitBtn.disabled = true;

                const formData = new FormData(productForm);
                // Konversi dari IDR ke USD sebelum mengirim ke API
                const priceInIDR = parseFloat(formData.get('price'));
                const priceInUSD = priceInIDR / CURRENCY_RATE;
                
                const productData = {
                    id: formData.get('id'),
                    title: formData.get('title'),
                    price: priceInUSD, // Kirim ke API dalam format USD
                    category: formData.get('category'),
                    image: formData.get('image'),
                    description: formData.get('description'),
                };

                const isEdit = editingProductId !== null;
                const action = isEdit ? 'update_product' : 'add_product';
                const url = `${API_URL}${action}`;

                try {
                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                        },
                        body: JSON.stringify(productData),
                    });

                    const result = await response.json();

                    if (!response.ok || result.error) {
                        throw new Error(result.error || `Gagal ${isEdit ? 'memperbarui' : 'menambahkan'} produk.`);
                    }

                    showNotification(result.success || `Produk berhasil ${isEdit ? 'diperbarui' : 'ditambahkan'}.`, 'success');
                    productForm.reset();
                    showView('manage-products');
                    fetchProducts(); // Refresh list
                } catch (error) {
                    console.error("Error submitting form:", error);
                    showNotification(error.message, 'error');
                } finally {
                    submitSpinner.classList.add('hidden');
                    submitBtn.disabled = false;
                }
            });

            cancelBtn.addEventListener('click', () => {
                productForm.reset();
                showView('manage-products');
            });

            addNewProductBtn.addEventListener('click', () => {
                showForm();
            });

            // --- NOTIFICATION SYSTEM ---
            function showNotification(message, type = 'info') {
                const notification = document.createElement('div');
                const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-blue-500';
                notification.className = `notification ${bgColor}`;
                notification.innerHTML = `
                    <div class="flex items-center">
                        <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'} mr-3"></i>
                        <span>${message}</span>
                    </div>
                `;
                notificationContainer.appendChild(notification);

                setTimeout(() => { notification.classList.add('show'); }, 100);
                setTimeout(() => {
                    notification.classList.remove('show');
                    setTimeout(() => notification.remove(), 300);
                }, 3000);
            }

            // --- INITIALIZATION ---
            fetchProducts(); // Fetch data from server on load
            showView('manage-products'); // Show the default view
        });
    </script>
</body>
</html>