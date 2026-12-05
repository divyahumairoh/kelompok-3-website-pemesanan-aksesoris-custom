/* lydi-preview.js
- Visualisasi live aksesori LYDI (gelang, kalung, cincin, gantungan kunci).
- Manik hu/* lydi-preview.js
- Visualisasi live aksesori LYDI (gelang, kalung, cincin, gantungan kunci).
- Manik huruf inisial dirangkai langsung di atas tali di antara manik-manik.
- Cincin terisi dari bagian depan/bawah (searah charm) lalu melebar ke samping.
- Pakai: LydiPreview.render(svgElement, state)
 */
(function (global) {
  var GOLD = '#C19E7B',
      ROSE = '#A86473',
      DEEP = '#7E4553',
      BLUSH = '#F4D2DC',
      IVORY = '#FFFDFB',
      PINK = '#E8A9B8';

  function shade(hex, amt) {
    var h = String(hex || '#EFE9E1').replace('#', '');
    if (h.length === 3) h = h.split('').map(function (c) { return c + c; }).join('');
    var n = parseInt(h, 16), r = n >> 16, g = (n >> 8) & 255, b = n & 255;
    var t = amt < 0 ? 0 : 255, p = Math.abs(amt);
    function m(v) { return Math.round((t - v) * p + v); }
    return '#' + [m(r), m(g), m(b)].map(function (x) {
      return ('0' + x.toString(16)).slice(-2);
    }).join('');
  }

  function gid(hex) {
    return 'lydi-bd-' + String(hex).replace(/[^a-zA-Z0-9]/g, '');
  }

  function esc(s) {
    return String(s).replace(/[&<>"]/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c];
    });
  }

  function bail(y) {
    return '<circle cx="0" cy="' + y + '" r="3.4" fill="none" stroke="' + GOLD + '" stroke-width="1.6"/>';
  }

  var disc = '<circle r="16.5" fill="url(#lydi-disc)" stroke="' + GOLD + '" stroke-width="1.5" filter="url(#lydi-shadow)"/>';

  var CHARMS = {
    pita: function () {
      return '<g filter="url(#lydi-shadow)">' +
        bail(-19.5) + disc +
        '<path d="M-1 0 C-9 -10 -15 -7 -13.5 0 C-12 7.5 -6 7.5 -1 1Z" fill="' + ROSE + '"/>' +
        '<path d="M1 0 C9 -10 15 -7 13.5 0 C12 7.5 6 7.5 1 1Z" fill="' + ROSE + '"/>' +
        '<path d="M-2 2 L-7.5 11.5 L-3 9.5 L-1 12.5Z" fill="' + DEEP + '"/>' +
        '<path d="M2 2 L7.5 11.5 L3 9.5 L1 12.5Z" fill="' + DEEP + '"/>' +
        '<rect x="-2.6" y="-3.2" width="5.2" height="6.4" rx="2" fill="' + IVORY + '" stroke="' + GOLD + '" stroke-width=".9"/>' +
        '</g>';
    },

    cameo: function () {
      return '<g filter="url(#lydi-shadow)">' +
        bail(-19.5) +
        '<path transform="scale(1.25)" d="M0 11 C-17 -1 -12 -13 -5 -11 C-2 -10 0 -7 0 -6 C0 -7 2 -10 5 -11 C12 -13 17 -1 0 11Z" fill="' + BLUSH + '" stroke="' + GOLD + '" stroke-width="1.3"/>' +
        '<circle cx="0" cy="-1" r="6" fill="url(#lydi-pearl)" stroke="' + GOLD + '" stroke-width="1"/>' +
        '<ellipse cx="-1.9" cy="-3.1" rx="1.7" ry="1.1" fill="#fff" opacity=".9"/>' +
        '</g>';
    },

    kupu: function () {
      return '<g filter="url(#lydi-shadow)">' +
        bail(-17.5) +
        '<path d="M0 -1 C-6 -14 -17 -12 -14 -3 C-12 2 -5 2 0 0Z" fill="' + PINK + '" stroke="' + ROSE + '" stroke-width=".85"/>' +
        '<path d="M0 -1 C6 -14 17 -12 14 -3 C12 2 5 2 0 0Z" fill="' + PINK + '" stroke="' + ROSE + '" stroke-width=".85"/>' +
        '<path d="M0 1 C-5 2 -12 4 -10 11 C-8 15 -2 11 0 3Z" fill="' + BLUSH + '" stroke="' + ROSE + '" stroke-width=".85"/>' +
        '<path d="M0 1 C5 2 12 4 10 11 C8 15 2 11 0 3Z" fill="' + BLUSH + '" stroke="' + ROSE + '" stroke-width=".85"/>' +
        '<circle cx="-8" cy="-5" r="1.7" fill="' + IVORY + '"/><circle cx="8" cy="-5" r="1.7" fill="' + IVORY + '"/>' +
        '<rect x="-1" y="-6" width="2" height="14" rx="1" fill="' + DEEP + '"/>' +
        '<path d="M0 -6 Q-3 -12 -6 -13 M0 -6 Q3 -12 6 -13" fill="none" stroke="' + DEEP + '" stroke-width=".95" stroke-linecap="round"/>' +
        '</g>';
    },

    bunga: function () {
      var lace = '';
      for (var i = 0; i < 10; i++) {
        var a = (i / 10) * Math.PI * 2;
        lace += '<circle cx="' + (Math.cos(a) * 14).toFixed(2) +
          '" cy="' + (Math.sin(a) * 14).toFixed(2) +
          '" r="3.4" fill="' + IVORY + '" stroke="' + GOLD + '" stroke-width=".85"/>';
      }
      return '<g filter="url(#lydi-shadow)">' +
        bail(-20.5) + lace +
        '<circle r="13.5" fill="' + IVORY + '"/>' +
        '<circle r="9.2" fill="' + PINK + '" stroke="' + ROSE + '" stroke-width=".85"/>' +
        '<circle r="6" fill="#DB8FA3" stroke="' + ROSE + '" stroke-width=".85"/>' +
        '<circle r="3" fill="' + ROSE + '"/>' +
        '<path d="M-5 -2 Q0 -7 5 -2 M-4 3 Q0 7 4 3" fill="none" stroke="' + IVORY + '" stroke-width=".95" opacity=".85"/>' +
        '</g>';
    },

    bulan: function () {
      return '<g filter="url(#lydi-shadow)">' +
        bail(-16) +
        '<path d="M3 -14 A14 14 0 1 0 3 14 A10.5 10.5 0 1 1 3 -14Z" fill="#E9D8F0" stroke="' + GOLD + '" stroke-width="1.4"/>' +
        '<path d="M7 -8 L8.2 -4.2 L12 -3 L8.2 -1.8 L7 2 L5.8 -1.8 L2 -3 L5.8 -4.2Z" fill="' + GOLD + '"/>' +
        '</g>';
    }
  };

  var curImg = '';

  CHARMS.img = function () {
    return '<g filter="url(#lydi-shadow)">' +
      bail(-20) +
      '<image href="' + esc(curImg) + '" x="-17" y="-17" width="34" height="34" preserveAspectRatio="xMidYMid meet"/>' +
      '</g>';
  };

  CHARMS.umum = function () {
    return '<g filter="url(#lydi-shadow)">' +
      bail(-19.5) + disc +
      '<circle r="6.8" fill="url(#lydi-pearl)" stroke="' + GOLD + '" stroke-width="1"/>' +
      '<ellipse cx="-2" cy="-2.4" rx="1.9" ry="1.1" fill="#fff" opacity=".88"/>' +
      '</g>';
  };

  function charmKey(nama) {
    var n = String(nama || '').toLowerCase();
    if (n.indexOf('pita') > -1) return 'pita';
    if (n.indexOf('cameo') > -1 || n.indexOf('hati') > -1) return 'cameo';
    if (n.indexOf('kupu') > -1) return 'kupu';
    if (n.indexOf('bunga') > -1 || n.indexOf('renda') > -1 || n.indexOf('mawar') > -1) return 'bunga';
    if (n.indexOf('bulan') > -1 || n.indexOf('sabit') > -1) return 'bulan';
    return n ? 'umum' : '';
  }

  function defsCommon() {
    return '<defs>' +
      '<radialGradient id="lydi-bg-glow" cx="50%" cy="46%" r="55%">' +
        '<stop offset="0%" stop-color="#FFFDFC" stop-opacity="0.9"/>' +
        '<stop offset="70%" stop-color="#F9ECEF" stop-opacity="0.45"/>' +
        '<stop offset="100%" stop-color="#F4D2DC" stop-opacity="0"/>' +
      '</radialGradient>' +
      '<radialGradient id="lydi-disc" cx=".35" cy=".3" r=".8">' +
        '<stop offset="0" stop-color="#FFF6F8"/><stop offset="1" stop-color="' + BLUSH + '"/>' +
      '</radialGradient>' +
      '<radialGradient id="lydi-pearl" cx=".35" cy=".3" r=".8">' +
        '<stop offset="0" stop-color="#fff"/><stop offset=".6" stop-color="#F3EEE8"/><stop offset="1" stop-color="#CFC4B6"/>' +
      '</radialGradient>' +
      '<linearGradient id="lydi-letter-cube" x1="0" y1="0" x2="0.8" y2="1">' +
        '<stop offset="0%" stop-color="#FFFFFF"/>' +
        '<stop offset="55%" stop-color="#FDF5F7"/>' +
        '<stop offset="100%" stop-color="#EAD2D9"/>' +
      '</linearGradient>' +
      '<filter id="lydi-shadow" x="-25%" y="-25%" width="150%" height="150%">' +
        '<feDropShadow dx="0" dy="2.2" stdDeviation="2" flood-color="#7E4553" flood-opacity="0.16"/>' +
      '</filter>' +
      '</defs>';
  }

  function charmSVG(nama, img) {
    curImg = img || '';
    var k = curImg ? 'img' : charmKey(nama);
    if (!k) return '';
    return '<svg viewBox="-24 -26 48 52" xmlns="http://www.w3.org/2000/svg">' +
      defsCommon() + CHARMS[k]() + '</svg>';
  }

  function jenisKey(str) {
    var n = String(str || '').toLowerCase();
    if (n.indexOf('kalung') > -1 || n.indexOf('neck') > -1) return 'kalung';
    if (n.indexOf('cincin') > -1) return 'cincin';
    if (n.indexOf('ganci') > -1 || n.indexOf('gantung') > -1 || n.indexOf('keychain') > -1 || n.indexOf('bag') > -1) return 'ganci';
    return 'gelang';
  }

  function beadSVG(x, y, r, hex) {
    return '<g filter="url(#lydi-shadow)">' +
      '<circle cx="' + x.toFixed(1) + '" cy="' + y.toFixed(1) +
      '" r="' + r.toFixed(1) + '" fill="url(#' + gid(hex) +
      ')" stroke="' + shade(hex, -0.35) + '" stroke-width=".6"/>' +
      '<ellipse cx="' + (x - r * 0.32).toFixed(1) + '" cy="' + (y - r * 0.36).toFixed(1) +
      '" rx="' + (r * 0.32).toFixed(1) + '" ry="' + (r * 0.19).toFixed(1) +
      '" transform="rotate(-25 ' + (x - r * 0.32).toFixed(1) + ' ' + (y - r * 0.36).toFixed(1) + ')" fill="#fff" opacity=".82"/>' +
      '<circle cx="' + (x + r * 0.25).toFixed(1) + '" cy="' + (y + r * 0.28).toFixed(1) +
      '" r="' + (r * 0.12).toFixed(1) + '" fill="#fff" opacity=".35"/>' +
      '</g>';
  }

  /* ---------- Satu Butir Manik Huruf Kubus di Atas Tali ---------- */
  function letterBeadSVG(x, y, size, ch, deg) {
    var half = size / 2;
    var rx = Math.max(3.5, size * 0.24);
    var fs = size * 0.56;
    var rot = deg ? ' rotate(' + deg.toFixed(1) + ')' : '';

    return '<g transform="translate(' + x.toFixed(1) + ',' + y.toFixed(1) + ')' + rot + '" filter="url(#lydi-shadow)">' +
      /* Sisi ketebalan kubus */
      '<rect x="' + (-half).toFixed(1) + '" y="' + (-half + 1.5).toFixed(1) + '" width="' + size.toFixed(1) + '" height="' + size.toFixed(1) +
      '" rx="' + rx.toFixed(1) + '" fill="' + shade(BLUSH, -0.24) + '" stroke="' + GOLD + '" stroke-width=".85" opacity=".88"/>' +
      /* Badan kubus huruf */
      '<rect x="' + (-half).toFixed(1) + '" y="' + (-half).toFixed(1) + '" width="' + size.toFixed(1) + '" height="' + size.toFixed(1) +
      '" rx="' + rx.toFixed(1) + '" fill="url(#lydi-letter-cube)" stroke="' + GOLD + '" stroke-width="1.15"/>' +
      /* Bingkai dalam lembut */
      '<rect x="' + (-half + 1.6).toFixed(1) + '" y="' + (-half + 1.6).toFixed(1) +
      '" width="' + Math.max(2, size - 3.2).toFixed(1) + '" height="' + Math.max(2, size - 3.2).toFixed(1) +
      '" rx="' + Math.max(2, rx - 1.2).toFixed(1) + '" fill="none" stroke="#fff" stroke-width=".65" opacity=".75"/>' +
      /* Kilau glossy */
      '<ellipse cx="' + (-half * 0.42).toFixed(1) + '" cy="' + (-half * 0.46).toFixed(1) +
      '" rx="' + (size * 0.22).toFixed(1) + '" ry="' + (size * 0.11).toFixed(1) +
      '" transform="rotate(-24 ' + (-half * 0.42).toFixed(1) + ' ' + (-half * 0.46).toFixed(1) + ')" fill="#fff" opacity=".88"/>' +
      /* Huruf inisial */
      '<text x="0" y="' + (fs * 0.35).toFixed(1) +
      '" text-anchor="middle" font-family="Georgia, \'Times New Roman\', serif" font-size="' + fs.toFixed(1) +
      '" font-weight="700" fill="' + DEEP + '">' + esc(ch.toUpperCase()) + '</text>' +
      '</g>';
  }

  /* Susun gabungan: separuh manik kiri + huruf inisial di tengah + separuh manik kanan */
  function buildStrandItems(beads, ini) {
    var items = [];
    var half = Math.ceil(beads.length / 2);

    for (var i = 0; i < half; i++) {
      items.push({ type: 'bead', hex: beads[i] });
    }
    for (var j = 0; j < ini.length; j++) {
      items.push({ type: 'letter', ch: ini[j] });
    }
    for (var k = half; k < beads.length; k++) {
      items.push({ type: 'bead', hex: beads[k] });
    }
    return items;
  }

  function charmAt(cx, cy, k) {
    return '<g transform="translate(' + cx + ',' + cy + ')">' + CHARMS[k]() + '</g>';
  }

  function threadPath(d, thread, w) {
    return '<path d="' + d + '" fill="none" stroke="' + shade(thread, -0.22) + '" stroke-width="' + (w + 1.2) + '" stroke-linecap="round" opacity=".45"/>' +
      '<path d="' + d + '" fill="none" stroke="' + shade(thread, -0.1) + '" stroke-width="' + w + '" stroke-linecap="round"/>' +
      '<path d="' + d + '" fill="none" stroke="' + shade(thread, 0.42) + '" stroke-width="1.35" opacity=".78" stroke-linecap="round"/>';
  }

  function topBow(cx, y) {
    return '<g transform="translate(' + cx + ',' + y + ')" filter="url(#lydi-shadow)">' +
      '<path d="M-2 1 C-11 -9 -19 -6 -17 0.5 C-15.5 7 -7 6 -2 1.5Z" fill="' + BLUSH + '" stroke="' + ROSE + '" stroke-width="1.1"/>' +
      '<path d="M2 1 C11 -9 19 -6 17 0.5 C15.5 7 7 6 2 1.5Z" fill="' + BLUSH + '" stroke="' + ROSE + '" stroke-width="1.1"/>' +
      '<path d="M-2.5 2.5 L-7.5 10.5 L-3.5 8.8 L-1.5 11Z" fill="' + PINK + '" stroke="' + ROSE + '" stroke-width=".75"/>' +
      '<path d="M2.5 2.5 L7.5 10.5 L3.5 8.8 L1.5 11Z" fill="' + PINK + '" stroke="' + ROSE + '" stroke-width=".75"/>' +
      '<ellipse rx="3.4" ry="2.8" fill="' + IVORY + '" stroke="' + GOLD + '" stroke-width="1.1"/>' +
      '</g>';
  }

  var LAYOUT = {
    /* ================= GELANG ================= */
    gelang: function (c) {
      var cx = 160, cy = 136, R = 86, o = '';
      var items = buildStrandItems(c.beads, c.ini);
      var total = items.length;

      o += '<circle cx="' + cx + '" cy="' + cy + '" r="122" fill="url(#lydi-bg-glow)"/>';
      o += '<circle cx="' + cx + '" cy="' + cy + '" r="' + (R + 28) +
        '" fill="none" stroke="' + GOLD + '" stroke-width=".85" stroke-dasharray="2.5 4.5" opacity=".55"/>';

      o += topBow(cx, 24);

      o += '<circle cx="' + cx + '" cy="' + (cy + 3) + '" r="' + R +
        '" fill="none" stroke="' + shade(c.thread, -0.25) + '" stroke-width="5" opacity=".28"/>';
      o += '<circle cx="' + cx + '" cy="' + cy + '" r="' + R +
        '" fill="none" stroke="' + shade(c.thread, -0.1) + '" stroke-width="4.2"/>';
      o += '<circle cx="' + cx + '" cy="' + cy + '" r="' + R +
        '" fill="none" stroke="' + shade(c.thread, 0.42) + '" stroke-width="1.35" opacity=".78"/>';

      if (total) {
        var radius = Math.max(6.5, Math.min(13, (2 * Math.PI * R / total) * 0.45));
        var tile = radius * 1.9;

        /* Jika ada inisial, pusatkan rangkaian di bagian depan/bawah (90 deg) agar terbaca tegak */
        if (c.ini.length) {
          var stepDeg = Math.min(20, 320 / total);
          var span = stepDeg * total;
          items.forEach(function (it, i) {
            /* Susun dari kanan ke kiri di sisi bawah agar huruf terbaca normal kiri -> kanan */
            var deg = 90 + span * (0.5 - (i + 0.5) / total);
            var rad = deg * Math.PI / 180;
            var x = cx + R * Math.cos(rad);
            var y = cy + R * Math.sin(rad);
            if (it.type === 'letter') {
              o += letterBeadSVG(x, y, tile, it.ch, deg - 90);
            } else {
              o += beadSVG(x, y, radius, it.hex);
            }
          });
        } else {
          items.forEach(function (it, i) {
            var a = -Math.PI / 2 + (2 * Math.PI * (i + 0.5)) / total;
            o += beadSVG(cx + R * Math.cos(a), cy + R * Math.sin(a), radius, it.hex);
          });
        }
      }

      if (c.k) o += charmAt(cx, cy + R + 32, c.k);
      return o;
    },

    /* ================= KALUNG ================= */
    kalung: function (c) {
      var P0 = { x: 48, y: 36 }, P1 = { x: 68, y: 215 }, P2 = { x: 252, y: 215 }, P3 = { x: 272, y: 36 };
      var items = buildStrandItems(c.beads, c.ini);
      var total = items.length;

      function bez(t) {
        var u = 1 - t;
        return {
          x: u * u * u * P0.x + 3 * u * u * t * P1.x + 3 * u * t * t * P2.x + t * t * t * P3.x,
          y: u * u * u * P0.y + 3 * u * u * t * P1.y + 3 * u * t * t * P2.y + t * t * t * P3.y
        };
      }

      var tab = [{ l: 0, p: bez(0) }], L = 0, N = 160, i, p, q;
      for (i = 1; i <= N; i++) {
        p = bez(i / N); q = tab[i - 1].p;
        L += Math.sqrt((p.x - q.x) * (p.x - q.x) + (p.y - q.y) * (p.y - q.y));
        tab.push({ l: L, p: p });
      }

      function at(len) {
        var j = 1;
        while (j < tab.length - 1 && tab[j].l < len) j++;
        var a = tab[j - 1], b = tab[j], f = (len - a.l) / ((b.l - a.l) || 1);
        var ang = Math.atan2(b.p.y - a.p.y, b.p.x - a.p.x) * 180 / Math.PI;
        return {
          x: a.p.x + (b.p.x - a.p.x) * f,
          y: a.p.y + (b.p.y - a.p.y) * f,
          deg: ang
        };
      }

      var d = 'M' + P0.x + ' ' + P0.y + ' C' + P1.x + ' ' + P1.y + ' ' + P2.x + ' ' + P2.y + ' ' + P3.x + ' ' + P3.y;
      var o = '<circle cx="160" cy="145" r="122" fill="url(#lydi-bg-glow)"/>';
      o += threadPath(d, c.thread, 3.8);

      o += '<g filter="url(#lydi-shadow)">' +
        '<circle cx="' + P0.x + '" cy="' + P0.y + '" r="4.5" fill="' + IVORY + '" stroke="' + GOLD + '" stroke-width="1.7"/>' +
        '<circle cx="' + P3.x + '" cy="' + P3.y + '" r="4.5" fill="' + IVORY + '" stroke="' + GOLD + '" stroke-width="1.7"/>' +
        '</g>';

      if (total) {
        var maxSpan = 0.86 * L;
        var sp = Math.min(22, maxSpan / total);
        var r = Math.max(4.5, Math.min(10.5, sp * 0.45));
        var tile = r * 1.95;
        var usedSpan = sp * total;
        var startL = (L - usedSpan) / 2;

        items.forEach(function (it, j) {
          var pt = at(startL + sp * (j + 0.5));
          if (it.type === 'letter') {
            o += letterBeadSVG(pt.x, pt.y, tile, it.ch, pt.deg);
          } else {
            o += beadSVG(pt.x, pt.y, r, it.hex);
          }
        });
      }

      if (c.k) o += charmAt(160, bez(0.5).y + 34, c.k);
      return o;
    },

    /* ================= CINCIN ================= */
    cincin: function (c) {
      var cx = 160, cy = 132, R = 56, o = '';
      var items = buildStrandItems(c.beads, c.ini);
      var total = items.length;

      o += '<circle cx="' + cx + '" cy="' + cy + '" r="106" fill="url(#lydi-bg-glow)"/>';
      o += '<circle cx="' + cx + '" cy="' + cy + '" r="' + (R + 18) +
        '" fill="none" stroke="' + GOLD + '" stroke-width=".8" stroke-dasharray="2 4" opacity=".5"/>';

      o += '<circle cx="' + cx + '" cy="' + (cy + 2.5) + '" r="' + R +
        '" fill="none" stroke="' + shade(c.thread, -0.25) + '" stroke-width="9" opacity=".24"/>';
      o += '<circle cx="' + cx + '" cy="' + cy + '" r="' + R +
        '" fill="none" stroke="' + shade(c.thread, -0.1) + '" stroke-width="8.2"/>';
      o += '<circle cx="' + cx + '" cy="' + cy + '" r="' + (R - 2) +
        '" fill="none" stroke="' + shade(c.thread, 0.45) + '" stroke-width="1.6" opacity=".72"/>';

      /* Penuhi bagian DEPAN / BAWAH cincin dulu (sudut +90 deg, searah charm) */
      if (total) {
        var r = total <= 6 ? 9.5 : Math.max(5.5, Math.min(9.5, (R * 4.4 / total) * 0.44));
        var tile = r * 1.9;
        var arcPerItem = ((r * 2.15) / R) * (180 / Math.PI);
        var span = Math.min(285, arcPerItem * total);

        items.forEach(function (it, i) {
          /* Mulai dari depan bawah (90 deg) dan melebar seimbang ke kiri & kanan */
          var deg = 90 + span * (0.5 - (i + 0.5) / total);
          var rad = deg * Math.PI / 180;
          var x = cx + R * Math.cos(rad);
          var y = cy + R * Math.sin(rad);

          if (it.type === 'letter') {
            o += letterBeadSVG(x, y, tile, it.ch, deg - 90);
          } else {
            o += beadSVG(x, y, r, it.hex);
          }
        });
      }

      if (c.k) o += charmAt(cx, cy + R + 32, c.k);
      return o;
    },

    /* ================= GANCI ================= */
    ganci: function (c) {
      var cx = 160, o = '';
      var items = buildStrandItems(c.beads, c.ini);
      var total = items.length;

      o += '<circle cx="' + cx + '" cy="145" r="118" fill="url(#lydi-bg-glow)"/>';

      o += '<g filter="url(#lydi-shadow)">' +
        '<circle cx="' + cx + '" cy="36" r="20.5" fill="none" stroke="' + GOLD + '" stroke-width="3.2"/>' +
        '<circle cx="' + cx + '" cy="36" r="18.8" fill="none" stroke="' + IVORY + '" stroke-width=".9" opacity=".7"/>' +
        '<ellipse cx="' + cx + '" cy="65" rx="5.2" ry="9.2" fill="none" stroke="' + GOLD + '" stroke-width="2.1"/>' +
        '<ellipse cx="' + cx + '" cy="79" rx="8.2" ry="4.6" fill="none" stroke="' + GOLD + '" stroke-width="2.1"/>' +
        '</g>';

      var y0 = 86, zone = 152;
      var sp = total ? Math.min(24, zone / total) : 24;
      var r = Math.max(4, Math.min(10.5, sp * 0.45));
      var tile = r * 1.95;
      var end = total ? (y0 + sp * total) : (y0 + 34);

      o += '<line x1="' + cx + '" y1="82" x2="' + cx + '" y2="' + (end + 2) +
           '" stroke="' + shade(c.thread, -0.22) + '" stroke-width="4.5" stroke-linecap="round" opacity=".3"/>';
      o += '<line x1="' + cx + '" y1="82" x2="' + cx + '" y2="' + (end + 2) +
           '" stroke="' + shade(c.thread, -0.1) + '" stroke-width="3.6" stroke-linecap="round"/>';
      o += '<line x1="' + cx + '" y1="82" x2="' + cx + '" y2="' + (end + 2) +
           '" stroke="' + shade(c.thread, 0.4) + '" stroke-width="1.1" stroke-linecap="round" opacity=".75"/>';

      items.forEach(function (it, i) {
        var y = y0 + sp * (i + 0.5);
        if (it.type === 'letter') {
          o += letterBeadSVG(cx, y, tile, it.ch, 0);
        } else {
          o += beadSVG(cx, y, r, it.hex);
        }
      });

      if (c.k) o += charmAt(cx, end + 30, c.k);
      return o;
    }
  };

  function render(svg, s) {
    var beads = s.beads || [];
    var c = {
      beads: beads,
      n: beads.length,
      thread: s.matHex || '#D9A394',
      ini: String(s.initials || '').replace(/\s/g, '').split('').slice(0, 3),
      k: s.charmImg ? 'img' : charmKey(s.charmNama)
    };
    curImg = s.charmImg || '';

    var seen = {}, grads = '';
    beads.forEach(function (hex) {
      if (seen[hex]) return;
      seen[hex] = 1;
      grads += '<radialGradient id="' + gid(hex) + '" cx=".32" cy=".28" r=".82">' +
        '<stop offset="0" stop-color="' + shade(hex, 0.8) + '"/>' +
        '<stop offset=".48" stop-color="' + hex + '"/>' +
        '<stop offset="1" stop-color="' + shade(hex, -0.32) + '"/></radialGradient>';
    });

    svg.innerHTML = defsCommon().replace('</defs>', grads + '</defs>') + LAYOUT[jenisKey(s.jenis)](c);
  }

  global.LydiPreview = {
    render: render,
    charmSVG: charmSVG,
    charmKey: charmKey,
    jenisKey: jenisKey
  };
})(window);
ruf inisial dirangkai langsung di atas tali di antara manik-manik.
- Cincin terisi dari bagian depan/bawah (searah charm) lalu melebar ke samping.
- Pakai: LydiPreview.render(svgElement, state)
 */
(function (global) {
  var GOLD = '#C19E7B',
      ROSE = '#A86473',
      DEEP = '#7E4553',
      BLUSH = '#F4D2DC',
      IVORY = '#FFFDFB',
      PINK = '#E8A9B8';

  function shade(hex, amt) {
    var h = String(hex || '#EFE9E1').replace('#', '');
    if (h.length === 3) h = h.split('').map(function (c) { return c + c; }).join('');
    var n = parseInt(h, 16), r = n >> 16, g = (n >> 8) & 255, b = n & 255;
    var t = amt < 0 ? 0 : 255, p = Math.abs(amt);
    function m(v) { return Math.round((t - v) * p + v); }
    return '#' + [m(r), m(g), m(b)].map(function (x) {
      return ('0' + x.toString(16)).slice(-2);
    }).join('');
  }

  function gid(hex) {
    return 'lydi-bd-' + String(hex).replace(/[^a-zA-Z0-9]/g, '');
  }

  function esc(s) {
    return String(s).replace(/[&<>"]/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c];
    });
  }

  function bail(y) {
    return '<circle cx="0" cy="' + y + '" r="3.4" fill="none" stroke="' + GOLD + '" stroke-width="1.6"/>';
  }

  var disc = '<circle r="16.5" fill="url(#lydi-disc)" stroke="' + GOLD + '" stroke-width="1.5" filter="url(#lydi-shadow)"/>';

  var CHARMS = {
    pita: function () {
      return '<g filter="url(#lydi-shadow)">' +
        bail(-19.5) + disc +
        '<path d="M-1 0 C-9 -10 -15 -7 -13.5 0 C-12 7.5 -6 7.5 -1 1Z" fill="' + ROSE + '"/>' +
        '<path d="M1 0 C9 -10 15 -7 13.5 0 C12 7.5 6 7.5 1 1Z" fill="' + ROSE + '"/>' +
        '<path d="M-2 2 L-7.5 11.5 L-3 9.5 L-1 12.5Z" fill="' + DEEP + '"/>' +
        '<path d="M2 2 L7.5 11.5 L3 9.5 L1 12.5Z" fill="' + DEEP + '"/>' +
        '<rect x="-2.6" y="-3.2" width="5.2" height="6.4" rx="2" fill="' + IVORY + '" stroke="' + GOLD + '" stroke-width=".9"/>' +
        '</g>';
    },

    cameo: function () {
      return '<g filter="url(#lydi-shadow)">' +
        bail(-19.5) +
        '<path transform="scale(1.25)" d="M0 11 C-17 -1 -12 -13 -5 -11 C-2 -10 0 -7 0 -6 C0 -7 2 -10 5 -11 C12 -13 17 -1 0 11Z" fill="' + BLUSH + '" stroke="' + GOLD + '" stroke-width="1.3"/>' +
        '<circle cx="0" cy="-1" r="6" fill="url(#lydi-pearl)" stroke="' + GOLD + '" stroke-width="1"/>' +
        '<ellipse cx="-1.9" cy="-3.1" rx="1.7" ry="1.1" fill="#fff" opacity=".9"/>' +
        '</g>';
    },

    kupu: function () {
      return '<g filter="url(#lydi-shadow)">' +
        bail(-17.5) +
        '<path d="M0 -1 C-6 -14 -17 -12 -14 -3 C-12 2 -5 2 0 0Z" fill="' + PINK + '" stroke="' + ROSE + '" stroke-width=".85"/>' +
        '<path d="M0 -1 C6 -14 17 -12 14 -3 C12 2 5 2 0 0Z" fill="' + PINK + '" stroke="' + ROSE + '" stroke-width=".85"/>' +
        '<path d="M0 1 C-5 2 -12 4 -10 11 C-8 15 -2 11 0 3Z" fill="' + BLUSH + '" stroke="' + ROSE + '" stroke-width=".85"/>' +
        '<path d="M0 1 C5 2 12 4 10 11 C8 15 2 11 0 3Z" fill="' + BLUSH + '" stroke="' + ROSE + '" stroke-width=".85"/>' +
        '<circle cx="-8" cy="-5" r="1.7" fill="' + IVORY + '"/><circle cx="8" cy="-5" r="1.7" fill="' + IVORY + '"/>' +
        '<rect x="-1" y="-6" width="2" height="14" rx="1" fill="' + DEEP + '"/>' +
        '<path d="M0 -6 Q-3 -12 -6 -13 M0 -6 Q3 -12 6 -13" fill="none" stroke="' + DEEP + '" stroke-width=".95" stroke-linecap="round"/>' +
        '</g>';
    },

    bunga: function () {
      var lace = '';
      for (var i = 0; i < 10; i++) {
        var a = (i / 10) * Math.PI * 2;
        lace += '<circle cx="' + (Math.cos(a) * 14).toFixed(2) +
          '" cy="' + (Math.sin(a) * 14).toFixed(2) +
          '" r="3.4" fill="' + IVORY + '" stroke="' + GOLD + '" stroke-width=".85"/>';
      }
      return '<g filter="url(#lydi-shadow)">' +
        bail(-20.5) + lace +
        '<circle r="13.5" fill="' + IVORY + '"/>' +
        '<circle r="9.2" fill="' + PINK + '" stroke="' + ROSE + '" stroke-width=".85"/>' +
        '<circle r="6" fill="#DB8FA3" stroke="' + ROSE + '" stroke-width=".85"/>' +
        '<circle r="3" fill="' + ROSE + '"/>' +
        '<path d="M-5 -2 Q0 -7 5 -2 M-4 3 Q0 7 4 3" fill="none" stroke="' + IVORY + '" stroke-width=".95" opacity=".85"/>' +
        '</g>';
    },

    bulan: function () {
      return '<g filter="url(#lydi-shadow)">' +
        bail(-16) +
        '<path d="M3 -14 A14 14 0 1 0 3 14 A10.5 10.5 0 1 1 3 -14Z" fill="#E9D8F0" stroke="' + GOLD + '" stroke-width="1.4"/>' +
        '<path d="M7 -8 L8.2 -4.2 L12 -3 L8.2 -1.8 L7 2 L5.8 -1.8 L2 -3 L5.8 -4.2Z" fill="' + GOLD + '"/>' +
        '</g>';
    }
  };

  var curImg = '';

  CHARMS.img = function () {
    return '<g filter="url(#lydi-shadow)">' +
      bail(-20) +
      '<image href="' + esc(curImg) + '" x="-17" y="-17" width="34" height="34" preserveAspectRatio="xMidYMid meet"/>' +
      '</g>';
  };

  CHARMS.umum = function () {
    return '<g filter="url(#lydi-shadow)">' +
      bail(-19.5) + disc +
      '<circle r="6.8" fill="url(#lydi-pearl)" stroke="' + GOLD + '" stroke-width="1"/>' +
      '<ellipse cx="-2" cy="-2.4" rx="1.9" ry="1.1" fill="#fff" opacity=".88"/>' +
      '</g>';
  };

  function charmKey(nama) {
    var n = String(nama || '').toLowerCase();
    if (n.indexOf('pita') > -1) return 'pita';
    if (n.indexOf('cameo') > -1 || n.indexOf('hati') > -1) return 'cameo';
    if (n.indexOf('kupu') > -1) return 'kupu';
    if (n.indexOf('bunga') > -1 || n.indexOf('renda') > -1 || n.indexOf('mawar') > -1) return 'bunga';
    if (n.indexOf('bulan') > -1 || n.indexOf('sabit') > -1) return 'bulan';
    return n ? 'umum' : '';
  }

  function defsCommon() {
    return '<defs>' +
      '<radialGradient id="lydi-bg-glow" cx="50%" cy="46%" r="55%">' +
        '<stop offset="0%" stop-color="#FFFDFC" stop-opacity="0.9"/>' +
        '<stop offset="70%" stop-color="#F9ECEF" stop-opacity="0.45"/>' +
        '<stop offset="100%" stop-color="#F4D2DC" stop-opacity="0"/>' +
      '</radialGradient>' +
      '<radialGradient id="lydi-disc" cx=".35" cy=".3" r=".8">' +
        '<stop offset="0" stop-color="#FFF6F8"/><stop offset="1" stop-color="' + BLUSH + '"/>' +
      '</radialGradient>' +
      '<radialGradient id="lydi-pearl" cx=".35" cy=".3" r=".8">' +
        '<stop offset="0" stop-color="#fff"/><stop offset=".6" stop-color="#F3EEE8"/><stop offset="1" stop-color="#CFC4B6"/>' +
      '</radialGradient>' +
      '<linearGradient id="lydi-letter-cube" x1="0" y1="0" x2="0.8" y2="1">' +
        '<stop offset="0%" stop-color="#FFFFFF"/>' +
        '<stop offset="55%" stop-color="#FDF5F7"/>' +
        '<stop offset="100%" stop-color="#EAD2D9"/>' +
      '</linearGradient>' +
      '<filter id="lydi-shadow" x="-25%" y="-25%" width="150%" height="150%">' +
        '<feDropShadow dx="0" dy="2.2" stdDeviation="2" flood-color="#7E4553" flood-opacity="0.16"/>' +
      '</filter>' +
      '</defs>';
  }

  function charmSVG(nama, img) {
    curImg = img || '';
    var k = curImg ? 'img' : charmKey(nama);
    if (!k) return '';
    return '<svg viewBox="-24 -26 48 52" xmlns="http://www.w3.org/2000/svg">' +
      defsCommon() + CHARMS[k]() + '</svg>';
  }

  function jenisKey(str) {
    var n = String(str || '').toLowerCase();
    if (n.indexOf('kalung') > -1 || n.indexOf('neck') > -1) return 'kalung';
    if (n.indexOf('cincin') > -1) return 'cincin';
    if (n.indexOf('ganci') > -1 || n.indexOf('gantung') > -1 || n.indexOf('keychain') > -1 || n.indexOf('bag') > -1) return 'ganci';
    return 'gelang';
  }

  function beadSVG(x, y, r, hex) {
    return '<g filter="url(#lydi-shadow)">' +
      '<circle cx="' + x.toFixed(1) + '" cy="' + y.toFixed(1) +
      '" r="' + r.toFixed(1) + '" fill="url(#' + gid(hex) +
      ')" stroke="' + shade(hex, -0.35) + '" stroke-width=".6"/>' +
      '<ellipse cx="' + (x - r * 0.32).toFixed(1) + '" cy="' + (y - r * 0.36).toFixed(1) +
      '" rx="' + (r * 0.32).toFixed(1) + '" ry="' + (r * 0.19).toFixed(1) +
      '" transform="rotate(-25 ' + (x - r * 0.32).toFixed(1) + ' ' + (y - r * 0.36).toFixed(1) + ')" fill="#fff" opacity=".82"/>' +
      '<circle cx="' + (x + r * 0.25).toFixed(1) + '" cy="' + (y + r * 0.28).toFixed(1) +
      '" r="' + (r * 0.12).toFixed(1) + '" fill="#fff" opacity=".35"/>' +
      '</g>';
  }

  /* ---------- Satu Butir Manik Huruf Kubus di Atas Tali ---------- */
  function letterBeadSVG(x, y, size, ch, deg) {
    var half = size / 2;
    var rx = Math.max(3.5, size * 0.24);
    var fs = size * 0.56;
    var rot = deg ? ' rotate(' + deg.toFixed(1) + ')' : '';

    return '<g transform="translate(' + x.toFixed(1) + ',' + y.toFixed(1) + ')' + rot + '" filter="url(#lydi-shadow)">' +
      /* Sisi ketebalan kubus */
      '<rect x="' + (-half).toFixed(1) + '" y="' + (-half + 1.5).toFixed(1) + '" width="' + size.toFixed(1) + '" height="' + size.toFixed(1) +
      '" rx="' + rx.toFixed(1) + '" fill="' + shade(BLUSH, -0.24) + '" stroke="' + GOLD + '" stroke-width=".85" opacity=".88"/>' +
      /* Badan kubus huruf */
      '<rect x="' + (-half).toFixed(1) + '" y="' + (-half).toFixed(1) + '" width="' + size.toFixed(1) + '" height="' + size.toFixed(1) +
      '" rx="' + rx.toFixed(1) + '" fill="url(#lydi-letter-cube)" stroke="' + GOLD + '" stroke-width="1.15"/>' +
      /* Bingkai dalam lembut */
      '<rect x="' + (-half + 1.6).toFixed(1) + '" y="' + (-half + 1.6).toFixed(1) +
      '" width="' + Math.max(2, size - 3.2).toFixed(1) + '" height="' + Math.max(2, size - 3.2).toFixed(1) +
      '" rx="' + Math.max(2, rx - 1.2).toFixed(1) + '" fill="none" stroke="#fff" stroke-width=".65" opacity=".75"/>' +
      /* Kilau glossy */
      '<ellipse cx="' + (-half * 0.42).toFixed(1) + '" cy="' + (-half * 0.46).toFixed(1) +
      '" rx="' + (size * 0.22).toFixed(1) + '" ry="' + (size * 0.11).toFixed(1) +
      '" transform="rotate(-24 ' + (-half * 0.42).toFixed(1) + ' ' + (-half * 0.46).toFixed(1) + ')" fill="#fff" opacity=".88"/>' +
      /* Huruf inisial */
      '<text x="0" y="' + (fs * 0.35).toFixed(1) +
      '" text-anchor="middle" font-family="Georgia, \'Times New Roman\', serif" font-size="' + fs.toFixed(1) +
      '" font-weight="700" fill="' + DEEP + '">' + esc(ch.toUpperCase()) + '</text>' +
      '</g>';
  }

  /* Susun gabungan: separuh manik kiri + huruf inisial di tengah + separuh manik kanan */
  function buildStrandItems(beads, ini) {
    var items = [];
    var half = Math.ceil(beads.length / 2);

    for (var i = 0; i < half; i++) {
      items.push({ type: 'bead', hex: beads[i] });
    }
    for (var j = 0; j < ini.length; j++) {
      items.push({ type: 'letter', ch: ini[j] });
    }
    for (var k = half; k < beads.length; k++) {
      items.push({ type: 'bead', hex: beads[k] });
    }
    return items;
  }

  function charmAt(cx, cy, k) {
    return '<g transform="translate(' + cx + ',' + cy + ')">' + CHARMS[k]() + '</g>';
  }

  function threadPath(d, thread, w) {
    return '<path d="' + d + '" fill="none" stroke="' + shade(thread, -0.22) + '" stroke-width="' + (w + 1.2) + '" stroke-linecap="round" opacity=".45"/>' +
      '<path d="' + d + '" fill="none" stroke="' + shade(thread, -0.1) + '" stroke-width="' + w + '" stroke-linecap="round"/>' +
      '<path d="' + d + '" fill="none" stroke="' + shade(thread, 0.42) + '" stroke-width="1.35" opacity=".78" stroke-linecap="round"/>';
  }

  function topBow(cx, y) {
    return '<g transform="translate(' + cx + ',' + y + ')" filter="url(#lydi-shadow)">' +
      '<path d="M-2 1 C-11 -9 -19 -6 -17 0.5 C-15.5 7 -7 6 -2 1.5Z" fill="' + BLUSH + '" stroke="' + ROSE + '" stroke-width="1.1"/>' +
      '<path d="M2 1 C11 -9 19 -6 17 0.5 C15.5 7 7 6 2 1.5Z" fill="' + BLUSH + '" stroke="' + ROSE + '" stroke-width="1.1"/>' +
      '<path d="M-2.5 2.5 L-7.5 10.5 L-3.5 8.8 L-1.5 11Z" fill="' + PINK + '" stroke="' + ROSE + '" stroke-width=".75"/>' +
      '<path d="M2.5 2.5 L7.5 10.5 L3.5 8.8 L1.5 11Z" fill="' + PINK + '" stroke="' + ROSE + '" stroke-width=".75"/>' +
      '<ellipse rx="3.4" ry="2.8" fill="' + IVORY + '" stroke="' + GOLD + '" stroke-width="1.1"/>' +
      '</g>';
  }

  var LAYOUT = {
    /* ================= GELANG ================= */
    gelang: function (c) {
      var cx = 160, cy = 136, R = 86, o = '';
      var items = buildStrandItems(c.beads, c.ini);
      var total = items.length;

      o += '<circle cx="' + cx + '" cy="' + cy + '" r="122" fill="url(#lydi-bg-glow)"/>';
      o += '<circle cx="' + cx + '" cy="' + cy + '" r="' + (R + 28) +
        '" fill="none" stroke="' + GOLD + '" stroke-width=".85" stroke-dasharray="2.5 4.5" opacity=".55"/>';

      o += topBow(cx, 24);

      o += '<circle cx="' + cx + '" cy="' + (cy + 3) + '" r="' + R +
        '" fill="none" stroke="' + shade(c.thread, -0.25) + '" stroke-width="5" opacity=".28"/>';
      o += '<circle cx="' + cx + '" cy="' + cy + '" r="' + R +
        '" fill="none" stroke="' + shade(c.thread, -0.1) + '" stroke-width="4.2"/>';
      o += '<circle cx="' + cx + '" cy="' + cy + '" r="' + R +
        '" fill="none" stroke="' + shade(c.thread, 0.42) + '" stroke-width="1.35" opacity=".78"/>';

      if (total) {
        var radius = Math.max(6.5, Math.min(13, (2 * Math.PI * R / total) * 0.45));
        var tile = radius * 1.9;

        /* Jika ada inisial, pusatkan rangkaian di bagian depan/bawah (90 deg) agar terbaca tegak */
        if (c.ini.length) {
          var stepDeg = Math.min(20, 320 / total);
          var span = stepDeg * total;
          items.forEach(function (it, i) {
            /* Susun dari kanan ke kiri di sisi bawah agar huruf terbaca normal kiri -> kanan */
            var deg = 90 + span * (0.5 - (i + 0.5) / total);
            var rad = deg * Math.PI / 180;
            var x = cx + R * Math.cos(rad);
            var y = cy + R * Math.sin(rad);
            if (it.type === 'letter') {
              o += letterBeadSVG(x, y, tile, it.ch, deg - 90);
            } else {
              o += beadSVG(x, y, radius, it.hex);
            }
          });
        } else {
          items.forEach(function (it, i) {
            var a = -Math.PI / 2 + (2 * Math.PI * (i + 0.5)) / total;
            o += beadSVG(cx + R * Math.cos(a), cy + R * Math.sin(a), radius, it.hex);
          });
        }
      }

      if (c.k) o += charmAt(cx, cy + R + 32, c.k);
      return o;
    },

    /* ================= KALUNG ================= */
    kalung: function (c) {
      var P0 = { x: 48, y: 36 }, P1 = { x: 68, y: 215 }, P2 = { x: 252, y: 215 }, P3 = { x: 272, y: 36 };
      var items = buildStrandItems(c.beads, c.ini);
      var total = items.length;

      function bez(t) {
        var u = 1 - t;
        return {
          x: u * u * u * P0.x + 3 * u * u * t * P1.x + 3 * u * t * t * P2.x + t * t * t * P3.x,
          y: u * u * u * P0.y + 3 * u * u * t * P1.y + 3 * u * t * t * P2.y + t * t * t * P3.y
        };
      }

      var tab = [{ l: 0, p: bez(0) }], L = 0, N = 160, i, p, q;
      for (i = 1; i <= N; i++) {
        p = bez(i / N); q = tab[i - 1].p;
        L += Math.sqrt((p.x - q.x) * (p.x - q.x) + (p.y - q.y) * (p.y - q.y));
        tab.push({ l: L, p: p });
      }

      function at(len) {
        var j = 1;
        while (j < tab.length - 1 && tab[j].l < len) j++;
        var a = tab[j - 1], b = tab[j], f = (len - a.l) / ((b.l - a.l) || 1);
        var ang = Math.atan2(b.p.y - a.p.y, b.p.x - a.p.x) * 180 / Math.PI;
        return {
          x: a.p.x + (b.p.x - a.p.x) * f,
          y: a.p.y + (b.p.y - a.p.y) * f,
          deg: ang
        };
      }

      var d = 'M' + P0.x + ' ' + P0.y + ' C' + P1.x + ' ' + P1.y + ' ' + P2.x + ' ' + P2.y + ' ' + P3.x + ' ' + P3.y;
      var o = '<circle cx="160" cy="145" r="122" fill="url(#lydi-bg-glow)"/>';
      o += threadPath(d, c.thread, 3.8);

      o += '<g filter="url(#lydi-shadow)">' +
        '<circle cx="' + P0.x + '" cy="' + P0.y + '" r="4.5" fill="' + IVORY + '" stroke="' + GOLD + '" stroke-width="1.7"/>' +
        '<circle cx="' + P3.x + '" cy="' + P3.y + '" r="4.5" fill="' + IVORY + '" stroke="' + GOLD + '" stroke-width="1.7"/>' +
        '</g>';

      if (total) {
        var maxSpan = 0.86 * L;
        var sp = Math.min(22, maxSpan / total);
        var r = Math.max(4.5, Math.min(10.5, sp * 0.45));
        var tile = r * 1.95;
        var usedSpan = sp * total;
        var startL = (L - usedSpan) / 2;

        items.forEach(function (it, j) {
          var pt = at(startL + sp * (j + 0.5));
          if (it.type === 'letter') {
            o += letterBeadSVG(pt.x, pt.y, tile, it.ch, pt.deg);
          } else {
            o += beadSVG(pt.x, pt.y, r, it.hex);
          }
        });
      }

      if (c.k) o += charmAt(160, bez(0.5).y + 34, c.k);
      return o;
    },

    /* ================= CINCIN ================= */
    cincin: function (c) {
      var cx = 160, cy = 132, R = 56, o = '';
      var items = buildStrandItems(c.beads, c.ini);
      var total = items.length;

      o += '<circle cx="' + cx + '" cy="' + cy + '" r="106" fill="url(#lydi-bg-glow)"/>';
      o += '<circle cx="' + cx + '" cy="' + cy + '" r="' + (R + 18) +
        '" fill="none" stroke="' + GOLD + '" stroke-width=".8" stroke-dasharray="2 4" opacity=".5"/>';

      o += '<circle cx="' + cx + '" cy="' + (cy + 2.5) + '" r="' + R +
        '" fill="none" stroke="' + shade(c.thread, -0.25) + '" stroke-width="9" opacity=".24"/>';
      o += '<circle cx="' + cx + '" cy="' + cy + '" r="' + R +
        '" fill="none" stroke="' + shade(c.thread, -0.1) + '" stroke-width="8.2"/>';
      o += '<circle cx="' + cx + '" cy="' + cy + '" r="' + (R - 2) +
        '" fill="none" stroke="' + shade(c.thread, 0.45) + '" stroke-width="1.6" opacity=".72"/>';

      /* Penuhi bagian DEPAN / BAWAH cincin dulu (sudut +90 deg, searah charm) */
      if (total) {
        var r = total <= 6 ? 9.5 : Math.max(5.5, Math.min(9.5, (R * 4.4 / total) * 0.44));
        var tile = r * 1.9;
        var arcPerItem = ((r * 2.15) / R) * (180 / Math.PI);
        var span = Math.min(285, arcPerItem * total);

        items.forEach(function (it, i) {
          /* Mulai dari depan bawah (90 deg) dan melebar seimbang ke kiri & kanan */
          var deg = 90 + span * (0.5 - (i + 0.5) / total);
          var rad = deg * Math.PI / 180;
          var x = cx + R * Math.cos(rad);
          var y = cy + R * Math.sin(rad);

          if (it.type === 'letter') {
            o += letterBeadSVG(x, y, tile, it.ch, deg - 90);
          } else {
            o += beadSVG(x, y, r, it.hex);
          }
        });
      }

      if (c.k) o += charmAt(cx, cy + R + 32, c.k);
      return o;
    },

    /* ================= GANCI ================= */
    ganci: function (c) {
      var cx = 160, o = '';
      var items = buildStrandItems(c.beads, c.ini);
      var total = items.length;

      o += '<circle cx="' + cx + '" cy="145" r="118" fill="url(#lydi-bg-glow)"/>';

      o += '<g filter="url(#lydi-shadow)">' +
        '<circle cx="' + cx + '" cy="36" r="20.5" fill="none" stroke="' + GOLD + '" stroke-width="3.2"/>' +
        '<circle cx="' + cx + '" cy="36" r="18.8" fill="none" stroke="' + IVORY + '" stroke-width=".9" opacity=".7"/>' +
        '<ellipse cx="' + cx + '" cy="65" rx="5.2" ry="9.2" fill="none" stroke="' + GOLD + '" stroke-width="2.1"/>' +
        '<ellipse cx="' + cx + '" cy="79" rx="8.2" ry="4.6" fill="none" stroke="' + GOLD + '" stroke-width="2.1"/>' +
        '</g>';

      var y0 = 86, zone = 152;
      var sp = total ? Math.min(24, zone / total) : 24;
      var r = Math.max(4, Math.min(10.5, sp * 0.45));
      var tile = r * 1.95;
      var end = total ? (y0 + sp * total) : (y0 + 34);

      o += '<line x1="' + cx + '" y1="82" x2="' + cx + '" y2="' + (end + 2) +
           '" stroke="' + shade(c.thread, -0.22) + '" stroke-width="4.5" stroke-linecap="round" opacity=".3"/>';
      o += '<line x1="' + cx + '" y1="82" x2="' + cx + '" y2="' + (end + 2) +
           '" stroke="' + shade(c.thread, -0.1) + '" stroke-width="3.6" stroke-linecap="round"/>';
      o += '<line x1="' + cx + '" y1="82" x2="' + cx + '" y2="' + (end + 2) +
           '" stroke="' + shade(c.thread, 0.4) + '" stroke-width="1.1" stroke-linecap="round" opacity=".75"/>';

      items.forEach(function (it, i) {
        var y = y0 + sp * (i + 0.5);
        if (it.type === 'letter') {
          o += letterBeadSVG(cx, y, tile, it.ch, 0);
        } else {
          o += beadSVG(cx, y, r, it.hex);
        }
      });

      if (c.k) o += charmAt(cx, end + 30, c.k);
      return o;
    }
  };

  function render(svg, s) {
    var beads = s.beads || [];
    var c = {
      beads: beads,
      n: beads.length,
      thread: s.matHex || '#D9A394',
      ini: String(s.initials || '').replace(/\s/g, '').split('').slice(0, 3),
      k: s.charmImg ? 'img' : charmKey(s.charmNama)
    };
    curImg = s.charmImg || '';

    var seen = {}, grads = '';
    beads.forEach(function (hex) {
      if (seen[hex]) return;
      seen[hex] = 1;
      grads += '<radialGradient id="' + gid(hex) + '" cx=".32" cy=".28" r=".82">' +
        '<stop offset="0" stop-color="' + shade(hex, 0.8) + '"/>' +
        '<stop offset=".48" stop-color="' + hex + '"/>' +
        '<stop offset="1" stop-color="' + shade(hex, -0.32) + '"/></radialGradient>';
    });

    svg.innerHTML = defsCommon().replace('</defs>', grads + '</defs>') + LAYOUT[jenisKey(s.jenis)](c);
  }

  global.LydiPreview = {
    render: render,
    charmSVG: charmSVG,
    charmKey: charmKey,
    jenisKey: jenisKey
  };
})(window);
