<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SIM Keuangan AI</title>

<style>
@font-face{
    font-family:'SIM Sans';
    src:url('fonts/dmsans.woff') format('woff');
    font-weight:100 1000;
    font-display:swap;
}

@font-face{
    font-family:'SIM Display';
    src:url('fonts/archivoblack.woff') format('woff');
    font-weight:400;
    font-display:swap;
}

:root{
    --bg:#F4F8EC;
    --green:#B0E890;
    --green-dark:#2D5A1E;
    --green-mid:#3F6B2B;
    --sage:#E3EADB;
    --blue:#B8E0F0;
    --pink:#FFD0DC;
    --text:#14230D;
    --muted:#5F6E55;
}

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'SIM Sans','Segoe UI',sans-serif;
    -webkit-tap-highlight-color:transparent;
}

/* font judul: Archivo Black, font isi: DM Sans (keduanya dari folder fonts/) */
.navbar, .hero-text h1, .card-image h2{
    font-family:'SIM Display','SIM Sans','Segoe UI',sans-serif;
    font-weight:400;
}

body{
    background:var(--bg);
    min-height:100vh;
    overflow-x:hidden;
}

/* ---------- Navbar ---------- */
.navbar{
    padding:20px 50px;
    color:var(--green-dark);
    font-size:22px;
    letter-spacing:-0.3px;
    display:flex;
    align-items:center;
    gap:12px;
}

.navbar::before{
    content:"";
    width:30px;
    height:30px;
    background:var(--green);
    border-radius:60% 40% 60% 40%;
}

.container{
    width:90%;
    max-width:1200px;
    margin:auto;
}

/* ---------- Hero ---------- */
.hero{
    display:flex;
    justify-content:space-between;
    align-items:center;
    min-height:80vh;
    gap:50px;
}

.hero-text{
    flex:1;
    color:var(--text);
}

.hero-text h1{
    font-size:clamp(36px,5vw,58px);
    line-height:1.08;
    letter-spacing:-1px;
    margin-bottom:20px;
}

.hero-text p{
    font-size:18px;
    line-height:1.8;
    color:var(--muted);
    margin-bottom:30px;
}

/* ---------- Tombol ---------- */
.btn{
    display:inline-block;
    text-decoration:none;
    padding:16px 34px;
    min-height:52px;
    border-radius:999px;
    font-weight:700;
    margin-right:10px;
    transition:transform .25s cubic-bezier(.34,1.56,.64,1), background .2s;
}

.btn:active{
    transform:scale(.94);
}

.btn:focus-visible{
    outline:3px solid var(--green-dark);
    outline-offset:3px;
}

.btn-login{
    background:var(--green-dark);
    color:white;
}

.btn-register{
    background:var(--green);
    color:var(--green-dark);
}

@media (hover:hover){
    .btn:hover{ transform:translateY(-3px); }
    .btn:active{ transform:scale(.94); }
    .btn-login:hover{ background:var(--green-mid); }
}

/* ---------- Card kanan ---------- */
.hero-image{
    flex:1;
    display:flex;
    justify-content:center;
    perspective:900px;
}

.card-image{
    width:400px;
    height:400px;
    background:var(--green);
    border-radius:48px;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    cursor:pointer;
    touch-action:manipulation;
    transition:transform .35s cubic-bezier(.34,1.56,.64,1);
    transform:rotateX(var(--rx,0deg)) rotateY(var(--ry,0deg)) scale(var(--sc,1));
}

.card-image.pressed{
    --sc:.96;
}

.icon{
    width:140px;
    height:140px;
    background:var(--bg);
    border-radius:60% 40% 60% 40%;
    display:grid;
    place-items:center;
    font-size:76px;
    margin-bottom:22px;
    transition:border-radius .6s cubic-bezier(.34,1.56,.64,1), transform .4s cubic-bezier(.34,1.56,.64,1);
    outline:none;
}

.icon:focus-visible{
    box-shadow:0 0 0 4px var(--green-dark);
}

.icon.bounce{
    transform:scale(1.12) rotate(-6deg);
}

.card-image h2{
    color:var(--green-dark);
    letter-spacing:-0.3px;
    margin-bottom:10px;
}

.card-image p{
    color:var(--green-mid);
    text-align:center;
    width:80%;
    line-height:1.6;
}

/* garis bergelombang khas desain referensi */
.card-image::after{
    content:"";
    width:60%;
    height:10px;
    margin-top:24px;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='10' viewBox='0 0 16 10'%3E%3Cpath d='M0 5 Q4 -1 8 5 T16 5' fill='none' stroke='%232D5A1E' stroke-width='3' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat:repeat-x;
    animation:wave 1.6s linear infinite;
}

@keyframes wave{
    to{ background-position:16px 0; }
}

@media (prefers-reduced-motion:reduce){
    .card-image::after{ animation:none; }
    .card-image, .icon, .btn{ transition:none; }
}

/* ---------- Mobile ---------- */
@media(max-width:768px){

.navbar{
    padding:20px 5%;
    font-size:20px;
}

.hero{
    flex-direction:column;
    text-align:center;
    padding:20px 0 40px;
    gap:36px;
    min-height:auto;
}

.hero-text h1{
    font-size:36px;
}

.hero-text p{
    font-size:16px;
}

.btn{
    margin:0 4px 10px;
}

.card-image{
    width:100%;
    max-width:350px;
    height:350px;
}

}

@media(max-width:380px){
    .btn{
        display:block;
        margin:0 0 10px;
    }
}
</style>

</head>
<body>

<div class="navbar">
    SIM Keuangan
</div>

<div class="container">

    <div class="hero">

        <div class="hero-text">

            <h1>Kelola Keuangan Lebih Mudah</h1>

            <p>
                Catat pemasukan dan pengeluaran harian,
                lihat laporan keuangan otomatis,
                pantau grafik transaksi,
                dan dapatkan rekomendasi keuangan sederhana
                dalam satu aplikasi.
            </p>

<a href="/<?= basename(dirname(__FILE__)) ?>/auth/login.php" class="btn btn-login">
    Login
</a>

<a href="/<?= basename(dirname(__FILE__)) ?>/auth/register.php" class="btn btn-register">
    Register
</a>

        </div>

         

        <div class="hero-image">

            <div class="card-image" id="card">

                <div class="icon" id="icon" tabindex="0" role="button" aria-label="Ganti bentuk ikon">💰</div>

                <h2>SIM Keuangan</h2>

                <p>
                    Sistem Informasi Manajemen Keuangan
                    Pribadi Berbasis Web
                </p>

            </div>

        </div>

    </div>

</div>

<script>
(function(){
    var card = document.getElementById('card');
    var icon = document.getElementById('icon');

    /* bentuk ikon berganti saat disentuh / diklik (bentuk ala referensi) */
    var shapes = ['60% 40% 60% 40%', '50%', '32%', '30px 30px 30px 8px'];
    var i = 0;

    function nextShape(){
        i = (i + 1) % shapes.length;
        icon.style.borderRadius = shapes[i];
        icon.classList.add('bounce');
        setTimeout(function(){ icon.classList.remove('bounce'); }, 320);
        if (navigator.vibrate) navigator.vibrate(10);
    }

    icon.addEventListener('click', function(e){ e.stopPropagation(); nextShape(); });
    icon.addEventListener('keydown', function(e){
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); nextShape(); }
    });

    /* efek tekan di HP & mouse */
    card.addEventListener('pointerdown', function(){ card.classList.add('pressed'); });
    ['pointerup','pointercancel','pointerleave'].forEach(function(ev){
        card.addEventListener(ev, function(){ card.classList.remove('pressed'); });
    });
    card.addEventListener('click', nextShape);

    /* miring mengikuti kursor (hanya mouse, bukan layar sentuh) */
    var reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (!reduce) {
        card.addEventListener('pointermove', function(e){
            if (e.pointerType !== 'mouse') return;
            var r = card.getBoundingClientRect();
            var x = (e.clientX - r.left) / r.width - 0.5;
            var y = (e.clientY - r.top) / r.height - 0.5;
            card.style.setProperty('--ry', (x * 10) + 'deg');
            card.style.setProperty('--rx', (-y * 10) + 'deg');
        });
        card.addEventListener('pointerleave', function(){
            card.style.setProperty('--rx', '0deg');
            card.style.setProperty('--ry', '0deg');
        });
    }
})();
</script>

</body>
</html>