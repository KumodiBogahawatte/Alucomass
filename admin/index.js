// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    console.log('Admin panel JS loaded');
    
    // Mobile menu toggle
    const mobileToggle = document.querySelector('.mobile-toggle');
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    
    console.log('Mobile toggle found:', mobileToggle);
    console.log('Sidebar found:', sidebar);
    
    if (mobileToggle && sidebar) {
        // Create overlay
        const overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        document.body.appendChild(overlay);
        
        console.log('Overlay created');
        
        // Toggle sidebar
        mobileToggle.addEventListener('click', function(e) {
            console.log('Toggle clicked');
            e.stopPropagation();
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
        });
        
        // Close sidebar when clicking overlay
        overlay.addEventListener('click', function() {
            console.log('Overlay clicked');
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
        });
        
        // Close sidebar on window resize if larger than mobile
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    } else {
        console.error('Mobile toggle or sidebar not found!');
    }
    
    // Hide alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.3s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
    
    // Initialize tooltips if needed
    const tooltips = document.querySelectorAll('[data-tooltip]');
    tooltips.forEach(el => {
        el.addEventListener('mouseenter', function() {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.getAttribute('data-tooltip');
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
            tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
        });
        
        el.addEventListener('mouseleave', function() {
            const tooltip = document.querySelector('.tooltip');
            if (tooltip) tooltip.remove();
        });
    });
});

// Confirm delete actions
function confirmDelete(message = 'Are you sure you want to delete this item?') {
    return confirm(message);
}

// Preview image before upload
function previewImage(input, previewId) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById(previewId);
            if (preview) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
        }
        reader.readAsDataURL(input.files[0]);
    }
}

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;
    
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            field.classList.add('error');
            isValid = false;
        } else {
            field.classList.remove('error');
        }
    });
    
    return isValid;
}

// Toggle form visibility
function toggleForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }
}

// Add specification row (for products)
function addSpecification() {
    const container = document.getElementById('specificationsContainer');
    if (!container) return;
    
    const newRow = document.createElement('div');
    newRow.className = 'spec-row';
    newRow.innerHTML = `
        <input type="text" name="spec_key[]" placeholder="Specification Name">
        <input type="text" name="spec_value[]" placeholder="Value">
        <button type="button" class="btn-remove" onclick="removeSpec(this)">×</button>
    `;
    container.appendChild(newRow);
}

// Remove specification row
function removeSpec(button) {
    const row = button.closest('.spec-row');
    if (row) {
        row.remove();
    }
}

// Update parent products based on category selection
function updateParentProducts() {
    const categorySelect = document.getElementById('categorySelect');
    const parentSelect = document.getElementById('parentSelect');
    
    if (!categorySelect || !parentSelect) return;
    
    const selectedCategory = categorySelect.value;
    
    // Show/hide parent products based on selected category
    Array.from(parentSelect.options).forEach(option => {
        if (option.value === '') {
            option.style.display = 'block';
        } else {
            const productCategory = option.getAttribute('data-category');
            option.style.display = productCategory === selectedCategory ? 'block' : 'none';
        }
    });
    
    // Reset parent selection if current selection is not visible
    const currentSelection = parentSelect.options[parentSelect.selectedIndex];
    if (currentSelection && currentSelection.style.display === 'none') {
        parentSelect.value = '';
    }
}

// Format file size
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
}

// Show loading spinner
function showLoading() {
    const loader = document.createElement('div');
    loader.id = 'loading-spinner';
    loader.innerHTML = '<div class="spinner"></div>';
    document.body.appendChild(loader);
}

// Hide loading spinner
function hideLoading() {
    const loader = document.getElementById('loading-spinner');
    if (loader) loader.remove();
}