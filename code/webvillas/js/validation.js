document.querySelector('form').addEventListener('submit', function (e) {
    const title = document.getElementById('title').value;
    const location = document.getElementById('location').value;

    if (title.length < 3) {
        alert('Ο τίτλος πρέπει να έχει τουλάχιστον 3 χαρακτήρες.');
        e.preventDefault();
    }

    if (location.length < 3) {
        alert('Η τοποθεσία πρέπει να έχει τουλάχιστον 3 χαρακτήρες.');
        e.preventDefault();
    }
});
