/* GasPrint | Bagian Raisya */
document.querySelectorAll('.reveal').forEach(button => {
    const input = document.getElementById(button.getAttribute('aria-controls'));
    const label = input.labels[0].textContent.toLowerCase();
    button.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        button.setAttribute('aria-pressed', String(show));
        button.setAttribute('aria-label', (show ? 'Sembunyikan ' : 'Tampilkan ') + label);
        button.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
    });
});
const form = document.querySelector('.credentials');
if (form) {
    const confirmation = form.elements.password_confirmation;
    function validate(input) {
        input.setCustomValidity('');
        if (input.validity.valueMissing) input.setCustomValidity('Lengkapi kolom ini.');
        else if (input.validity.typeMismatch) input.setCustomValidity('Masukkan alamat email yang valid.');
        else if (input.validity.tooShort) input.setCustomValidity('Kata sandi minimal 8 karakter.');
        else if (input === confirmation && input.value !== form.elements.password.value)
            input.setCustomValidity('Konfirmasi kata sandi belum sama.');
    }
    form.addEventListener('invalid', event => validate(event.target), true);
    form.addEventListener('input', event => {
        validate(event.target);
        if (confirmation && event.target === form.elements.password) validate(confirmation);
    });
}
document.querySelectorAll('[data-demo]').forEach(button=>button.onclick=()=>{
    form.elements.email.value=button.dataset.demo+'@gasprint.test';
    form.elements.password.value='password123';
    for(const input of [form.elements.email,form.elements.password])input.dispatchEvent(new Event('input',{bubbles:true}));
    form.elements.ingat.checked=false;
    form.requestSubmit();
});
