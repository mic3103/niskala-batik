document.querySelectorAll('[data-image-upload]').forEach((upload) => {
    const input = upload.querySelector('input[type="file"]');
    const dropzone = upload.querySelector('.image-upload-dropzone');
    const preview = upload.querySelector('.image-upload-preview');
    const placeholder = upload.querySelector('.upload-placeholder');
    const copy = upload.querySelector('.upload-copy');

    if (!input || !dropzone || !preview) {
        return;
    }

    const showPreview = (file) => {
        if (!file || !file.type.startsWith('image/')) {
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.hidden = false;
        if (placeholder) {
            placeholder.hidden = true;
        }
        if (copy) {
            copy.querySelector('strong').textContent = file.name;
        }
    };

    input.addEventListener('change', () => showPreview(input.files[0]));
    dropzone.addEventListener('dragover', (event) => {
        event.preventDefault();
        dropzone.classList.add('is-dragging');
    });
    dropzone.addEventListener('dragleave', () => dropzone.classList.remove('is-dragging'));
    dropzone.addEventListener('drop', (event) => {
        event.preventDefault();
        dropzone.classList.remove('is-dragging');
        const file = event.dataTransfer.files[0];
        if (!file) {
            return;
        }

        const transfer = new DataTransfer();
        transfer.items.add(file);
        input.files = transfer.files;
        showPreview(file);
    });
});
