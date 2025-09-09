// DOM elements
const loginContainer = document.getElementById('loginContainer');
const dashboard = document.getElementById('dashboard');
const staffLoginForm = document.getElementById('staffLoginForm');
const loginError = document.getElementById('loginError');
const staffNameDisplay = document.getElementById('staffNameDisplay');
const logoutBtn = document.getElementById('logoutBtn');
const navTabs = document.querySelectorAll('.nav-tab');

// Staff Login with PHP/MySQL
staffLoginForm.addEventListener('submit', function (e) {
    e.preventDefault();

    const staffName = document.getElementById('staffName').value;
    const staffId = document.getElementById('staffId').value;

    fetch("staff_login.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `staffName=${encodeURIComponent(staffName)}&staffId=${encodeURIComponent(staffId)}`
    })
    .then(res => res.text())
    .then(response => {
        if (response.trim() === "success") {
            loginError.style.display = 'none';
            loginContainer.style.display = 'none';
            dashboard.style.display = 'block';
            staffNameDisplay.textContent = staffName;
            initDashboard();
        } else {
            loginError.style.display = 'block';
        }
    });
});

// Tab navigation
navTabs.forEach(tab => {
    tab.addEventListener('click', function () {
        navTabs.forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));

        this.classList.add('active');
        const tabId = this.getAttribute('data-tab') + 'Tab';
        document.getElementById(tabId).classList.add('active');
    });
});

// Logout
logoutBtn.addEventListener('click', function () {
    dashboard.style.display = 'none';
    loginContainer.style.display = 'block';
    staffLoginForm.reset();

    navTabs.forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
    navTabs[0].classList.add('active');
    document.getElementById('patientsTab').classList.add('active');
});

// DASHBOARD DATA FETCHING
function loadPatients() {
    fetch("get_patients.php")
    .then(res => res.json())
    .then(data => {
        const container = document.querySelector("#patientsTab ul");
        container.innerHTML = "";
        data.forEach(p => {
            container.innerHTML += `<li>${p.firstname} ${p.lastname} - ID: ${p.id} - DOB: ${p.dob}</li>`;
        });
    });
}

function loadAppointments() {
    fetch("get_appointments.php")
    .then(res => res.json())
    .then(data => {
        const future = document.querySelector("#future-appointmentsTab ul");
        const past = document.querySelector("#past-appointmentsTab ul");

        future.innerHTML = "";
        past.innerHTML = "";

        data.future.forEach(a => {
            future.innerHTML += `<li>${a.preferred_date} - ${a.preferred_time} - ${a.full_name} - ${a.service_required}</li>`;
        });

        data.past.forEach(a => {
            past.innerHTML += `<li>${a.preferred_date} - ${a.preferred_time} - ${a.full_name} - ${a.service_required}</li>`;
        });
    });
}

function loadStudents() {
    fetch("get_students.php")
    .then(res => res.json())
    .then(data => {
        const list = document.querySelector("#studentsTab ul");
        list.innerHTML = "";
        data.forEach(s => {
            list.innerHTML += `<li>${s.firstname} ${s.lastname} - ${s.preferred_course} - ${s.preferred_session}</li>`;
        });
    });
}

function setupReports() {
    const reportBtn = document.querySelector("#reportsTab button");
    if (reportBtn) {
        reportBtn.addEventListener("click", () => {
            const type = document.querySelector("#reportType").value;
            const month = document.querySelector("#reportMonth").value;

            fetch("generate_report.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: `type=${type}&month=${month}`
            })
            .then(res => res.json())
            .then(data => {
                alert("Report Data:\n" + JSON.stringify(data, null, 2));
            });
        });
    }
}

function initDashboard() {
    loadPatients();
    loadAppointments();
    loadStudents();
    setupReports();
}
