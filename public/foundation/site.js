const menuButton = document.querySelector('.menu-button');
const menu = document.querySelector('#main-nav');

// Without JavaScript the menu stays visible and the dropdowns still open.
if (menuButton && menu) {
    const groups = [...menu.querySelectorAll('.nav-group')];
    const closeGroups = (except) => groups.forEach((group) => {
        if (group !== except) group.open = false;
    });
    const setOpen = (open) => {
        menuButton.setAttribute('aria-expanded', String(open));
        menu.classList.toggle('is-closed', !open);
        if (!open) closeGroups();
    };
    const isOpen = () => menuButton.getAttribute('aria-expanded') === 'true';

    menuButton.hidden = false;
    setOpen(false);
    menuButton.addEventListener('click', () => setOpen(!isOpen()));

    groups.forEach((group) => {
        group.addEventListener('toggle', () => {
            if (group.open) closeGroups(group);
        });
    });

    // Close after choosing a section on the current page, or clicking elsewhere.
    document.addEventListener('click', (event) => {
        if (event.target.closest('#main-nav a')) setOpen(false);
        else if (!event.target.closest('.nav-group')) closeGroups();
    });

    menu.addEventListener('focusout', (event) => {
        if (event.relatedTarget && !event.relatedTarget.closest('.nav-group')) closeGroups();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') return;
        const group = groups.find((item) => item.open);
        if (group) {
            group.open = false;
            group.querySelector('summary').focus();
        } else if (isOpen()) {
            setOpen(false);
            menuButton.focus();
        }
    });
}
