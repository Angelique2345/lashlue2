document.addEventListener('DOMContentLoaded', () => {
    
    // --- 1. Booking Form Validation ---
    const bookingForm = document.querySelector('#booking-form');
    if (bookingForm) {
        bookingForm.addEventListener('submit', (e) => {
            const date = bookingForm.querySelector('input[name="appointment_date"]').value;
            
            // Check if the selected date is in the past
            if (new Date(date) < new Date().setHours(0,0,0,0)) {
                e.preventDefault();
                alert('Please choose a future appointment date.');
            }
        });
    }

    // --- 2. Mobile Menu Toggle Functionality ---
    const menuToggle = document.getElementById('menu-toggle');
    const navMenu = document.querySelector('.nav');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', () => {
            // Toggles the 'open' class which shows/hides the menu
            navMenu.classList.toggle('open');
            
            // Updates accessibility attribute
            const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true' || false;
            menuToggle.setAttribute('aria-expanded', !isExpanded);
        });
        
        // Closes the menu if the screen is resized back to desktop size
        window.addEventListener('resize', () => {
            if (window.innerWidth > 800) {
                navMenu.classList.remove('open');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

});