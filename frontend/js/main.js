document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('inquiryForm');
    const alertBox = document.getElementById('alert-box');
    const submitBtn = document.getElementById('submitBtn');

    // Make sure to define the exact URL where your PHP api relies when running separately. 
    // In this instructions, we assume backend runs on port 8000
    const API_URL = 'http://localhost:8000/api/submit_inquiry.php';

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        
        submitBtn.disabled = true;
        submitBtn.textContent = 'Submitting...';
        alertBox.style.display = 'none';
        alertBox.className = 'alert';

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        try {
            const response = await fetch(API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (response.ok && result.success) {
                alertBox.classList.add('alert-success');
                alertBox.innerHTML = result.message;
                alertBox.style.display = 'block';
                form.reset();
            } else {
                alertBox.classList.add('alert-danger');
                if (result.errors) {
                    alertBox.innerHTML = result.errors.join('<br>');
                } else {
                    alertBox.innerHTML = result.message || 'Something went wrong.';
                }
                alertBox.style.display = 'block';
            }
        } catch (error) {
            alertBox.classList.add('alert-danger');
            alertBox.innerHTML = 'Network error or Backend is strictly offline. Ensure backend server is running on http://localhost:8000';
            alertBox.style.display = 'block';
            console.error(error);
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Submit Inquiry';
        }
    });
});
