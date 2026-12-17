import Modal from 'bootstrap/js/dist/modal';

// <form data-confirm="Pesan"> menampilkan dialog konfirmasi sebelum dikirim.
export default function initConfirm() {
  const element = document.getElementById('confirm-modal');

  if (!element) return;

  const modal = new Modal(element);
  let pending = null;

  document.addEventListener('submit', (event) => {
    const message = event.target.dataset.confirm;

    if (!message) return;

    event.preventDefault();
    pending = event.target;
    element.querySelector('[data-confirm-message]').textContent = message;
    modal.show();
  });

  element.querySelector('[data-confirm-accept]').addEventListener('click', () => pending?.submit());
}
