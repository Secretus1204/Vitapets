 document.addEventListener('DOMContentLoaded', function () {
        const quoteElement = document.querySelector('.quote');
        if (quoteElement) {
            quoteElement.classList.add('transition-in'); // Add the transition class
        }
    });

document.addEventListener('DOMContentLoaded', function () {
    const profileToggle = document.getElementById('profileToggle');
    const profileDropdown = document.getElementById('profileDropdown');
    const arrowIcon = document.getElementById('arrowIcon');
    const profilePic = document.querySelector('.profilepic');

    if (profileToggle && profileDropdown && arrowIcon) {
        profileToggle.addEventListener('click', function () {
            profileDropdown.classList.toggle('show'); // Toggle dropdown visibility
            arrowIcon.classList.toggle('rotate'); // Rotate arrow
            profileToggle.classList.toggle('active'); // Highlight profile container
            profilePic.classList.toggle('active'); // Highlight profile picture
            arrowIcon.classList.toggle('active'); // Highlight arrow
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function (event) {
            if (!profileToggle.contains(event.target) &&
                !profileDropdown.contains(event.target)) {
                profileDropdown.classList.remove('show');
                arrowIcon.classList.remove('rotate');
                profileToggle.classList.remove('active');
                profilePic.classList.remove('active');
                arrowIcon.classList.remove('active');
            }
        });
    }

    // Contact form handling
    const contactForm = document.getElementById('contactForm');
    const popupMessage = document.getElementById('popupMessage');
    const popupText = document.getElementById('popupText');
    const closePopup = document.getElementById('closePopup');

    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault(); // Prevent form submission

            if (typeof isLoggedIn !== 'undefined' && !isLoggedIn) {
                // Show error popup if not logged in
                popupText.textContent = 'You need to log in or create an account to send a message.';
                popupMessage.classList.remove('hidden');
                return; // Stop form processing
            }

            // User is logged in, process the form
            const formData = new FormData(contactForm);

            fetch('../php/quickmessage_handler.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    popupText.textContent = 'Thank you! Your message has been submitted successfully.';
                } else {
                    popupText.textContent = data.message || 'There was an error submitting your message. Please try again.';
                }
                popupMessage.classList.remove('hidden');
                contactForm.reset(); // Clear form fields
            })
            .catch(error => {
                console.error('Error:', error);
                popupText.textContent = 'There was an error submitting your message. Please try again.';
                popupMessage.classList.remove('hidden');
            });
        });
    }

    // Close the popup when the close button is clicked
    if (closePopup) {
        closePopup.addEventListener('click', function () {
            popupMessage.classList.add('hidden');
        });
    }
});