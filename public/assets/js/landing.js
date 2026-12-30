document.addEventListener("DOMContentLoaded", function () {
    const navbar = document.getElementById("mainNavbar");

    if (!navbar) return;

    navbar.querySelectorAll(".nav-link").forEach(function (link) {
        link.addEventListener("click", function () {
            if (window.innerWidth < 992 && window.bootstrap) {
                const collapse = bootstrap.Collapse.getOrCreateInstance(
                    navbar,
                    { toggle: false }
                );

                collapse.hide();
            }
        });
    });
});