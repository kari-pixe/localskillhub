// script.js

document.addEventListener('DOMContentLoaded', function() {
    // Registration form handler
    const regForm = document.getElementById('registerForm');
    if (regForm) {
        regForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(regForm);
            fetch('register_worker.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('registerMsg').textContent = data.message;
                if (data.success) regForm.reset();
            })
            .catch(() => {
                document.getElementById('registerMsg').textContent = 'Error connecting to server.';
            });
        });
    }

    // Search form handler
    const searchForm = document.getElementById('searchForm');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const skill = searchForm.skill.value;
            const location = searchForm.location.value;
            fetch(`search_workers.php?skill=${encodeURIComponent(skill)}&location=${encodeURIComponent(location)}`)
                .then(res => res.json())
                .then(workers => {
                    renderWorkers(workers);
                })
                .catch(() => {
                    document.getElementById('workersList').textContent = 'Error loading workers.';
                });
        });
        // Initial load
        fetch('search_workers.php')
            .then(res => res.json())
            .then(workers => renderWorkers(workers));
    }

    // Handle signup
    if (document.getElementById('signupForm')) {
        document.getElementById('signupForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const form = e.target;
            const data = {
                name: form.name.value,
                email: form.email.value,
                password: form.password.value,
                type: form.type.value,
                phone: form.phone.value,
                location: form.location.value,
                skills: form.skills.value
            };
            try {
                const res = await fetch('api/register_user.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await res.json();
                showToast(result.message, result.success ? 'success' : 'error');
                if (result.success) {
                    setTimeout(() => window.location = 'login.html', 2000);
                }
            } catch (err) {
                showToast('Registration failed. Please try again.', 'error');
                console.error('Signup error:', err);
            }
        });
    }

    // Handle login
    if (document.getElementById('loginForm')) {
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const form = e.target;
            const data = {
                email: form.email.value,
                password: form.password.value,
                type: form.type.value
            };
            try {
                const res = await fetch('api/login_user.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data)
                });
                const result = await res.json();
                showToast(result.message, result.success ? 'success' : 'error');
                if (result.success) {
                    setTimeout(() => window.location = 'dashboard.php', 1000);
                }
            } catch (err) {
                showToast('Login failed. Please try again.', 'error');
                console.error('Login error:', err);
            }
        });
    }
});

function renderWorkers(workers) {
    const list = document.getElementById('workersList');
    if (!workers.length) {
        list.innerHTML = '<p>No workers found.</p>';
        return;
    }
    list.innerHTML = workers.map(w => `
        <div class="worker-card">
            <strong>${w.name}</strong> (${w.skill})<br>
            Location: ${w.location}<br>
            Phone: ${w.phone}<br>
            ${w.verified == 1 ? '<span class="verified">Verified</span>' : ''}
        </div>
    `).join('');
}

// Toast notification function
function showToast(message, type = 'info') {
    let toast = document.createElement('div');
    toast.textContent = message;
    toast.style.position = 'fixed';
    toast.style.bottom = '30px';
    toast.style.left = '50%';
    toast.style.transform = 'translateX(-50%)';
    toast.style.background = type === 'success' ? '#14b8a6' : (type === 'error' ? '#ef4444' : '#2563eb');
    toast.style.color = '#fff';
    toast.style.padding = '1rem 2rem';
    toast.style.borderRadius = '2rem';
    toast.style.fontSize = '1.1rem';
    toast.style.boxShadow = '0 2px 12px rgba(0,0,0,0.12)';
    toast.style.zIndex = 9999;
    toast.style.opacity = 0;
    toast.style.transition = 'opacity 0.3s';
    document.body.appendChild(toast);
    setTimeout(() => { toast.style.opacity = 1; }, 100);
    setTimeout(() => {
        toast.style.opacity = 0;
        setTimeout(() => document.body.removeChild(toast), 400);
    }, 1800);
} 