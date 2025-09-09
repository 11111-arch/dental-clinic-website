// Tab switching functionality
document.addEventListener('DOMContentLoaded', function () {
    const tabBtns = document.querySelectorAll('.tab-btn');
    const tabPanes = document.querySelectorAll('.tab-pane');

    tabBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            tabBtns.forEach(b => b.classList.remove('active'));
            tabPanes.forEach(p => p.classList.remove('active'));

            this.classList.add('active');
            document.getElementById(this.dataset.tab).classList.add('active');
        });
    });

    // Show/hide medical details in registration form
    const medicalRadios = document.querySelectorAll('input[name="medical"]');
    const medicalDetailsGroup = document.getElementById('medical-details-group');

    medicalRadios.forEach(radio => {
        radio.addEventListener('change', function () {
            medicalDetailsGroup.style.display = this.value === 'yes' ? 'block' : 'none';
        });
    });

    // Add success message containers to each form
    const forms = [
        { className: '.appointment-form', successId: 'appointmentSuccess', endpoint: 'submit_appointment.php' },
        { className: '.registration-form', successId: 'registrationSuccess', endpoint: 'submit_registration.php' },
        { className: '.student-application-form', successId: 'studentSuccess', endpoint: 'submit_student_application.php' }
    ];

    forms.forEach(({ className, successId, endpoint }) => {
        const form = document.querySelector(className);
        if (form) {
            const messageDiv = document.createElement('div');
            messageDiv.id = successId;
            messageDiv.style.cssText = 'display:none; color:green; font-weight:bold; margin-bottom:15px;';
            form.insertAdjacentElement('beforebegin', messageDiv);

            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const formData = new FormData(form);

                fetch(endpoint, {
                    method: 'POST',
                    body: formData
                })
                    .then(res => res.text())
                    .then(response => {
                        messageDiv.textContent = "✅ Submission successful!";
                        messageDiv.style.display = 'block';
                        form.reset();

                        if (successId === 'studentSuccess') {
                            // Optional: Hide file preview or reset custom UI
                        }
                    })
                    .catch(() => {
                        messageDiv.textContent = "❌ Something went wrong. Please try again.";
                        messageDiv.style.color = "red";
                        messageDiv.style.display = 'block';
                    });
            });
        }
    });
});
