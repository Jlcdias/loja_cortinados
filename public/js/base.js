/**
 * Submete um formulário pelo respetivo ID (mantendo a convenção do guião 06.3).
 */
function submitForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.submit();
    }
}

/**
 * Solicita confirmação antes de eliminar um artigo ou coleção.
 */
function confirmDelete(formId, itemName) {
    const mensagem = itemName
        ? `Tem a certeza que pretende eliminar "${itemName}"? Esta ação não pode ser anulada.`
        : 'Tem a certeza que pretende eliminar este registo?';

    if (window.confirm(mensagem)) {
        submitForm(formId);
    }
}

/**
 * Menu de navegação responsivo para dispositivos móveis.
 */
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('menuToggle');
    const nav = document.getElementById('mainNav');

    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            nav.classList.toggle('open');
        });
    }
});
