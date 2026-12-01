<form id="styleForm" method="GET" action="set_style.php">
  <label for="styleSelect">🎨 Επιλογή Θέματος:</label>
  <select name="style" id="styleSelect" onchange="this.form.submit()">
    <option value="light">🌞 Ανοιχτό</option>
    <option value="dark">🌙 Σκοτεινό</option>
  </select>
</form>
