const mainImage = document.querySelector('[data-product-gallery-main]');
const thumbnails = Array.from(document.querySelectorAll('[data-product-gallery-thumb]'));

if (mainImage && thumbnails.length > 1) {
    for (const thumbnail of thumbnails) {
        thumbnail.addEventListener('click', () => {
            const image = thumbnail.querySelector('img');

            mainImage.src = image.src;
            mainImage.alt = thumbnail.dataset.galleryAlt;

            for (const candidate of thumbnails) {
                const selected = candidate === thumbnail;
                candidate.setAttribute('aria-pressed', String(selected));
                candidate.classList.toggle('ring-2', selected);
                candidate.classList.toggle('ring-brand', selected);
                candidate.classList.toggle('ring-offset-2', selected);
            }
        });
    }
}
