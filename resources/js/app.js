import './bootstrap';
// import.meta.glob('../images/anafre.jpg');

const toggle = document.getElementById('menu-toggle');
const nav = document.getElementById('menu-principal');

if (toggle && nav) {
    const mobile = window.matchMedia('(max-width: 47.99rem)');

    function setOpen(open) {
        toggle.hidden = !mobile.matches;
        nav.hidden = mobile.matches && !open;
        toggle.setAttribute('aria-expanded', String(open));
    }

    function resetMenu() {
        const focusInNav = nav.contains(document.activeElement);
        setOpen(false);
        if (mobile.matches && focusInNav) toggle.focus();
    }

    toggle.addEventListener('click', () => setOpen(nav.hidden));
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobile.matches && !nav.hidden) {
            setOpen(false);
            toggle.focus();
        }
    });
    mobile.addEventListener('change', resetMenu);
    resetMenu();
}
