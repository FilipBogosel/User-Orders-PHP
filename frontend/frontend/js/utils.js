export function renderList(containerId, items, template) {
  const el = document.getElementById(containerId);
  el.innerHTML = items.length
    ? items.map(template).join("")
    : '<p class="muted">No items found.</p>';
}

export function showError(containerId, message) {
  document.getElementById(containerId).innerHTML =
    `<p class="error">${message}</p>`;
}

export function showSuccess(containerId, message) {
  document.getElementById(containerId).innerHTML =
    `<p class="success">${message}</p>`;
}
