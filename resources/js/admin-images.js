const form = document.querySelector('#product-images-form');

if (form) {
    const input = form.querySelector('#product-images-input');
    const picker = form.querySelector('#product-images-picker');
    const pickerLabel = form.querySelector('#product-images-picker-label');
    const status = form.querySelector('#product-images-status');
    const error = form.querySelector('#product-images-error');
    const preview = form.querySelector('#product-images-preview');
    const template = form.querySelector('#product-image-preview-template');
    const submit = form.querySelector('#product-images-submit');
    const submitLabel = form.querySelector('#product-images-submit-label');
    const spinner = form.querySelector('#product-images-spinner');
    const maxSize = 3 * 1024 * 1024;
    const allowedTypes = new Set(['image/jpeg', 'image/png', 'image/webp']);
    const allowedExtensions = /\.(jpe?g|png|webp)$/i;
    const previewUrls = [];
    let validationMessage = '';

    input.className = 'sr-only peer';
    picker.classList.replace('hidden', 'flex');
    submit.disabled = true;

    const releasePreviewUrls = () => {
        previewUrls.forEach((url) => URL.revokeObjectURL(url));
        previewUrls.length = 0;
    };

    const formatSize = (bytes) => `${new Intl.NumberFormat('pt-BR', { maximumFractionDigits: 1 }).format(bytes / 1024 / 1024)} MB`;

    const fileError = (file) => {
        if (!allowedExtensions.test(file.name) || (file.type && !allowedTypes.has(file.type))) {
            return 'Formato não aceito';
        }

        if (file.size > maxSize) {
            return 'Arquivo acima de 3 MB';
        }

        return '';
    };

    const render = () => {
        releasePreviewUrls();
        preview.replaceChildren();

        const files = Array.from(input.files);
        const invalidFiles = files.filter((file) => fileError(file));
        validationMessage = files.length > 3
            ? 'Selecione no máximo 3 fotos por envio.'
            : invalidFiles.length > 0 ? 'Revise o formato ou tamanho das fotos indicadas abaixo.' : '';

        for (const file of files.slice(0, 6)) {
            const card = template.content.firstElementChild.cloneNode(true);
            const image = card.querySelector('[data-preview-image]');
            const placeholder = card.querySelector('[data-preview-placeholder]');
            const state = card.querySelector('[data-preview-state]');
            const problem = fileError(file);

            card.querySelector('[data-preview-name]').textContent = file.name;
            card.querySelector('[data-preview-size]').textContent = formatSize(file.size);
            state.textContent = problem || 'Pronta para enviar';
            state.classList.add(problem ? 'text-brand' : 'text-emerald-700');

            if (!problem) {
                const url = URL.createObjectURL(file);
                previewUrls.push(url);
                image.src = url;
                image.classList.remove('hidden');
                placeholder.classList.add('hidden');
            }

            preview.append(card);
        }

        preview.classList.toggle('hidden', files.length === 0);
        preview.classList.toggle('grid', files.length > 0);
        error.textContent = validationMessage;
        error.classList.toggle('hidden', !validationMessage);
        submit.disabled = files.length === 0 || Boolean(validationMessage);
        pickerLabel.textContent = files.length > 0 ? 'Trocar fotos' : 'Escolher fotos';

        if (files.length === 0) {
            status.textContent = 'Nenhuma foto selecionada.';
        } else {
            const noun = files.length === 1 ? 'foto selecionada' : 'fotos selecionadas';
            status.textContent = `${files.length} ${noun} · ${formatSize(files.reduce((total, file) => total + file.size, 0))} no total${files.length > 6 ? ' · mostrando as 6 primeiras' : ''}`;
        }
    };

    input.addEventListener('change', render);
    form.addEventListener('submit', (event) => {
        if (input.files.length === 0 || validationMessage) {
            event.preventDefault();
            return;
        }

        submit.disabled = true;
        submitLabel.textContent = 'Enviando fotos...';
        spinner.classList.remove('hidden');
        status.textContent = 'Enviando fotos para o catálogo...';
    });
    window.addEventListener('pagehide', releasePreviewUrls);
}
