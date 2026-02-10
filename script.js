document.addEventListener('DOMContentLoaded', () => {
    const aside = document.querySelector('#appAside');
    const asideOpen = document.querySelector('[data-bs-toggle="offcanvas"]');

    if (!aside || !asideOpen) return;
    
    function setTabIndex() {
        if (window.innerWidth >= 768) {
            aside.removeAttribute('tabindex');
            return;
        }
        aside.setAttribute('tabindex', '-1');
    }
    setTabIndex();
    window.addEventListener('resize', setTabIndex);

    /*/ Obejście problemu z powrotem fokusu na przycisk otwierający sidebar /*/
    /*/ w widoku mobilnym przy wybraniu sekcji poprzez link w sidebarze     /*/
    const originalFocus = asideOpen.focus;
    asideOpen.focus = () => {};

    const asideClose = aside.querySelector('a[data-bs-dismiss="offcanvas"]');
    if (asideClose) {
        asideClose.addEventListener('click', () => { {
            if (window.innerWidth < 768) {
                originalFocus.call(asideOpen);
            }
        }});
    }
});
