const categoryButtons = document.querySelectorAll('.button-grid button');
const forms = document.querySelectorAll('.category-form');
const error_message = document.getElementById('error-message');

categoryButtons.forEach(button => {
  button.addEventListener('click', () => {
    // Hide all forms
    forms.forEach(form => form.classList.add('hidden'));

    // Show the selected form
    const selectedFormId = button.dataset.form + '-form';
    const selectedForm = document.getElementById(selectedFormId);
    if (selectedForm) {
      selectedForm.classList.remove('hidden');
      error_message.innerText = '';
    }
  });
});


