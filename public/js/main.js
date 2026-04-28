// PowerGym GMS Main JavaScript

document.addEventListener('DOMContentLoaded', () => {
    // Mobile Menu Toggle (if needed)
    
    // Auto-hide flash messages
    const flashMsg = document.getElementById('msg-flash');
    if (flashMsg) {
        setTimeout(() => {
            flashMsg.style.opacity = '0';
            setTimeout(() => flashMsg.remove(), 500);
        }, 5000);
    }

    // Attendance Input Focus
    const attendanceInput = document.querySelector('input[name="member_id"]');
    if (attendanceInput) {
        attendanceInput.focus();
    }
});
