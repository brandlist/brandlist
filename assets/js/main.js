// BrandList - main JavaScript (assets/js/main.js)
// Mobile menu, wishlist/compare toggles (fetch + JSON), toast messages.

// Mobile navigation toggle.
document.addEventListener('DOMContentLoaded', function () {
    var toggle = document.getElementById('navToggle');
    var nav = document.getElementById('mainNav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }
});

// Toast message helper.
function showToast(message) {
    var toast = document.getElementById('toast');
    if (!toast) return;
    toast.textContent = message;
    toast.classList.add('show');
    clearTimeout(toast._timer);
    toast._timer = setTimeout(function () { toast.classList.remove('show'); }, 2600);
}

// Read the CSRF token from any form on the page.
function csrfToken() {
    var input = document.querySelector('input[name="csrf_token"]');
    return input ? input.value : '';
}

// Generic POST helper for the small JSON APIs.
function postJson(url, data) {
    var body = new URLSearchParams(data);
    body.append('csrf_token', csrfToken());
    return fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: body.toString()
    }).then(function (res) { return res.json(); });
}

// Wishlist toggle buttons: <button class="js-wishlist" data-brand-id="...">
document.addEventListener('click', function (e) {
    var wishBtn = e.target.closest('.js-wishlist');
    if (wishBtn) {
        e.preventDefault();
        postJson('api/wishlist.php', { brand_id: wishBtn.dataset.brandId })
            .then(function (res) {
                if (res.login_required) { window.location.href = 'login.php'; return; }
                if (res.ok) {
                    showToast(res.message);
                    wishBtn.classList.toggle('in-wishlist', res.in_wishlist);
                    wishBtn.textContent = res.in_wishlist ? '♥ Saved' : '♡ Wishlist';
                    var badge = document.getElementById('wishlistCount');
                    if (badge && typeof res.count === 'number') {
                        badge.textContent = res.count;
                        badge.style.display = res.count > 0 ? 'grid' : 'none';
                    }
                } else {
                    showToast(res.error || 'Something went wrong.');
                }
            })
            .catch(function () { showToast('Network error. Please try again.'); });
        return;
    }

    // Compare toggle buttons: <button class="js-compare" data-deal-id="...">
    var cmpBtn = e.target.closest('.js-compare');
    if (cmpBtn) {
        e.preventDefault();
        postJson('api/compare.php', { deal_id: cmpBtn.dataset.dealId })
            .then(function (res) {
                if (res.ok) {
                    showToast(res.message);
                    cmpBtn.classList.toggle('in-compare', res.in_compare);
                    cmpBtn.textContent = res.in_compare ? '✓ In Compare' : '+ Compare';
                } else {
                    showToast(res.error || 'Something went wrong.');
                }
            })
            .catch(function () { showToast('Network error. Please try again.'); });
    }
});


// Live brand suggestions: header search mein likhte hue brand names aate hain
// (apne database se + duniya bhar ke brands free API se).
document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('headerSearch');
    var list = document.getElementById('brandSuggestions');
    if (!input || !list) return;
    var timer = null;
    input.addEventListener('input', function () {
        clearTimeout(timer);
        var q = input.value.trim();
        if (q.length < 2) { list.innerHTML = ''; return; }
        timer = setTimeout(function () {
            fetch('api/brand-suggest.php?q=' + encodeURIComponent(q))
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    list.innerHTML = '';
                    (data.suggestions || []).forEach(function (name) {
                        var option = document.createElement('option');
                        option.value = name;
                        list.appendChild(option);
                    });
                })
                .catch(function () { /* suggestions na aayein to search phir bhi chalega */ });
        }, 350);
    });
});
