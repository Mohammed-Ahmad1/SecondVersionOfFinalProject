// Book Store Admin Dashboard - Main JavaScript File
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // ======================
    // SIDEBAR TOGGLE
    // ======================
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function () {
            sidebar.classList.toggle('active');
        });
    }

    // Close sidebar on mobile when clicking a menu item
    const menuItems = document.querySelectorAll('.menu-item');
    menuItems.forEach(item => {
        item.addEventListener('click', function () {
            if (window.innerWidth < 768) {
                sidebar.classList.remove('active');
            }
        });
    });

    // ======================
    // PAGE NAVIGATION (for single-page layout compatibility)
    // ======================
    // const contentSections = document.querySelectorAll('.content-section');
    // const pageTitle = document.getElementById('pageTitle');

    // menuItems.forEach(item => {
    //     item.addEventListener('click', function (e) {
    //         e.preventDefault();
    //         const pageName = this.getAttribute('data-page');

    //         // Update active menu
    //         menuItems.forEach(mi => mi.classList.remove('active'));
    //         this.classList.add('active');

    //         // Show selected page
    //         contentSections.forEach(section => {
    //             section.classList.add('page-hidden');
    //         });
    //         const targetPage = document.getElementById(`page-${pageName}`);
    //         if (targetPage) {
    //             targetPage.classList.remove('page-hidden');
    //         }

    //         // Update page title
    //         if (pageTitle && this.textContent) {
    //             pageTitle.textContent = this.textContent.trim();
    //         }
    //     });
    // });

    // ======================
    // USER SEARCH & FILTER
    // ======================
    const searchUsers = document.getElementById('searchUsers');
    const filterVerified = document.getElementById('filterVerified');
    const filterActive = document.getElementById('filterActive');

    if (searchUsers) {
        searchUsers.addEventListener('input', function () {
            const searchTerm = this.value.toLowerCase();
            const rows = document.querySelectorAll('#usersTableBody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }

    if (filterVerified || filterActive) {
        const applyFilters = function () {
            const verifiedValue = filterVerified ? filterVerified.value : '';
            const activeValue = filterActive ? filterActive.value : '';
            const rows = document.querySelectorAll('#usersTableBody tr');
            rows.forEach(row => {
                let show = true;
                const cells = row.cells;

                // Verified filter
                if (verifiedValue && cells[4]) {
                    const isVerified = cells[4].textContent.includes('Verified');
                    show = show && (
                        (verifiedValue === '1' && isVerified) ||
                        (verifiedValue === '0' && !isVerified)
                    );
                }

                // Active status filter
                if (activeValue && cells[5]) {
                    const isActive = cells[5].textContent.includes('Active');
                    show = show && (
                        (activeValue === '1' && isActive) ||
                        (activeValue === '0' && !isActive)
                    );
                }

                row.style.display = show ? '' : 'none';
            });
        };

        if (filterVerified) filterVerified.addEventListener('change', applyFilters);
        if (filterActive) filterActive.addEventListener('change', applyFilters);
    }

    // ======================
    // DASHBOARD CHARTS
    // ======================
    // Sales Chart
    const salesChartEl = document.getElementById('salesChart');
    if (salesChartEl) {
        const salesCtx = salesChartEl.getContext('2d');
        const salesChart = new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                datasets: [{
                    label: 'Sales Revenue',
                    data: [12000, 19000, 15000, 25000],
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Orders',
                    data: [850, 1200, 980, 1400],
                    borderColor: '#1cc88a',
                    backgroundColor: 'rgba(28, 200, 138, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: true, position: 'top' }
                },
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });

        // Sales period filter
        const salesPeriod = document.getElementById('salesPeriod');
        if (salesPeriod) {
            salesPeriod.addEventListener('change', function () {
                const period = this.value;
                let labels, salesData, ordersData;

                switch (period) {
                    case '7':
                        labels = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
                        salesData = [3200, 4100, 3800, 5200, 4900, 6100, 5800];
                        ordersData = [210, 285, 245, 330, 310, 380, 355];
                        break;
                    case '90':
                        labels = ['Month 1', 'Month 2', 'Month 3'];
                        salesData = [52000, 61000, 58000];
                        ordersData = [3400, 3900, 3700];
                        break;
                    default:
                        labels = ['Week 1', 'Week 2', 'Week 3', 'Week 4'];
                        salesData = [12000, 19000, 15000, 25000];
                        ordersData = [850, 1200, 980, 1400];
                }

                salesChart.data.labels = labels;
                salesChart.data.datasets[0].data = salesData;
                salesChart.data.datasets[1].data = ordersData;
                salesChart.update();
            });
        }
    }

    // Order Status Chart
    const orderStatusChartEl = document.getElementById('orderStatusChart');
    if (orderStatusChartEl) {
        const orderStatusCtx = orderStatusChartEl.getContext('2d');
        new Chart(orderStatusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Delivered', 'Shipped', 'Pending', 'Canceled'],
                datasets: [{
                    data: [7543, 890, 234, 145],
                    backgroundColor: ['#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom' }
                }
            }
        });
    }

    // Top Books Chart
    const topBooksChartEl = document.getElementById('topBooksChart');
    if (topBooksChartEl) {
        const topBooksCtx = topBooksChartEl.getContext('2d');
        new Chart(topBooksCtx, {
            type: 'bar',
            data: {
                labels: ['The Great Gatsby', '1984', 'Mockingbird', 'Pride & Prejudice', 'Moby Dick'],
                datasets: [{
                    label: 'Units Sold',
                    data: [342, 289, 256, 234, 198],
                    backgroundColor: '#4e73df'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true } }
            }
        });
    }

    // Top Categories Chart
    const topCategoriesChartEl = document.getElementById('topCategoriesChart');
    if (topCategoriesChartEl) {
        const topCategoriesCtx = topCategoriesChartEl.getContext('2d');
        new Chart(topCategoriesCtx, {
            type: 'bar',
            data: {
                labels: ['Fiction', 'Non-Fiction', 'Science', 'Biography', 'History'],
                datasets: [{
                    label: 'Sales ($)',
                    data: [45000, 38000, 29000, 24000, 19000],
                    backgroundColor: '#1cc88a'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                indexAxis: 'y',
                plugins: { legend: { display: false } },
                scales: { x: { beginAtZero: true } }
            }
        });
    }

    // ======================
    // ACTION BUTTON HANDLERS (Optional logging or future AJAX)
    // ======================
    document.querySelectorAll('.action-btn').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.stopPropagation();
            const icon = this.querySelector('i');
            let action = '';

            if (icon.classList.contains('fa-eye')) action = 'View';
            else if (icon.classList.contains('fa-edit')) action = 'Edit';
            else if (icon.classList.contains('fa-trash')) action = 'Delete';
            else if (icon.classList.contains('fa-ban')) action = 'Block';
            else if (icon.classList.contains('fa-check')) action = 'Approve';
            else if (icon.classList.contains('fa-print')) action = 'Print';
            else if (icon.classList.contains('fa-history')) action = 'History';

            console.log(`${action} action triggered`);
            // TODO: Replace with actual AJAX calls or modal triggers
        });
    });

    // ======================
    // CONSOLE SUCCESS MESSAGE
    // ======================
    console.log('✅ Book Store Admin Dashboard Loaded Successfully');
});


// Add this to your admin.js file
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.querySelector('.main-content');
    const topbar = document.querySelector('.topbar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            mainContent.classList.toggle('collapsed');
            topbar.classList.toggle('collapsed');
        });
    }
    
    // Close mobile sidebar when clicking outside
    document.addEventListener('click', function(e) {
        if (window.innerWidth <= 768 && 
            !sidebar.contains(e.target) && 
            !sidebarToggle.contains(e.target)) {
            sidebar.classList.remove('active');
        }
    });
});