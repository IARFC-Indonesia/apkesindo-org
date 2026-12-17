// Tombol lihat/sembunyikan password: <button data-toggle-password="id-input">.
export default function initPasswordToggle() {
  document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    const input = document.getElementById(button.dataset.togglePassword);

    button.addEventListener('click', () => {
      const show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      button.setAttribute('aria-pressed', String(show));
      button.querySelector('.bi').className = `bi ${show ? 'bi-eye-slash' : 'bi-eye'}`;
    });
  });
}
