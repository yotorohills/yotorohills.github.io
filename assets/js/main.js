/* Yotoro Hills - script bersama untuk semua halaman */
var NOMOR_WA = '6281344296053';

/* ===== FORM KONTAK -> WhatsApp ===== */
function sendToWhatsApp(event) {
    event.preventDefault();

    var nama = document.getElementById('nama').value;
    var email = document.getElementById('email').value;
    var paket = document.getElementById('paket-pilihan').value;
    var pesan = document.getElementById('pesan').value;

    var teks = [
        'Halo Admin Yotoro Hills, saya ingin memesan / bertanya tentang layanan Yotoro Hills.',
        '',
        '*Detail Pelanggan:*',
        '• Nama: ' + nama,
        '• Email: ' + email,
        '',
        '*Keperluan:*',
        '👉 *' + paket + '*',
        '',
        '*Catatan/Pesan:*',
        '"' + pesan + '"'
    ].join('\n');

    window.open('https://wa.me/' + NOMOR_WA + '?text=' + encodeURIComponent(teks), '_blank');
}

/* ===== SALIN NOMOR REKENING DONASI ke clipboard ===== */
function copyToClipboard(text) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
        return navigator.clipboard.writeText(text);
    }
    // Fallback untuk browser lama / konteks non-secure
    return new Promise(function (resolve, reject) {
        try {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.focus();
            ta.select();
            document.execCommand('copy');
            document.body.removeChild(ta);
            resolve();
        } catch (err) {
            reject(err);
        }
    });
}

/* ===== HERO BACKGROUND SLIDESHOW (hanya di beranda) ===== */
(function initHeroSlideshow() {
    var slideshow = document.getElementById('hero-slideshow');
    if (!slideshow) return;

    var heroImages = (slideshow.getAttribute('data-images') || '').split(',').filter(Boolean);
    var slides = heroImages.map(function (src) {
        var slide = document.createElement('div');
        slide.className = 'hero-slide';
        slide.style.backgroundImage = "url('" + src.trim() + "')";
        slideshow.appendChild(slide);
        return slide;
    });
    if (!slides.length) return;

    var current = 0;
    var INTERVAL = 6000; // lama tiap gambar tampil (ms)

    function activate(index) {
        slides.forEach(function (s) { s.classList.remove('is-active'); });
        var slide = slides[index];
        slide.classList.add('is-active');
        // restart animasi zoom, arah selang-seling (in / out)
        slide.classList.remove('zoom-in', 'zoom-out');
        void slide.offsetWidth;
        slide.classList.add(index % 2 === 0 ? 'zoom-in' : 'zoom-out');
    }

    activate(0);
    if (slides.length > 1) {
        setInterval(function () {
            current = (current + 1) % slides.length;
            activate(current);
        }, INTERVAL);
    }
})();

/* ===== VISITOR COUNTER (footer): catat kunjungan & tampilkan statistik ===== */
(function initVisitorCounter() {
    var box = document.getElementById('visitor-counter');
    if (!box || !window.fetch || location.protocol === 'file:') return;

    fetch('api/visitor.php', { method: 'POST', cache: 'no-store', credentials: 'omit' })
        .then(function (res) { return res.ok ? res.json() : Promise.reject(); })
        .then(function (data) {
            if (typeof data.today !== 'number') return;
            box.querySelectorAll('[data-vc]').forEach(function (el) {
                el.textContent = Number(data[el.getAttribute('data-vc')] || 0).toLocaleString('id-ID');
            });
            box.hidden = false;
        })
        .catch(function () { /* server tanpa PHP (mis. GitHub Pages): counter tetap tersembunyi */ });
})();

/* ===== GELEMBUNG CHAT WHATSAPP: pesan bergiliran dengan animasi ketik ===== */
(function initWaChat() {
    var box = document.getElementById('wa-chat');
    if (!box) return;
    var out = box.querySelector('[data-wa-typed]');
    var KEY = 'yotoroWaChatClosed';

    var MESSAGES = [
        'Hi, selamat datang di Yotoro Hills! 👋',
        'Klik di sini untuk konsultasi dengan tim Yotoro Hill\'s.',
        'Apakah mau camping? 🏕️',
        'Atau mau trekking? 🥾',
        'Ada juga tour keliling Danau Sentani 🚤'
    ];

    try { if (sessionStorage.getItem(KEY)) return; } catch (e) { /* storage diblokir: tetap tampil */ }

    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var timer = null;
    var stopped = false;

    function later(fn, ms) { timer = setTimeout(function () { if (!stopped) fn(); }, ms); }

    // Array.from memecah per karakter Unicode, jadi emoji tidak terpotong di tengah
    function show(i) {
        var chars = Array.from(MESSAGES[i]);
        var next = (i + 1) % MESSAGES.length;
        if (reduceMotion) {
            out.textContent = MESSAGES[i];
            return later(function () { show(next); }, 3500);
        }
        out.textContent = '';
        box.classList.add('is-typing');
        later(function () {
            box.classList.remove('is-typing');
            var n = 0;
            (function type() {
                out.textContent = chars.slice(0, ++n).join('');
                if (n < chars.length) return later(type, 40);
                later(function erase() {
                    out.textContent = chars.slice(0, --n).join('');
                    if (n > 0) return later(erase, 15);
                    later(function () { show(next); }, 250);
                }, 2400);
            })();
        }, 900);
    }

    box.querySelector('.wa-chat-close').addEventListener('click', function () {
        stopped = true;
        clearTimeout(timer);
        box.hidden = true;
        try { sessionStorage.setItem(KEY, '1'); } catch (e) { /* abaikan */ }
    });

    // Muncul beberapa detik setelah halaman dibuka agar tidak mengganggu
    setTimeout(function () {
        if (stopped) return;
        box.hidden = false;
        show(0);
    }, 2500);
})();

/* ===== TOMBOL BACK TO TOP ===== */
function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

(function initBackToTop() {
    var btn = document.getElementById('backToTop');
    if (!btn) return;
    function toggle() {
        btn.classList.toggle('is-visible', window.scrollY > 400);
    }
    window.addEventListener('scroll', toggle, { passive: true });
    toggle();
})();
