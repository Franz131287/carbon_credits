/* ============================================
   CARBON CREDITS - COMMON SCRIPTS
   ============================================ */

/**
 * Initialize User Dropdown Menu
 * Handles toggle and close on outside click
 */
function initUserDropdown() {
  const userToggle = document.getElementById('user-toggle');
  const userDropdown = document.getElementById('user-dropdown');

  if (userToggle && userDropdown) {
    userToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      userDropdown.classList.toggle('active');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (!userDropdown.contains(e.target) && e.target !== userToggle) {
        userDropdown.classList.remove('active');
      }
    });
  }
}

/**
 * Initialize Logout Functionality
 * Note: Logout is now handled by the onclick attribute in the template
 * which uses the Flask url_for('logout') for proper routing
 */
function initLogout() {
  // Logout functionality is handled by onclick in header.html template
  // using {{ url_for('logout') }} for Flask routing
}

/**
 * Initialize Filter Dropdowns
 * Handles toggle and close on outside click for table filters
 */
function initFilterDropdowns() {
  document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const dropdown = btn.querySelector('.filter-dropdown');

      // Close all other dropdowns
      document.querySelectorAll('.filter-dropdown').forEach(d => {
        if (d !== dropdown) d.classList.remove('active');
      });

      // Toggle current dropdown
      if (dropdown) {
        dropdown.classList.toggle('active');
      }
    });
  });

  // Prevent dropdown from closing when clicking inside
  document.querySelectorAll('.filter-dropdown').forEach(dropdown => {
    dropdown.addEventListener('click', (e) => {
      e.stopPropagation();
    });
  });

  // Close dropdowns when clicking outside
  document.addEventListener('click', () => {
    document.querySelectorAll('.filter-dropdown').forEach(dropdown => {
      dropdown.classList.remove('active');
    });
  });
}

/**
 * Initialize Pagination Controls
 * Basic pagination button handlers
 */
function initPagination() {
  document.querySelectorAll('.pagination-controls button').forEach(btn => {
    btn.addEventListener('click', () => {
      // Add pagination logic here if needed
      console.log('Pagination action');
    });
  });
}

/**
 * Initialize Mobile Menu
 * Toggle mobile navigation menu with full functionality
 */
function initMobileMenu() {
  const mobileMenuBtn = document.querySelector('.mobile-menu-btn');
  const mobileMenu = document.querySelector('.mobile-menu');
  const mobileMenuClose = document.querySelector('.mobile-menu-close');

  if (mobileMenuBtn && mobileMenu) {
    // Open menu
    mobileMenuBtn.addEventListener('click', () => {
      mobileMenu.classList.add('active');
      document.body.style.overflow = 'hidden';
    });

    // Close menu via close button
    if (mobileMenuClose) {
      mobileMenuClose.addEventListener('click', () => {
        mobileMenu.classList.remove('active');
        document.body.style.overflow = '';
      });
    }

    // Close menu when clicking on a link
    const mobileMenuLinks = mobileMenu.querySelectorAll('a');
    mobileMenuLinks.forEach(link => {
      link.addEventListener('click', () => {
        mobileMenu.classList.remove('active');
        document.body.style.overflow = '';
      });
    });

    // Close menu on escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && mobileMenu.classList.contains('active')) {
        mobileMenu.classList.remove('active');
        document.body.style.overflow = '';
      }
    });
  }
}

/**
 * Initialize Smooth Scroll for anchor links
 */
function initSmoothScroll() {
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const href = this.getAttribute('href');
      if (href !== '#') {
        e.preventDefault();
        const target = document.querySelector(href);
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      }
    });
  });
}

/**
 * Initialize Language Selector
 * Handles language dropdown toggle and server-side language switching
 */
function initLanguageSelector() {
  const languageToggle = document.getElementById('language-toggle');
  const languageDropdown = document.getElementById('language-dropdown');

  if (languageToggle && languageDropdown) {
    // Toggle dropdown on click
    languageToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      languageDropdown.classList.toggle('active');

      // Close user dropdown if open
      const userDropdown = document.getElementById('user-dropdown');
      if (userDropdown) userDropdown.classList.remove('active');
    });

    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (!languageDropdown.contains(e.target) && e.target !== languageToggle) {
        languageDropdown.classList.remove('active');
      }
    });

    // Language option click handlers
    const languageOptions = languageDropdown.querySelectorAll('.language-option');
    languageOptions.forEach(option => {
      option.addEventListener('click', () => {
        const lang = option.dataset.lang;

        // Update active state
        languageOptions.forEach(opt => opt.classList.remove('active'));
        option.classList.add('active');

        // Close dropdown
        languageDropdown.classList.remove('active');

        // Change language via server
        changeLanguage(lang);
      });
    });

    // Set initial active language based on server-side value (from body data-lang attribute)
    const currentLang = document.body.dataset.lang || 'en';
    const activeOption = languageDropdown.querySelector(`[data-lang="${currentLang}"]`);
    if (activeOption) activeOption.classList.add('active');
  }
}

/**
 * Change language
 * For now, just stores preference. Full translation requires server-side implementation.
 */
function changeLanguage(lang) {
  localStorage.setItem('selectedLanguage', lang);
  // Redirect to set language via Flask route
  window.location.href = '/set-language/' + lang + '?next=' + encodeURIComponent(window.location.pathname);
}

/**
 * Initialize all common functionality
 * Call this on DOMContentLoaded
 */
function initCommon() {
  initUserDropdown();
  initLogout();
  initFilterDropdowns();
  initPagination();
  initMobileMenu();
  initSmoothScroll();
  initLanguageSelector();
}

// Auto-initialize when DOM is ready
document.addEventListener('DOMContentLoaded', initCommon);
