/**
 * MED LINK - Main Application Script (Arabic RTL Support)
 * Sidebar, Theme switcher, Toasts, Formatting, Logged-in User Sync
 */

// Formatting Helpers
function formatCurrency(amount) {
    if (isNaN(amount) || amount === null) return '0 د.ع';
    return Number(amount).toLocaleString('en-US', {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2
    }) + ' د.ع';
}

function formatDate(dateStr) {
    if (!dateStr) return '';
    return dateStr;
}

// Isolated Print Helper (Ensures PDF never includes background tables or pages)
function printSpecificElement(elementId) {
    const printableEl = document.getElementById(elementId);
    if (!printableEl) {
        window.print();
        return;
    }

    const printFrame = document.createElement('iframe');
    printFrame.style.position = 'fixed';
    printFrame.style.right = '0';
    printFrame.style.bottom = '0';
    printFrame.style.width = '0';
    printFrame.style.height = '0';
    printFrame.style.border = '0';
    document.body.appendChild(printFrame);

    const doc = printFrame.contentWindow.document;
    doc.open();
    doc.write(`
        <!DOCTYPE html>
        <html lang="ar" dir="rtl">
        <head>
            <meta charset="UTF-8">
            <title>مستند نظام MED Link الطبي</title>
            <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800&display=swap" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
            <style>
                body {
                    font-family: 'Cairo', system-ui, -apple-system, sans-serif;
                    background: #ffffff !important;
                    color: #1e293b !important;
                    padding: 20px;
                    direction: rtl;
                    text-align: right;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }
                .badge { 
                    color: #1e293b !important; 
                    border: 1px solid #475569 !important; 
                    background: #f1f5f9 !important;
                    font-size: 0.8rem !important; 
                    padding: 4px 8px !important;
                }
                .table { color: #1e293b !important; border-color: #dee2e6 !important; }
                .table th { background-color: #f8fafc !important; color: #334155 !important; }
                .no-print { display: none !important; }
                @media print {
                    @page { margin: 12mm; }
                    body { padding: 0 !important; }
                }
            </style>
        </head>
        <body>
            ${printableEl.innerHTML}
        </body>
        </html>
    `);
    doc.close();

    printFrame.contentWindow.focus();
    setTimeout(() => {
        printFrame.contentWindow.print();
        setTimeout(() => printFrame.remove(), 1200);
    }, 400);
}

// Toast Notifications
function showToast(message, type = 'success') {
    let container = document.getElementById('toastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastContainer';
        container.className = 'toast-container position-fixed bottom-0 start-0 p-3';
        container.style.zIndex = '9999';
        document.body.appendChild(container);
    }

    const toastEl = document.createElement('div');
    toastEl.className = `toast align-items-center text-bg-${type} border-0 show shadow-lg mb-2`;
    toastEl.setAttribute('role', 'alert');
    toastEl.setAttribute('aria-live', 'assertive');
    toastEl.setAttribute('aria-atomic', 'true');

    toastEl.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-${type === 'success' ? 'check-circle-fill' : type === 'danger' ? 'exclamation-octagon-fill' : 'info-circle-fill'} ms-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white ms-2 m-auto" data-bs-dismiss="toast" aria-label="إغلاق"></button>
        </div>
    `;

    container.appendChild(toastEl);
    setTimeout(() => {
        toastEl.classList.remove('show');
        setTimeout(() => toastEl.remove(), 400);
    }, 3500);
}

// Initialize UI
document.addEventListener('DOMContentLoaded', () => {
    // 1. Sidebar Toggle
  // 1. Sidebar Toggle

const sidebarToggle = document.getElementById('sidebarToggle');
const sidebar = document.getElementById('sidebar');
const sidebarOverlay = document.getElementById('sidebarOverlay');

function closeMobileSidebar() {
    sidebar.classList.remove('active');
    sidebarOverlay?.classList.remove('active');
}

// إغلاق القائمة عند تحميل الصفحة على الموبايل
if (window.innerWidth <= 768) {
    closeMobileSidebar();
}

if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', (e) => {
        e.preventDefault();

        if (window.innerWidth <= 768) {
            const isOpen = sidebar.classList.toggle('active');
            sidebarOverlay?.classList.toggle('active', isOpen);
        } else {
            sidebar.classList.toggle('collapsed');
        }
    });

    sidebarOverlay?.addEventListener('click', closeMobileSidebar);
}

window.addEventListener('resize', () => {
    if (window.innerWidth > 768) {
        closeMobileSidebar();
    }
});
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', (e) => {
            e.preventDefault();
            sidebar.classList.toggle('collapsed');
        });
    }

    // 2. Theme Toggle (Dark/Light)
    const themeToggleBtn = document.getElementById('themeToggleBtn');
    const savedTheme = localStorage.getItem('medlink_theme') || 'light';
    document.documentElement.setAttribute('data-bs-theme', savedTheme);
    updateThemeIcon(savedTheme);

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-bs-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-bs-theme', newTheme);
            localStorage.setItem('medlink_theme', newTheme);
            updateThemeIcon(newTheme);
            showToast(`تم التبديل إلى الوضع ${newTheme === 'dark' ? 'الليلي' : 'النهاري'}`, 'info');
        });
    }

    // 3. Highlight current page in sidebar
    const currentPath = window.location.pathname.split('/').pop() || 'index.html';
    document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if (href && (href === currentPath || href.replace('.html', '') === currentPath.replace('.html', ''))) {
            link.classList.add('active');
        }
    });

    // 4. Logout Buttons
    document.querySelectorAll('.logout-btn, #logoutBtn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            const logoutForm = document.getElementById('logoutForm');
            if (logoutForm) {
                e.preventDefault();
                logoutForm.submit();
            }
        });
    });
});

function updateThemeIcon(theme) {
    const icon = document.getElementById('themeIcon');
    if (icon) {
        if (theme === 'dark') {
            icon.className = 'bi bi-sun-fill text-warning';
        } else {
            icon.className = 'bi bi-moon-stars-fill text-secondary';
        }
    }
}
