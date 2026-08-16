/**
 * Marmolar Main JS
 */

document.addEventListener('DOMContentLoaded', function () {

    // Header Scroll Effect
    const header = document.getElementById('masthead');

    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            header.style.padding = '0.5rem 0';
            header.style.backgroundColor = 'rgba(18, 18, 18, 1)';
        } else {
            header.style.padding = '1rem 0';
            header.style.backgroundColor = 'rgba(18, 18, 18, 0.95)';
        }
    });

    // Mobile Menu Toggle
    const menuToggle = document.querySelector('.menu-toggle');
    const siteNavigation = document.getElementById('site-navigation');

    if (menuToggle && siteNavigation) {
        menuToggle.addEventListener('click', function () {
            siteNavigation.classList.toggle('toggled');
            const expanded = menuToggle.getAttribute('aria-expanded') === 'true' || false;
            menuToggle.setAttribute('aria-expanded', !expanded);
        });
    }

    // Fix empty menu on WordPress
    const wpMenu = document.querySelector('.menu-1-container ul');
    if (wpMenu) wpMenu.classList.add('nav-menu');

    // Interactive elements fade-in on scroll
    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.1
    };

    const observer = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    const animateElements = document.querySelectorAll('.service-card, .material-card');

    animateElements.forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.6s ease-out, transform 0.6s ease-out';
        observer.observe(el);
    });

    // Multi-Step Form Logic
    const indicators = document.querySelectorAll('.step-indicator .step');
    let currentStep = 1;

    // Handle Option Selection
    const optionCards = document.querySelectorAll('.option-card');
    optionCards.forEach(card => {
        card.addEventListener('click', function() {
            // Remove selected class from siblings
            const siblings = this.parentElement.querySelectorAll('.option-card');
            siblings.forEach(s => s.classList.remove('selected'));
            
            // Add selected class to this
            this.classList.add('selected');
            
            // Capture value in hidden input
            const stepId = this.closest('.step-panel').id;
            const hiddenInput = document.getElementById(stepId + '-value');
            if(hiddenInput) hiddenInput.value = this.getAttribute('data-value');
            
            // Hide alert if visible
            const alert = this.closest('.step-panel').querySelector('.alert-message');
            if(alert) alert.style.display = 'none';
        });
    });

    window.nextStep = function(step) {
        // Validate current step
        const currentPanel = document.getElementById('step-' + step);
        const hiddenInput = document.getElementById('step-' + step + '-value');
        
        if (hiddenInput && !hiddenInput.value) {
            const alert = currentPanel.querySelector('.alert-message');
            if(alert) alert.style.display = 'block';
            return;
        }

        // Hide current
        currentPanel.classList.remove('active');
        // Show next
        const nextPanel = document.getElementById('step-' + (step + 1));
        if (nextPanel) {
            nextPanel.classList.add('active');
            currentStep = step + 1;
            updateIndicators();
        }
    };

    window.prevStep = function(step) {
        // Hide current
        const currentPanel = document.getElementById('step-' + step);
        currentPanel.classList.remove('active');
        
        // Show previous
        const prevPanel = document.getElementById('step-' + (step - 1));
        if (prevPanel) {
            prevPanel.classList.add('active');
            currentStep = step - 1;
            updateIndicators();
        }
    };

    function updateIndicators() {
        indicators.forEach((indicator, index) => {
            const stepNum = index + 1;
            indicator.classList.remove('active', 'completed');
            
            if (stepNum === currentStep) {
                indicator.classList.add('active');
            } else if (stepNum < currentStep) {
                indicator.classList.add('completed');
            }
        });
    }
});
