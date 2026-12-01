document.addEventListener("DOMContentLoaded", function () {
    const themeButton = document.querySelector(".theme-switcher");
    const themeLink = document.getElementById("theme-style");

    const themes = ["style_blue.css", "style_pink.css", "style_dark.css"];

    function switchTheme() {
        let currentTheme = themeLink.getAttribute("href");
        let currentIndex = themes.indexOf(currentTheme);
        let newTheme = themes[(currentIndex + 1) % themes.length]; 

        themeLink.setAttribute("href", newTheme);

        document.cookie = `theme=${newTheme}; path=/; max-age=31536000`;
    }

    function loadThemeFromCookie() {
        const cookies = document.cookie.split("; ");
        let theme = "style_blue.css"; 

        cookies.forEach((cookie) => {
            let [name, value] = cookie.split("=");
            if (name === "theme") {
                theme = value;
            }
        });

        themeLink.setAttribute("href", theme);
    }

    loadThemeFromCookie(); 
    themeButton.addEventListener("click", switchTheme);
});
