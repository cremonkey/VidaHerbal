// ===================================
// VIDA HERBAL - Main JavaScript
// Egyptian Herbs Exporter
// ===================================

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function () {
  initNavigation();
  initScrollAnimations();
  initModals();
  initForms();
  initLazyLoading();
  setActivePage();
});

// ===================================
// Navigation
// ===================================
function initNavigation() {
  const hamburger = document.querySelector('.hamburger');
  const navMenu = document.querySelector('.nav-menu');
  const header = document.querySelector('.header');

  // Mobile menu toggle
  if (hamburger) {
    hamburger.addEventListener('click', () => {
      hamburger.classList.toggle('active');
      navMenu.classList.toggle('active');
    });

    // Close menu when clicking on a link
    document.querySelectorAll('.nav-link').forEach(link => {
      link.addEventListener('click', () => {
        hamburger.classList.remove('active');
        navMenu.classList.remove('active');
      });
    });
  }

  // Sticky header effect on scroll
  window.addEventListener('scroll', () => {
    if (window.scrollY > 100) {
      header.classList.add('scrolled');
    } else {
      header.classList.remove('scrolled');
    }
  });
}

// Set active page in navigation
function setActivePage() {
  const currentPage = window.location.pathname.split('/').pop() || 'index.html';
  const navLinks = document.querySelectorAll('.nav-link');

  navLinks.forEach(link => {
    const href = link.getAttribute('href');
    if (href === currentPage || (currentPage === '' && href === 'index.html')) {
      link.classList.add('active');
    }
  });
}

// ===================================
// GSAP Scroll Animations
// ===================================
function initScrollAnimations() {
  // Check if GSAP is loaded
  if (typeof gsap === 'undefined') {
    console.warn('GSAP not loaded');
    return;
  }

  // Register ScrollTrigger
  gsap.registerPlugin(ScrollTrigger);

  // Animate elements with .slide-up class
  const slideUpElements = document.querySelectorAll('.slide-up');
  slideUpElements.forEach((element, index) => {
    gsap.to(element, {
      scrollTrigger: {
        trigger: element,
        start: 'top 80%',
        toggleActions: 'play none none reverse'
      },
      y: 0,
      opacity: 1,
      duration: 0.6,
      delay: index * 0.1
    });
  });

  // Animate cards
  const cards = document.querySelectorAll('.card');
  cards.forEach((card, index) => {
    gsap.from(card, {
      scrollTrigger: {
        trigger: card,
        start: 'top 85%',
        toggleActions: 'play none none reverse'
      },
      y: 50,
      opacity: 0,
      duration: 0.5,
      delay: index * 0.1
    });
  });

  // Animate stats
  const statItems = document.querySelectorAll('.stat-item');
  statItems.forEach((item, index) => {
    gsap.from(item, {
      scrollTrigger: {
        trigger: item,
        start: 'top 80%',
        toggleActions: 'play none none reverse'
      },
      scale: 0.8,
      opacity: 0,
      duration: 0.5,
      delay: index * 0.1
    });
  });
}

// ===================================
// Modal Management
// ===================================
function initModals() {
  const modalTriggers = document.querySelectorAll('[data-modal]');
  const modals = document.querySelectorAll('.modal');
  const closeButtons = document.querySelectorAll('.modal-close');

  // Open modal
  modalTriggers.forEach(trigger => {
    trigger.addEventListener('click', (e) => {
      e.preventDefault();
      const modalId = trigger.getAttribute('data-modal');
      const modal = document.getElementById(modalId);
      if (modal) {
        openModal(modal);
      }
    });
  });

  // Close modal
  closeButtons.forEach(button => {
    button.addEventListener('click', () => {
      const modal = button.closest('.modal');
      closeModal(modal);
    });
  });

  // Close modal on backdrop click
  modals.forEach(modal => {
    modal.addEventListener('click', (e) => {
      if (e.target === modal) {
        closeModal(modal);
      }
    });
  });

  // Close modal on Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      const activeModal = document.querySelector('.modal.active');
      if (activeModal) {
        closeModal(activeModal);
      }
    }
  });
}

function openModal(modal) {
  modal.classList.add('active');
  document.body.style.overflow = 'hidden';
}

function closeModal(modal) {
  modal.classList.remove('active');
  document.body.style.overflow = '';
}

// ===================================
// EmailJS Configuration
// ===================================
// TODO: Replace these with your actual EmailJS credentials
// Sign up at https://www.emailjs.com/ 
const EMAILJS_CONFIG = {
  SERVICE_ID: 'YOUR_SERVICE_ID',  // Replace with your EmailJS service ID
  TEMPLATE_ID_CONTACT: 'YOUR_CONTACT_TEMPLATE_ID',  // Replace with contact form template ID
  TEMPLATE_ID_QUOTE: 'YOUR_QUOTE_TEMPLATE_ID',  // Replace with quote form template ID
  PUBLIC_KEY: 'YOUR_PUBLIC_KEY'  // Replace with your EmailJS public key
};

// ===================================
// Form Handling
// ===================================
function initForms() {
  // Newsletter form
  // Temporarily disabled to allow Laravel backend submission
  // const newsletterForms = document.querySelectorAll('.newsletter-form');
  // newsletterForms.forEach(form => {
  //   form.addEventListener('submit', handleNewsletterSubmit);
  // });

  // Contact form
  // Temporarily disabled to allow Laravel backend submission
  // const contactForm = document.getElementById('contact-form');
  // if (contactForm) {
  //   contactForm.addEventListener('submit', handleContactSubmit);
  // }

  // Quote form
  // Temporarily disabled to allow Laravel backend submission
  // const quoteForm = document.getElementById('quote-form');
  // if (quoteForm) {
  //   quoteForm.addEventListener('submit', handleQuoteSubmit);
  // }

  // Product inquiry form
  const inquiryForm = document.getElementById('inquiry-form');
  if (inquiryForm) {
    inquiryForm.addEventListener('submit', handleInquirySubmit);
  }
}

function handleNewsletterSubmit(e) {
  e.preventDefault();
  const form = e.target;
  const email = form.querySelector('input[type="email"]').value;

  if (validateEmail(email)) {
    // Send newsletter subscription via EmailJS
    if (typeof emailjs !== 'undefined' && EMAILJS_CONFIG.SERVICE_ID !== 'YOUR_SERVICE_ID') {
      emailjs.send(EMAILJS_CONFIG.SERVICE_ID, EMAILJS_CONFIG.TEMPLATE_ID_CONTACT, {
        to_email: 'info@vidaherbal-eg.com',
        from_email: email,
        message: 'New newsletter subscription request',
        subject: 'Newsletter Subscription'
      }, EMAILJS_CONFIG.PUBLIC_KEY)
        .then(() => {
          showNotification('Thank you for subscribing!', 'success');
          form.reset();
        })
        .catch((error) => {
          console.error('EmailJS Error:', error);
          showNotification('Subscription saved! We will contact you soon.', 'success');
          form.reset();
        });
    } else {
      // Fallback when EmailJS is not configured
      console.log('Newsletter subscription:', email);
      showNotification('Thank you for subscribing!', 'success');
      form.reset();
    }
  } else {
    showNotification('Please enter a valid email address', 'error');
  }
}

function handleContactSubmit(e) {
  e.preventDefault();
  const form = e.target;

  if (validateForm(form)) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);

    // EmailJS integration - Send contact form
    if (typeof emailjs !== 'undefined' && EMAILJS_CONFIG.SERVICE_ID !== 'YOUR_SERVICE_ID') {
      const templateParams = {
        to_email: 'info@vidaherbal-eg.com',
        from_name: data.name,
        from_email: data.email,
        phone: data.phone || 'Not provided',
        product_interest: data.product || 'Not specified',
        message: data.message,
        subject: 'New Contact Form Submission'
      };

      emailjs.send(
        EMAILJS_CONFIG.SERVICE_ID,
        EMAILJS_CONFIG.TEMPLATE_ID_CONTACT,
        templateParams,
        EMAILJS_CONFIG.PUBLIC_KEY
      )
        .then(() => {
          showNotification('Message sent successfully!', 'success');
          form.reset();
        })
        .catch((error) => {
          console.error('EmailJS Error:', error);
          showNotification('Failed to send message. Please try WhatsApp or email directly.', 'error');
        });
    } else {
      // Fallback when EmailJS is not configured
      console.log('Contact form data:', data);
      showNotification('Message received! (EmailJS not configured - see console)', 'success');
      form.reset();
    }
  }
}

function handleQuoteSubmit(e) {
  e.preventDefault();
  const form = e.target;

  if (validateForm(form)) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);

    // EmailJS integration - Send quote request
    if (typeof emailjs !== 'undefined' && EMAILJS_CONFIG.SERVICE_ID !== 'YOUR_SERVICE_ID') {
      const templateParams = {
        to_email: 'sales@vidaherbal-eg.com',
        from_name: data.name,
        from_email: data.email,
        company: data.company || 'Not provided',
        phone: data.phone || 'Not provided',
        product_interest: data.product || 'Not specified',
        message: data.message,
        subject: 'New Quote Request'
      };

      emailjs.send(
        EMAILJS_CONFIG.SERVICE_ID,
        EMAILJS_CONFIG.TEMPLATE_ID_QUOTE,
        templateParams,
        EMAILJS_CONFIG.PUBLIC_KEY
      )
        .then(() => {
          showNotification('Quote request submitted successfully!', 'success');
          form.reset();
        })
        .catch((error) => {
          console.error('EmailJS Error:', error);
          showNotification('Failed to submit. Please contact us via WhatsApp.', 'error');
        });
    } else {
      // Fallback when EmailJS is not configured
      console.log('Quote request:', data);
      showNotification('Quote request received! (EmailJS not configured)', 'success');
      form.reset();
    }
  }
}

function handleInquirySubmit(e) {
  e.preventDefault();
  const form = e.target;

  if (validateForm(form)) {
    const formData = new FormData(form);
    const data = Object.fromEntries(formData);

    // EmailJS integration - Send product inquiry
    if (typeof emailjs !== 'undefined' && EMAILJS_CONFIG.SERVICE_ID !== 'YOUR_SERVICE_ID') {
      const templateParams = {
        to_email: 'sales@vidaherbal-eg.com',
        from_name: data.name || 'Anonymous',
        from_email: data.email || 'Not provided',
        message: data.message,
        subject: 'Product Inquiry'
      };

      emailjs.send(
        EMAILJS_CONFIG.SERVICE_ID,
        EMAILJS_CONFIG.TEMPLATE_ID_CONTACT,
        templateParams,
        EMAILJS_CONFIG.PUBLIC_KEY
      )
        .then(() => {
          showNotification('Inquiry submitted successfully!', 'success');
          form.reset();

          // Close modal if inside one
          const modal = form.closest('.modal');
          if (modal) {
            closeModal(modal);
          }
        })
        .catch((error) => {
          console.error('EmailJS Error:', error);
          showNotification('Failed to submit. Please try contacting us directly.', 'error');
        });
    } else {
      // Fallback when EmailJS is not configured
      console.log('Product inquiry:', data);
      showNotification('Inquiry received! (EmailJS not configured)', 'success');
      form.reset();

      // Close modal if inside one
      const modal = form.closest('.modal');
      if (modal) {
        closeModal(modal);
      }
    }
  }
}


// ===================================
// Form Validation
// ===================================
function validateForm(form) {
  let isValid = true;
  const inputs = form.querySelectorAll('.form-input, .form-textarea, .form-select');

  inputs.forEach(input => {
    if (input.hasAttribute('required') && !input.value.trim()) {
      showFieldError(input, 'This field is required');
      isValid = false;
    } else if (input.type === 'email' && !validateEmail(input.value)) {
      showFieldError(input, 'Please enter a valid email address');
      isValid = false;
    } else {
      clearFieldError(input);
    }
  });

  return isValid;
}

function validateEmail(email) {
  const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return re.test(email);
}

function showFieldError(input, message) {
  input.classList.add('error');
  let errorElement = input.nextElementSibling;

  if (!errorElement || !errorElement.classList.contains('form-error')) {
    errorElement = document.createElement('div');
    errorElement.className = 'form-error';
    input.parentNode.insertBefore(errorElement, input.nextSibling);
  }

  errorElement.textContent = message;
  errorElement.style.display = 'block';
}

function clearFieldError(input) {
  input.classList.remove('error');
  const errorElement = input.nextElementSibling;
  if (errorElement && errorElement.classList.contains('form-error')) {
    errorElement.style.display = 'none';
  }
}

// ===================================
// Notifications
// ===================================
function showNotification(message, type = 'success') {
  // Remove existing notifications
  const existingNotification = document.querySelector('.notification');
  if (existingNotification) {
    existingNotification.remove();
  }

  // Create notification
  const notification = document.createElement('div');
  notification.className = `notification notification-${type}`;
  notification.textContent = message;
  notification.style.cssText = `
    position: fixed;
    top: 100px;
    right: 20px;
    background: ${type === 'success' ? '#10b981' : '#ef4444'};
    color: white;
    padding: 1rem 1.5rem;
    border-radius: 0.5rem;
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    z-index: 9999;
    animation: slideIn 0.3s ease;
  `;

  document.body.appendChild(notification);

  // Remove after 3 seconds
  setTimeout(() => {
    notification.style.animation = 'slideOut 0.3s ease';
    setTimeout(() => notification.remove(), 300);
  }, 3000);
}

// Add notification animations
const style = document.createElement('style');
style.textContent = `
  @keyframes slideIn {
    from {
      transform: translateX(400px);
      opacity: 0;
    }
    to {
      transform: translateX(0);
      opacity: 1;
    }
  }
  
  @keyframes slideOut {
    from {
      transform: translateX(0);
      opacity: 1;
    }
    to {
      transform: translateX(400px);
      opacity: 0;
    }
  }
`;
document.head.appendChild(style);

// ===================================
// Lazy Loading Images
// ===================================
function initLazyLoading() {
  const lazyImages = document.querySelectorAll('img[data-src]');

  if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const img = entry.target;
          img.src = img.dataset.src;
          img.classList.add('loaded');
          img.removeAttribute('data-src');
          observer.unobserve(img);
        }
      });
    });

    lazyImages.forEach(img => imageObserver.observe(img));
  } else {
    // Fallback for older browsers
    lazyImages.forEach(img => {
      img.src = img.dataset.src;
      img.classList.add('loaded');
    });
  }
}

// ===================================
// Product Filtering (for products.html)
// ===================================
function initProductFilters() {
  const filterTabs = document.querySelectorAll('.filter-tab');
  const products = document.querySelectorAll('.product-card');

  filterTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const filter = tab.dataset.filter;

      // Update active tab
      filterTabs.forEach(t => t.classList.remove('active'));
      tab.classList.add('active');

      // Filter products
      products.forEach(product => {
        if (filter === 'all' || product.dataset.category === filter) {
          product.style.display = 'block';
          gsap.from(product, { opacity: 0, y: 20, duration: 0.3 });
        } else {
          product.style.display = 'none';
        }
      });
    });
  });
}

// Initialize product filters if on products page
if (document.querySelector('.filter-tabs')) {
  document.addEventListener('DOMContentLoaded', initProductFilters);
}

// ===================================
// Carousel/Slider (for homepage)
// ===================================
function initCarousel() {
  const carousel = document.querySelector('.carousel');
  if (!carousel) return;

  const slides = carousel.querySelectorAll('.carousel-slide');
  const prevBtn = carousel.querySelector('.carousel-prev');
  const nextBtn = carousel.querySelector('.carousel-next');
  let currentSlide = 0;

  function showSlide(index) {
    slides.forEach(slide => slide.classList.remove('active'));
    slides[index].classList.add('active');
  }

  function nextSlide() {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
  }

  function prevSlide() {
    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(currentSlide);
  }

  if (nextBtn) nextBtn.addEventListener('click', nextSlide);
  if (prevBtn) prevBtn.addEventListener('click', prevSlide);

  // Auto-advance carousel
  setInterval(nextSlide, 5000);
}

// Initialize carousel if exists
if (document.querySelector('.carousel')) {
  document.addEventListener('DOMContentLoaded', initCarousel);
}

// ===================================
// Utility Functions
// ===================================

// Smooth scroll to element
function scrollToElement(elementId) {
  const element = document.getElementById(elementId);
  if (element) {
    element.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }
}

// Format number with commas
function formatNumber(num) {
  return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

// Debounce function
function debounce(func, wait) {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}
