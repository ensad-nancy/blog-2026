/* Changer le thème */

function setThemeStylesheet(id, href, media) {
    let link = document.getElementById(id);
    if (!link) {
        link = document.createElement("link");
        link.id = id;
        link.type = "text/css";
        link.rel = "stylesheet";
        document.head.appendChild(link);
    }

    link.href = href;
    link.media = media;
}

changeTheme = () => {
    var theme = document.querySelector('input[name="theme"]:checked').value;
    setThemeStylesheet('theme-style', "themes/article/" + theme + ".css", "screen");
    setThemeStylesheet('print-theme-style', "themes/print/" + theme + ".css", "print");

    // Sauvegarder le thème sélectionné
    localStorage.setItem('selectedTheme', theme);
}

// var themesNumber = document.querySelectorAll('input[name="theme"]').length;
// var randomTheme = Math.floor(Math.random() * themesNumber);

// document.querySelectorAll('input[name="theme"]')[randomTheme].checked = true;
// changeTheme();

window.addEventListener('DOMContentLoaded', () => {
    // Charger le thème sauvegardé au rechargement de la page
    const savedTheme = localStorage.getItem('selectedTheme');
    if (savedTheme) {
        const radio = document.querySelector(`input[name="theme"][value="${savedTheme}"]`);
        if (radio) {
            radio.checked = true;
        }
    }
    if (document.querySelector('input[name="theme"]:checked')) {
        changeTheme();
    }
    // Récupérer les infos de l'article et les assigner à des variables CSS
    var title = document.querySelector("header .title");
    document.querySelector(":root").style.setProperty("--article-title", `"${title.textContent.trim()}"`);
    var author = document.querySelector("header .author");
    document.querySelector(":root").style.setProperty("--article-author", `"${author.textContent.trim()}"`);
    var date = document.querySelector('header .date');
    document.querySelector(":root").style.setProperty("--article-date", `"${date.textContent.trim()}"`);
    var themeLabel = document.querySelector('input[name="theme"]:checked+label');
    document.querySelector(":root").style.setProperty("--article-theme", `"${themeLabel.textContent.trim()}"`);
});