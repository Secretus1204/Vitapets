document.addEventListener('DOMContentLoaded', function () {
    // Quote transition
    const quoteElement = document.querySelector('.quote');
    if (quoteElement) {
        quoteElement.classList.add('transition-in');
    }

    // Main profile dropdown
    const profileToggle = document.getElementById('profileToggle');
    const profileDropdown = document.getElementById('profileDropdown');
    const arrowIcon = document.getElementById('arrowIcon');
    const profilePic = document.querySelector('.profilepic');

    if (profileToggle && profileDropdown && arrowIcon && profilePic) {
        profileToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
            arrowIcon.classList.toggle('rotate');
            profileToggle.classList.toggle('active');
            profilePic.classList.toggle('active');
            arrowIcon.classList.toggle('active');
        });

        document.addEventListener('click', function (event) {
            if (!profileToggle.contains(event.target) && !profileDropdown.contains(event.target)) {
                profileDropdown.classList.remove('show');
                arrowIcon.classList.remove('rotate', 'active');
                profileToggle.classList.remove('active');
                profilePic.classList.remove('active');
            }
        });
    }

    // Sticky navbar
    const stickyNav = document.getElementById('stickyNav');
    const headerSection = document.querySelector('.head');
    const stickyProfileToggle = document.getElementById('stickyProfileToggle');
    const stickyProfileDropdown = document.getElementById('stickyProfileDropdown');

    function handleStickyNav() {
        if (!stickyNav || !headerSection) return;
        const headerBottom = headerSection.offsetTop + headerSection.offsetHeight;
        if (window.pageYOffset > headerBottom - 600) { //adjust sa sticky nav bar height
            stickyNav.classList.add('visible');
        } else {
            stickyNav.classList.remove('visible');
        }
    }

    window.addEventListener('scroll', handleStickyNav);
    handleStickyNav();

    // Sticky profile dropdown
    if (stickyProfileToggle && stickyProfileDropdown) {
        stickyProfileToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            stickyProfileDropdown.classList.toggle('show');
        });

        document.addEventListener('click', function () {
            stickyProfileDropdown.classList.remove('show');
        });

        stickyProfileDropdown.addEventListener('click', function (e) {
            e.stopPropagation();
        });
    }
});
