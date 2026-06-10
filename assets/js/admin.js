// Toggle product/category/banner active status via AJAX
function toggleActive(type, id, active) {
  fetch('../../api/toggle.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ type, id, active: active ? 1 : 0 })
  })
    .then(r => r.json())
    .then(d => { if (!d.ok) location.reload(); })
    .catch(() => location.reload());
}

document.addEventListener('DOMContentLoaded', () => {
  // Image preview helper
  window.previewImage = function(input, previewId) {
    if (input.files && input.files[0]) {
      const reader = new FileReader();
      reader.onload = e => {
        const el = document.getElementById(previewId);
        if (el) el.innerHTML = `<img src="${e.target.result}" style="max-height:120px;border-radius:8px;border:1px solid #E5E7EB;margin-top:.5rem">`;
      };
      reader.readAsDataURL(input.files[0]);
    }
  };

  // Auto-dismiss flash alerts after 4s
  setTimeout(() => {
    document.querySelectorAll('.alert-success').forEach(el => {
      el.style.transition = 'opacity .5s';
      el.style.opacity = '0';
      setTimeout(() => el.remove(), 500);
    });
  }, 4000);

  // Confirm delete helper
  window.confirmDelete = function(id, name, modalId = 'deleteModal') {
    const modal = document.getElementById(modalId);
    if (!modal) return;
    const nameEl = modal.querySelector('#del-name');
    const idEl   = modal.querySelector('#del-id');
    if (nameEl) nameEl.textContent = `"${name}"`;
    if (idEl)   idEl.value = id;
    new bootstrap.Modal(modal).show();
  };
});
