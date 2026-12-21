// Adds and removes option fields on the "Kreiraj glasanje" form.
// The server checks the options again, so this is only for convenience.

const optionList = document.getElementById('option-list');
const addButton = document.getElementById('add-option');
const minOptions = 2;
const maxOptions = Number(optionList.dataset.maxOptions);

// Number the placeholders, hide "×" while only two fields are left
// and hide "+ Dodaj opciju" once the maximum is reached.
function updateOptions() {
    const rows = optionList.querySelectorAll('.option-row');

    rows.forEach((row, index) => {
        row.querySelector('input').placeholder = 'Opcija ' + (index + 1);
        row.querySelector('.btn-remove-option').hidden = rows.length <= minOptions;
    });

    addButton.hidden = rows.length >= maxOptions;
}

addButton.addEventListener('click', () => {
    // A copy of the first row, with an empty field.
    const newRow = optionList.querySelector('.option-row').cloneNode(true);
    const input = newRow.querySelector('input');

    input.value = '';
    input.classList.remove('is-invalid');

    optionList.appendChild(newRow);
    updateOptions();
    input.focus();
});

optionList.addEventListener('click', (event) => {
    const removeButton = event.target.closest('.btn-remove-option');

    if (removeButton && optionList.children.length > minOptions) {
        removeButton.closest('.option-row').remove();
        updateOptions();
    }
});

updateOptions();
