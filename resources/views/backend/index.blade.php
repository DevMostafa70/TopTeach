<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>TOP TECH</title>
  <!-- Bootstrap 5 CSS + Icons + Google Fonts + Chart.js -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <style>
    /* GLOBAL STYLES & CSS VARIABLES (Dark/Light mode) */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
      transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }

    :root {
      --primary-blue: #1E3A8A;
      --secondary-blue: #2563EB;
      --light-blue: #60A5FA;
      --bg-body: #F5F7FB;
      --card-bg: #FFFFFF;
      --accent: #FACC15;
      --text-dark: #1F2937;
      --text-light: #6B7280;
      --border: #E5E7EB;
      --sidebar-bg: #FFFFFF;
      --sidebar-active: #EFF6FF;
      --shadow-sm: 0 10px 25px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
      --glass-bg: rgba(255, 255, 255, 0.7);
    }

    body.dark {
      --primary-blue: #3B82F6;
      --secondary-blue: #60A5FA;
      --light-blue: #93C5FD;
      --bg-body: #0F172A;
      --card-bg: #1E293B;
      --text-dark: #F1F5F9;
      --text-light: #94A3B8;
      --border: #334155;
      --sidebar-bg: #111827;
      --sidebar-active: #1E293B;
      --glass-bg: rgba(30, 41, 59, 0.7);
    }

    body {
      background-color: var(--bg-body);
      color: var(--text-dark);
      font-weight: 400;
      overflow-x: hidden;
    }

    /* smooth transitions */
    a, button, .card, .nav-link, .sidebar-item {
      transition: all 0.25s cubic-bezier(0.2, 0.9, 0.4, 1.1);
    }

    /* SIDEBAR FIXED */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: 260px;
      background: var(--sidebar-bg);
      backdrop-filter: blur(0px);
      border-right: 1px solid var(--border);
      z-index: 1030;
      overflow-y: auto;
      transition: transform 0.3s ease, width 0.2s;
      box-shadow: 0 0 15px rgba(0,0,0,0.02);
    }

    .sidebar.collapsed {
      transform: translateX(-260px);
    }

    .sidebar-brand {
      padding: 1.5rem 1.25rem;
      border-bottom: 1px solid var(--border);
      font-weight: 700;
      font-size: 1.6rem;
      background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      letter-spacing: -0.5px;
    }
    .sidebar-brand i {
      background: none;
      color: var(--secondary-blue);
      margin-right: 8px;
    }

    .sidebar-nav .nav-link {
      color: var(--text-light);
      padding: 0.75rem 1.25rem;
      margin: 0.2rem 0.75rem;
      border-radius: 12px;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 12px;
      cursor: pointer;
    }
    .sidebar-nav .nav-link i {
      font-size: 1.3rem;
      width: 24px;
    }
    .sidebar-nav .nav-link:hover {
      background: var(--sidebar-active);
      color: var(--secondary-blue);
      transform: translateX(4px);
    }
    .sidebar-nav .nav-link.active {
      background: linear-gradient(95deg, var(--sidebar-active), rgba(37,99,235,0.1));
      color: var(--secondary-blue);
      border-right: 3px solid var(--secondary-blue);
    }

    /* MAIN CONTENT */
    .main-content {
      margin-left: 260px;
      transition: margin-left 0.3s ease;
      padding: 1.2rem 1.8rem;
    }
    .main-content.expanded {
      margin-left: 0;
    }

    /* top navbar custom */
    .top-navbar {
      background: var(--card-bg);
      border-radius: 20px;
      padding: 0.6rem 1.5rem;
      box-shadow: var(--shadow-sm);
      border: 1px solid var(--border);
      backdrop-filter: blur(4px);
    }
    .search-bar {
      background: var(--bg-body);
      border: 1px solid var(--border);
      border-radius: 40px;
      padding: 0.4rem 1rem;
      color: var(--text-dark);
    }
    .search-bar:focus {
      border-color: var(--light-blue);
      outline: none;
      box-shadow: 0 0 0 2px rgba(96,165,250,0.2);
    }
    .icon-btn {
      background: transparent;
      border: none;
      color: var(--text-light);
      font-size: 1.3rem;
      position: relative;
      transition: 0.2s;
    }
    .icon-btn:hover {
      color: var(--secondary-blue);
      transform: scale(1.05);
    }

    /* cards */
    .dashboard-card {
      background: var(--card-bg);
      border: 1px solid var(--border);
      border-radius: 20px;
      box-shadow: var(--shadow-sm);
      transition: transform 0.2s, box-shadow 0.2s;
      height: 100%;
    }
    .dashboard-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.1);
    }

    /* table styles */
    .table-custom {
      color: var(--text-dark);
      border-color: var(--border);
    }
    .table-custom thead th {
      background: var(--card-bg);
      border-bottom: 2px solid var(--border);
      font-weight: 600;
    }
    .badge-status {
      background: #e0f2fe;
      color: #0369a1;
      padding: 0.3rem 0.7rem;
      border-radius: 40px;
      font-size: 0.75rem;
      font-weight: 600;
    }
    body.dark .badge-status {
      background: #1e293b;
      color: #7dd3fc;
    }
    .badge-pending {
      background: #fef3c7;
      color: #d97706;
    }
    body.dark .badge-pending {
      background: #451a03;
      color: #fbbf24;
    }
    .badge-completed {
      background: #d1fae5;
      color: #059669;
    }
    body.dark .badge-completed {
      background: #064e3b;
      color: #34d399;
    }

    /* avatar group */
    .avatar-sm {
      width: 32px;
      height: 32px;
      background: var(--secondary-blue);
      border-radius: 50%;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      color: white;
    }

    /* page content */
    .page-content {
      display: none;
    }
    .page-content.active-page {
      display: block;
    }

    /* action buttons */
    .action-btn {
      background: transparent;
      border: none;
      padding: 5px 8px;
      border-radius: 8px;
      transition: all 0.2s;
    }
    .action-btn:hover {
      background: var(--border);
    }
    .action-btn.delete-btn:hover {
      color: #ef4444;
    }

    /* Responsive */
    @media (max-width: 992px) {
      .sidebar { transform: translateX(-260px); }
      .sidebar.mobile-open { transform: translateX(0); }
      .main-content { margin-left: 0; }
      .main-content.expanded { margin-left: 0; }
    }
    /* scroll */
    ::-webkit-scrollbar { width: 6px; }
    ::-webkit-scrollbar-track { background: var(--border); border-radius: 8px; }
    ::-webkit-scrollbar-thumb { background: var(--light-blue); border-radius: 8px; }

    /* loading spinner */
    .loading-spinner {
      text-align: center;
      padding: 40px;
    }
    .loading-spinner i {
      font-size: 2rem;
      color: var(--secondary-blue);
      animation: spin 1s linear infinite;
    }
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body>

<div class="sidebar" id="sidebar">
  <div class="sidebar-brand d-flex align-items-center">
    <i class="bi bi-stars"></i> FusionSight
  </div>
  <div class="sidebar-nav mt-3">
    <a href="#" class="nav-link active" data-page="dashboard">
      <i class="bi bi-speedometer2"></i> Dashboard
    </a>
    <a href="#" class="nav-link" data-page="services">
      <i class="bi bi-table"></i> Service Requests
    </a>
  </div>
  <div class="mt-auto p-3 small text-muted border-top" style="position: absolute; bottom: 0; width: 100%;">
    <i class="bi bi-dot"></i> v2.0 · AI insights
  </div>
</div>

<div class="main-content" id="mainContent">
  <!-- Top Navbar -->
  <div class="top-navbar d-flex flex-wrap justify-content-between align-items-center mb-4">
    <button class="btn btn-link d-lg-none text-dark" id="mobileMenuToggle" style="color: var(--text-dark);"><i class="bi bi-list fs-3"></i></button>
    <div class="d-flex align-items-center gap-3 flex-grow-1">
      <div class="position-relative w-50">
        <i class="bi bi-search position-absolute start-0 top-50 translate-middle-y ms-3 text-muted"></i>
        <input type="text" class="search-bar w-100 ps-5" id="searchInput" placeholder="Search service requests...">
      </div>
    </div>
    <div class="d-flex gap-3 align-items-center mt-2 mt-sm-0">
      <button class="icon-btn" id="darkModeToggle"><i class="bi bi-moon-stars"></i></button>
      <div class="dropdown">
        <button class="icon-btn dropdown-toggle" data-bs-toggle="dropdown"><i class="bi bi-bell"></i><span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notificationCount">0</span></button>
        <ul class="dropdown-menu dropdown-menu-end" id="notificationsList">
          <li><a class="dropdown-item">No new notifications</a></li>
        </ul>
      </div>
      <button class="icon-btn"><i class="bi bi-chat-dots"></i></button>
      <div class="dropdown">
        <button class="d-flex align-items-center gap-2 btn btn-link text-decoration-none text-dark" data-bs-toggle="dropdown">
          <div class="avatar-sm bg-gradient" style="background: linear-gradient(145deg, var(--primary-blue), var(--secondary-blue));">AD</div>
          <span class="d-none d-md-block">Admin User</span>
        </button>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item">Profile</a></li>
          <li><a class="dropdown-item">Settings</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item">Logout</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Dashboard Page -->
  <div id="dashboardPage" class="page-content active-page">
    <!-- KPI CARDS ROW -->
    <div class="row g-4 mb-4">
      <div class="col-md-6 col-xl-3">
        <div class="dashboard-card p-3 d-flex justify-content-between align-items-center">
          <div><span class="text-muted text-uppercase small">Total Requests</span><h3 class="mt-1 mb-0" id="totalRequests">0</h3><small class="trend-up"><i class="bi bi-arrow-up-short"></i> +12.5%</small><div class="progress mt-2 progress-custom"><div class="progress-bar" style="width: 78%"></div></div></div>
          <div class="kpi-icon"><i class="bi bi-envelope"></i></div>
        </div>
      </div>
      <div class="col-md-6 col-xl-3">
        <div class="dashboard-card p-3 d-flex justify-content-between align-items-center">
          <div><span class="text-muted text-uppercase small">Pending</span><h3 class="mt-1 mb-0" id="pendingRequests">0</h3><small class="trend-up"><i class="bi bi-clock"></i> Awaiting response</small><div class="progress mt-2 progress-custom"><div class="progress-bar" style="width: 65%"></div></div></div>
          <div class="kpi-icon"><i class="bi bi-hourglass-split"></i></div>
        </div>
      </div>
      <div class="col-md-6 col-xl-3">
        <div class="dashboard-card p-3 d-flex justify-content-between align-items-center">
          <div><span class="text-muted text-uppercase small">Completed</span><h3 class="mt-1 mb-0" id="completedRequests">0</h3><small class="trend-up"><i class="bi bi-check-circle"></i> Success rate</small><div class="progress mt-2 progress-custom"><div class="progress-bar" style="width: 85%"></div></div></div>
          <div class="kpi-icon"><i class="bi bi-check2-circle"></i></div>
        </div>
      </div>
      <div class="col-md-6 col-xl-3">
        <div class="dashboard-card p-3 d-flex justify-content-between align-items-center">
          <div><span class="text-muted text-uppercase small">This Month</span><h3 class="mt-1 mb-0" id="monthRequests">0</h3><small class="trend-up"><i class="bi bi-calendar"></i> New requests</small><div class="progress mt-2 progress-custom"><div class="progress-bar" style="width: 52%"></div></div></div>
          <div class="kpi-icon"><i class="bi bi-calendar-week"></i></div>
        </div>
      </div>
    </div>

    <!-- Analytics Chart -->
    <div class="row g-4 mb-4">
      <div class="col-12">
        <div class="dashboard-card p-3">
          <h5 class="fw-semibold"><i class="bi bi-bar-chart-steps me-2" style="color: var(--secondary-blue);"></i>Service Requests Overview</h5>
          <canvas id="requestsChart" height="100" style="max-height: 300px; width: 100%"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Services Table Page -->
  <div id="servicesPage" class="page-content">
    <div class="dashboard-card p-0 overflow-hidden">
      <div class="p-3 border-bottom d-flex justify-content-between align-items-center flex-wrap">
        <h5 class="fw-semibold mb-0"><i class="bi bi-table me-2"></i>Service Requests</h5>
        <button class="btn btn-sm btn-primary" onclick="refreshTable()">
          <i class="bi bi-arrow-repeat"></i> Refresh
        </button>
      </div>
      <div class="table-responsive">
        <table class="table table-custom table-hover align-middle mb-0">
          <thead>
            <tr>
              <th>ID</th>
              <th><i class="bi bi-person"></i> Name</th>
              <th><i class="bi bi-envelope"></i> Email</th>
              <th><i class="bi bi-phone"></i> Phone</th>
              <th><i class="bi bi-chat"></i> Message</th>
              <th><i class="bi bi-calendar"></i> Date</th>
              <th><i class="bi bi-check-circle"></i> Status</th>
              <th><i class="bi bi-gear"></i> Actions</th>
            </tr>
          </thead>
          <tbody id="servicesTableBody">
            <tr>
              <td colspan="8" class="text-center">
                <div class="loading-spinner">
                  <i class="bi bi-arrow-repeat"></i>
                  <p>Loading service requests...</p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
<script>
  let requestsChart = null;

  // Page navigation
  document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      const page = this.getAttribute('data-page');

      // Update active state
      document.querySelectorAll('.sidebar-nav .nav-link').forEach(l => l.classList.remove('active'));
      this.classList.add('active');

      // Show/hide pages
      document.querySelectorAll('.page-content').forEach(p => p.classList.remove('active-page'));
      document.getElementById(`${page}Page`).classList.add('active-page');

      // Load data if services page
      if (page === 'services') {
        loadServicesTable();
      }
    });
  });

  // Load services table data
  function loadServicesTable() {
    $('#servicesTableBody').html(`
      <tr>
        <td colspan="8" class="text-center">
          <div class="loading-spinner">
            <i class="bi bi-arrow-repeat"></i>
            <p>Loading service requests...</p>
          </div>
        </td>
      </tr>
    `);

    $.ajax({
      url: '/services-list',
      type: 'GET',
      success: function(response) {
        if (response.success && response.data.length > 0) {
          let html = '';
          response.data.forEach(service => {
            const statusClass = service.status === 'pending' ? 'badge-pending' :
                               (service.status === 'completed' ? 'badge-completed' : 'badge-status');
            const statusText = service.status === 'pending' ? 'قيد الانتظار' :
                              (service.status === 'completed' ? 'مكتمل' : 'نشط');

            html += `
              <tr>
                <td>${service.id}</td>
                <td><strong>${escapeHtml(service.name)}</strong></td>
                <td>${escapeHtml(service.email)}</td>
                <td>${escapeHtml(service.phone)}</td>
                <td>${escapeHtml(service.message || '-')}</td>
                <td>${new Date(service.created_at).toLocaleDateString('ar-EG')}</td>
                <td><span class="badge-status ${statusClass}">${statusText}</span></td>
                <td>
                  <button class="action-btn" onclick="viewService(${service.id})" title="View">
                    <i class="bi bi-eye"></i>
                  </button>
                  <button class="action-btn delete-btn" onclick="deleteService(${service.id})" title="Delete">
                    <i class="bi bi-trash"></i>
                  </button>
                </td>
              </tr>
            `;
          });
          $('#servicesTableBody').html(html);
        } else {
          $('#servicesTableBody').html(`
            <tr>
              <td colspan="8" class="text-center py-5">
                <i class="bi bi-inbox fs-1 text-muted"></i>
                <p class="text-muted mt-2">No service requests found</p>
              </td>
            </tr>
          `);
        }
      },
      error: function() {
        $('#servicesTableBody').html(`
          <tr>
            <td colspan="8" class="text-center py-5">
              <i class="bi bi-exclamation-triangle fs-1 text-danger"></i>
              <p class="text-muted mt-2">Error loading data. Please try again.</p>
            </td>
          </tr>
        `);
      }
    });
  }

  // Search functionality
  $('#searchInput').on('keyup', function() {
    const searchTerm = $(this).val().toLowerCase();
    $('#servicesTableBody tr').each(function() {
      const text = $(this).text().toLowerCase();
      $(this).toggle(text.indexOf(searchTerm) > -1);
    });
  });

  // View service details
  function viewService(id) {
    $.ajax({
      url: `/services/${id}`,
      type: 'GET',
      success: function(response) {
        if (response.success) {
          Swal.fire({
            title: 'Service Request Details',
            html: `
              <div style="text-align: right;">
                <p><strong>Name:</strong> ${escapeHtml(response.data.name)}</p>
                <p><strong>Email:</strong> ${escapeHtml(response.data.email)}</p>
                <p><strong>Phone:</strong> ${escapeHtml(response.data.phone)}</p>
                <p><strong>Message:</strong> ${escapeHtml(response.data.message || '-')}</p>
                <p><strong>Date:</strong> ${new Date(response.data.created_at).toLocaleString()}</p>
                <p><strong>Status:</strong> ${response.data.status}</p>
              </div>
            `,
            icon: 'info',
            confirmButtonColor: '#2563EB'
          });
        }
      },
      error: function() {
        Swal.fire('Error', 'Could not load service details', 'error');
      }
    });
  }

  // Delete service
  function deleteService(id) {
    Swal.fire({
      title: 'Are you sure?',
      text: "This action cannot be undone!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#ef4444',
      cancelButtonColor: '#6B7280',
      confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          url: `/services/${id}`,
          type: 'DELETE',
          headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          },
          success: function(response) {
            if (response.success) {
              Swal.fire('Deleted!', 'Service request has been deleted.', 'success');
              loadServicesTable();
              loadDashboardStats();
              updateNotifications();
            }
          },
          error: function() {
            Swal.fire('Error', 'Could not delete service request', 'error');
          }
        });
      }
    });
  }

  // Load dashboard statistics
  function loadDashboardStats() {
    $.ajax({
      url: '/services-stats',
      type: 'GET',
      success: function(response) {
        if (response.success) {
          $('#totalRequests').text(response.data.total);
          $('#pendingRequests').text(response.data.pending);
          $('#completedRequests').text(response.data.completed);
          $('#monthRequests').text(response.data.this_month);

          // Update chart
          if (requestsChart) {
            requestsChart.destroy();
          }
          const ctx = document.getElementById('requestsChart').getContext('2d');
          requestsChart = new Chart(ctx, {
            type: 'line',
            data: {
              labels: response.data.chart_labels || ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
              datasets: [{
                label: 'Service Requests',
                data: response.data.chart_data || [0, 0, 0, 0],
                borderColor: '#2563EB',
                backgroundColor: 'rgba(37,99,235,0.05)',
                tension: 0.3,
                fill: true
              }]
            },
            options: {
              responsive: true,
              maintainAspectRatio: true
            }
          });
        }
      }
    });
  }

  // Update notifications
  function updateNotifications() {
    $.ajax({
      url: '/services-pending-count',
      type: 'GET',
      success: function(response) {
        if (response.success && response.count > 0) {
          $('#notificationCount').text(response.count);
          $('#notificationsList').html(`
            <li><a class="dropdown-item">🔔 You have ${response.count} pending service requests</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#" onclick="document.querySelector('[data-page=\'services\']').click();">View all requests</a></li>
          `);
        } else {
          $('#notificationCount').text('0');
          $('#notificationsList').html('<li><a class="dropdown-item">No new notifications</a></li>');
        }
      }
    });
  }

  function refreshTable() {
    loadServicesTable();
    Swal.fire({
      icon: 'success',
      title: 'Refreshed!',
      text: 'Table has been updated',
      timer: 1500,
      showConfirmButton: false
    });
  }

  function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
  }

  // Sidebar toggle
  const sidebar = document.getElementById('sidebar');
  const mainContent = document.getElementById('mainContent');
  const mobileToggle = document.getElementById('mobileMenuToggle');

  function toggleSidebar() {
    if (window.innerWidth <= 992) {
      sidebar.classList.toggle('mobile-open');
    } else {
      sidebar.classList.toggle('collapsed');
      mainContent.classList.toggle('expanded');
    }
  }
  if (mobileToggle) mobileToggle.addEventListener('click', toggleSidebar);

  window.addEventListener('resize', function() {
    if (window.innerWidth > 992) {
      sidebar.classList.remove('mobile-open');
    }
  });

  // Dark mode toggle
  const darkToggle = document.getElementById('darkModeToggle');
  darkToggle.addEventListener('click', () => {
    document.body.classList.toggle('dark');
    const icon = darkToggle.querySelector('i');
    if (document.body.classList.contains('dark')) {
      icon.classList.replace('bi-moon-stars', 'bi-sun');
    } else {
      icon.classList.replace('bi-sun', 'bi-moon-stars');
    }
  });

  // Initial load
  loadDashboardStats();
  updateNotifications();

  // Auto refresh every 30 seconds
  setInterval(() => {
    if (document.getElementById('servicesPage').classList.contains('active-page')) {
      loadServicesTable();
    }
    loadDashboardStats();
    updateNotifications();
  }, 30000);
</script>
</body>
</html>
