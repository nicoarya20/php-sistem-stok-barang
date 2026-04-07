/**
 * Sistem Informasi Gudang — Modern UI JavaScript
 */

document.addEventListener('DOMContentLoaded', function () {

    // ─── 1. Toast Notification System ───
    /**
     * Show a toast notification
     * @param {string} type - 'success', 'danger', 'warning', 'info'
     * @param {string} title - Toast title
     * @param {string} message - Toast message body
     * @param {number} delay - Auto-dismiss delay in ms (default 4000)
     */
    function showToast(type, title, message, delay = 4000) {
        const icons = {
            success: 'bi-check-circle-fill',
            danger: 'bi-exclamation-triangle-fill',
            warning: 'bi-exclamation-circle-fill',
            info: 'bi-info-circle-fill'
        };

        const bgColors = {
            success: 'bg-success',
            danger: 'bg-danger',
            warning: 'bg-warning',
            info: 'bg-info'
        };

        const toastId = 'toast-' + Date.now();
        const toastHTML = `
            <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="${delay}">
                <div class="toast-header ${bgColors[type] || 'bg-primary'} text-white">
                    <i class="bi ${icons[type] || icons.info} me-2"></i>
                    <strong class="me-auto">${title}</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">${message}</div>
            </div>
        `;

        // Create container if not exists
        let container = document.querySelector('.toast-container');
        if (!container) {
            container = document.createElement('div');
            container.className = 'toast-container';
            document.body.appendChild(container);
        }

        container.insertAdjacentHTML('beforeend', toastHTML);

        const toastEl = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastEl);
        toast.show();

        toastEl.addEventListener('hidden.bs.toast', () => {
            toastEl.remove();
        });
    }

    // Expose globally for PHP to call
    window.showToast = showToast;

    // Auto-show flash messages as toasts
    const flashAlert = document.querySelector('.alert-dismissible');
    if (flashAlert) {
        const type = flashAlert.classList.contains('alert-success') ? 'success' : 'danger';
        const title = type === 'success' ? 'Berhasil' : 'Gagal';
        const message = flashAlert.textContent.replace('×', '').trim();
        showToast(type, title, message, 5000);
        flashAlert.style.display = 'none';
    }

    // ─── 2. Animated Counter ───
    /**
     * Animate a number from 0 to target
     * @param {HTMLElement} element - The element containing the number
     * @param {number} target - Target number
     * @param {number} duration - Animation duration in ms
     */
    function animateCounter(element, target, duration = 1500) {
        const start = 0;
        const startTime = performance.now();

        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);

            // Ease out cubic
            const easeOut = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(start + (target - start) * easeOut);

            element.textContent = current;

            if (progress < 1) {
                requestAnimationFrame(update);
            }
        }

        requestAnimationFrame(update);
    }

    // Auto-animate elements with .counter class and data-target attribute
    const counters = document.querySelectorAll('.counter');
    const counterObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const el = entry.target;
                const target = parseInt(el.dataset.target) || parseInt(el.textContent.replace(/\D/g, '')) || 0;
                animateCounter(el, target);
                counterObserver.unobserve(el);
            }
        });
    }, { threshold: 0.5 });

    counters.forEach(counter => counterObserver.observe(counter));

    window.animateCounter = animateCounter;

    // ─── 3. SweetAlert2-style Confirmations ───
    // Override native confirm for forms with data-confirm attribute
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', function (e) {
            const message = this.dataset.confirm || 'Apakah Anda yakin?';
            if (!window.confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // For delete buttons with data-confirm
    document.querySelectorAll('.btn-delete, .btn-danger[data-confirm]').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const message = this.dataset.confirm || 'Apakah Anda yakin?';
            if (!window.confirm(message)) {
                e.preventDefault();
                e.stopPropagation();
            }
        });
    });

    // ─── 4. Form Validation (Bootstrap) ───
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', function (e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // ─── 5. Number Input — Prevent Negative ───
    document.querySelectorAll('input[type="number"][min="0"], input[type="number"][data-min]').forEach(input => {
        input.addEventListener('input', function () {
            if (this.value < 0) this.value = 0;
        });
    });

    // ─── 6. Client-Side Table Search ───
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        let debounceTimer;
        searchInput.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                const query = this.value.toLowerCase();
                const table = this.closest('.card, .table-wrapper, main, .container')
                    ?.querySelector('table') || document.querySelector('table');

                if (!table) return;

                const rows = table.querySelectorAll('tbody tr');
                let visibleCount = 0;

                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    const match = text.includes(query);
                    row.style.display = match ? '' : 'none';
                    if (match) visibleCount++;
                });

                // Show/hide empty state
                const emptyState = table.parentElement?.querySelector('.empty-state');
                if (emptyState) {
                    emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
                }
            }, 200);
        });
    }

    // ─── 7. Date Validation ───
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');

    if (startDateInput && endDateInput) {
        function validateDates() {
            const start = new Date(startDateInput.value);
            const end = new Date(endDateInput.value);

            if (start && end && start > end) {
                endDateInput.setCustomValidity('Tanggal akhir harus lebih besar dari atau sama dengan tanggal mulai');
            } else {
                endDateInput.setCustomValidity('');
            }
        }

        startDateInput.addEventListener('change', validateDates);
        endDateInput.addEventListener('change', validateDates);
        validateDates();
    }

    // ─── 8. Double-Submit Prevention ───
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function () {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                setTimeout(() => {
                    submitBtn.disabled = true;
                    const originalHTML = submitBtn.innerHTML;
                    submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Loading...`;
                    submitBtn.dataset.original = originalHTML;
                }, 100);
            }
        });
    });

    // ─── 9. Sidebar Toggle ───
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const contentWrapper = document.getElementById('content-wrapper');

    if (sidebarToggle && sidebar) {
        // Check localStorage for saved state
        const sidebarState = localStorage.getItem('sidebar-collapsed');
        if (sidebarState === 'true') {
            sidebar.classList.add('collapsed');
            if (contentWrapper) contentWrapper.classList.add('expanded');
        }

        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('collapsed');
            if (contentWrapper) contentWrapper.classList.toggle('expanded');

            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sidebar-collapsed', isCollapsed);
        });
    }

    // ─── 10. Auto-close sidebar on mobile ───
    if (window.innerWidth < 768 && sidebar) {
        sidebar.classList.add('mobile-overlay');
        document.addEventListener('click', function (e) {
            if (sidebar && !sidebar.contains(e.target) && !sidebarToggle?.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    }

    // ─── 11. Modal Edit Data Population ───
    document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const targetModal = this.dataset.bsTarget || this.getAttribute('data-bs-target');
            if (targetModal) {
                const modal = document.querySelector(targetModal);
                if (modal) {
                    // Populate all data attributes into corresponding form fields
                    Object.keys(this.dataset).forEach(key => {
                        if (key === 'bsTarget') return;
                        const field = modal.querySelector(`[name="${key}"], #${key}`);
                        if (field) {
                            field.value = this.dataset[key];
                        }
                    });
                }
            }
        });
    });

    // ─── 12. Chart.js Placeholder Helper ───
    if (typeof Chart !== 'undefined') {
        Chart.defaults.font.family = "'Segoe UI', 'Inter', sans-serif";
        Chart.defaults.color = '#858796';
    }

    // ─── Console greeting ───
    console.log('%c📦 Sistem Informasi Gudang', 'font-size: 16px; font-weight: bold; color: #4e73df;');
    console.log('%cLoaded successfully', 'font-size: 12px; color: #858796;');
});
