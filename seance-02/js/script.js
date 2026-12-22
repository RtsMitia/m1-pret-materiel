function updateNavbar() {
    const currentPage = window.location.pathname.split("/").pop();
    const navLinks = document.querySelectorAll(".navbar .nav-link");
    navLinks.forEach(link => {
        const href = link.getAttribute("href");
        if (href === currentPage) {
            link.classList.add("active");
            link.setAttribute("aria-current", "page");
            console.log(link);
        } else {
            link.classList.remove("active");
            link.removeAttribute("aria-current");
            console.log("bk");
        }
    });
}

updateNavbar();