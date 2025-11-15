// Simple notification function
function showMessage(message, type = 'info') {
  const container = document.getElementById('toast-container');
  if (!container) return;
  
  const notification = document.createElement('div');
  notification.className = `toast ${type}`;
  notification.textContent = message;
  
  container.appendChild(notification);
  
  // Auto-remove after 3 seconds
  setTimeout(function() {
    notification.remove();
  }, 3000);
}
