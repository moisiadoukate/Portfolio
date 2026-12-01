function setTheme(theme) {
    document.getElementById('theme-stylesheet').href = theme;
    document.cookie = "selectedTheme=" + theme + "; path=/; max-age=31536000"; // Αποθηκεύουμε για 1 χρόνο
}

function getSavedTheme() {
    let cookies = document.cookie.split(';');
    for (let cookie of cookies) {
        let [name, value] = cookie.trim().split('=');
        if (name === "selectedTheme") {
            return value;
        }
    }
    return "style1.css"; // Default αν δεν υπάρχει cookie
}

document.addEventListener("DOMContentLoaded", function() {
    let savedTheme = getSavedTheme();
    document.getElementById('theme-stylesheet').href = savedTheme;
});
