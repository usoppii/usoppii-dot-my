// Opens project screenshots in a viewer on the page. Without this script, tapping one opens the image file.
const viewer = document.querySelector('#screenshot-viewer');

if (viewer) {
    const image = viewer.querySelector('img');

    document.querySelectorAll('[data-screenshot]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();

            const thumbnail = link.querySelector('img');

            image.src = link.href;
            image.alt = thumbnail.alt;
            image.setAttribute('width', thumbnail.getAttribute('width') ?? '');
            image.setAttribute('height', thumbnail.getAttribute('height') ?? '');
            viewer.showModal();
        });
    });

    // A click on the dimmed area around the image closes the viewer.
    viewer.addEventListener('click', (event) => {
        if (event.target === viewer) {
            viewer.close();
        }
    });
}

// The CV's print button stays hidden unless this script runs.
document.querySelectorAll('[data-print]').forEach((button) => {
    button.hidden = false;
    button.addEventListener('click', () => window.print());
});


// Tapping the CV photo switches to the casual photo and back. A mouse shows it on hover without this script.
document.querySelectorAll('[data-photo-swap]').forEach((button) => {
    button.addEventListener('click', () => {
        button.setAttribute('aria-pressed', String(button.getAttribute('aria-pressed') !== 'true'));
    });
});
