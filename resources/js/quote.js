import './product-gallery.js';

const form = document.querySelector('#quote-form');

if (form) {
    const status = document.querySelector('#quote-status');
    const items = document.querySelector('#quote-items');
    const total = document.querySelector('#quote-total');
    let requestController;
    let timer;

    const calculate = async () => {
        if (!form.reportValidity()) {
            status.textContent = 'Confira as medidas e a cor selecionadas.';
            items.replaceChildren();
            total.textContent = '—';
            return;
        }

        requestController?.abort();
        requestController = new AbortController();
        status.textContent = 'Atualizando valores...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: new FormData(form),
                signal: requestController.signal,
            });

            if (!response.ok) {
                throw new Error('Não foi possível calcular com as opções informadas. Confira os dados e tente novamente.');
            }

            const quote = await response.json();
            if (quote.status === 'manual_review') {
                items.replaceChildren();
                total.textContent = 'Sob confirmação';
                status.textContent = quote.message;
                return;
            }
            items.replaceChildren(...quote.items.map((item) => {
                const row = document.createElement('li');
                row.className = 'flex justify-between gap-4';
                const description = document.createElement('span');
                description.className = 'flex flex-col gap-1';
                const name = document.createElement('span');
                name.textContent = item.description;
                description.append(name);
                if (item.details) {
                    const details = document.createElement('small');
                    details.className = 'text-zinc-500';
                    details.textContent = item.details;
                    description.append(details);
                }
                row.append(description);
                if (item.amount) {
                    const amount = document.createElement('strong');
                    amount.textContent = item.amount;
                    row.append(amount);
                }
                return row;
            }));
            total.textContent = quote.total;
            status.textContent = 'Orçamento atualizado.';
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            items.replaceChildren();
            total.textContent = '—';
            status.textContent = error.message;
        }
    };

    form.addEventListener('input', () => {
        clearTimeout(timer);
        timer = setTimeout(calculate, 250);
    });
    form.addEventListener('change', () => {
        clearTimeout(timer);
        calculate();
    });
    calculate();
}
