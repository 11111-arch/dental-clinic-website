   // Simple tab switching functionality
   document.addEventListener('DOMContentLoaded', function() {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            // Remove active class from all buttons and panes
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanes.forEach(p => p.classList.remove('active'));

            // Add active class to clicked button and corresponding pane
            this.classList.add('active');
            document.getElementById(this.dataset.tab).classList.add('active');
        });
    });

    // Show/hide medical details based on radio selection
    const medicalRadios = document.querySelectorAll('input[name="medical"]');
    const medicalDetailsGroup = document.getElementById('medical-details-group');

    medicalRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'yes') {
                medicalDetailsGroup.style.display = 'block';
            } else {
                medicalDetailsGroup.style.display = 'none';
            }
        });
    });
});