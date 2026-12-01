(() => {
  'use strict';

  const MIN_FREQ = 0;
  const MAX_FREQ = 100000;
  const SETUP_KEY = 'gxpsk.setup.v1';

  // ---------- DOM ----------
  const $ = (id) => document.getElementById(id);

  const freqNumber = $('freqNumber');
  const freqReadout = $('freqReadout');
  const rangeHint = $('rangeHint');
  const quickFreqs = $('quickFreqs');
  const waveformGrid = $('waveformGrid');
  const volumeSlider = $('volumeSlider');
  const volumeValue = $('volumeValue');
  const infoBtn = $('infoBtn');
  const saveBtn = $('saveBtn');
  const loadBtn = $('loadBtn');
  const infoModal = $('infoModal');
  const infoModalClose = $('infoModalClose');
  const loopToggle = $('loopToggle');
  const loopFields = $('loopFields');
  const loopFrom = $('loopFrom');
  const loopTo = $('loopTo');
  const loopDuration = $('loopDuration');
  const loopMode = $('loopMode');
  const loopScale = $('loopScale');
  const startBtn = $('startBtn');
  const stopBtn = $('stopBtn');
  const statusPill = $('statusPill');
  const statusText = $('statusText');
  const scopeCanvas = $('scope');
  const toastEl = $('toast');
  const materialGroups = $('materialGroups');
  const quickAccess = $('quickAccess');
  const heroWaveIcon = $('heroWaveIcon');
  const heroWaveName = $('heroWaveName');
  const groundDischargeBtn = $('groundDischargeBtn');
  const groundProgress = $('groundProgress');
  const groundProgressFill = $('groundProgressFill');
  const groundProgressLabel = $('groundProgressLabel');
  const groundReadyOverlay = $('groundReadyOverlay');
  const groundReadyClose = $('groundReadyClose');

  // ---------- Icon shape library (custom vector icons, no external assets) ----------
  const SHAPES = {
    crystal: (g) => `
      <polygon points="24,4 30,20 24,44 18,20" fill="url(#${g})"/>
      <polygon points="12,14 17,26 13,40 8,24" fill="url(#${g})" opacity="0.85"/>
      <polygon points="36,14 40,24 35,40 31,26" fill="url(#${g})" opacity="0.85"/>
      <polygon points="24,4 27,14 24,20 21,14" fill="#fff" opacity="0.35"/>`,
    rockpile: (g) => `
      <ellipse cx="24" cy="35" rx="17" ry="6" fill="#000" opacity="0.18"/>
      <polygon points="10,32 16,18 26,16 30,26 22,36" fill="url(#${g})"/>
      <polygon points="22,34 30,22 40,24 38,36 28,40" fill="url(#${g})" opacity="0.9"/>
      <polygon points="14,36 20,28 28,32 24,40 16,40" fill="url(#${g})" opacity="0.75"/>`,
    sparkle: (g) => `
      <polygon points="14,10 18,14 14,18 10,14" fill="url(#${g})"/>
      <polygon points="30,8 35,14 30,20 25,14" fill="url(#${g})" opacity="0.85"/>
      <polygon points="22,24 28,30 22,36 16,30" fill="url(#${g})"/>
      <polygon points="34,26 39,31 34,36 29,31" fill="url(#${g})" opacity="0.7"/>
      <polygon points="10,26 13,29 10,32 7,29" fill="#fff" opacity="0.6"/>`,
    layers: (g) => `
      <rect x="8" y="12" width="32" height="6" rx="2" fill="url(#${g})"/>
      <rect x="6" y="19" width="36" height="6" rx="2" fill="url(#${g})" opacity="0.85"/>
      <rect x="9" y="26" width="30" height="6" rx="2" fill="url(#${g})" opacity="0.95"/>
      <rect x="7" y="33" width="34" height="6" rx="2" fill="url(#${g})" opacity="0.8"/>`,
    brick: (g) => `
      <rect x="7" y="14" width="15" height="9" rx="1.5" fill="url(#${g})"/>
      <rect x="24" y="14" width="15" height="9" rx="1.5" fill="url(#${g})" opacity="0.9"/>
      <rect x="15" y="25" width="15" height="9" rx="1.5" fill="url(#${g})" opacity="0.85"/>
      <rect x="32" y="25" width="8" height="9" rx="1.5" fill="url(#${g})" opacity="0.7"/>
      <rect x="7" y="25" width="6" height="9" rx="1.5" fill="url(#${g})" opacity="0.7"/>`,
    arch: (g) => `
      <path d="M8 40 V22 a16 16 0 0 1 32 0 V40 Z" fill="url(#${g})"/>
      <path d="M16 40 V23 a8 8 0 0 1 16 0 V40 Z" fill="#0b0e14"/>`,
    circleVoid: (g) => `
      <circle cx="24" cy="24" r="18" fill="url(#${g})"/>
      <circle cx="24" cy="24" r="10" fill="#0b0e14"/>
      <circle cx="19" cy="19" r="3" fill="#fff" opacity="0.25"/>`,
    squareVoid: (g) => `
      <rect x="6" y="6" width="36" height="36" rx="6" fill="url(#${g})"/>
      <rect x="15" y="15" width="18" height="18" rx="3" fill="#0b0e14"/>`,
    volcano: (g) => `
      <polygon points="24,8 36,38 12,38" fill="url(#${g})"/>
      <polygon points="24,8 29,20 19,20" fill="#e8543a" opacity="0.85"/>
      <circle cx="24" cy="12" r="3" fill="#ff8a5c" opacity="0.9"/>`,
    oreChunk: (g) => `
      <polygon points="24,6 36,14 40,28 30,40 16,38 8,24 12,12" fill="url(#${g})"/>
      <polygon points="24,6 30,14 24,20 18,14" fill="#fff" opacity="0.25"/>`,
    magnet: (g) => `
      <path d="M12 10 v16 a12 12 0 0 0 24 0 V10" fill="none" stroke="url(#${g})" stroke-width="8" stroke-linecap="round"/>
      <rect x="8" y="6" width="8" height="8" rx="1.5" fill="#d94b4b"/>
      <rect x="32" y="6" width="8" height="8" rx="1.5" fill="#3b6fd9"/>
      <path d="M6 30 q18 8 36 0" fill="none" stroke="#fff" stroke-width="1.5" opacity="0.3"/>`,
    root: (g) => `
      <path d="M24 6 v14" stroke="url(#${g})" stroke-width="5" stroke-linecap="round"/>
      <path d="M24 20 q-10 4 -14 18" stroke="url(#${g})" stroke-width="4" fill="none" stroke-linecap="round"/>
      <path d="M24 20 q10 6 12 20" stroke="url(#${g})" stroke-width="4" fill="none" stroke-linecap="round"/>
      <path d="M24 22 q-2 10 -2 18" stroke="url(#${g})" stroke-width="4" fill="none" stroke-linecap="round"/>`,
    log: (g) => `
      <rect x="6" y="18" width="36" height="14" rx="7" fill="url(#${g})"/>
      <circle cx="10" cy="25" r="6.5" fill="#c99a63"/>
      <circle cx="10" cy="25" r="4" fill="none" stroke="#8a5f34" stroke-width="1.3"/>
      <circle cx="10" cy="25" r="1.6" fill="#8a5f34"/>`,
    ingotGold: (g) => `
      <polygon points="8,32 12,18 36,18 40,32" fill="url(#${g})"/>
      <polygon points="8,32 40,32 40,36 8,36" fill="#a97a1e"/>
      <polygon points="14,20 20,20 17,28 12,28" fill="#fff" opacity="0.35"/>`,
    coinStackGold: (g) => `
      <ellipse cx="24" cy="34" rx="14" ry="5" fill="#a97a1e"/>
      <ellipse cx="24" cy="28" rx="14" ry="5" fill="url(#${g})"/>
      <ellipse cx="24" cy="22" rx="14" ry="5" fill="url(#${g})"/>
      <ellipse cx="24" cy="16" rx="14" ry="5" fill="url(#${g})"/>
      <text x="24" y="19.5" text-anchor="middle" font-size="7" font-weight="700" fill="#7a5510">K</text>`,
    ring: (g) => `
      <circle cx="22" cy="30" r="12" fill="none" stroke="url(#${g})" stroke-width="5"/>
      <polygon points="22,10 28,18 22,24 16,18" fill="#5ce0f0"/>
      <polygon points="22,10 28,18 22,18" fill="#a6f0fa" opacity="0.7"/>`,
    gearRound: (g) => `
      <circle cx="24" cy="24" r="10" fill="url(#${g})"/>
      <circle cx="24" cy="24" r="4" fill="#0b0e14"/>
      <g fill="url(#${g})">
        <rect x="21.5" y="4" width="5" height="8" rx="1.5"/>
        <rect x="21.5" y="36" width="5" height="8" rx="1.5"/>
        <rect x="4" y="21.5" width="8" height="5" rx="1.5"/>
        <rect x="36" y="21.5" width="8" height="5" rx="1.5"/>
      </g>`,
    boltSquare: (g) => `
      <polygon points="24,4 40,14 40,34 24,44 8,34 8,14" fill="url(#${g})"/>
      <circle cx="24" cy="24" r="8" fill="#0b0e14"/>`,
    rustChain: (g) => `
      <ellipse cx="16" cy="18" rx="9" ry="6" fill="none" stroke="url(#${g})" stroke-width="4"/>
      <ellipse cx="30" cy="30" rx="9" ry="6" fill="none" stroke="url(#${g})" stroke-width="4"/>`,
    weight: (g) => `
      <path d="M14 10 h20 l4 28 h-28 z" fill="url(#${g})"/>
      <text x="24" y="30" text-anchor="middle" font-size="12" font-weight="700" fill="#22262a">Pb</text>`,
    tire: (g) => `
      <circle cx="24" cy="24" r="18" fill="url(#${g})"/>
      <circle cx="24" cy="24" r="9" fill="#0b0e14"/>
      <g stroke="#0b0e14" stroke-width="2.4">
        <line x1="24" y1="6" x2="24" y2="14"/>
        <line x1="24" y1="34" x2="24" y2="42"/>
        <line x1="6" y1="24" x2="14" y2="24"/>
        <line x1="34" y1="24" x2="42" y2="24"/>
      </g>`,
    statue: (g) => `
      <circle cx="24" cy="14" r="8" fill="url(#${g})"/>
      <path d="M10 40 q0 -16 14 -16 t14 16 z" fill="url(#${g})"/>`,
    pipeFitting: (g) => `
      <rect x="6" y="20" width="36" height="8" rx="4" fill="url(#${g})"/>
      <circle cx="14" cy="24" r="9" fill="url(#${g})"/>
      <circle cx="14" cy="24" r="4" fill="#0b0e14"/>
      <circle cx="34" cy="24" r="9" fill="url(#${g})"/>
      <circle cx="34" cy="24" r="4" fill="#0b0e14"/>`,
    coinsSmall: (g) => `
      <circle cx="18" cy="26" r="12" fill="url(#${g})"/>
      <circle cx="30" cy="20" r="12" fill="url(#${g})" opacity="0.92"/>
      <text x="30" y="24" text-anchor="middle" font-size="9" font-weight="700" fill="#5c3a12">c</text>`,
    coinsEuro: (g) => `
      <circle cx="20" cy="26" r="12" fill="url(#${g})"/>
      <circle cx="20" cy="26" r="6.5" fill="#e9e9ee"/>
      <circle cx="32" cy="19" r="12" fill="url(#${g})" opacity="0.92"/>
      <circle cx="32" cy="19" r="6.5" fill="#e9e9ee"/>
      <text x="32" y="22.5" text-anchor="middle" font-size="8" font-weight="700" fill="#8a7010">€</text>`,
    ingotCopper: (g) => `
      <rect x="8" y="18" width="32" height="14" rx="6" fill="url(#${g})"/>
      <rect x="8" y="18" width="32" height="5" rx="2.5" fill="#fff" opacity="0.25"/>`,
    squareOutline: (g) => `
      <rect x="10" y="10" width="28" height="28" rx="4" fill="none" stroke="url(#${g})" stroke-width="5"/>`,
    circleOutline: (g) => `
      <circle cx="24" cy="24" r="15" fill="none" stroke="url(#${g})" stroke-width="5"/>`,
    crate: (g) => `
      <rect x="6" y="14" width="36" height="24" rx="3" fill="url(#${g})"/>
      <rect x="6" y="14" width="36" height="24" rx="3" fill="none" stroke="#2a2f1c" stroke-width="2"/>
      <rect x="6" y="24" width="36" height="4" fill="#2a2f1c" opacity="0.5"/>
      <rect x="20" y="14" width="8" height="24" fill="#2a2f1c" opacity="0.35"/>`,
  };

  function materialIconSvg(shape, colors, uid) {
    const gradId = `mgrad-${uid}`;
    const shapeFn = SHAPES[shape] || SHAPES.rockpile;
    return `<svg viewBox="0 0 48 48" class="material-svg" aria-hidden="true">
      <defs><linearGradient id="${gradId}" x1="0" y1="0" x2="1" y2="1">
        <stop offset="0" stop-color="${colors[0]}"/>
        <stop offset="1" stop-color="${colors[1]}"/>
      </linearGradient></defs>
      ${shapeFn(gradId)}
    </svg>`;
  }

  // ---------- Materials library (metal-detector style target/ground presets) ----------
  const MATERIALS = [
    { group: 'Πετρώματα & Ορυκτά', shape: 'crystal', colors: ['#e8ecff', '#8b93c9'], name: 'Χαλαζίας', freq: 123.60 },
    { group: 'Πετρώματα & Ορυκτά', shape: 'rockpile', colors: ['#c9c2b3', '#8a8175'], name: 'Ασβεστόλιθος', freq: 119.40 },
    { group: 'Πετρώματα & Ορυκτά', shape: 'sparkle', colors: ['#f5f5f5', '#b8b8c4'], name: 'Μίκα', freq: 133.80 },
    { group: 'Πετρώματα & Ορυκτά', shape: 'layers', colors: ['#e0b88a', '#a67c4e'], name: 'Ψαμμίτης', freq: 122.70 },
    { group: 'Πετρώματα & Ορυκτά', shape: 'brick', colors: ['#c97b5a', '#8a4a34'], name: 'Άργιλος', freq: 110.10 },
    { group: 'Πετρώματα & Ορυκτά', shape: 'rockpile', colors: ['#a8b4c4', '#5f6c80'], name: 'Δοκίτης', freq: 129.30 },
    { group: 'Πετρώματα & Ορυκτά', shape: 'rockpile', colors: ['#6b6f7a', '#33363f'], name: 'Γάββρος', freq: 139.50 },
    { group: 'Πετρώματα & Ορυκτά', shape: 'volcano', colors: ['#4a4a52', '#1c1c22'], name: 'Βασάλτης', freq: 137.40 },
    { group: 'Πετρώματα & Ορυκτά', shape: 'oreChunk', colors: ['#d98d3c', '#8a5420'], name: 'Λεμονίτης', freq: 156.60 },
    { group: 'Πετρώματα & Ορυκτά', shape: 'oreChunk', colors: ['#c94f4f', '#7a2424'], name: 'Αιματίτης', freq: 160.20 },
    { group: 'Πετρώματα & Ορυκτά', shape: 'magnet', colors: ['#5a6472', '#22262e'], name: 'Μαγνητίτης', freq: 168.00 },

    { group: 'Κενά & Σπηλιές', shape: 'arch', colors: ['#3a3f4d', '#14161c'], name: 'Κενό / Σπήλαιο / Τούνελ', freq: 143.40 },
    { group: 'Κενά & Σπηλιές', shape: 'circleVoid', colors: ['#3a3f4d', '#14161c'], name: 'Στρογγυλό Κενό', freq: 144.90 },
    { group: 'Κενά & Σπηλιές', shape: 'squareVoid', colors: ['#3a3f4d', '#14161c'], name: 'Τετράγωνο Κενό', freq: 145.80 },
    { group: 'Κενά & Σπηλιές', shape: 'arch', colors: ['#454b5c', '#181a20'], name: 'Κενό Τούνελ (Μακρύς Διάδρομος)', freq: 141.60 },

    { group: 'Ξύλο', shape: 'root', colors: ['#5c4a35', '#2e2418'], name: 'Σάπιο Ξύλο / Υγρή Ρίζα', freq: 94.50 },
    { group: 'Ξύλο', shape: 'log', colors: ['#a5723f', '#6b4423'], name: 'Ξηρό Ξύλο', freq: 101.40 },

    { group: 'Χρυσός', shape: 'ingotGold', colors: ['#ffe27a', '#c9962e'], name: 'Καθαρός Χρυσός (24Κ)', freq: 185.40 },
    { group: 'Χρυσός', shape: 'coinStackGold', colors: ['#ffdb6b', '#b8891f'], name: 'Χρυσές Λίρες / Νομίσματα (22Κ)', freq: 181.20 },
    { group: 'Χρυσός', shape: 'ring', colors: ['#ffd85c', '#a97a1e'], name: 'Χρυσά Κοσμήματα (18Κ)', freq: 176.70 },

    { group: 'Μέταλλα', shape: 'gearRound', colors: ['#d8dee6', '#828a96'], name: 'Στρογγυλό Μεταλλικό Αντικείμενο', freq: 166.50 },
    { group: 'Μέταλλα', shape: 'boltSquare', colors: ['#c7ced6', '#707880'], name: 'Τετράγωνο Μεταλλικό Αντικείμενο', freq: 164.10 },
    { group: 'Μέταλλα', shape: 'rustChain', colors: ['#b56a3c', '#6b3a1e'], name: 'Σκουριά / Σίδηρος', freq: 152.40 },
    { group: 'Μέταλλα', shape: 'weight', colors: ['#9aa0a6', '#6a6e74'], name: 'Μόλυβδος', freq: 148.20 },
    { group: 'Μέταλλα', shape: 'tire', colors: ['#4a4a4e', '#1a1a1c'], name: 'Καουτσούκ / Πλαστικό', freq: 86.40 },

    { group: 'Χαλκός & Κράματα', shape: 'statue', colors: ['#c98a4b', '#7a4d1e'], name: 'Μπρούντζος', freq: 171.90 },
    { group: 'Χαλκός & Κράματα', shape: 'pipeFitting', colors: ['#d4b45a', '#8a7128'], name: 'Ορείχαλκος', freq: 169.20 },
    { group: 'Χαλκός & Κράματα', shape: 'coinsSmall', colors: ['#d99b5c', '#8a5a28'], name: 'Κέρματα 10c / 20c / 50c', freq: 173.40 },
    { group: 'Χαλκός & Κράματα', shape: 'coinsEuro', colors: ['#e8c96a', '#c8c8d0'], name: 'Κέρματα 1€ / 2€', freq: 175.80 },
    { group: 'Χαλκός & Κράματα', shape: 'ingotCopper', colors: ['#e08a4a', '#a1521e'], name: 'Καθαρός Χαλκός', freq: 177.60 },
    { group: 'Χαλκός & Κράματα', shape: 'oreChunk', colors: ['#7fc9a8', '#3a7a5e'], name: 'Οξειδωμένος Χαλκός', freq: 167.70 },

    { group: 'Σχήματα', shape: 'squareOutline', colors: ['#8b7cff', '#5240b8'], name: 'Τετράγωνο Σχήμα', freq: 146.70 },
    { group: 'Σχήματα', shape: 'circleOutline', colors: ['#5ce0f0', '#1f8fa8'], name: 'Στρογγυλό Σχήμα', freq: 147.60 },

    { group: 'Ειδικά', shape: 'crate', colors: ['#8a9060', '#4a4f30'], name: 'Κιβώτιο Πυρομαχικών', freq: 4343 },
  ];

  // Quick-access shortcuts to popular materials (mirrors the 24K/22K/18K/Copper style shortcuts)
  const QUICK_ACCESS_NAMES = [
    'Καθαρός Χρυσός (24Κ)',
    'Χρυσές Λίρες / Νομίσματα (22Κ)',
    'Χρυσά Κοσμήματα (18Κ)',
    'Καθαρός Χαλκός',
    'Σκουριά / Σίδηρος',
    'Κενό / Σπήλαιο / Τούνελ',
  ];

  // ---------- State ----------
  const state = {
    freq: 440,
    freqHidden: false,
    wave: 'sine',
    volume: 35,
    running: false,
    loopEnabled: false,
  };

  // ---------- Audio ----------
  let audioCtx = null;
  let oscillator = null;
  let gainNode = null;
  let analyser = null;
  let sweepTimer = null;
  let sweepAscending = true;

  function ensureContext() {
    if (audioCtx) return audioCtx;
    const Ctx = window.AudioContext || window.webkitAudioContext;
    try {
      audioCtx = new Ctx({ sampleRate: 192000 });
    } catch (e) {
      audioCtx = new Ctx();
    }
    analyser = audioCtx.createAnalyser();
    analyser.fftSize = 2048;
    analyser.connect(audioCtx.destination);
    return audioCtx;
  }

  function nyquist() {
    return audioCtx ? audioCtx.sampleRate / 2 : 22050;
  }

  function volumeToGain(v) {
    return (v / 100) * 0.6;
  }

  function startAudio() {
    ensureContext();
    if (audioCtx.state === 'suspended') audioCtx.resume();

    gainNode = audioCtx.createGain();
    gainNode.gain.setValueAtTime(0, audioCtx.currentTime);
    gainNode.gain.linearRampToValueAtTime(volumeToGain(state.volume), audioCtx.currentTime + 0.04);

    oscillator = audioCtx.createOscillator();
    oscillator.type = state.wave;
    oscillator.frequency.setValueAtTime(Math.max(state.freq, 0.0001), audioCtx.currentTime);

    oscillator.connect(gainNode);
    gainNode.connect(analyser);
    oscillator.start();

    state.running = true;
    updateStartStopUI();
    setStatus(true);

    if (state.loopEnabled) {
      startSweep();
    }
  }

  function stopAudio() {
    if (!audioCtx || !oscillator) {
      state.running = false;
      updateStartStopUI();
      setStatus(false);
      return;
    }
    const now = audioCtx.currentTime;
    gainNode.gain.cancelScheduledValues(now);
    gainNode.gain.setValueAtTime(gainNode.gain.value, now);
    gainNode.gain.linearRampToValueAtTime(0, now + 0.05);

    const osc = oscillator;
    setTimeout(() => {
      try { osc.stop(); } catch (e) {}
      try { osc.disconnect(); } catch (e) {}
    }, 80);

    oscillator = null;
    gainNode = null;
    stopSweep();

    state.running = false;
    updateStartStopUI();
    setStatus(false);
  }

  function applyFrequencyLive() {
    if (!state.running || !oscillator || state.loopEnabled) return;
    const now = audioCtx.currentTime;
    oscillator.frequency.cancelScheduledValues(now);
    oscillator.frequency.setTargetAtTime(Math.max(state.freq, 0.0001), now, 0.008);
  }

  function applyWaveLive() {
    if (state.running && oscillator) {
      oscillator.type = state.wave;
    }
  }

  function applyVolumeLive() {
    if (state.running && gainNode) {
      const now = audioCtx.currentTime;
      gainNode.gain.cancelScheduledValues(now);
      gainNode.gain.setTargetAtTime(volumeToGain(state.volume), now, 0.01);
    }
  }

  // ---------- Sweep / Loop ----------
  function clampSweepFreq(v) {
    return Math.min(MAX_FREQ, Math.max(0.5, v));
  }

  function startSweep() {
    stopSweep();
    sweepAscending = true;
    runSweepSegment();
  }

  function runSweepSegment() {
    if (!state.running || !state.loopEnabled || !oscillator) return;

    const from = clampSweepFreq(parseFloat(loopFrom.value) || 0);
    const to = clampSweepFreq(parseFloat(loopTo.value) || 0);
    const duration = Math.max(0.2, parseFloat(loopDuration.value) || 4);
    const mode = loopMode.value;
    const scale = loopScale.value;

    const now = audioCtx.currentTime;
    let segFrom, segTo;

    if (mode === 'pingpong') {
      segFrom = sweepAscending ? from : to;
      segTo = sweepAscending ? to : from;
    } else {
      segFrom = from;
      segTo = to;
    }

    oscillator.frequency.cancelScheduledValues(now);
    oscillator.frequency.setValueAtTime(segFrom, now);

    if (scale === 'log') {
      oscillator.frequency.exponentialRampToValueAtTime(segTo, now + duration);
    } else {
      oscillator.frequency.linearRampToValueAtTime(segTo, now + duration);
    }

    state.freq = segTo;
    freqReadout.textContent = formatHz(segFrom);

    let elapsed = 0;
    const tickMs = 50;
    const anim = setInterval(() => {
      elapsed += tickMs;
      const t = Math.min(1, elapsed / (duration * 1000));
      const cur = scale === 'log'
        ? segFrom * Math.pow(segTo / segFrom, t)
        : segFrom + (segTo - segFrom) * t;
      freqReadout.textContent = formatHz(cur);
      if (t >= 1) clearInterval(anim);
    }, tickMs);
    sweepTimer = { anim };

    sweepTimer.next = setTimeout(() => {
      if (mode === 'pingpong') sweepAscending = !sweepAscending;
      runSweepSegment();
    }, duration * 1000);
  }

  function stopSweep() {
    if (sweepTimer) {
      if (sweepTimer.next) clearTimeout(sweepTimer.next);
      if (sweepTimer.anim) clearInterval(sweepTimer.anim);
      sweepTimer = null;
    }
  }

  // ---------- Ground discharge (0 Hz -> 100.000 Hz -> 0 Hz over 4 min) ----------
  const GROUND_MIN_FREQ = 0.01;
  const GROUND_UP_SECONDS = 120;
  const GROUND_DOWN_SECONDS = 120;

  let groundRunning = false;
  let groundRaf = null;
  let groundWasRunningBefore = false;
  let groundWasLoopEnabled = false;

  function setGroundControlsDisabled(disabled) {
    freqNumber.disabled = disabled;
    loopToggle.disabled = disabled;
    [...quickFreqs.children].forEach((btn) => { btn.disabled = disabled; });
  }

  function startGroundDischarge() {
    if (groundRunning) return;

    groundRunning = true;
    groundDischargeBtn.disabled = true;
    groundDischargeBtn.classList.add('is-running');
    setGroundControlsDisabled(true);
    groundProgress.hidden = false;
    groundProgressFill.style.width = '0%';

    groundWasRunningBefore = state.running;
    groundWasLoopEnabled = state.loopEnabled;
    if (!groundWasRunningBefore) {
      startAudio();
    }
    stopSweep();
    setStatus(true);
    statusText.textContent = 'Αποφόρτιση εδάφους';

    const totalSeconds = GROUND_UP_SECONDS + GROUND_DOWN_SECONDS;
    const now = audioCtx.currentTime;
    oscillator.frequency.cancelScheduledValues(now);
    oscillator.frequency.setValueAtTime(GROUND_MIN_FREQ, now);
    oscillator.frequency.linearRampToValueAtTime(MAX_FREQ, now + GROUND_UP_SECONDS);
    oscillator.frequency.linearRampToValueAtTime(GROUND_MIN_FREQ, now + totalSeconds);

    const startTime = performance.now();

    function tick() {
      if (!groundRunning) return;
      const elapsed = (performance.now() - startTime) / 1000;

      let cur;
      if (elapsed <= GROUND_UP_SECONDS) {
        cur = GROUND_MIN_FREQ + (MAX_FREQ - GROUND_MIN_FREQ) * (elapsed / GROUND_UP_SECONDS);
      } else {
        const t2 = Math.min(1, (elapsed - GROUND_UP_SECONDS) / GROUND_DOWN_SECONDS);
        cur = MAX_FREQ + (GROUND_MIN_FREQ - MAX_FREQ) * t2;
      }

      state.freq = cur;
      freqReadout.textContent = formatHz(cur);
      freqNumber.value = Math.round(cur);
      groundProgressFill.style.width = `${Math.min(100, (elapsed / totalSeconds) * 100)}%`;
      groundProgressLabel.textContent = `${formatHz(cur)} Hz`;

      if (elapsed >= totalSeconds) {
        finishGroundDischarge();
      } else {
        groundRaf = requestAnimationFrame(tick);
      }
    }
    groundRaf = requestAnimationFrame(tick);
  }

  function finishGroundDischarge() {
    groundRunning = false;
    if (groundRaf) cancelAnimationFrame(groundRaf);
    groundRaf = null;

    groundDischargeBtn.disabled = false;
    groundDischargeBtn.classList.remove('is-running');
    setGroundControlsDisabled(false);
    groundProgress.hidden = true;

    setFrequency(0);

    if (!groundWasRunningBefore) {
      stopAudio();
    } else {
      setStatus(true);
      if (groundWasLoopEnabled) startSweep();
    }

    showGroundReady();
  }

  function cancelGroundDischarge() {
    if (!groundRunning) return;
    groundRunning = false;
    if (groundRaf) cancelAnimationFrame(groundRaf);
    groundRaf = null;

    groundDischargeBtn.disabled = false;
    groundDischargeBtn.classList.remove('is-running');
    setGroundControlsDisabled(false);
    groundProgress.hidden = true;

    if (oscillator) {
      oscillator.frequency.cancelScheduledValues(audioCtx.currentTime);
    }
  }

  function showGroundReady() {
    groundReadyOverlay.hidden = false;
  }

  function hideGroundReady() {
    groundReadyOverlay.hidden = true;
  }

  function formatHz(v) {
    const rounded = v >= 1000 ? Math.round(v) : Math.round(v * 10) / 10;
    return rounded.toLocaleString('el-GR');
  }

  // ---------- UI sync ----------
  const FREQ_MASK = '• • •';

  function setFrequency(freq, { fromNumber = false, hideDisplay = false } = {}) {
    freq = Math.min(MAX_FREQ, Math.max(MIN_FREQ, Math.round(freq * 10) / 10));
    state.freq = freq;
    state.freqHidden = hideDisplay;
    updateMaterialActiveStates();

    if (!fromNumber) freqNumber.value = hideDisplay ? FREQ_MASK : freq;
    freqReadout.textContent = hideDisplay ? FREQ_MASK : formatHz(freq);
    updateRangeHint();
    applyFrequencyLive();
  }

  function updateRangeHint() {
    const ny = nyquist();
    if (state.freq > 20000 && state.freq <= ny) {
      rangeHint.textContent = `Εκτός εύρους ανθρώπινης ακοής (>20 kHz) — το σήμα παράγεται κανονικά αλλά δεν ακούγεται από τους περισσότερους ανθρώπους.`;
    } else if (state.freq > ny) {
      rangeHint.textContent = `Πάνω από το όριο Nyquist της συσκευής (~${Math.round(ny).toLocaleString('el-GR')} Hz) — ενδέχεται να εμφανιστεί αλλοίωση (aliasing) στην έξοδο ήχου.`;
    } else {
      rangeHint.textContent = '';
    }
  }

  function updateStartStopUI() {
    startBtn.classList.toggle('is-active', !state.running);
    stopBtn.classList.toggle('is-active', state.running);
  }

  function setStatus(running) {
    statusPill.classList.toggle('running', running);
    statusText.textContent = running
      ? (state.loopEnabled ? 'Σάρωση σε εξέλιξη' : 'Αναπαραγωγή')
      : 'Σταματημένο';
  }

  function selectWave(wave) {
    state.wave = wave;
    [...waveformGrid.children].forEach((btn) => {
      btn.classList.toggle('active', btn.dataset.wave === wave);
    });
    heroWaveIcon.innerHTML = waveformGrid.querySelector(`.wave-btn[data-wave="${wave}"] svg`).innerHTML;
    heroWaveName.textContent = waveLabels[wave] || wave;
    applyWaveLive();
  }

  function showToast(msg) {
    toastEl.textContent = msg;
    toastEl.classList.add('show');
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => toastEl.classList.remove('show'), 1800);
  }

  // ---------- Save / Load (single-slot setup) ----------
  const waveLabels = {
    sine: 'Ημιτονοειδές',
    square: 'Τετραγωνικό',
    triangle: 'Τριγωνικό',
    sawtooth: 'Πριονωτό',
  };

  function saveSetup() {
    const setup = {
      freq: state.freq,
      wave: state.wave,
      loopEnabled: state.loopEnabled,
      loopFrom: loopFrom.value,
      loopTo: loopTo.value,
      loopDuration: loopDuration.value,
      loopMode: loopMode.value,
      loopScale: loopScale.value,
    };
    localStorage.setItem(SETUP_KEY, JSON.stringify(setup));
    showToast('Η ρύθμιση αποθηκεύτηκε');
  }

  function loadSetup() {
    let setup;
    try {
      setup = JSON.parse(localStorage.getItem(SETUP_KEY));
    } catch (e) {
      setup = null;
    }
    if (!setup) {
      showToast('Δεν υπάρχει αποθηκευμένη ρύθμιση');
      return;
    }
    setFrequency(setup.freq);
    selectWave(setup.wave);
    loopFrom.value = setup.loopFrom;
    loopTo.value = setup.loopTo;
    loopDuration.value = setup.loopDuration;
    loopMode.value = setup.loopMode;
    loopScale.value = setup.loopScale;
    loopToggle.checked = !!setup.loopEnabled;
    loopToggle.dispatchEvent(new Event('change'));
    showToast('Η ρύθμιση φορτώθηκε');
  }

  // ---------- Materials library ----------
  function buildMaterialButton(m, index) {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'material-btn';
    btn.dataset.freq = m.freq;
    btn.innerHTML = `
      <span class="material-badge">${index + 1}</span>
      <span class="material-icon-box">${materialIconSvg(m.shape, m.colors, index)}</span>
      <span class="material-name">${m.name}</span>
    `;
    btn.addEventListener('click', () => {
      setFrequency(m.freq, { hideDisplay: true });
      showToast(m.name);
    });
    return btn;
  }

  function renderMaterials() {
    materialGroups.innerHTML = '';
    const grid = document.createElement('div');
    grid.className = 'material-grid';
    MATERIALS.forEach((m, index) => {
      grid.appendChild(buildMaterialButton(m, index));
    });
    materialGroups.appendChild(grid);

    renderQuickAccess();
    updateMaterialActiveStates();
  }

  function renderQuickAccess() {
    quickAccess.innerHTML = '';
    QUICK_ACCESS_NAMES.forEach((name) => {
      const m = MATERIALS.find((x) => x.name === name);
      if (!m) return;
      const index = MATERIALS.indexOf(m);
      const chip = document.createElement('button');
      chip.type = 'button';
      chip.className = 'quick-access-chip';
      chip.dataset.freq = m.freq;
      chip.innerHTML = `<span class="quick-access-icon">${materialIconSvg(m.shape, m.colors, `qa-${index}`)}</span><span>${m.name}</span>`;
      chip.addEventListener('click', () => {
        setFrequency(m.freq, { hideDisplay: true });
        showToast(m.name);
      });
      quickAccess.appendChild(chip);
    });
  }

  function updateMaterialActiveStates() {
    document.querySelectorAll('.material-btn, .quick-access-chip').forEach((btn) => {
      const f = parseFloat(btn.dataset.freq);
      btn.classList.toggle('active', Math.abs(f - state.freq) < 0.05);
    });
  }

  // ---------- Scope drawing ----------
  const ctx2d = scopeCanvas.getContext('2d');
  let dataArray = null;

  function resizeCanvas() {
    const rect = scopeCanvas.getBoundingClientRect();
    const dpr = window.devicePixelRatio || 1;
    scopeCanvas.width = rect.width * dpr;
    scopeCanvas.height = rect.height * dpr;
    ctx2d.setTransform(dpr, 0, 0, dpr, 0, 0);
  }

  function drawIdleWave(w, h) {
    ctx2d.clearRect(0, 0, w, h);
    ctx2d.strokeStyle = 'rgba(139, 147, 167, 0.35)';
    ctx2d.lineWidth = 2;
    ctx2d.beginPath();
    const mid = h / 2;
    for (let x = 0; x <= w; x++) {
      const nx = x / w;
      let y;
      const cycles = 3;
      const phase = nx * Math.PI * 2 * cycles;
      switch (state.wave) {
        case 'square':
          y = Math.sign(Math.sin(phase)) * h * 0.28;
          break;
        case 'triangle':
          y = (2 / Math.PI) * Math.asin(Math.sin(phase)) * h * 0.28;
          break;
        case 'sawtooth': {
          const frac = (phase / (Math.PI * 2)) % 1;
          y = (2 * (frac - Math.floor(frac + 0.5))) * h * 0.28;
          break;
        }
        default:
          y = Math.sin(phase) * h * 0.28;
      }
      if (x === 0) ctx2d.moveTo(x, mid + y);
      else ctx2d.lineTo(x, mid + y);
    }
    ctx2d.stroke();
  }

  function drawLiveScope(w, h) {
    analyser.getByteTimeDomainData(dataArray);
    ctx2d.clearRect(0, 0, w, h);

    const grad = ctx2d.createLinearGradient(0, 0, w, 0);
    grad.addColorStop(0, '#7c5cff');
    grad.addColorStop(1, '#22d3ee');
    ctx2d.strokeStyle = grad;
    ctx2d.lineWidth = 2.5;
    ctx2d.beginPath();

    const sliceWidth = w / dataArray.length;
    let x = 0;
    for (let i = 0; i < dataArray.length; i++) {
      const v = dataArray[i] / 128.0 - 1;
      const y = h / 2 + v * h * 0.42;
      if (i === 0) ctx2d.moveTo(x, y);
      else ctx2d.lineTo(x, y);
      x += sliceWidth;
    }
    ctx2d.stroke();
  }

  function renderLoop() {
    const w = scopeCanvas.clientWidth;
    const h = scopeCanvas.clientHeight;
    if (state.running && analyser) {
      if (!dataArray || dataArray.length !== analyser.frequencyBinCount) {
        dataArray = new Uint8Array(analyser.frequencyBinCount);
      }
      drawLiveScope(w, h);
    } else {
      drawIdleWave(w, h);
    }
    requestAnimationFrame(renderLoop);
  }

  // ---------- Event wiring ----------
  freqNumber.addEventListener('focus', () => {
    if (state.freqHidden) freqNumber.value = '';
  });

  freqNumber.addEventListener('input', () => {
    const v = parseFloat(freqNumber.value);
    if (!Number.isNaN(v)) setFrequency(v, { fromNumber: true });
  });

  freqNumber.addEventListener('change', () => {
    freqNumber.value = state.freqHidden ? FREQ_MASK : state.freq;
  });

  quickFreqs.addEventListener('click', (e) => {
    const btn = e.target.closest('button[data-f]');
    if (!btn) return;
    setFrequency(parseFloat(btn.dataset.f));
  });

  waveformGrid.addEventListener('click', (e) => {
    const btn = e.target.closest('.wave-btn');
    if (!btn) return;
    selectWave(btn.dataset.wave);
  });

  volumeSlider.addEventListener('input', () => {
    state.volume = parseInt(volumeSlider.value, 10);
    volumeValue.textContent = `${state.volume}%`;
    applyVolumeLive();
  });

  saveBtn.addEventListener('click', saveSetup);
  loadBtn.addEventListener('click', loadSetup);

  infoBtn.addEventListener('click', () => {
    infoModal.hidden = false;
  });
  infoModalClose.addEventListener('click', () => {
    infoModal.hidden = true;
  });
  infoModal.addEventListener('click', (e) => {
    if (e.target === infoModal) infoModal.hidden = true;
  });

  loopToggle.addEventListener('change', () => {
    state.loopEnabled = loopToggle.checked;
    loopFields.classList.toggle('disabled', !state.loopEnabled);
    if (state.running) {
      if (state.loopEnabled) {
        startSweep();
      } else {
        stopSweep();
        applyFrequencyLive();
      }
    }
    setStatus(state.running);
  });

  startBtn.addEventListener('click', () => {
    if (!state.running) startAudio();
  });

  stopBtn.addEventListener('click', () => {
    if (groundRunning) cancelGroundDischarge();
    if (state.running) stopAudio();
  });

  groundDischargeBtn.addEventListener('click', () => {
    startGroundDischarge();
  });

  groundReadyClose.addEventListener('click', hideGroundReady);
  groundReadyOverlay.addEventListener('click', (e) => {
    if (e.target === groundReadyOverlay) hideGroundReady();
  });

  window.addEventListener('resize', resizeCanvas);

  // ---------- Init ----------
  function init() {
    resizeCanvas();
    try { ensureContext(); } catch (e) {}
    selectWave(state.wave);
    renderMaterials();
    setFrequency(state.freq);
    volumeValue.textContent = `${state.volume}%`;
    loopFields.classList.add('disabled');
    updateStartStopUI();
    setStatus(false);
    requestAnimationFrame(renderLoop);

    if ('serviceWorker' in navigator) {
      window.addEventListener('load', () => {
        navigator.serviceWorker.register('sw.js').catch(() => {});
      });
    }
  }

  init();
})();
