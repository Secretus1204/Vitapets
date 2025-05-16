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

  
});

