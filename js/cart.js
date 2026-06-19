// ============================================================
// cart.js  –  Shared JavaScript for Boy Store
// Handles: search, cart sidebar, order modal, AJAX calls
// ============================================================

// ---- SEARCH (index.html only) ----

function searchProducts() {
    var query      = document.getElementById('search-input').value.trim().toLowerCase();
    var cards      = document.querySelectorAll('#products-section .product-card');
    var boxes      = document.querySelectorAll('#collections-section .collection-box');
    var noResults  = document.getElementById('no-results');
    var searchInfo = document.getElementById('search-info');
    var hero       = document.getElementById('hero-section');
    var colTitle   = document.getElementById('collections-title');
    var colSection = document.getElementById('collections-section');

    if (query === '') {
        // Reset: show everything
        cards.forEach(function(c)  { c.style.display = ''; });
        boxes.forEach(function(b)  { b.style.display = ''; });
        if (noResults)  noResults.style.display  = 'none';
        if (searchInfo) searchInfo.style.display = 'none';
        if (hero)       hero.style.display       = '';
        if (colTitle)   colTitle.style.display   = '';
        if (colSection) colSection.style.display = '';
        return;
    }

    // Hide hero & collections while searching
    if (hero)       hero.style.display       = 'none';
    if (colTitle)   colTitle.style.display   = 'none';
    if (colSection) colSection.style.display = 'none';

    var matchCount = 0;

    cards.forEach(function(card) {
        var dataName = (card.getAttribute('data-name') || '').toLowerCase();
        var h3Text   = card.querySelector('h3') ? card.querySelector('h3').innerText.toLowerCase() : '';
        if (dataName.includes(query) || h3Text.includes(query)) {
            card.style.display = '';
            matchCount++;
        } else {
            card.style.display = 'none';
        }
    });

    if (noResults)  noResults.style.display  = matchCount === 0 ? 'block' : 'none';
    if (searchInfo) {
        searchInfo.style.display = 'block';
        searchInfo.textContent   = matchCount > 0
            ? 'Showing ' + matchCount + ' result(s) for "' + query + '"'
            : 'No results found for "' + query + '"';
    }
}

// ---- ADD TO CART (AJAX to PHP) ----

function addToCart(btn) {
    var card       = btn.closest('.product-card');
    var product_id = card.getAttribute('data-id');
    var name       = card.querySelector('h3').innerText;

    if (!product_id) {
        alert('Product ID missing!');
        return;
    }

    // Disable button during request
    btn.disabled    = true;
    btn.textContent = 'Adding...';

    // AJAX POST to PHP
    fetch('../php/add_to_cart.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:    'product_id=' + product_id + '&qty=1'
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.success) {
            // Update badge
            updateCartBadge(data.cart_count);

            // Button feedback
            btn.textContent      = '✓ Added!';
            btn.style.background = '#27ae60';
            setTimeout(function() {
                btn.textContent      = 'Add to Cart';
                btn.style.background = '';
                btn.disabled         = false;
            }, 1200);
        } else {
            alert(data.message || 'Could not add to cart.');
            btn.textContent = 'Add to Cart';
            btn.disabled    = false;
        }
    })
    .catch(function(err) {
        console.error(err);
        alert('Network error. Make sure XAMPP is running.');
        btn.textContent = 'Add to Cart';
        btn.disabled    = false;
    });
}

// ---- UPDATE BADGE ----

function updateCartBadge(count) {
    var badge = document.getElementById('cart-count');
    if (!badge) return;
    badge.textContent    = count;
    badge.style.display  = count > 0 ? 'flex' : 'none';
}

// ---- OPEN / CLOSE CART SIDEBAR ----

function openCart() {
    loadCartSidebar();
    document.getElementById('cart-overlay').style.display = 'block';
    document.getElementById('cart-sidebar').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeCart() {
    document.getElementById('cart-overlay').style.display = 'none';
    document.getElementById('cart-sidebar').classList.remove('open');
    document.body.style.overflow = '';
}

// ---- LOAD CART ITEMS INTO SIDEBAR (AJAX) ----

function loadCartSidebar() {
    var itemsDiv = document.getElementById('cart-items');
    var footer   = document.getElementById('cart-footer');
    itemsDiv.innerHTML = '<p class="empty-cart-msg">Loading...</p>';

    fetch('../php/view_cart.php')
    .then(function(res) { return res.json(); })
    .then(function(data) {
        var items = data.items;
        itemsDiv.innerHTML = '';

        if (!items || items.length === 0) {
            itemsDiv.innerHTML = '<p class="empty-cart-msg">Your cart is empty.</p>';
            footer.style.display = 'none';
            updateCartBadge(0);
            return;
        }

        var total    = 0;
        var totalQty = 0;

        items.forEach(function(item) {
            total    += item.subtotal;
            totalQty += item.qty;

            var div       = document.createElement('div');
            div.className = 'cart-item';
            div.innerHTML =
                '<img src="' + item.image + '" alt="' + item.name + '">' +
                '<div class="cart-item-info">' +
                    '<h4>' + item.name + '</h4>' +
                    '<div class="item-price">$' + item.subtotal.toFixed(2) + '</div>' +
                    '<div class="qty-controls">' +
                        '<button onclick="updateItem(' + item.cart_id + ', \'decrease\')">−</button>' +
                        '<span>' + item.qty + '</span>' +
                        '<button onclick="updateItem(' + item.cart_id + ', \'increase\')">+</button>' +
                    '</div>' +
                '</div>' +
                '<button class="remove-item" onclick="updateItem(' + item.cart_id + ', \'remove\')" title="Remove">🗑</button>';
            itemsDiv.appendChild(div);
        });

        footer.style.display = 'block';
        document.getElementById('cart-total-price').textContent = '$' + total.toFixed(2);
        updateCartBadge(totalQty);
    })
    .catch(function(err) {
        console.error(err);
        itemsDiv.innerHTML = '<p class="empty-cart-msg">Error loading cart.</p>';
    });
}

// ---- UPDATE QUANTITY / REMOVE ITEM ----

function updateItem(cart_id, action) {
    fetch('../php/update_cart.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:    'cart_id=' + cart_id + '&action=' + action
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.success) {
            loadCartSidebar(); // refresh sidebar
        }
    })
    .catch(function(err) { console.error(err); });
}

// ---- ORDER MODAL ----

function openOrderModal() {
    closeCart();
    document.getElementById('order-overlay').style.display = 'flex';
}

function closeOrderModal() {
    document.getElementById('order-overlay').style.display = 'none';
    openCart();
}

function confirmOrder() {
    var name    = document.getElementById('order-name').value.trim();
    var phone   = document.getElementById('order-phone').value.trim();
    var address = document.getElementById('order-address').value.trim();
    var email   = document.getElementById('order-email')   ? document.getElementById('order-email').value.trim()   : '';
    var payment = document.getElementById('order-payment').value;

    if (!name || !phone || !address || !payment) {
        alert('Please fill in all required fields.');
        return;
    }

    var confirmBtn    = document.querySelector('.confirm-btn');
    confirmBtn.disabled    = true;
    confirmBtn.textContent = 'Placing Order...';

    fetch('../php/submit_order.php', {
        method:  'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body:    'full_name='      + encodeURIComponent(name)    +
                 '&phone='         + encodeURIComponent(phone)   +
                 '&address='       + encodeURIComponent(address) +
                 '&email='         + encodeURIComponent(email)   +
                 '&payment_method='+ encodeURIComponent(payment)
    })
    .then(function(res) { return res.json(); })
    .then(function(data) {
        confirmBtn.disabled    = false;
        confirmBtn.textContent = 'Confirm Order';

        if (data.success) {
            // Close modal, show success
            document.getElementById('order-overlay').style.display = 'none';

            document.getElementById('success-msg').textContent =
                'Thank you, ' + data.name + '! Order #' + data.order_id +
                ' of $' + data.total + ' via ' + data.payment +
                ' has been placed. We will deliver to your address.';

            document.getElementById('success-overlay').style.display = 'flex';

            // Clear form fields
            document.getElementById('order-name').value    = '';
            document.getElementById('order-phone').value   = '';
            document.getElementById('order-address').value = '';
            document.getElementById('order-payment').value = '';
            if (document.getElementById('order-email')) {
                document.getElementById('order-email').value = '';
            }

            // Refresh badge to 0
            updateCartBadge(0);

        } else {
            alert(data.message || 'Order failed. Please try again.');
        }
    })
    .catch(function(err) {
        console.error(err);
        alert('Network error. Make sure XAMPP is running.');
        confirmBtn.disabled    = false;
        confirmBtn.textContent = 'Confirm Order';
    });
}

function closeSuccess() {
    document.getElementById('success-overlay').style.display = 'none';
    document.body.style.overflow = '';
}

// ---- Load badge count on page load ----
document.addEventListener('DOMContentLoaded', function() {
    fetch('../php/view_cart.php')
    .then(function(res) { return res.json(); })
    .then(function(data) {
        if (data.items && data.items.length > 0) {
            var totalQty = data.items.reduce(function(s, i) { return s + i.qty; }, 0);
            updateCartBadge(totalQty);
        }
    })
    .catch(function() {}); // silently fail if PHP not running
});

// ---- Keyboard: Escape closes cart / modal ----
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeCart();
        if (document.getElementById('order-overlay')) {
            document.getElementById('order-overlay').style.display = 'none';
        }
    }
});
