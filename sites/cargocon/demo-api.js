/*
 * CargoCon — static demo backend.
 *
 * The real CargoCon runs on a Laravel 9 REST API with MySQL. For the online demo
 * this file intercepts fetch() calls to /api/* and answers them in the browser,
 * following the same rules as the Laravel controllers (roles, ownership checks,
 * offer acceptance, status transitions, ratings, chat, notifications).
 * Data lives in this browser's localStorage and can be reset at any time.
 */
(function () {
  'use strict';

  var DB_KEY = 'cargocon_demo_db_v1';
  var DEMO_PASSWORD = 'demo1234';
  var realFetch = window.fetch.bind(window);

  // ---------- time helpers ----------
  function iso(d) { return d.toISOString().replace(/\.\d{3}Z$/, '.000000Z'); }
  function nowIso() { return iso(new Date()); }
  function daysFromNow(n, hour) {
    var d = new Date(); d.setDate(d.getDate() + n); d.setHours(hour == null ? 10 : hour, 0, 0, 0); return d;
  }
  function dateOnly(n) { return iso(daysFromNow(n)).slice(0, 10); }
  function stamp(n, hour) { return iso(daysFromNow(n, hour)); }
  function dec(v) { return v == null || v === '' ? null : Number(v).toFixed(2); }
  function uuid() {
    return 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (c) {
      var r = Math.random() * 16 | 0; return (c === 'x' ? r : (r & 0x3 | 0x8)).toString(16);
    });
  }

  // ---------- seed data ----------
  function seed() {
    var users = [
      { id: 1, name: 'Γιώργος Παπαδόπουλος', email: 'sender@demo.gr', role: 'sender',
        company_name: 'Θεσσαλικά Τρόφιμα Α.Ε.', tax_number: '099887766', tax_office: 'Α΄ Λάρισας',
        company_address: 'Ηρώων Πολυτεχνείου 45', company_city: 'Λάρισα', phone: '2410555123',
        contact_email: 'info@thessalika-demo.gr', website: 'thessalika-demo.gr', business_type: 'Τρόφιμα & Ποτά',
        license_number: null, vehicle_types: null, vehicle_features: null, created_at: stamp(-120) },
      { id: 2, name: 'Μαρία Κωνσταντίνου', email: 'maria@demo.gr', role: 'sender',
        company_name: 'Δομικά Υλικά Βόλου Ο.Ε.', tax_number: '088776655', tax_office: 'Βόλου',
        company_address: 'Λαρίσης 112', company_city: 'Βόλος', phone: '2421044556',
        contact_email: null, website: null, business_type: 'Κατασκευές',
        license_number: null, vehicle_types: null, vehicle_features: null, created_at: stamp(-90) },
      { id: 3, name: 'Νίκος Αθανασίου', email: 'carrier@demo.gr', role: 'carrier',
        company_name: null, tax_number: null, tax_office: null, company_address: null, company_city: null,
        phone: '6944123456', contact_email: null, website: null, business_type: null,
        license_number: 'ΛΡΑ-45821', vehicle_types: 'Φορτηγό, Νταλίκα', vehicle_features: 'Κλειστό, Ψυγείο, Υδραυλική Πόρτα',
        created_at: stamp(-150) },
      { id: 4, name: 'Κώστας Ιωάννου', email: 'kostas@demo.gr', role: 'carrier',
        company_name: null, tax_number: null, tax_office: null, company_address: null, company_city: null,
        phone: '6977345678', contact_email: null, website: null, business_type: null,
        license_number: 'ΘΕΣ-30214', vehicle_types: 'Βαν, Φορτηγό', vehicle_features: 'Κλειστό',
        created_at: stamp(-100) },
      { id: 5, name: 'Ελένη Δημητρίου', email: 'eleni@demo.gr', role: 'carrier',
        company_name: null, tax_number: null, tax_office: null, company_address: null, company_city: null,
        phone: '6988567890', contact_email: null, website: null, business_type: null,
        license_number: 'ΑΘΗ-77120', vehicle_types: 'Νταλίκα, Πλατφόρμα', vehicle_features: 'Μουσαμάς, Γερανός',
        created_at: stamp(-200) }
    ].map(function (u) {
      u.password = DEMO_PASSWORD; u.email_verified_at = null; u.updated_at = u.created_at; return u;
    });

    function sh(id, sender, title, desc, from, to, kg, m3, pickup, status, extra, created) {
      var s = { id: id, sender_id: sender, title: title, description: desc, origin_city: from, destination_city: to,
        weight_kg: dec(kg), volume_m3: dec(m3), pickup_date: dateOnly(pickup), status: status,
        pallets: null, length_m: null, width_m: null, height_m: null, special_truck: 0, truck_type: null,
        created_at: stamp(created), updated_at: stamp(created) };
      Object.keys(extra || {}).forEach(function (k) { s[k] = extra[k]; });
      return s;
    }
    var shipments = [
      sh(1, 1, 'Φρέσκα ροδάκινα σε παλέτες', 'Φρέσκα φρούτα, χρειάζεται ψυγείο 2–4°C. Φόρτωση με κλαρκ στην αποθήκη μας.',
        'Λάρισα', 'Αθήνα', 4800, 22, 3, 'open', { pallets: 12, special_truck: 1, truck_type: 'Ψυγείο' }, -2),
      sh(2, 1, 'Ελαιόλαδο σε δοχεία 17 lt', '240 δοχεία σε 8 παλέτες, προσεκτική μεταφορά.',
        'Λάρισα', 'Θεσσαλονίκη', 3900, 9, 5, 'open', { pallets: 8, truck_type: 'Κλειστό' }, -1),
      sh(3, 1, 'Αλεύρι σε σάκους 25 kg', 'Σακιά σε παλέτες με φιλμ.',
        'Λάρισα', 'Πάτρα', 7200, 14, 2, 'assigned', { pallets: 16 }, -6),
      sh(4, 1, 'Εμφιαλωμένο νερό', 'Παράδοση σε κεντρική αποθήκη σούπερ μάρκετ.',
        'Λάρισα', 'Ιωάννινα', 9500, 18, -1, 'in_transit', { pallets: 20 }, -8),
      sh(5, 1, 'Τυριά και γαλακτοκομικά', 'Ψυχόμενο φορτίο.',
        'Λάρισα', 'Κοζάνη', 2100, 6, -14, 'delivered', { pallets: 5, special_truck: 1, truck_type: 'Ψυγείο' }, -20),
      sh(6, 1, 'Συσκευασμένα όσπρια', null,
        'Λάρισα', 'Καλαμάτα', 3300, 8, -6, 'delivered', { pallets: 7 }, -12),
      sh(7, 2, 'Πλακάκια δαπέδου', 'Βαριά παλέτες, απαιτείται υδραυλική πόρτα.',
        'Βόλος', 'Θεσσαλονίκη', 6400, 10, 4, 'open', { pallets: 10, special_truck: 1, truck_type: 'Υδραυλική Πόρτα' }, -1),
      sh(8, 2, 'Σίδερα οπλισμού', 'Μήκος 12 m, φόρτωση με γερανό.',
        'Βόλος', 'Ηράκλειο', 18000, null, 7, 'open', { length_m: 12, width_m: 2.4, height_m: 1.2, special_truck: 1, truck_type: 'Πλατφόρμα, Γερανός' }, 0),
      sh(9, 2, 'Τσιμέντο σε σάκους', null,
        'Βόλος', 'Λαμία', 8000, 12, -20, 'delivered', { pallets: 16 }, -25)
    ];

    function of(id, shipment, carrier, price, status, vtype, plate, phone, avail, notes, created) {
      return { id: id, shipment_id: shipment, carrier_id: carrier, price: dec(price), notes: notes, status: status,
        vehicle_type: vtype, vehicle_plate: plate, phone: phone, availability: iso(daysFromNow(avail, 0)).replace(/T.*/, 'T00:00:00.000000Z'),
        created_at: stamp(created), updated_at: stamp(created) };
    }
    var offers = [
      of(1, 1, 4, 620, 'pending', 'Φορτηγό', 'ΘΕΧ-2231', '6977345678', 3, 'Διαθέτω ψυγείο, παράδοση αυθημερόν.', -1),
      of(2, 1, 5, 580, 'pending', 'Νταλίκα', 'ΙΑΖ-9087', '6988567890', 3, null, -1),
      of(3, 1, 3, 595, 'pending', 'Νταλίκα', 'ΡΙΑ-4512', '6944123456', 3, 'Ψυγείο με καταγραφή θερμοκρασίας.', 0),
      of(4, 2, 4, 410, 'pending', 'Φορτηγό', 'ΘΕΧ-2231', '6977345678', 5, null, 0),
      of(5, 3, 3, 760, 'accepted', 'Νταλίκα', 'ΡΙΑ-4512', '6944123456', 2, null, -5),
      of(6, 3, 5, 820, 'rejected', 'Νταλίκα', 'ΙΑΖ-9087', '6988567890', 2, null, -5),
      of(7, 4, 4, 690, 'accepted', 'Φορτηγό', 'ΘΕΧ-2231', '6977345678', -1, null, -7),
      of(8, 4, 3, 720, 'rejected', 'Φορτηγό', 'ΡΙΑ-4512', '6944123456', -1, null, -7),
      of(9, 5, 3, 380, 'accepted', 'Φορτηγό', 'ΡΙΑ-4512', '6944123456', -14, null, -19),
      of(10, 6, 5, 640, 'accepted', 'Νταλίκα', 'ΙΑΖ-9087', '6988567890', -6, null, -11),
      of(11, 9, 3, 450, 'accepted', 'Νταλίκα', 'ΡΙΑ-4512', '6944123456', -20, null, -24)
    ];

    var ratings = [
      { id: 1, shipment_id: 5, carrier_id: 3, sender_id: 1, stars: 5, comment: 'Άψογη συνεργασία, σωστή θερμοκρασία σε όλη τη διαδρομή.', created_at: stamp(-13), updated_at: stamp(-13) },
      { id: 2, shipment_id: 9, carrier_id: 3, sender_id: 2, stars: 4, comment: 'Συνεπής στην ώρα.', created_at: stamp(-19), updated_at: stamp(-19) }
    ];

    var messages = [
      { id: 1, shipment_id: 3, sender_id: 1, receiver_id: 3, body: 'Καλησπέρα! Η φόρτωση μπορεί να γίνει από τις 8:00 στην αποθήκη μας.', read_at: stamp(-4, 12), created_at: stamp(-4, 11), updated_at: stamp(-4, 11) },
      { id: 2, shipment_id: 3, sender_id: 3, receiver_id: 1, body: 'Τέλεια, θα είμαι εκεί 8:15. Υπάρχει ράμπα φόρτωσης;', read_at: stamp(-4, 13), created_at: stamp(-4, 12), updated_at: stamp(-4, 12) },
      { id: 3, shipment_id: 3, sender_id: 1, receiver_id: 3, body: 'Ναι, ράμπα 2. Θα σας περιμένει ο κ. Στέργιος.', read_at: null, created_at: stamp(-1, 9), updated_at: stamp(-1, 9) }
    ];

    function nt(userId, data, readDays, createdDays) {
      return { id: uuid(), notifiable_id: userId, data: data, read_at: readDays == null ? null : stamp(readDays), created_at: stamp(createdDays, 11) };
    }
    var notifications = [
      nt(1, { type: 'offer_received', message: 'Νέα προσφορά από Νίκος Αθανασίου για «Φρέσκα ροδάκινα σε παλέτες» — 595.00€', shipment_id: 1, shipment_title: 'Φρέσκα ροδάκινα σε παλέτες' }, null, 0),
      nt(1, { type: 'offer_received', message: 'Νέα προσφορά από Ελένη Δημητρίου για «Φρέσκα ροδάκινα σε παλέτες» — 580.00€', shipment_id: 1, shipment_title: 'Φρέσκα ροδάκινα σε παλέτες' }, null, -1),
      nt(1, { type: 'shipment_status', message: 'Η αποστολή «Εμφιαλωμένο νερό» είναι τώρα σε μεταφορά.', shipment_id: 4, shipment_title: 'Εμφιαλωμένο νερό', status: 'in_transit' }, -1, -1),
      nt(1, { type: 'shipment_status', message: 'Η αποστολή «Συσκευασμένα όσπρια» είναι τώρα παραδόθηκε.', shipment_id: 6, shipment_title: 'Συσκευασμένα όσπρια', status: 'delivered' }, -5, -6),
      nt(3, { type: 'offer_accepted', message: 'Η προσφορά σου έγινε αποδεκτή για «Αλεύρι σε σάκους 25 kg»!', shipment_id: 3, shipment_title: 'Αλεύρι σε σάκους 25 kg' }, null, -5),
      nt(3, { type: 'offer_rejected', message: 'Η προσφορά σου απορρίφθηκε για «Εμφιαλωμένο νερό».', shipment_id: 4, shipment_title: 'Εμφιαλωμένο νερό' }, -6, -7),
      nt(3, { type: 'new_rating', message: 'Έλαβες αξιολόγηση 5★ από Γιώργος Παπαδόπουλος για «Τυριά και γαλακτοκομικά».', shipment_id: 5, shipment_title: 'Τυριά και γαλακτοκομικά', stars: 5 }, -12, -13)
    ];

    return { users: users, shipments: shipments, offers: offers, ratings: ratings, messages: messages,
      notifications: notifications, resets: [], tokens: {} };
  }

  // ---------- storage ----------
  var db;
  function load() {
    try { db = JSON.parse(localStorage.getItem(DB_KEY)); } catch (e) { db = null; }
    if (!db || !db.users) { db = seed(); save(); }
  }
  function save() { try { localStorage.setItem(DB_KEY, JSON.stringify(db)); } catch (e) { /* storage unavailable: keep in memory */ } }
  function nextId(table) { return db[table].reduce(function (m, r) { return Math.max(m, r.id); }, 0) + 1; }
  function find(table, id) { id = Number(id); return db[table].filter(function (r) { return r.id === id; })[0]; }
  load();

  // ---------- serializers (match Laravel JSON output) ----------
  function pick(o, keys) { var r = {}; keys.forEach(function (k) { r[k] = o[k]; }); return r; }
  function userJson(u) { var r = Object.assign({}, u); delete r.password; return r; }
  function shipmentJson(s) { return Object.assign({}, s); }
  function offerJson(o) { return Object.assign({}, o); }
  function withSender(s) { var r = shipmentJson(s); r.sender = userJson(find('users', s.sender_id)); return r; }
  function offersOf(shipmentId) { return db.offers.filter(function (o) { return o.shipment_id === Number(shipmentId); }); }

  function notify(userId, data) {
    db.notifications.push({ id: uuid(), notifiable_id: userId, data: data, read_at: null, created_at: nowIso() });
  }

  // ---------- http helpers ----------
  function json(body, status) {
    return new Response(JSON.stringify(body), { status: status || 200, headers: { 'Content-Type': 'application/json' } });
  }
  function validationError(errors, message) {
    var first = Object.keys(errors)[0];
    var msg = message || errors[first][0];
    var extra = Object.keys(errors).length - 1;
    if (!message && extra > 0) msg += ' (and ' + extra + ' more error' + (extra > 1 ? 's' : '') + ')';
    return json({ message: msg, errors: errors }, 422);
  }
  function label(f) { return f.replace(/_/g, ' '); }
  function empty(v) { return v === undefined || v === null || (typeof v === 'string' && v.trim() === ''); }
  function isNum(v) { return !empty(v) && !isNaN(Number(v)); }
  function isEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(v)); }
  function isDate(v) { return !empty(v) && !isNaN(Date.parse(v)); }

  // rules: { field: 'required|email|min:8|numeric|date|integer|nullable|sometimes|in:a,b' }
  function validate(body, rules) {
    var errors = {};
    Object.keys(rules).forEach(function (f) {
      var parts = rules[f].split('|'), v = body[f];
      function add(m) { (errors[f] = errors[f] || []).push(m); }
      if (parts.indexOf('sometimes') !== -1 && !(f in body)) return;
      if (empty(v)) { if (parts.indexOf('required') !== -1) add('The ' + label(f) + ' field is required.'); return; }
      parts.forEach(function (p) {
        var arg = p.split(':')[1];
        if (p === 'email' && !isEmail(v)) add('The ' + label(f) + ' must be a valid email address.');
        if (p === 'numeric' && !isNum(v)) add('The ' + label(f) + ' must be a number.');
        if (p === 'integer' && !/^-?\d+$/.test(String(v))) add('The ' + label(f) + ' must be an integer.');
        if (p === 'date' && !isDate(v)) add('The ' + label(f) + ' is not a valid date.');
        if (p.indexOf('min:') === 0) {
          if (parts.indexOf('numeric') !== -1 || parts.indexOf('integer') !== -1) { if (Number(v) < Number(arg)) add('The ' + label(f) + ' must be at least ' + arg + '.'); }
          else if (String(v).length < Number(arg)) add('The ' + label(f) + ' must be at least ' + arg + ' characters.');
        }
        if (p.indexOf('max:') === 0 && parts.indexOf('numeric') === -1 && parts.indexOf('integer') === -1 && String(v).length > Number(arg))
          add('The ' + label(f) + ' must not be greater than ' + arg + ' characters.');
        if (p.indexOf('in:') === 0 && arg.split(',').indexOf(String(v)) === -1) add('The selected ' + label(f) + ' is invalid.');
      });
    });
    return Object.keys(errors).length ? errors : null;
  }

  // ---------- routes ----------
  var routes = [];
  function route(method, pattern, auth, handler) {
    var keys = [];
    var re = new RegExp('^' + pattern.replace(/\{(\w+)\}/g, function (_, k) { keys.push(k); return '([^/]+)'; }) + '$');
    routes.push({ method: method, re: re, keys: keys, auth: auth, handler: handler });
  }

  // Auth
  route('POST', '/register', false, function (req) {
    var b = req.body;
    var rules = { name: 'required|string|max:255', email: 'required|email', password: 'required|min:8', role: 'required|in:sender,carrier' };
    if (b.role === 'sender') Object.assign(rules, { company_name: 'required|max:255', tax_number: 'required|max:20', tax_office: 'required|max:100',
      company_address: 'required|max:255', company_city: 'required|max:100', phone: 'required|max:20', contact_email: 'nullable|email' });
    if (b.role === 'carrier') Object.assign(rules, { phone: 'required|max:20', license_number: 'required|max:50', vehicle_types: 'required|max:255' });
    var errors = validate(b, rules) || {};
    if (!errors.email && db.users.some(function (u) { return u.email.toLowerCase() === String(b.email).toLowerCase(); }))
      errors.email = ['The email has already been taken.'];
    if (Object.keys(errors).length) return validationError(errors, 'Validation error');
    var fields = ['name', 'email', 'role', 'company_name', 'tax_number', 'tax_office', 'company_address', 'company_city', 'phone',
      'contact_email', 'website', 'business_type', 'license_number', 'vehicle_types', 'vehicle_features'];
    var u = { id: nextId('users'), password: b.password, email_verified_at: null, created_at: nowIso(), updated_at: nowIso() };
    fields.forEach(function (f) { u[f] = b[f] == null ? null : b[f]; });
    db.users.push(u);
    return json({ message: 'Registration successful', user: userJson(u), token: issueToken(u) }, 201);
  });

  route('POST', '/login', false, function (req) {
    var errors = validate(req.body, { email: 'required|email', password: 'required' });
    if (errors) return validationError(errors);
    var u = db.users.filter(function (x) { return x.email.toLowerCase() === String(req.body.email).toLowerCase(); })[0];
    if (!u || u.password !== req.body.password) return json({ message: 'Invalid credentials' }, 401);
    return json({ message: 'Login successful', user: userJson(u), token: issueToken(u) });
  });

  route('POST', '/forgot-password', false, function (req) {
    var errors = validate(req.body, { email: 'required|email' });
    if (!errors && !db.users.some(function (u) { return u.email === req.body.email; })) errors = { email: ['The selected email is invalid.'] };
    if (errors) return validationError(errors);
    var token = Array.from({ length: 64 }, function () { return 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'[Math.random() * 62 | 0]; }).join('');
    db.resets = db.resets.filter(function (r) { return r.email !== req.body.email; });
    db.resets.push({ email: req.body.email, token: token, created_at: Date.now() });
    return json({ message: 'Το token επαναφοράς δημιουργήθηκε.', token: token, email: req.body.email });
  });

  route('POST', '/reset-password', false, function (req) {
    var b = req.body;
    var errors = validate(b, { email: 'required|email', token: 'required', password: 'required|min:8' });
    if (errors) return validationError(errors);
    var r = db.resets.filter(function (x) { return x.email === b.email; })[0];
    if (!r || r.token !== b.token) return json({ message: 'Μη έγκυρο token επαναφοράς.' }, 400);
    if (Date.now() - r.created_at > 24 * 3600 * 1000) {
      db.resets = db.resets.filter(function (x) { return x.email !== b.email; });
      return json({ message: 'Το token έχει λήξει. Ζητήστε νέο.' }, 400);
    }
    db.users.forEach(function (u) { if (u.email === b.email) u.password = b.password; });
    db.resets = db.resets.filter(function (x) { return x.email !== b.email; });
    return json({ message: 'Ο κωδικός ενημερώθηκε επιτυχώς.' });
  });

  route('POST', '/logout', true, function (req) {
    delete db.tokens[req.token];
    return json({ message: 'Logged out successfully' });
  });

  // Shipments
  var shipmentRules = {
    title: 'required|max:255', description: 'nullable', origin_city: 'required', destination_city: 'required',
    weight_kg: 'required|numeric|min:0', volume_m3: 'nullable|numeric|min:0', pickup_date: 'required|date',
    pallets: 'nullable|integer|min:0', length_m: 'nullable|numeric|min:0', width_m: 'nullable|numeric|min:0',
    height_m: 'nullable|numeric|min:0', truck_type: 'nullable|max:100'
  };
  var shipmentFields = ['title', 'description', 'origin_city', 'destination_city', 'weight_kg', 'volume_m3', 'pickup_date',
    'pallets', 'length_m', 'width_m', 'height_m', 'special_truck', 'truck_type'];
  function normalizeShipmentField(f, v) {
    if (['weight_kg', 'volume_m3', 'length_m', 'width_m', 'height_m'].indexOf(f) !== -1) return dec(v);
    if (f === 'pallets') return empty(v) ? null : parseInt(v, 10);
    if (f === 'special_truck') return v ? 1 : 0;
    if (f === 'pickup_date') return String(v).slice(0, 10);
    return v === undefined ? null : v;
  }

  route('GET', '/shipments', true, function (req) {
    var me = req.user;
    if (me.role === 'sender') {
      var rated = db.ratings.filter(function (r) { return r.sender_id === me.id; }).map(function (r) { return r.shipment_id; });
      return json(db.shipments.filter(function (s) { return s.sender_id === me.id; }).map(function (s) {
        var r = withSender(s); r.has_rated = rated.indexOf(s.id) !== -1; return r;
      }));
    }
    return json(db.shipments.filter(function (s) { return s.status === 'open' && s.sender_id !== me.id; }).map(withSender));
  });

  route('POST', '/shipments', true, function (req) {
    var errors = validate(req.body, shipmentRules);
    if (errors) return validationError(errors);
    var s = { id: nextId('shipments'), sender_id: req.user.id, status: 'open', created_at: nowIso(), updated_at: nowIso() };
    shipmentFields.forEach(function (f) { s[f] = normalizeShipmentField(f, req.body[f]); });
    db.shipments.push(s);
    return json({ message: 'Shipment created successfully', shipment: shipmentJson(s) }, 201);
  });

  route('GET', '/shipments/{id}', true, function (req) {
    var s = find('shipments', req.params.id);
    if (!s) return json({ message: 'Shipment not found' }, 404);
    var r = withSender(s);
    var list = offersOf(s.id);
    // Carriers see only their own offer, not competitors' prices
    if (req.user.id !== s.sender_id) list = list.filter(function (o) { return o.carrier_id === req.user.id; });
    r.offers = list.map(function (o) { var x = offerJson(o); x.carrier = userJson(find('users', o.carrier_id)); return x; });
    return json(r);
  });

  route('PUT', '/shipments/{id}', true, function (req) {
    var s = find('shipments', req.params.id);
    if (!s) return json({ message: 'Shipment not found' }, 404);
    if (s.sender_id !== req.user.id) return json({ message: 'Unauthorized' }, 403);
    if (s.status !== 'open') return json({ message: 'Δεν μπορείς να επεξεργαστείς αγγελία που βρίσκεται ήδη σε εξέλιξη.' }, 400);
    var rules = {};
    Object.keys(shipmentRules).forEach(function (k) { rules[k] = 'sometimes|' + shipmentRules[k]; });
    var errors = validate(req.body, rules);
    if (errors) return validationError(errors);
    shipmentFields.forEach(function (f) { if (f in req.body) s[f] = normalizeShipmentField(f, req.body[f]); });
    s.updated_at = nowIso();
    return json({ message: 'Shipment updated successfully', shipment: shipmentJson(s) });
  });

  route('DELETE', '/shipments/{id}', true, function (req) {
    var s = find('shipments', req.params.id);
    if (!s) return json({ message: 'Shipment not found' }, 404);
    if (s.sender_id !== req.user.id) return json({ message: 'Unauthorized' }, 403);
    if (s.status !== 'open') return json({ message: 'Δεν μπορείς να διαγράψεις αγγελία που βρίσκεται ήδη σε εξέλιξη.' }, 400);
    db.shipments = db.shipments.filter(function (x) { return x.id !== s.id; });
    db.offers = db.offers.filter(function (o) { return o.shipment_id !== s.id; });
    db.messages = db.messages.filter(function (m) { return m.shipment_id !== s.id; });
    return json({ message: 'Shipment deleted successfully' });
  });

  route('GET', '/carrier/active-shipments', true, function (req) {
    var me = req.user.id;
    return json(db.shipments.filter(function (s) {
      return (s.status === 'assigned' || s.status === 'in_transit') &&
        offersOf(s.id).some(function (o) { return o.carrier_id === me && o.status === 'accepted'; });
    }).map(function (s) {
      var r = withSender(s);
      r.offers = offersOf(s.id).filter(function (o) { return o.carrier_id === me && o.status === 'accepted'; }).map(offerJson);
      return r;
    }));
  });

  route('PUT', '/shipments/{id}/status', true, function (req) {
    var s = find('shipments', req.params.id);
    if (!s) return json({ message: 'Shipment not found' }, 404);
    if (!offersOf(s.id).some(function (o) { return o.carrier_id === req.user.id && o.status === 'accepted'; }))
      return json({ message: 'Unauthorized' }, 403);
    var errors = validate(req.body, { status: 'required|in:in_transit,delivered' });
    if (errors) return validationError(errors);
    var transitions = { assigned: 'in_transit', in_transit: 'delivered' };
    if (transitions[s.status] !== req.body.status) return json({ message: 'Μη έγκυρη αλλαγή κατάστασης.' }, 400);
    s.status = req.body.status; s.updated_at = nowIso();
    var labels = { in_transit: 'σε μεταφορά', delivered: 'παραδόθηκε' };
    notify(s.sender_id, { type: 'shipment_status', message: 'Η αποστολή «' + s.title + '» είναι τώρα ' + labels[s.status] + '.',
      shipment_id: s.id, shipment_title: s.title, status: s.status });
    return json({ message: 'Κατάσταση ενημερώθηκε.', shipment: shipmentJson(s) });
  });

  // Offers
  route('POST', '/shipments/{id}/offers', true, function (req) {
    var s = find('shipments', req.params.id);
    if (!s) return json({ message: 'Shipment not found' }, 404);
    if (s.status !== 'open') return json({ message: 'Η αγγελία δεν δέχεται πλέον προσφορές.' }, 400);
    if (offersOf(s.id).some(function (o) { return o.carrier_id === req.user.id; }))
      return json({ message: 'Έχεις ήδη κάνει προσφορά για αυτή την αγγελία.' }, 400);
    var b = req.body;
    var errors = validate(b, { price: 'required|numeric|min:0', notes: 'nullable', vehicle_type: 'required',
      vehicle_plate: 'required', phone: 'required', availability: 'required|date' });
    if (errors) return validationError(errors);
    var o = { id: nextId('offers'), shipment_id: s.id, carrier_id: req.user.id, price: dec(b.price), notes: b.notes || null,
      status: 'pending', vehicle_type: b.vehicle_type, vehicle_plate: b.vehicle_plate, phone: b.phone,
      availability: String(b.availability).slice(0, 10) + 'T00:00:00.000000Z', created_at: nowIso(), updated_at: nowIso() };
    db.offers.push(o);
    notify(s.sender_id, { type: 'offer_received', message: 'Νέα προσφορά από ' + req.user.name + ' για «' + s.title + '» — ' + o.price + '€',
      shipment_id: s.id, shipment_title: s.title });
    return json({ message: 'Offer created successfully', offer: offerJson(o) }, 201);
  });

  function offerAction(req, accept) {
    var o = find('offers', req.params.id);
    if (!o) return json({ message: 'Offer not found' }, 404);
    var s = find('shipments', o.shipment_id);
    if (s.sender_id !== req.user.id) return json({ message: 'Unauthorized' }, 403);
    o.status = accept ? 'accepted' : 'rejected'; o.updated_at = nowIso();
    if (accept) {
      s.status = 'assigned'; s.updated_at = nowIso();
      // Reject all other pending offers for this shipment
      offersOf(s.id).forEach(function (x) { if (x.id !== o.id && x.status === 'pending') { x.status = 'rejected'; x.updated_at = nowIso(); } });
      notify(o.carrier_id, { type: 'offer_accepted', message: 'Η προσφορά σου έγινε αποδεκτή για «' + s.title + '»!', shipment_id: s.id, shipment_title: s.title });
    } else {
      notify(o.carrier_id, { type: 'offer_rejected', message: 'Η προσφορά σου απορρίφθηκε για «' + s.title + '».', shipment_id: s.id, shipment_title: s.title });
    }
    var r = offerJson(o); r.shipment = shipmentJson(s);
    return json({ message: accept ? 'Offer accepted successfully' : 'Offer rejected successfully', offer: r });
  }
  route('PUT', '/offers/{id}/accept', true, function (req) { return offerAction(req, true); });
  route('PUT', '/offers/{id}/reject', true, function (req) { return offerAction(req, false); });

  route('GET', '/carrier/offers', true, function (req) {
    return json(db.offers.filter(function (o) { return o.carrier_id === req.user.id; })
      .sort(function (a, b) { return a.created_at < b.created_at ? 1 : -1; })
      .map(function (o) {
        var r = offerJson(o), s = find('shipments', o.shipment_id);
        r.shipment = s ? pick(s, ['id', 'title', 'origin_city', 'destination_city', 'weight_kg', 'pickup_date', 'status']) : null;
        return r;
      }));
  });

  // Ratings
  route('POST', '/shipments/{id}/rate', true, function (req) {
    var s = find('shipments', req.params.id);
    if (!s) return json({ message: 'Shipment not found' }, 404);
    if (s.sender_id !== req.user.id) return json({ message: 'Unauthorized' }, 403);
    if (s.status !== 'delivered') return json({ message: 'Η αγγελία δεν έχει παραδοθεί ακόμα.' }, 400);
    var acc = offersOf(s.id).filter(function (o) { return o.status === 'accepted'; })[0];
    if (!acc) return json({ message: 'Δεν βρέθηκε αποδεκτή προσφορά.' }, 400);
    if (db.ratings.some(function (r) { return r.shipment_id === s.id && r.sender_id === req.user.id; }))
      return json({ message: 'Έχεις ήδη αξιολογήσει αυτή τη μεταφορά.' }, 400);
    var errors = validate(req.body, { stars: 'required|integer|min:1', comment: 'nullable|max:500' });
    if (!errors && Number(req.body.stars) > 5) errors = { stars: ['The stars must not be greater than 5.'] };
    if (errors) return validationError(errors);
    var r = { id: nextId('ratings'), shipment_id: s.id, carrier_id: acc.carrier_id, sender_id: req.user.id,
      stars: Number(req.body.stars), comment: req.body.comment || null, created_at: nowIso(), updated_at: nowIso() };
    db.ratings.push(r);
    notify(acc.carrier_id, { type: 'new_rating', message: 'Έλαβες αξιολόγηση ' + r.stars + '★ από ' + req.user.name + ' για «' + s.title + '».',
      shipment_id: s.id, shipment_title: s.title, stars: r.stars });
    return json({ message: 'Αξιολόγηση καταχωρήθηκε επιτυχώς.', rating: r }, 201);
  });

  function ratingsOf(carrierId) {
    return db.ratings.filter(function (r) { return r.carrier_id === Number(carrierId); });
  }
  function avg(list) { return list.length ? Math.round(list.reduce(function (a, r) { return a + r.stars; }, 0) / list.length * 10) / 10 : 0; }

  route('GET', '/carriers/{id}/ratings', true, function (req) {
    var list = ratingsOf(req.params.id).sort(function (a, b) { return a.created_at < b.created_at ? 1 : -1; });
    return json({ average: avg(list), count: list.length, ratings: list.map(function (r) {
      var x = Object.assign({}, r);
      x.sender = userJson(find('users', r.sender_id));
      var s = find('shipments', r.shipment_id); x.shipment = s ? shipmentJson(s) : null;
      return x;
    }) });
  });

  // Profile
  route('GET', '/profile', true, function (req) { return json(userJson(req.user)); });

  route('PUT', '/profile', true, function (req) {
    var u = req.user;
    var rules = { name: 'sometimes|max:255', phone: 'sometimes|max:20' };
    if (u.role === 'sender') Object.assign(rules, { company_name: 'sometimes|max:255', tax_number: 'sometimes|max:20', tax_office: 'sometimes|max:100',
      company_address: 'sometimes|max:255', company_city: 'sometimes|max:100', contact_email: 'sometimes|nullable|email',
      website: 'sometimes|nullable|max:255', business_type: 'sometimes|nullable|max:100' });
    if (u.role === 'carrier') Object.assign(rules, { license_number: 'sometimes|max:50', vehicle_types: 'sometimes|max:255' });
    var errors = validate(req.body, rules);
    if (errors) return validationError(errors);
    Object.keys(rules).forEach(function (k) { if (k in req.body) u[k] = req.body[k]; });
    u.updated_at = nowIso();
    return json({ message: 'Το προφίλ ενημερώθηκε επιτυχώς.', user: userJson(u) });
  });

  route('PUT', '/profile/password', true, function (req) {
    var b = req.body;
    var errors = validate(b, { current_password: 'required', new_password: 'required|min:8' });
    if (!errors && b.new_password === b.current_password) errors = { new_password: ['The new password and current password must be different.'] };
    if (errors) return validationError(errors);
    if (req.user.password !== b.current_password) return json({ message: 'Ο τρέχων κωδικός είναι λάθος.' }, 422);
    req.user.password = b.new_password;
    return json({ message: 'Ο κωδικός άλλαξε επιτυχώς.' });
  });

  route('GET', '/carriers/{id}/profile', true, function (req) {
    var c = find('users', req.params.id);
    if (!c || c.role !== 'carrier') return json({ message: 'Not found' }, 404);
    var r = pick(c, ['id', 'name', 'role', 'company_name', 'phone', 'vehicle_types', 'license_number', 'created_at']);
    var list = ratingsOf(c.id);
    r.rating_avg = avg(list);
    r.rating_count = list.length;
    r.ratings = list.map(function (x) {
      var y = Object.assign({}, x);
      y.sender = pick(find('users', x.sender_id), ['id', 'name']);
      var s = find('shipments', x.shipment_id); y.shipment = s ? pick(s, ['id', 'title']) : null;
      return y;
    });
    r.completed_count = db.shipments.filter(function (s) {
      return s.status === 'delivered' && offersOf(s.id).some(function (o) { return o.carrier_id === c.id && o.status === 'accepted'; });
    }).length;
    return json(r);
  });

  // Messages
  function chatAccess(req) {
    var s = find('shipments', req.params.id);
    if (!s) return { error: json({ message: 'Not found' }, 404) };
    var acc = offersOf(s.id).filter(function (o) { return o.status === 'accepted'; })[0];
    var isSender = s.sender_id === req.user.id, isCarrier = !!acc && acc.carrier_id === req.user.id;
    if (!isSender && !isCarrier) return { error: json({ message: 'Unauthorized' }, 403) };
    return { s: s, acc: acc, isSender: isSender };
  }
  function messageJson(m) { var r = Object.assign({}, m); r.sender = pick(find('users', m.sender_id), ['id', 'name', 'role']); return r; }

  route('GET', '/shipments/{id}/messages', true, function (req) {
    var a = chatAccess(req); if (a.error) return a.error;
    db.messages.forEach(function (m) { if (m.shipment_id === a.s.id && m.receiver_id === req.user.id && !m.read_at) m.read_at = nowIso(); });
    return json(db.messages.filter(function (m) { return m.shipment_id === a.s.id; })
      .sort(function (x, y) { return x.created_at < y.created_at ? -1 : 1; }).map(messageJson));
  });

  route('POST', '/shipments/{id}/messages', true, function (req) {
    var a = chatAccess(req); if (a.error) return a.error;
    if (a.isSender && !a.acc) return json({ message: 'Unauthorized' }, 403);
    var errors = validate(req.body, { body: 'required|max:1000' });
    if (errors) return validationError(errors);
    var m = { id: nextId('messages'), shipment_id: a.s.id, sender_id: req.user.id,
      receiver_id: a.isSender ? a.acc.carrier_id : a.s.sender_id, body: req.body.body, read_at: null,
      created_at: nowIso(), updated_at: nowIso() };
    db.messages.push(m);
    return json(messageJson(m), 201);
  });

  route('GET', '/messages/unread', true, function (req) {
    return json({ unread: db.messages.filter(function (m) { return m.receiver_id === req.user.id && !m.read_at; }).length });
  });

  // Notifications
  route('GET', '/notifications', true, function (req) {
    var mine = db.notifications.filter(function (n) { return n.notifiable_id === req.user.id; })
      .sort(function (a, b) { return a.created_at < b.created_at ? 1 : -1; });
    return json({
      notifications: mine.slice(0, 30).map(function (n) { return { id: n.id, data: n.data, read_at: n.read_at, created_at: n.created_at }; }),
      unread_count: mine.filter(function (n) { return !n.read_at; }).length
    });
  });
  route('POST', '/notifications/read-all', true, function (req) {
    db.notifications.forEach(function (n) { if (n.notifiable_id === req.user.id && !n.read_at) n.read_at = nowIso(); });
    return json({ message: 'ok' });
  });
  route('POST', '/notifications/{id}/read', true, function (req) {
    db.notifications.forEach(function (n) { if (n.notifiable_id === req.user.id && n.id === req.params.id && !n.read_at) n.read_at = nowIso(); });
    return json({ message: 'ok' });
  });

  // ---------- tokens ----------
  function issueToken(u) {
    var t = u.id + '|demo' + Math.random().toString(36).slice(2) + Math.random().toString(36).slice(2);
    db.tokens[t] = u.id;
    return t;
  }

  // ---------- fetch interception ----------
  function readBody(init) {
    if (!init || init.body == null) return {};
    if (typeof init.body === 'string') { try { return JSON.parse(init.body) || {}; } catch (e) { return {}; } }
    if (init.body instanceof FormData) { var o = {}; init.body.forEach(function (v, k) { o[k] = v; }); return o; }
    return {};
  }
  function header(init, name) {
    var h = init && init.headers; if (!h) return null;
    if (h instanceof Headers) return h.get(name);
    var key = Object.keys(h).filter(function (k) { return k.toLowerCase() === name.toLowerCase(); })[0];
    return key ? h[key] : null;
  }

  function handle(path, init) {
    load(); // pick up changes made in other tabs
    var method = ((init && init.method) || 'GET').toUpperCase();
    var candidates = routes.filter(function (r) { return r.re.test(path); });
    if (!candidates.length) return json({ message: 'The route api' + path + ' could not be found.' }, 404);
    var r = candidates.filter(function (x) { return x.method === method; })[0];
    if (!r) return json({ message: 'The ' + method + ' method is not supported for this route.' }, 405);
    var req = { body: readBody(init), params: {} };
    var m = path.match(r.re);
    r.keys.forEach(function (k, i) { req.params[k] = decodeURIComponent(m[i + 1]); });
    if (r.auth) {
      var auth = header(init, 'Authorization') || '';
      var token = auth.replace(/^Bearer\s+/i, '');
      var uid = db.tokens[token];
      req.user = uid && find('users', uid);
      if (!req.user) return json({ message: 'Unauthenticated.' }, 401);
      req.token = token;
    }
    var res = r.handler(req);
    save();
    return res;
  }

  window.fetch = function (input, init) {
    var url = typeof input === 'string' ? input : (input && input.url) || '';
    var m = url.match(/\/api(\/[^?#]*)/);
    if (!m) return realFetch(input, init);
    return new Promise(function (resolve) {
      setTimeout(function () {
        try { resolve(handle(m[1].replace(/\/+$/, '') || '/', init)); }
        catch (e) { console.error('[CargoCon demo]', e); resolve(json({ message: 'Server Error' }, 500)); }
      }, 120);
    });
  };

  // ---------- demo UI ----------
  window.CargoConDemo = {
    reset: function () {
      try { localStorage.removeItem(DB_KEY); localStorage.removeItem('token'); localStorage.removeItem('user'); } catch (e) {}
      location.href = 'login.html';
    },
    loginAs: function (email) {
      load();
      var u = db.users.filter(function (x) { return x.email === email; })[0];
      if (!u) return;
      try {
        localStorage.setItem('token', issueToken(u));
        localStorage.setItem('user', JSON.stringify(userJson(u)));
      } catch (e) {}
      save();
      location.href = u.role === 'sender' ? 'sender-dashboard.html' : 'carrier-dashboard.html';
    }
  };

  function injectUi() {
    var css = document.createElement('style');
    css.textContent =
      '.cc-demo{position:fixed;left:16px;bottom:16px;z-index:2147483000;font:13px/1.4 system-ui,-apple-system,"Segoe UI",sans-serif;' +
      'background:#111827;color:#f9fafb;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.25);max-width:calc(100vw - 32px)}' +
      '.cc-demo summary{cursor:pointer;padding:9px 14px;list-style:none;font-weight:600;white-space:nowrap}' +
      '.cc-demo summary::-webkit-details-marker{display:none}' +
      '.cc-demo .cc-body{padding:0 14px 12px;display:flex;flex-direction:column;gap:6px;width:270px;max-width:100%}' +
      '.cc-demo p{margin:0 0 4px;color:#d1d5db}' +
      '.cc-demo button,.cc-demo a{all:unset;cursor:pointer;padding:7px 10px;border-radius:8px;background:#1f2937;color:#f9fafb;text-align:left}' +
      '.cc-demo button:hover,.cc-demo a:hover{background:#374151}' +
      '.cc-demo .cc-primary{background:#2563eb}.cc-demo .cc-primary:hover{background:#1d4ed8}' +
      '@media print{.cc-demo{display:none}}';
    document.head.appendChild(css);

    var box = document.createElement('details');
    box.className = 'cc-demo';
    var onLogin = /login\.html$/.test(location.pathname);
    if (onLogin || /\/(index\.html)?$/.test(location.pathname)) box.open = true;
    box.innerHTML =
      '<summary>🧪 Demo λειτουργία</summary>' +
      '<div class="cc-body">' +
      '<p>Online demo της πτυχιακής. Το backend (Laravel API) προσομοιώνεται στον browser σας με δοκιμαστικά δεδομένα.</p>' +
      '<button class="cc-primary" data-as="sender@demo.gr">Είσοδος ως Αποστολέας</button>' +
      '<button class="cc-primary" data-as="carrier@demo.gr">Είσοδος ως Μεταφορέας</button>' +
      '<p style="margin-top:4px">Ή με email <b>sender@demo.gr</b> / <b>carrier@demo.gr</b> και κωδικό <b>' + DEMO_PASSWORD + '</b></p>' +
      '<button data-reset>↺ Επαναφορά δεδομένων</button>' +
      '<a href="../../">← Πίσω στο portfolio</a>' +
      '</div>';
    box.addEventListener('click', function (e) {
      var t = e.target;
      if (t.dataset.as) window.CargoConDemo.loginAs(t.dataset.as);
      if ('reset' in t.dataset) window.CargoConDemo.reset();
    });
    document.body.appendChild(box);
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', injectUi); else injectUi();
})();
