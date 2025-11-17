document.addEventListener('DOMContentLoaded', () => {
    // Inisialisasi AOS
    AOS.init({ duration: 800, once: true });

    // --- Elemen DOM ---
    const productGrid = document.getElementById('product-grid');
    const errorMessage = document.getElementById('error-message');
    const cartCount = document.getElementById('cart-count');
    const cartButton = document.getElementById('cart-button');
    const searchInput = document.getElementById('search-input');
    const categoryFilter = document.getElementById('category-filter');
    const header = document.getElementById('header');
    const backToTopBtn = document.getElementById('backToTop');
    const cartIcon = document.getElementById('cart-icon');
    const flyingImgContainer = document.getElementById('flying-image-container');
    
    // Elemen Modal
    const modal = document.getElementById('productModal');
    const closeModalBtn = document.getElementById('closeModalBtn');
    const modalImage = document.getElementById('modal-image');
    const modalCategory = document.getElementById('modal-category');
    const modalProductName = document.getElementById('modal-product-name');
    const modalPrice = document.getElementById('modal-price');
    const modalDescription = document.getElementById('modal-description');
    const modalAddToCartBtn = document.getElementById('modal-add-to-cart');
    const productQuantity = document.getElementById('product-quantity');
    const decreaseQuantityBtn = document.getElementById('decrease-quantity');
    const increaseQuantityBtn = document.getElementById('increase-quantity');
    
    // Elemen Modal Keranjang
    const cartModal = document.getElementById('cartModal');
    const closeCartBtn = document.getElementById('closeCartBtn');
    const cartItems = document.getElementById('cart-items');
    const cartEmpty = document.getElementById('cart-empty');
    const cartTotal = document.getElementById('cart-total');
    const checkoutBtn = document.getElementById('checkout-btn');
    
    // Elemen Modal Checkout
    const checkoutModal = document.getElementById('checkoutModal');
    const closeCheckoutBtn = document.getElementById('closeCheckoutBtn');
    const checkoutForm = document.getElementById('checkout-form');
    const cancelCheckoutBtn = document.getElementById('cancel-checkout');
    const orderSummary = document.getElementById('order-summary');
    
    const toastContainer = document.getElementById('toast-container');

    // --- State ---
    let products = [];
    let filteredProducts = [];
    let cart = [];
    let activeCategory = 'all';
    const API_URL = 'api/api.php?action=get_products';
    const WHATSAPP_NUMBER = '6283169065164';
    const CURRENCY_RATE = 15000; // Konversi dari USD ke IDR

    // --- Fungsi Utilitas ---
    // Fungsi untuk format harga Rupiah yang konsisten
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

    // --- Functions ---

    async function fetchProducts() {
        try {
            const response = await fetch(API_URL);
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            products = await response.json();
            filteredProducts = [...products];
            renderCategories();
            displayProducts(filteredProducts);
        } catch (error) {
            console.error("Gagal mengambil produk:", error);
            errorMessage.classList.remove('hidden');
            productGrid.innerHTML = '';
        }
    }

    function renderCategories() {
        const categories = [...new Set(products.map(p => p.category))];
        categoryFilter.innerHTML = `<button class="category-btn active px-4 py-2 rounded-full text-sm font-semibold transition-all" data-category="all">Semua</button>`;
        categories.forEach((cat, index) => {
            const button = document.createElement('button');
            button.className = 'category-btn px-4 py-2 rounded-full text-sm font-semibold bg-gray-200 text-gray-700 transition-all';
            button.textContent = cat.charAt(0).toUpperCase() + cat.slice(1);
            button.dataset.category = cat;
            button.setAttribute('data-aos', 'fade-up');
            button.setAttribute('data-aos-delay', `${index * 100}`);
            categoryFilter.appendChild(button);
        });

        categoryFilter.addEventListener('click', (e) => {
            if (e.target.classList.contains('category-btn')) {
                document.querySelectorAll('.category-btn').forEach(btn => {
                    btn.classList.remove('active', 'bg-indigo-600', 'text-white');
                    btn.classList.add('bg-gray-200', 'text-gray-700');
                });
                e.target.classList.add('active', 'bg-indigo-600', 'text-white');
                e.target.classList.remove('bg-gray-200', 'text-gray-700');
                activeCategory = e.target.dataset.category;
                filterAndDisplayProducts();
            }
        });
    }

    function filterAndDisplayProducts() {
        const searchTerm = searchInput.value.toLowerCase();
        filteredProducts = products.filter(product => {
            const matchesCategory = activeCategory === 'all' || product.category === activeCategory;
            const matchesSearch = product.title.toLowerCase().includes(searchTerm);
            return matchesCategory && matchesSearch;
        });
        displayProducts(filteredProducts);
    }

    function displayProducts(productsToDisplay) {
        if (productsToDisplay.length === 0) {
            productGrid.innerHTML = `<p class="col-span-full text-center text-gray-500 py-8" data-aos="fade-up">Produk tidak ditemukan.</p>`;
            return;
        }
        productGrid.innerHTML = '';
        productsToDisplay.forEach((product, index) => {
            const productCard = document.createElement('div');
            productCard.className = 'product-card bg-white rounded-xl shadow-md overflow-hidden flex flex-col';
            productCard.dataset.productId = product.id;
            productCard.setAttribute('data-aos', 'fade-up');
            productCard.setAttribute('data-aos-delay', `${index * 50}`);

            // Konversi harga dari USD ke IDR
            const priceInIDR = Math.round(product.price * CURRENCY_RATE);

            productCard.innerHTML = `
                <div class="h-48 bg-gray-100 flex items-center justify-center p-4 overflow-hidden">
                    <img src="${product.image}" alt="${product.title}" class="max-h-full max-w-full object-contain transition-transform duration-500">
                </div>
                <div class="p-4 border-t border-gray-100 flex flex-col flex-grow">
                    <span class="text-xs text-gray-500 uppercase tracking-wide">${product.category}</span>
                    <h3 class="text-md font-semibold text-gray-800 mt-1 flex-grow line-clamp-2">${product.title}</h3>
                    <div class="mt-4 flex justify-between items-center">
                        <p class="text-lg font-bold text-indigo-600">${formatRupiah(priceInIDR)}</p>
                        <button class="add-to-cart-btn bg-indigo-100 text-indigo-700 hover:bg-indigo-200 rounded-full w-9 h-9 flex items-center justify-center transition-all" data-product-id="${product.id}">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                    </div>
                </div>
            `;
            productGrid.appendChild(productCard);
        });
        AOS.refresh();
    }
   
    function showProductDetail(productId) {
        const product = products.find(p => p.id == productId);
        if (!product) return;
        
        // Konversi harga dari USD ke IDR
        const priceInIDR = Math.round(product.price * CURRENCY_RATE);
        
        modalImage.src = product.image;
        modalCategory.textContent = product.category;
        modalProductName.textContent = product.title;
        modalPrice.textContent = formatRupiah(priceInIDR);
        modalDescription.textContent = product.description;
        modalAddToCartBtn.dataset.productId = product.id;
        productQuantity.value = 1;
        modal.classList.remove('hidden');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            modal.querySelector('.transform').classList.remove('scale-95');
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    function hideModal() {
        modal.classList.add('opacity-0');
        modal.querySelector('.transform').classList.add('scale-95');
        setTimeout(() => modal.classList.add('hidden'), 300);
        document.body.style.overflow = 'auto';
    }

    function showCart() {
        renderCartItems();
        cartModal.classList.remove('hidden');
        setTimeout(() => {
            cartModal.classList.remove('opacity-0');
            cartModal.querySelector('.transform').classList.remove('scale-95');
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    function hideCart() {
        cartModal.classList.add('opacity-0');
        cartModal.querySelector('.transform').classList.add('scale-95');
        setTimeout(() => cartModal.classList.add('hidden'), 300);
        document.body.style.overflow = 'auto';
    }

    function showCheckout() {
        renderOrderSummary();
        checkoutModal.classList.remove('hidden');
        setTimeout(() => {
            checkoutModal.classList.remove('opacity-0');
            checkoutModal.querySelector('.transform').classList.remove('scale-95');
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    function hideCheckout() {
        checkoutModal.classList.add('opacity-0');
        checkoutModal.querySelector('.transform').classList.add('scale-95');
        setTimeout(() => checkoutModal.classList.add('hidden'), 300);
        document.body.style.overflow = 'auto';
    }

    // PERBAIKAN 1: Memastikan tipe data ID cocok dan menambahkan log debug
    function addToCart(productId, quantity = 1, event = null) {
        const id = parseInt(productId); // Konversi ke number
        const product = products.find(p => p.id === id); // Gunakan strict equality (===)
        
        if (!product) {
            console.error("Produk tidak ditemukan dengan ID:", id);
            return;
        }

        // Konversi harga dari USD ke IDR
        const priceInIDR = Math.round(product.price * CURRENCY_RATE);

        const existingItemIndex = cart.findIndex(item => item.id === id);
        if (existingItemIndex !== -1) {
            cart[existingItemIndex].quantity += quantity;
        } else {
            cart.push({ 
                ...product, 
                quantity: quantity, 
                price: priceInIDR,
                originalPrice: product.price // Simpan harga asli untuk referensi
            });
        }
        
        console.log('Keranjang saat ini:', cart); // Log untuk debugging
        updateCartCounter();
        showToast(`${product.title.substring(0, 20)}... ditambahkan!`);

        // Animasi cart icon
        cartIcon.classList.remove('animate-bounce');
        void cartIcon.offsetWidth; // Trigger reflow
        cartIcon.classList.add('animate-bounce');
        
        // Animasi gambar terbang
        if (event) {
            const button = event.target.closest('.add-to-cart-btn');
            const card = button.closest('.product-card');
            const productImage = card.querySelector('img');
            
            const flyingImg = productImage.cloneNode(true);
            flyingImg.classList.add('flying-img');
            
            const imgRect = productImage.getBoundingClientRect();
            const cartRect = cartIcon.getBoundingClientRect();
            
            flyingImg.style.left = `${imgRect.left}px`;
            flyingImg.style.top = `${imgRect.top}px`;
            flyingImg.style.width = `${imgRect.width}px`;
            flyingImg.style.height = `${imgRect.height}px`;
            
            flyingImgContainer.appendChild(flyingImg);
            
            setTimeout(() => {
                flyingImg.style.left = `${cartRect.left}px`;
                flyingImg.style.top = `${cartRect.top}px`;
                flyingImg.style.width = '20px';
                flyingImg.style.height = '20px';
                flyingImg.style.opacity = '0.5';
            }, 10);
            
            setTimeout(() => flyingImg.remove(), 800);
        }
    }

    function removeFromCart(productId) {
        const id = parseInt(productId);
        cart = cart.filter(item => item.id !== id);
        updateCartCounter();
        renderCartItems();
        showToast('Produk dihapus dari keranjang');
    }

    function updateCartItemQuantity(productId, quantity) {
        const id = parseInt(productId);
        const itemIndex = cart.findIndex(item => item.id === id);
        if (itemIndex !== -1) {
            if (quantity <= 0) {
                removeFromCart(productId);
            } else {
                cart[itemIndex].quantity = quantity;
                renderCartItems();
            }
        }
    }

    function updateCartCounter() {
        const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        cartCount.textContent = totalItems;
    }
   
    function showToast(message) {
        const toast = document.createElement('div');
        toast.className = 'toast-notification';
        toast.textContent = message;
        toastContainer.appendChild(toast);
        setTimeout(() => {
            toast.style.animation = 'slideInRight 0.5s ease-out reverse';
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }

    // PERBAIKAN 2: Menulis ulang renderCartItems agar lebih kuat
    function renderCartItems() {
        console.log('Merender keranjang. Jumlah item di array cart:', cart.length); // Log untuk debugging
        
        // Hapus konten lama terlebih dahulu
        cartItems.innerHTML = '';
        let total = 0;

        if (cart.length === 0) {
            cartEmpty.classList.remove('hidden');
            cartTotal.textContent = formatRupiah(0);
            return;
        }
        
        cartEmpty.classList.add('hidden');

        cart.forEach((item, index) => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;

            const cartItem = document.createElement('div');
            cartItem.className = 'cart-item flex items-center space-x-4 p-4 border rounded-lg';
            cartItem.setAttribute('data-aos', 'fade-up');
            cartItem.setAttribute('data-aos-delay', `${index * 50}`);
            
            cartItem.innerHTML = `
                <div class="w-16 h-16 flex items-center justify-center overflow-hidden rounded-lg">
                    <img src="${item.image}" alt="${item.title}" class="max-h-full max-w-full object-contain">
                </div>
                <div class="flex-grow">
                    <h4 class="font-semibold text-gray-800">${item.title.substring(0, 30)}...</h4>
                    <p class="text-indigo-600 font-semibold">${formatRupiah(item.price)}</p>
                </div>
                <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden">
                    <button class="decrease-quantity px-2 py-1 text-gray-600 hover:bg-gray-100" data-product-id="${item.id}"><i class="fas fa-minus text-xs"></i></button>
                    <input type="number" value="${item.quantity}" min="1" class="w-12 text-center border-0 quantity-input" data-product-id="${item.id}">
                    <button class="increase-quantity px-2 py-1 text-gray-600 hover:bg-gray-100" data-product-id="${item.id}"><i class="fas fa-plus text-xs"></i></button>
                </div>
                <div class="text-right">
                    <p class="font-semibold">${formatRupiah(itemTotal)}</p>
                    <button class="text-red-500 hover:text-red-700 remove-item" data-product-id="${item.id}"><i class="fas fa-trash"></i></button>
                </div>
            `;
            
            // Tambahkan event listener langsung ke elemen yang baru dibuat
            const decreaseBtn = cartItem.querySelector('.decrease-quantity');
            const increaseBtn = cartItem.querySelector('.increase-quantity');
            const quantityInput = cartItem.querySelector('.quantity-input');
            const removeBtn = cartItem.querySelector('.remove-item');

            decreaseBtn.addEventListener('click', () => {
                const currentVal = parseInt(quantityInput.value);
                if (currentVal > 1) {
                    updateCartItemQuantity(item.id, currentVal - 1);
                }
            });

            increaseBtn.addEventListener('click', () => {
                const currentVal = parseInt(quantityInput.value);
                updateCartItemQuantity(item.id, currentVal + 1);
            });

            quantityInput.addEventListener('change', () => {
                updateCartItemQuantity(item.id, parseInt(quantityInput.value));
            });
            
            removeBtn.addEventListener('click', () => {
                removeFromCart(item.id);
            });

            cartItems.appendChild(cartItem);
        });

        cartTotal.textContent = formatRupiah(total);
    }

    function renderOrderSummary() {
        if (cart.length === 0) {
            orderSummary.innerHTML = '<p class="text-center text-gray-500">Keranjang belanja Anda kosong</p>';
            return;
        }
        let total = 0;
        let summaryHTML = '<div class="bg-gray-50 p-4 rounded-lg mb-4"><h4 class="font-semibold mb-2">Ringkasan Pesanan:</h4><ul class="space-y-2">';
        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            summaryHTML += `<li class="flex justify-between"><span>${item.title.substring(0, 30)}... (${item.quantity}x)</span><span>${formatRupiah(itemTotal)}</span></li>`;
        });
        summaryHTML += `</ul><div class="border-t mt-2 pt-2 flex justify-between font-bold"><span>Total:</span><span>${formatRupiah(total)}</span></div></div>`;
        orderSummary.innerHTML = summaryHTML;
    }

    function sendWhatsAppOrder(formData) {
        if (cart.length === 0) {
            showToast('Keranjang belanja Anda kosong');
            return;
        }
        let total = 0;
        let orderDetails = 'Halo, saya ingin melakukan pesanan:\n\n';
        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            total += itemTotal;
            orderDetails += `- ${item.title} (${item.quantity}x) = ${formatRupiah(itemTotal)}\n`;
        });
        orderDetails += `\nTotal: ${formatRupiah(total)}\n\nData Pengiriman:\n`;
        orderDetails += `Nama: ${formData.name}\nEmail: ${formData.email}\nTelepon: ${formData.phone}\nAlamat: ${formData.address}\n`;
        if (formData.notes) orderDetails += `Catatan: ${formData.notes}\n`;
        const whatsappURL = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(orderDetails)}`;
        window.open(whatsappURL, '_blank');
        cart = [];
        updateCartCounter();
        hideCheckout();
        showToast('Pesanan Anda telah dikirim via WhatsApp!');
    }

    function handleScroll() {
        if (window.scrollY > 50) {
            header.classList.add('scrolled');
            backToTopBtn.classList.add('show');
        } else {
            header.classList.remove('scrolled');
            backToTopBtn.classList.remove('show');
        }
    }

    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    // --- Event Listeners ---
    productGrid.addEventListener('click', (e) => {
        const addToCartBtn = e.target.closest('.add-to-cart-btn');
        if (addToCartBtn) {
            e.stopPropagation();
            addToCart(addToCartBtn.dataset.productId, 1, e);
            return;
        }
        const card = e.target.closest('.product-card');
        if (card && !addToCartBtn) {
            showProductDetail(card.dataset.productId);
        }
    });

    searchInput.addEventListener('input', filterAndDisplayProducts);
    decreaseQuantityBtn.addEventListener('click', () => { if (productQuantity.value > 1) productQuantity.value--; });
    increaseQuantityBtn.addEventListener('click', () => productQuantity.value++);
    modalAddToCartBtn.addEventListener('click', () => {
        addToCart(modalAddToCartBtn.dataset.productId, parseInt(productQuantity.value));
        hideModal();
    });
    closeModalBtn.addEventListener('click', hideModal);
    modal.addEventListener('click', (e) => { if (e.target === modal) hideModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) hideModal(); });
    cartButton.addEventListener('click', showCart);
    closeCartBtn.addEventListener('click', hideCart);
    cartModal.addEventListener('click', (e) => { if (e.target === cartModal) hideCart(); });
    checkoutBtn.addEventListener('click', showCheckout);
    closeCheckoutBtn.addEventListener('click', hideCheckout);
    cancelCheckoutBtn.addEventListener('click', hideCheckout);
    checkoutModal.addEventListener('click', (e) => { if (e.target === checkoutModal) hideCheckout(); });
    checkoutForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const formData = {
            name: document.getElementById('name').value,
            email: document.getElementById('email').value,
            phone: document.getElementById('phone').value,
            address: document.getElementById('address').value,
            notes: document.getElementById('notes').value
        };
        sendWhatsAppOrder(formData);
    });
    window.addEventListener('scroll', handleScroll);
    backToTopBtn.addEventListener('click', scrollToTop);

    // --- Pemuatan Awal ---
    fetchProducts();
});