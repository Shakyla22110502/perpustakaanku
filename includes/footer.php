<?php if (isset($_SESSION['user_id'])): ?>
        </div>
    </main>
<?php endif; ?>

<!-- Toast Notification -->
<div id="toast" class="toast hidden"></div>

<!-- Modal Structure -->
<div id="modal" class="modal-overlay">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Modal Title</h3>
            <button class="modal-close">&times;</button>
        </div>
        <div class="modal-body">
            <!-- Modal content will be inserted here -->
        </div>
        <div class="modal-footer">
            <button class="btn btn-outline modal-cancel">Cancel</button>
            <button class="btn btn-primary modal-confirm">Confirm</button>
        </div>
    </div>
</div>

<!-- JavaScript -->
<script src="../assets/js/main.js"></script>
<script>
// Toggle sidebar on mobile
document.querySelector('.sidebar-toggle').addEventListener('click', function() {
    document.body.classList.toggle('sidebar-open');
});

// Toggle user menu
document.querySelector('.user-menu-btn').addEventListener('click', function(e) {
    e.stopPropagation();
    document.querySelector('.user-menu').classList.toggle('hidden');
});

// Close user menu when clicking outside
document.addEventListener('click', function() {
    document.querySelector('.user-menu').classList.add('hidden');
});

// Show toast notification
function showToast(message, type = 'success') {
    const toast = document.getElementById('toast');
    toast.textContent = message;
    toast.className = 'toast hidden';
    
    if (type === 'success') {
        toast.classList.add('toast-success');
    } else {
        toast.classList.add('toast-error');
    }
    
    setTimeout(() => {
        toast.classList.remove('hidden');
        toast.classList.add('show');
        
        setTimeout(() => {
            toast.classList.remove('show');
            toast.classList.add('hidden');
        }, 3000);
    }, 100);
}

// Check for success/error messages in URL
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('success')) {
        showToast(urlParams.get('success'), 'success');
    }
    if (urlParams.has('error')) {
        showToast(urlParams.get('error'), 'error');
    }
});

// Modal functionality
const modal = {
    show: function(title, content, onConfirm) {
        document.querySelector('.modal-title').textContent = title;
        document.querySelector('.modal-body').innerHTML = content;
        document.getElementById('modal').classList.add('active');
        
        const confirmBtn = document.querySelector('.modal-confirm');
        confirmBtn.onclick = function() {
            if (onConfirm) onConfirm();
            modal.hide();
        };
    },
    hide: function() {
        document.getElementById('modal').classList.remove('active');
    }
};

document.querySelector('.modal-close').addEventListener('click', modal.hide);
document.querySelector('.modal-cancel').addEventListener('click', modal.hide);
</script>
</body>
</html>