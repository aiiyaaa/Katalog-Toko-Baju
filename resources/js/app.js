import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.querySelectorAll('.skeleton > img').forEach((image) => {
    const reveal = () => image.parentElement?.classList.remove('skeleton');

    if (image.complete) {
        reveal();
    } else {
        image.addEventListener('load', reveal, { once: true });
        image.addEventListener('error', reveal, { once: true });
    }
});
