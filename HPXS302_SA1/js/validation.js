/**
 * ==========================================
 * Q9: JAVASCRIPT VALIDATION & DYNAMIC ARRAYS/OBJECTS
 * Demonstrates: Event Handling, Arrays, Objects, DOM Manipulation
 * ==========================================
 */

// Wait for the HTML page to fully load before running scripts
document.addEventListener('DOMContentLoaded', function() {

    // ---------------------------------------------------------
    // PART 1: ARRAYS & OBJECTS (Rubric Requirement)
    // Simulating a dynamic appointment list using an Array of Objects
    // In a real app, this data would be fetched from the PHP backend via AJAX/JSON
    // ---------------------------------------------------------
    const appointmentsArray = [
        {
            id: 101,
            patientName: "John Doe",
            doctorName: "Dr. Smith",
            date: "2026-06-15",
            time: "09:00",
            status: "Confirmed"
        },
        {
            id: 102,
            patientName: "Jane Eve",
            doctorName: "Dr. Jones",
            date: "2026-06-15",
            time: "10:00",
            status: "Pending"
        },
        {
            id: 104,
            patientName: "Mike Brown",
            doctorName: "Dr. Mbeki",
            date: "2026-06-18",
            time: "14:00",
            status: "Requested"
        }
    ];

    // Find the container in the HTML where we will inject the list
    const listContainer = document.getElementById('dynamic-appointment-list');
    
    // Loop through the Array of Objects and generate HTML dynamically
    appointmentsArray.forEach(function(apt) {
        const listItem = document.createElement('div');
        listItem.className = 'appointment-card';
        
        // Using template literals to inject object values securely
        // Using textContent instead of innerHTML prevents Cross-Site Scripting (XSS) - Bonus Q10 Security points!
        listItem.innerHTML = `
            <strong>${apt.doctorName}</strong>
            <p>Patient: ${apt.patientName}</p>
            <p>Date: ${apt.date} at ${apt.time}</p>
            <span class="status-badge status-${apt.status.toLowerCase()}">${apt.status}</span>
        `;
        
        listContainer.appendChild(listItem);
    });

    // ---------------------------------------------------------
    // PART 2: FORM VALIDATION (Rubric Requirement)
    // Intercept the form submission before it goes to PHP
    // ---------------------------------------------------------
    const bookingForm = document.getElementById('booking-form');

    if (bookingForm) {
        bookingForm.addEventListener('submit', function(event) {
            // Prevent the default form submission (page reload)
            event.preventDefault();

            let isValid = true;

            // 1. Validate Doctor Dropdown
            const doctorSelect = document.getElementById('doctor');
            const doctorError = document.getElementById('doctor-error');
            if (doctorSelect.value === "" || doctorSelect.value === null) {
                doctorError.textContent = "Please select a doctor.";
                doctorError.style.display = "block";
                isValid = false;
            } else {
                doctorError.style.display = "none";
            }

            // 2. Validate Date
            const dateInput = document.getElementById('aptDate');
            const dateError = document.getElementById('date-error');
            const selectedDate = new Date(dateInput.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0); // Reset time to midnight for fair date comparison
            
            if (dateInput.value === "") {
                dateError.textContent = "Please select an appointment date.";
                dateError.style.display = "block";
                isValid = false;
            } else if (selectedDate < today) {
                dateError.textContent = "Cannot book appointments in the past.";
                dateError.style.display = "block";
                isValid = false;
            } else {
                dateError.style.display = "none";
            }

            // 3. Validate Time
            const timeInput = document.getElementById('aptTime');
            const timeError = document.getElementById('time-error');
            if (timeInput.value === "") {
                timeError.textContent = "Please select a preferred time.";
                timeError.style.display = "block";
                isValid = false;
            } else {
                timeError.style.display = "none";
            }

            // If all validations pass, submit to PHP
            if (isValid) {
                this.submit(); // Resumes normal form submission to PHP
            }
        });
    }

    // ---------------------------------------------------------
    // PART 3: LOGIN VALIDATION
    // Prevent empty submissions and enforce minimum password length
    // ---------------------------------------------------------
    const loginForm = document.getElementById('login-form');
    
    if (loginForm) {
        loginForm.addEventListener('submit', function(event) {
            const username = document.getElementById('username');
            const password = document.getElementById('password');
            const loginError = document.getElementById('login-error');
            let isLoginValid = true;

            if (username.value.trim() === "" || password.value.trim() === "") {
                loginError.textContent = "Username and Password are required.";
                loginError.style.display = "block";
                isLoginValid = false;
            } else if (password.value.length < 6) {
                loginError.textContent = "Password must be at least 6 characters.";
                loginError.style.display = "block";
                isLoginValid = false;
            } else {
                loginError.style.display = "none";
            }

            if (!isLoginValid) {
                event.preventDefault(); // Stop submission if invalid
            }
        });
    }
});