document.addEventListener('DOMContentLoaded', function() {
    // Profile dropdown toggle
    const profileToggle = document.getElementById('profileToggle');
    const profileDropdown = document.getElementById('profileDropdown');
    const arrowIcon = document.getElementById('arrowIcon');
    
    if (profileToggle && profileDropdown) {
        profileToggle.addEventListener('click', function() {
            profileDropdown.classList.toggle('active');
            arrowIcon.classList.toggle('rotated');
        });
    }
    
    // Reason of visit popup functionality
    const reasonTextarea = document.getElementById('visitReason');
    document.querySelectorAll('.view-reason-btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            reasonTextarea.value = btn.getAttribute('data-reason');
            reasonTextarea.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    });

    // Table slider functionality
    const tableSlider = document.getElementById('tableSlider');
    // Bottom slider buttons
    document.getElementById('slideLeftBottom').onclick = function() {
        tableSlider.scrollBy({ left: -300, behavior: 'smooth' });
    };
    document.getElementById('slideRightBottom').onclick = function() {
        tableSlider.scrollBy({ left: 300, behavior: 'smooth' });
    };

    // Delete confirmation popup functionality
    let formToDelete = null;
    const popup = document.getElementById('deletePopup');
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    const cancelBtn = document.getElementById('cancelDeleteBtn');

    document.querySelectorAll('.delete-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            formToDelete = form;
            popup.style.display = 'flex';
        });
    });

    confirmBtn.addEventListener('click', function() {
        if (formToDelete) {
            formToDelete.submit();
            popup.style.display = 'none';
        }
    });

    cancelBtn.addEventListener('click', function() {
        popup.style.display = 'none';
        formToDelete = null;
    });
});