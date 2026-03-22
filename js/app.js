// University Record System JavaScript
document.addEventListener('DOMContentLoaded', function() {
    
    // Form validation
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
    
    // Confirm deletes
    const deleteLinks = document.querySelectorAll('a[data-confirm]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm(this.dataset.confirm)) {
                window.location = this.href;
            }
        });
    });
    
    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert-dismissible:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
    
    // Search/filter tables
    const searchInputs = document.querySelectorAll('.table-search');
    searchInputs.forEach(input => {
        input.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const table = document.getElementById(this.dataset.table);
            const rows = table.tBodies[0].rows;
            
            Array.from(rows).forEach(row => {
                const cells = row.cells;
                let match = false;
                for (let cell of cells) {
                    if (cell.textContent.toLowerCase().includes(filter)) {
                        match = true;
                        break;
                    }
                }
                row.style.display = match ? '' : 'none';
            });
        });
    });
    
    // Number format for marks input
    const marksInputs = document.querySelectorAll('input[data-marks]');
    marksInputs.forEach(input => {
        input.addEventListener('input', function() {
            let value = parseFloat(this.value);
            if (isNaN(value)) value = 0;
            value = Math.max(0, Math.min(100, value));
            this.value = value;
        });
    });
    
    // AJAX form submit (for specific forms)
    const ajaxForms = document.querySelectorAll('.ajax-form');
    ajaxForms.forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = form.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';
            submitBtn.disabled = true;
            
            try {
                const formData = new FormData(form);
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData
                });
                
                if (response.ok) {
                    // Success - reload or show message
                    location.reload();
                } else {
                    throw new Error('Server error');
                }
            } catch (error) {
                alert('Error: ' + error.message);
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    });
    
    // Print button
    document.querySelectorAll('.print-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            window.print();
        });
    });
    
    // Dark mode toggle (future enhancement)
    // ...
    
    console.log('URS App loaded successfully!');
});

