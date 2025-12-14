/**
 * Navbar Functionality
 * Mobile menu toggle, navigation, user dropdown, and logout
 */

import { handleLogout } from './auth.js'; // Make sure handleLogout is exported from auth.js

export function initNavbar() {
  const menuToggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('.nav');
  const navLinks = document.querySelectorAll('.nav-link');
  
  // Mobile menu toggle
  if (menuToggle) {
    menuToggle.addEventListener('click', () => {
      nav.classList.toggle('active');
      menuToggle.setAttribute('aria-expanded', nav.classList.contains('active'));
    });
  }
  
  // Close mobile menu when clicking outside
  document.addEventListener('click', (e) => {
    if (nav && nav.classList.contains('active')) {
      if (!nav.contains(e.target) && !menuToggle.contains(e.target)) {
        nav.classList.remove('active');
        if (menuToggle) {
          menuToggle.setAttribute('aria-expanded', 'false');
        }
      }
    }
  });
  
  // Close mobile menu when clicking a link
  navLinks.forEach(link => {
    link.addEventListener('click', () => {
      if (window.innerWidth < 768) {
        nav.classList.remove('active');
        if (menuToggle) {
          menuToggle.setAttribute('aria-expanded', 'false');
        }
      }
    });
  });
  
  // Active link highlighting based on current page
  const currentPath = window.location.pathname;
  navLinks.forEach(link => {
    const linkPath = new URL(link.href).pathname;
    if (currentPath === linkPath || currentPath.startsWith(linkPath + '/')) {
      link.classList.add('active');
    }
  });
  
  // User dropdown menu toggle
  const userMenuToggle = document.getElementById('user-menu-toggle');
  const userDropdownMenu = document.getElementById('user-dropdown-menu');
  
  if (userMenuToggle && userDropdownMenu) {
    userMenuToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      userDropdownMenu.classList.toggle('active');
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', (e) => {
      if (userDropdownMenu && userDropdownMenu.classList.contains('active')) {
        if (!userDropdownMenu.contains(e.target) && !userMenuToggle.contains(e.target)) {
          userDropdownMenu.classList.remove('active');
        }
      }
    });
    
    // Close dropdown when clicking on a link inside
    const dropdownLinks = userDropdownMenu.querySelectorAll('a, button');
    dropdownLinks.forEach(link => {
      link.addEventListener('click', () => {
        setTimeout(() => {
          userDropdownMenu.classList.remove('active');
        }, 100);
      });
    });

    // --- Attach logout button ---
    const logoutBtn = document.getElementById('logout-btn');
    if (logoutBtn) {
      logoutBtn.addEventListener('click', (e) => {
        e.preventDefault();
        handleLogout(); // Call your auth.js logout function
      });
    }
  }
}
