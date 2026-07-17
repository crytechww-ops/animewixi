/**
 * AnimeWixi Main JavaScript
 * 
 * Logic for: AJAX Search, Mobile Menu, and AJAX Watchlist.
 */

document.addEventListener('DOMContentLoaded', function() {
    'use strict';

    // --- 1. Mobile Menu Toggle ---
    const menuToggle = document.querySelector('.menu-toggle');
    const siteNavigation = document.getElementById('site-navigation');
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            const expanded = this.getAttribute('aria-expanded') === 'true' || false;
            this.setAttribute('aria-expanded', !expanded);
            siteNavigation.classList.toggle('toggled');
        });
    }

    // --- 2. AJAX Search Overlay ---
    const searchOpen = document.getElementById('search-open');
    const searchOverlay = document.getElementById('search-overlay');
    const searchInput = document.getElementById('ajax-search-input');
    const searchResults = document.getElementById('search-results');

    if (searchOpen && searchOverlay) {
        searchOpen.addEventListener('click', (e) => {
            e.preventDefault();
            searchOverlay.classList.add('active');
            searchInput.focus();
            document.body.style.overflow = 'hidden';
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && searchOverlay.classList.contains('active')) {
                searchOverlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    }

    let debounceTimer;
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const query = this.value.trim();
            clearTimeout(debounceTimer);
            if (query.length < 2) {
                searchResults.innerHTML = '';
                return;
            }
            debounceTimer = setTimeout(() => fetchResults(query), 300);
        });
    }

    async function fetchResults(query) {
        searchResults.innerHTML = '<div class="search-loading">Searching...</div>';
        try {
            const response = await fetch(`${animewixiData.ajax_url}?action=animewixi_ajax_search&query=${encodeURIComponent(query)}&nonce=${animewixiData.nonce}`);
            const data = await response.json();
            if (data.success) {
                renderResults(data.data);
            } else {
                searchResults.innerHTML = '<div class="no-results">No anime found.</div>';
            }
        } catch (error) {
            searchResults.innerHTML = '<div class="search-error">Error fetching results.</div>';
        }
    }

    function renderResults(items) {
        searchResults.innerHTML = items.map(item => `
            <a href="${item.url}" class="search-result-item">
                <div class="result-thumb"><img src="${item.thumb}" alt="${item.title}"></div>
                <div class="result-info">
                    <h4>${item.title}</h4>
                    <span class="result-meta">${item.type} • ${item.year}</span>
                </div>
            </a>
        `).join('');
    }

    // --- 3. AJAX Watchlist Toggle ---
    const watchlistBtn = document.querySelector('.watchlist-add');
    if (watchlistBtn) {
        watchlistBtn.addEventListener('click', function(e) {
            e.preventDefault();
            
            const animeId = this.getAttribute('data-id');
            if (!animeId) return;

            // إضافة تأثير التحميل
            this.classList.add('loading');
            this.disabled = true;

            const formData = new FormData();
            formData.append('action', 'animewixi_toggle_watchlist');
            formData.append('anime_id', animeId);
            formData.append('nonce', animewixiData.nonce);

            fetch(animewixiData.ajax_url, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                this.classList.remove('loading');
                this.disabled = false;

                if (data.success) {
                    // تحديث النص والكلاس
                    this.textContent = data.data.label;
                    if (data.data.status === 'added') {
                        this.classList.add('active');
                    } else {
                        this.classList.remove('active');
                    }
                } else {
                    // إذا كان المستخدم غير مسجل، نوجهه لصفحة الدخول
                    alert(data.data.message);
                    if (data.data.message.includes('login')) {
                        window.location.href = '/wp-login.php';
                    }
                }
            })
            .catch(error => {
                console.error('Watchlist Error:', error);
                this.classList.remove('loading');
                this.disabled = false;
            });
        });
    }

    // --- 4. Scroll to Top ---
    const scrollToTopBtn = document.getElementById('scroll-to-top');
    if (scrollToTopBtn) {
        window.addEventListener('scroll', () => {
            window.pageYOffset > 300 ? scrollToTopBtn.classList.add('visible') : scrollToTopBtn.classList.remove('visible');
        });
        scrollToTopBtn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const items = document.querySelectorAll('.slider-item');
    const lines = document.querySelectorAll('.ind-line');
    let current = 0;

    function goToSlide(n) {
        items[current].classList.remove('active');
        lines[current].classList.remove('active');
        current = (n + items.length) % items.length;
        items[current].classList.add('active');
        lines[current].classList.add('active');
    }

    // التبديل التلقائي كل 6 ثوانٍ
    let timer = setInterval(() => goToSlide(current + 1), 6000);

    // التحكم عبر الضغط على الخطوط
    lines.forEach((line, index) => {
        line.addEventListener('click', () => {
            clearInterval(timer);
            goToSlide(index);
            timer = setInterval(() => goToSlide(current + 1), 6000);
        });
    });
});