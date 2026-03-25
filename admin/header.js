// Sidebar toggle functionality
function toggleSidebar() {
  const sidebar = document.querySelector('.sidebar');
  const mainContent = document.querySelector('.main-content');
  if (!sidebar || !mainContent) return;
  
  sidebar.classList.toggle('collapsed');
  if (sidebar.classList.contains('collapsed')) {
    sidebar.style.width = '70px';
    mainContent.style.marginLeft = '70px';
  } else {
    sidebar.style.width = '250px';
    mainContent.style.marginLeft = '250px';
  }
}

// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
  // Auto-adjust on load/resize
  function adjustLayout() {
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    if (window.innerWidth >= 992) {
      sidebar.classList.remove('collapsed');
      mainContent.style.marginLeft = '';
      sidebar.style.width = '';
    } else {
      sidebar.classList.add('collapsed');
      mainContent.style.marginLeft = '0';
    }
  }
  adjustLayout();
  window.addEventListener('resize', adjustLayout);
});

