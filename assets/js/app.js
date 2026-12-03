document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('applicationForm');

    if (form) {
        const photoInput = document.getElementById('photo');
        const photoPreview = document.getElementById('photoPreview');
        const motivation = document.getElementById('motivation');
        const motivationCount = document.getElementById('motivationCount');
        const submitButton = form.querySelector('button[type="submit"]');

        const scrollToField = (field) => {
            field.scrollIntoView({ behavior: 'smooth', block: 'center' });
        };

        const firstServerError = form.querySelector('.is-invalid');

        if (firstServerError) {
            window.setTimeout(() => scrollToField(firstServerError), 250);
        }

        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                form.classList.add('was-validated');

                const firstInvalid = form.querySelector(':invalid');
                if (firstInvalid) {
                    scrollToField(firstInvalid);
                    window.setTimeout(() => {
                        firstInvalid.focus({ preventScroll: true });
                        firstInvalid.reportValidity();
                    }, 250);
                }

                return;
            }

            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = 'Submitting application <span class="spinner-border spinner-border-sm" aria-hidden="true"></span>';
            }
        });

        if (motivation && motivationCount) {
            const updateCount = () => {
                motivationCount.textContent = `${motivation.value.length} / 1200`;
            };

            motivation.addEventListener('input', updateCount);
            updateCount();
        }

        if (photoInput && photoPreview) {

            photoInput.addEventListener('change', () => {
                const file = photoInput.files && photoInput.files[0];
                const oldError = document.getElementById('photoClientError');

                if (oldError) {
                    oldError.remove();
                }

                photoInput.classList.remove('is-invalid');

                if (!file) {
                    return;
                }

                const maxBytes = Number(photoInput.dataset.maxBytes || 2097152);
                const allowed = ['image/jpeg', 'image/png', 'image/webp'];

                let message = '';

                if (!allowed.includes(file.type)) {
                    message = 'Please choose a JPG, PNG or WebP image.';
                } else if (file.size > maxBytes) {
                    message = 'The photo must be 2 MB or smaller.';
                }

                if (message) {
                    photoInput.value = '';
                    photoInput.classList.add('is-invalid');

                    const error = document.createElement('div');
                    error.id = 'photoClientError';
                    error.className = 'invalid-feedback d-block';
                    error.textContent = message;
                    photoInput.closest('.photo-upload').after(error);

                    return;
                }

                const reader = new FileReader();
                reader.addEventListener('load', () => {
                    photoPreview.innerHTML = '';
                    const image = document.createElement('img');
                    image.src = String(reader.result);
                    image.alt = 'Selected passport photo preview';
                    photoPreview.appendChild(image);
                });
                reader.readAsDataURL(file);
            });
        }
    }

    const copyText = (text) => {
        if (navigator.clipboard && window.isSecureContext) {
            return navigator.clipboard.writeText(text);
        }

        return new Promise((resolve, reject) => {
            const textarea = document.createElement('textarea');
            textarea.value = text;
            textarea.setAttribute('readonly', '');
            textarea.style.position = 'fixed';
            textarea.style.opacity = '0';
            document.body.appendChild(textarea);
            textarea.select();

            try {
                document.execCommand('copy');
                resolve();
            } catch (error) {
                reject(error);
            } finally {
                textarea.remove();
            }
        });
    };

    document.querySelectorAll('[data-copy-target]').forEach((button) => {
        button.addEventListener('click', async () => {
            const target = document.getElementById(button.dataset.copyTarget);
            if (!target) {
                return;
            }

            const original = button.innerHTML;

            try {
                await copyText(target.textContent.trim());
                button.innerHTML = '<i class="bi bi-check2" aria-hidden="true"></i>Copied';
            } catch (error) {
                button.innerHTML = '<i class="bi bi-x-circle" aria-hidden="true"></i>Try again';
            }

            window.setTimeout(() => {
                button.innerHTML = original;
            }, 2200);
        });
    });

    document.querySelectorAll('[data-print]').forEach((button) => {
        button.addEventListener('click', () => window.print());
    });
});
