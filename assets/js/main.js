/**
 * Client-side form validation & UI helpers
 */
document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('.needs-validation');

    forms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            } else if (form.classList.contains('prevent-double-submit')) {
                const submitBtn = form.querySelector('button[type="submit"]');
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Submitting...';
                }
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Toggle "Other" category explanation field
    const categorySelect = document.getElementById('review_category');
    const otherGroup = document.getElementById('otherCategoryGroup');
    const otherInput = document.getElementById('other_category');

    if (categorySelect && otherGroup && otherInput) {
        const syncOtherField = () => {
            const isOther = categorySelect.value === 'Other';
            otherGroup.classList.toggle('d-none', !isOther);
            otherInput.required = isOther;
            if (!isOther) {
                otherInput.value = '';
            }
        };

        categorySelect.addEventListener('change', syncOtherField);
        syncOtherField();
    }

    // Live character counter for justification textarea
    const justification = document.getElementById('justification');
    const counter = document.getElementById('justificationCounter');

    if (justification && counter) {
        const updateCounter = () => {
            counter.textContent = `${justification.value.length} / 2000`;
        };
        justification.addEventListener('input', updateCounter);
        updateCounter();
    }

    // Confirmation dialog before deleting a pending request
    const deleteForms = document.querySelectorAll('.delete-request-form');
    deleteForms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            const code = form.dataset.requestCode || 'this request';
            const confirmed = window.confirm(
                `Are you sure you want to delete request ${code}? This action cannot be undone.`
            );
            if (!confirmed) {
                event.preventDefault();
            }
        });
    });

    // Confirmation dialog before recording an administrator decision
    const decisionForms = document.querySelectorAll('.decision-form');
    decisionForms.forEach((form) => {
        let clickedAction = 'process';
        form.querySelectorAll('.decision-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                clickedAction = btn.dataset.action || 'process';
            });
        });

        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                return;
            }
            const code = form.dataset.requestCode || 'this request';
            const confirmed = window.confirm(
                `Are you sure you want to ${clickedAction} request ${code}? This decision is final.`
            );
            if (!confirmed) {
                event.preventDefault();
                event.stopPropagation();
            }
        });
    });
});
