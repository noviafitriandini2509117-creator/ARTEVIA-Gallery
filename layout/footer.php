<?php if (empty($halaman_penuh)): ?>
</main>
<?php endif; ?>

<footer>
    <p>Made by: Novia Fitriandini | NIM: 250911721625</p>
    <p>&copy; <?= date("Y") ?> - Artévia GALLERY</p>
</footer>
<script>
(function () {
    var input = document.getElementById("navCari");
    var box   = document.getElementById("navSaran");
    if (!input || !box) { return; }
    var timer = null;
    var LABEL = { seniman: "Seniman", koleksi: "Karya & Koleksi", pameran: "Pameran" };    function tutup() { box.innerHTML = ""; box.classList.remove("buka"); }

    function item(judul, sub, href) {
        var a = document.createElement("a");
        a.href = href;
        var b = document.createElement("strong");
        b.textContent = judul;
        a.appendChild(b);
        if (sub) {
            var s = document.createElement("span");
            s.textContent = sub;
            a.appendChild(s);
        }
        return a;
    }

    function cari() {
        var kata = input.value.trim();
        if (kata === "") { tutup(); return; }

        fetch("cari_ajax.php?q=" + encodeURIComponent(kata))
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (input.value.trim() !== kata) { return; }
                box.innerHTML = "";
            var total = 0;
// ada seniman yang cocok -> seniman dulu, lalu karyanya; kalau tidak -> pameran dulu
            var urut = (data.seniman && data.seniman.length)
                 ? ["seniman", "koleksi", "pameran"]
                 : ["pameran", "koleksi", "seniman"];

            urut.forEach(function (kunci) {
            var daftar = data[kunci] || [];
            if (daftar.length === 0) { return; }
            var h = document.createElement("div");
            h.className = "grup";
            h.textContent = LABEL[kunci];
            box.appendChild(h);
            daftar.forEach(function (it) {
               box.appendChild(item(it.judul, it.sub, it.href));
               total++;
                });               
             });

                if (total === 0) {
                    var kosong = document.createElement("div");
                    kosong.className = "kosong";
                    kosong.textContent = "Tidak ada hasil yang cocok.";
                    box.appendChild(kosong);
                } else {
                    var semua = item("Lihat semua hasil \u2192", "", "cari.php?q=" + encodeURIComponent(kata));                    semua.className = "semua";
                    box.appendChild(semua);
                }
                box.classList.add("buka");
            })
            .catch(tutup);
    }

    input.addEventListener("input", function () { clearTimeout(timer); timer = setTimeout(cari, 250); });
    input.addEventListener("focus", function () { if (box.children.length) { box.classList.add("buka"); } });
    input.addEventListener("keydown", function (e) { if (e.key === "Escape") { box.classList.remove("buka"); input.blur(); } });
    document.addEventListener("click", function (e) { if (!e.target.closest(".nav-cari")) { box.classList.remove("buka"); } });
})();
</script>
<script>
(function () {
    var kurangiGerak = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    /* ---------- 1. Muncul saat di-scroll ---------- */
    var target = document.querySelectorAll(
        ".collection-card, .artist-card, .exhibition-card, .exhibition-img, .detail-img, .exhibition-info, .detail-info, h2"
    );
    var daftar = [];
    target.forEach(function (el) {
     if (el.closest(".hero") || el.closest("[data-carousel]")) { return; }        daftar.push(el);
    });

    if (!kurangiGerak && "IntersectionObserver" in window) {
        var pengamat = new IntersectionObserver(function (entri) {
            entri.forEach(function (e) {
                if (e.isIntersecting) {
                    e.target.classList.add("tampil");
                    var el = e.target;
                    setTimeout(function () { el.style.transitionDelay = ""; }, 1400);
                    pengamat.unobserve(el);
                }
            });
        }, { threshold: 0.12, rootMargin: "0px 0px -50px 0px" });

        daftar.forEach(function (el) {
            // jeda bertingkat: kartu ke-1, ke-2, ke-3 muncul berurutan
            var urutan = Array.prototype.indexOf.call(el.parentNode.children, el) % 4;
            el.style.transitionDelay = (urutan * 130) + "ms";
            el.classList.add("reveal");
            pengamat.observe(el);
        });
    }

    /* ---------- 2. Parallax ---------- */
    if (kurangiGerak) { return; }
    var gambar = document.querySelectorAll(".exhibition-img, .detail-img");
    var isiHero = document.querySelector(".hero-content");
    var menunggu = false;

    function geser() {
        var tinggiLayar = window.innerHeight;

        // gambar bergerak sedikit lebih lambat dari halaman
        gambar.forEach(function (el) {
            var r = el.getBoundingClientRect();
            if (r.bottom < -100 || r.top > tinggiLayar + 100) { return; }
            var tengah = r.top + r.height / 2 - tinggiLayar / 2;
            el.style.transform = "translate3d(0," + (tengah * -0.06).toFixed(1) + "px,0)";
        });

        // teks hero turun pelan dan memudar saat halaman di-scroll
        if (isiHero && window.scrollY < tinggiLayar) {
            var y = window.scrollY;
            isiHero.style.translate = "0 " + (y * 0.35).toFixed(1) + "px";
            isiHero.style.opacity   = Math.max(0, 1 - y / (tinggiLayar * 0.6)).toFixed(2);
        }
        menunggu = false;
    }

    window.addEventListener("scroll", function () {
        if (!menunggu) { menunggu = true; requestAnimationFrame(geser); }
    }, { passive: true });
    geser();
})();
</script>
<script>
(function () {
    var kurangiGerak = window.matchMedia("(prefers-reduced-motion: reduce)").matches;
    var JARAK = 28;   // harus sama dengan "gap" di CSS

    document.querySelectorAll("[data-carousel]").forEach(function (track) {
        var items = Array.prototype.slice.call(track.children);
        if (items.length === 0) { return; }

        /* bungkus track + buat tombol panah */
        var bungkus = document.createElement("div");
        bungkus.className = "carousel";
        track.parentNode.insertBefore(bungkus, track);
        bungkus.appendChild(track);

        function buatTombol(arah) {
            var b = document.createElement("button");
            b.type = "button";
            b.className = "carousel-btn " + (arah < 0 ? "kiri" : "kanan");
            b.setAttribute("aria-label", arah < 0 ? "Sebelumnya" : "Berikutnya");
            b.textContent = arah < 0 ? "\u2039" : "\u203A";
            b.addEventListener("click", function () {
                var langkah = items[0].offsetWidth + JARAK;
                track.scrollBy({ left: arah * langkah, behavior: "smooth" });
            });
            bungkus.appendChild(b);
        }
        buatTombol(-1);
        buatTombol(1);

        /* kartu terdekat dengan pusat dibesarkan, yang jauh dikecilkan */
        var menunggu = false;
        function perbarui() {
            var kotak  = track.getBoundingClientRect();
            var pusat  = kotak.left + kotak.width / 2;
            var terdekat = null, jarakMin = Infinity;

            items.forEach(function (el) {
                var b = el.getBoundingClientRect();
                var jarak = Math.abs(b.left + b.width / 2 - pusat);
                var t = Math.max(0, 1 - jarak / (el.offsetWidth + JARAK));   // 1 = di tengah
                el.style.setProperty("--skala", kurangiGerak ? 1 : (0.82 + 0.30 * t).toFixed(3));
                if (jarak < jarakMin) { jarakMin = jarak; terdekat = el; }
            });
            items.forEach(function (el) { el.classList.toggle("tengah", el === terdekat); });
            menunggu = false;
        }

        track.addEventListener("scroll", function () {
            if (!menunggu) { menunggu = true; requestAnimationFrame(perbarui); }
        }, { passive: true });
        window.addEventListener("resize", perbarui);

        /* klik kartu di samping: geser ke tengah (tidak mengganggu tombol/link) */
        items.forEach(function (el) {
            el.addEventListener("click", function (e) {
                if (e.target.closest("a, button")) { return; }
                el.scrollIntoView({ behavior: "smooth", inline: "center", block: "nearest" });
            });
        });

        /* posisi awal: kartu bertanda data-awal, atau kartu pertama */
        var awal = track.querySelector("[data-awal]") || items[0];
        function pusatkan() {
            track.style.scrollBehavior = "auto";
            track.scrollLeft = awal.offsetLeft - (track.clientWidth - awal.offsetWidth) / 2;
            track.style.scrollBehavior = "";
            perbarui();
        }
        pusatkan();
        window.addEventListener("load", pusatkan);   // ulangi setelah semua gambar selesai dimuat
    });
})();
</script>
</body>
</html>
