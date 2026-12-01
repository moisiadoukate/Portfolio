<form method="POST" style="display: flex; flex-direction: column; gap: 10px; max-width: 400px;">
    <label>Τίτλος:</label>
    <input type="text" name="title" value="<?php echo htmlspecialchars($villa['title']); ?>" required>
    
    <label>Τοποθεσία:</label>
    <input type="text" name="location" value="<?php echo htmlspecialchars($villa['location']); ?>" required>
    
    <label>Χωρητικότητα (άτομα):</label>
    <input type="number" name="guests" value="<?php echo $villa['guests']; ?>" required>
    
    <label>Τιμή ανά νύχτα (€):</label>
    <input type="number" step="0.01" name="price_per_night" value="<?php echo $villa['price_per_night']; ?>" required>
    
    <label>Γεωγραφικό Πλάτος:</label>
    <input type="text" name="latitude" value="<?php echo $villa['latitude']; ?>" required>
    
    <label>Γεωγραφικό Μήκος:</label>
    <input type="text" name="longitude" value="<?php echo $villa['longitude']; ?>" required>
    
    <label>Ποιότητα (1-5):</label>
    <input type="number" name="rating" min="1" max="5" value="<?php echo $villa['rating']; ?>" required>
    
    <label>Εξοπλισμός:</label>
    <div style="display: flex; gap: 10px;">
        <label><input type="checkbox" name="amenities[]" value="Πισίνα"> Πισίνα</label>
        <label><input type="checkbox" name="amenities[]" value="Γυμναστήριο"> Γυμναστήριο</label>
        <label><input type="checkbox" name="amenities[]" value="Πάρκινγκ"> Πάρκινγκ</label>
        <label><input type="checkbox" name="amenities[]" value="Σάουνα"> Σάουνα</label>
    </div>
    
    <label>Περιγραφή:</label>
    <textarea name="description" rows="5" style="width: 100%;"><?php echo htmlspecialchars($villa['description']); ?></textarea>
    
    <button type="submit" style="padding: 8px; background-color: #4CAF50; color: white; border: none; cursor: pointer;">Αποθήκευση Αλλαγών</button>
</form>