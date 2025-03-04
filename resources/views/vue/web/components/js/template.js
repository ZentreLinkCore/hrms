import feather from 'feather-icons';

export function initializeTemplate() {
  // Utility to get CSS variable value
  const getCssVariableValue = (variableName) => {
    let hex = getComputedStyle(document.documentElement).getPropertyValue(variableName);
    return hex ? hex.trim() : '';
  };

  // Configuration
  const config = {
    colors: {
      primary: getCssVariableValue('--bs-primary'),
      secondary: getCssVariableValue('--bs-secondary'),
      success: getCssVariableValue('--bs-success'),
      info: getCssVariableValue('--bs-info'),
      warning: getCssVariableValue('--bs-warning'),
      danger: getCssVariableValue('--bs-danger'),
      light: getCssVariableValue('--bs-light'),
      dark: getCssVariableValue('--bs-dark'),
      gridBorder: "rgba(77, 138, 240, .15)",
    },
    fontFamily: "'Roboto', Helvetica, sans-serif"
  };

  // Expose config to global scope if needed
  window.config = config;

  const body = document.body;
  const sidebar = document.querySelector('.sidebar');
  const sidebarBody = sidebar?.querySelector('.sidebar-body');
  const horizontalMenu = document.querySelector('.horizontal-menu');
  const mainWrapper = document.querySelector('.main-wrapper');

  // Initialize tooltips and popovers
  const initializeBootstrapPlugins = () => {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.forEach(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.forEach(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl));
  };

  // Apply Perfect Scrollbar
  const applyPerfectScrollbar = () => {
    if (sidebarBody) {
      new PerfectScrollbar('.sidebar-body');
    }
  };

  // Toggle sidebar fold/open on button click
  const initializeSidebarToggle = () => {
    const sidebarTogglers = document.querySelectorAll('.sidebar-toggler');
    if (sidebarTogglers.length) {
      sidebarTogglers.forEach(toggler => {
        toggler.addEventListener('click', (e) => {
          e.preventDefault();
          document.querySelector('.sidebar .sidebar-toggler').classList.toggle('active');
          if (window.matchMedia('(min-width: 992px)').matches) {
            body.classList.toggle('sidebar-folded');
          } else if (window.matchMedia('(max-width: 991px)').matches) {
            body.classList.toggle('sidebar-open');
          }
        });
      });

      window.addEventListener('resize', () => {
        body.classList.remove('sidebar-folded', 'sidebar-open');
        document.querySelector('.sidebar .sidebar-toggler').classList.remove('active');
      }, true);
    }
  };

  // Handle active classes in the sidebar and horizontal menu based on the current URL
  const handleActiveNavLinks = () => {
    const current = location.pathname.split("/").slice(-1)[0].replace(/^\/|\/$/g, '');
    
    const addActiveClass = (element) => {
      const getParents = (el, selector) => {
        const parents = [];
        while ((el = el.parentNode) && el !== document) {
          if (!selector || el.matches(selector)) parents.push(el);
        }
        return parents;
      };

      const isRoot = current === "" && element.getAttribute('href').includes("index.html");
      const isCurrent = element.getAttribute('href').includes(current);

      if (isRoot || isCurrent) {
        const elParents = getParents(element, '.nav-item');
        elParents[elParents.length - 1]?.classList.add('active');

        if (getParents(element, '.sub-menu').length) {
          element.closest('.collapse')?.classList.add('show');
          element.classList.add('active');
        }
        if (getParents(element, '.submenu-item').length) {
          element.classList.add('active');
          if (element.closest('.nav-item.active .submenu')) {
            element.closest('.nav-item.active')?.classList.add('show-submenu');
          }
        }
      }
    };

    if (sidebar) {
      document.querySelectorAll('.sidebar .nav li a').forEach(addActiveClass);
    }

    if (horizontalMenu) {
      document.querySelectorAll('.horizontal-menu .nav li a').forEach(addActiveClass);
    }
  };

  // Sidebar hover behavior on fold
  const initializeSidebarHover = () => {
    if (sidebarBody) {
      sidebarBody.addEventListener('mouseenter', () => {
        if (body.classList.contains('sidebar-folded')) {
          body.classList.add('open-sidebar-folded');
        }
      });

      sidebarBody.addEventListener('mouseleave', () => {
        if (body.classList.contains('sidebar-folded')) {
          body.classList.remove('open-sidebar-folded');
        }
      });
    }
  };

  // Close sidebar on click outside in mobile/tablet
  const closeSidebarOnOutsideClick = () => {
    if (sidebar && mainWrapper) {
      document.addEventListener('touchstart', (e) => {
        if (e.target === mainWrapper && body.classList.contains('sidebar-open')) {
          body.classList.remove('sidebar-open');
          document.querySelector('.sidebar .sidebar-toggler').classList.remove('active');
        }
      });
    }
  };

  // Horizontal menu toggle behavior
  const initializeHorizontalMenu = () => {
    const horizontalMenuToggleButton = document.querySelector('[data-toggle="horizontal-menu-toggle"]');
    const bottomNavbar = document.querySelector('.horizontal-menu .bottom-navbar');

    if (horizontalMenuToggleButton && bottomNavbar) {
      horizontalMenuToggleButton.addEventListener('click', () => {
        bottomNavbar.classList.toggle('header-toggled');
        horizontalMenuToggleButton.classList.toggle('open');
        body.classList.toggle('header-open');
      });

      window.addEventListener('resize', () => {
        bottomNavbar.classList.remove('header-toggled');
        horizontalMenuToggleButton.classList.remove('open');
        body.classList.remove('header-open');
      }, true);
    }
  };

  // Horizontal menu nav-item click behavior
  const handleHorizontalMenuNavClick = () => {
    const navItems = document.querySelectorAll('.horizontal-menu .page-navigation > .nav-item');
    if (window.matchMedia('(max-width: 991px)').matches) {
      navItems.forEach(navItem => {
        navItem.addEventListener('click', function () {
          if (!this.classList.contains('show-submenu')) {
            navItems.forEach(item => item.classList.remove('show-submenu'));
          }
          this.classList.toggle('show-submenu');
        });
      });
    }
  };

  // Fixed horizontal menu on scroll
  const handleHorizontalMenuScroll = () => {
    if (horizontalMenu) {
      window.addEventListener('scroll', () => {
        if (window.matchMedia('(min-width: 992px)').matches) {
          horizontalMenu.classList.toggle('fixed-on-scroll', window.scrollY >= 60);
        }
      });
    }
  };

  // Clipboard button initialization
  const initializeClipboard = () => {
    const clipboardButtons = document.querySelectorAll('.btn-clipboard');

    if (clipboardButtons.length) {
      clipboardButtons.forEach(btn => {
        btn.addEventListener('mouseover', function () {
          this.innerText = 'copy to clipboard';
        });
        btn.addEventListener('mouseout', function () {
          this.innerText = 'copy';
        });
      });

      const clipboard = new ClipboardJS('.btn-clipboard');

      clipboard.on('success', function (e) {
        e.trigger.innerHTML = 'copied';
        setTimeout(() => {
          e.trigger.innerHTML = 'copy';
          e.clearSelection();
        }, 300);
      });
    }
  };

  // Initialize all components
  const initializeComponents = () => {
    initializeBootstrapPlugins();
    applyPerfectScrollbar();
    initializeSidebarToggle();
    handleActiveNavLinks();
    initializeSidebarHover();
    closeSidebarOnOutsideClick();
    initializeHorizontalMenu();
    handleHorizontalMenuNavClick();
    handleHorizontalMenuScroll();
    initializeClipboard();

    // Enable feather-icons with SVG markup
    feather.replace();
  };

  // Call the initialization function
  initializeComponents();
}
