document.addEventListener('DOMContentLoaded', () => {
    // 1. AJAX Search
    const searchInput = document.getElementById('search-input');
    const suggestionsBox = document.getElementById('search-suggestions');

    if (searchInput) {
        searchInput.addEventListener('input', debounce(async (e) => {
            const query = e.target.value;
            if (query.length < 2) {
                suggestionsBox.style.display = 'none';
                return;
            }

            try {
                const response = await fetch(`/api/search-suggestions?q=${encodeURIComponent(query)}`);
                const products = await response.json();

                if (products.length > 0) {
                    suggestionsBox.innerHTML = products.map(p => `
                        <a href="/product/${p.id}" style="display: flex; align-items: center; gap: 15px; padding: 12px; border-bottom: 1px solid var(--border);">
                            <img src="${p.image}" style="width: 40px; height: 40px; object-fit: contain;">
                            <div>
                                <div style="font-weight: 600; font-size: 14px;">${p.name}</div>
                                <div style="font-size: 12px; color: var(--primary);">${new Intl.NumberFormat('vi-VN').format(p.price)} đ</div>
                            </div>
                        </a>
                    `).join('');
                    suggestionsBox.style.display = 'block';
                } else {
                    suggestionsBox.style.display = 'none';
                }
            } catch (err) {
                console.error('Search error:', err);
            }
        }, 300));

        // Hide suggestions when clicking outside
        document.addEventListener('click', (e) => {
            if (!searchInput.contains(e.target) && !suggestionsBox.contains(e.target)) {
                suggestionsBox.style.display = 'none';
            }
        });
    }

    // 2. Live Order Popups (Real Data)
    const toastContainer = document.getElementById('live-toast-container');
    if (toastContainer) {
        setInterval(async () => {
            try {
                const response = await fetch('/api/recent-orders');
                const orders = await response.json();
                if (orders.length > 0) {
                    const order = orders[Math.floor(Math.random() * orders.length)];
                    showToast(order);
                }
            } catch (err) {
                console.error('Popup error:', err);
            }
        }, 15000); // 15 seconds
    }

    function showToast(order) {
        const toast = document.createElement('div');
        toast.className = 'glass';
        toast.style.cssText = `
            display: flex; align-items: center; gap: 12px; padding: 12px; 
            margin-bottom: 10px; border-radius: 12px; box-shadow: var(--shadow-lg);
            animation: slideUp 0.5s ease-out; opacity: 0;
            max-width: 300px; border-left: 4px solid var(--primary);
        `;
        
        toast.innerHTML = `
            <img src="${order.image}" style="width: 45px; height: 45px; border-radius: 8px; object-fit: contain;">
            <div>
                <div style="font-size: 12px; color: var(--text-light);">${maskName(order.customer)} vừa mua</div>
                <div style="font-weight: 700; font-size: 13px;">${order.product}</div>
                <div style="font-size: 11px; opacity: 0.7;">${order.time}</div>
            </div>
        `;

        toastContainer.appendChild(toast);
        setTimeout(() => toast.style.opacity = '1', 10);

        setTimeout(() => {
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 500);
        }, 5000);
    }

    function maskName(name) {
        if (!name) return 'Khách hàng';
        const parts = name.trim().split(' ');
        const last = parts[parts.length - 1];
        return `Anh/Chị ${last.substring(0, 1)}***`;
    }

    // 3. Oil Selector Logic
    window.filterByVehicle = function(type) {
        // Highlight active card
        document.querySelectorAll('.wizard-card').forEach(card => card.classList.remove('active'));
        event.currentTarget.classList.add('active');

        // Scroll to all products section and filter (simplified as redirect for now, or AJAX)
        window.location.href = `/?vehicle_type=${type}#all-products`;
    };

    // 4. Helper Functions
    function debounce(func, wait) {
        let timeout;
        return function(...args) {
            clearTimeout(timeout);
            timeout = setTimeout(() => func.apply(this, args), wait);
        };
    }
});

// CSS for animation
const style = document.createElement('style');
style.textContent = `
    @keyframes slideUp {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }
`;
document.head.appendChild(style);
