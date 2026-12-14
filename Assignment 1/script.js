
// Display the current year dynamically
const footer = document.querySelector("footer p");

if (footer) {
    footer.innerHTML =
        "&copy; " + new Date().getFullYear() +
        " My Portfolio | All Rights Reserved";
}

// Highlight the current page in navigation
const currentPage =
    window.location.pathname.split("/").pop() || "index.html";

const navLinks = document.querySelectorAll("nav a");

navLinks.forEach(function(link) {
    if (link.getAttribute("href") === currentPage) {
        link.classList.add("active-link");
    }
});
