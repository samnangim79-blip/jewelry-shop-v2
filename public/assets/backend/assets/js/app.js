/* Skodash app.js — minimal stub: handles sidebar toggle and back-to-top. */
(function () {
    document.addEventListener('click', function (e) {
        if (e.target.closest('.mobile-toggle-icon, .toggle-icon')) {
            document.querySelector('.sidebar-wrapper')?.classList.toggle('show');
        }
        if (e.target.closest('.back-to-top')) {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    });

    window.addEventListener('scroll', function () {
        const back = document.querySelector('.back-to-top');
        if (!back) return;
        back.classList.toggle('show', window.scrollY > 200);
    });
})();
