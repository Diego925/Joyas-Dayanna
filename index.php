<?php
$titulo = "Inicio";
include "includes/header.php";
?>

<style>
html, body {
    background: #0b0b0b !important;
    color: white !important;
    margin: 0;
}

.inicio-dayanna {
    background: #0b0b0b;
    color: white;
    font-family: Arial, sans-serif;
}

.inicio-dayanna a {
    text-decoration: none;
}

.hero-dayanna {
    text-align: center;
    padding: 60px 20px;
    background: linear-gradient(135deg, #0b0b0b, #211a10, #0b0b0b);
}

.hero-dayanna .imagen-marca {
    width: 100%;
    max-width: 350px;
    height: auto;
    border: 2px solid gold;
    border-radius: 15px;
    margin-bottom: 30px;
}

.hero-dayanna .subtitle {
    color: gold;
    letter-spacing: 3px;
    font-size: 13px;
}

.hero-dayanna h1 {
    font-size: 48px;
    color: white;
    margin: 25px 0;
}

.hero-dayanna h1 span {
    color: gold;
}

.hero-dayanna p {
    max-width: 700px;
    margin: 20px auto;
    color: #ddd;
    line-height: 1.8;
}

.botones-inicio {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 30px;
}

.btn-dorado {
    display: inline-block;
    padding: 14px 25px;
    border-radius: 8px;
    background: linear-gradient(135deg, #d4af37, #f3df8a);
    color: black !important;
    font-weight: bold;
}

.btn-borde {
    display: inline-block;
    padding: 14px 25px;
    border: 1px solid gold;
    border-radius: 8px;
    color: gold !important;
}

.btn-borde:hover {
    background: gold;
    color: black !important;
}

.beneficios-dayanna {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    padding: 40px 20px;
    max-width: 1200px;
    margin: auto;
}

.beneficio {
    background: #171717;
    border: 1px solid #403421;
    border-radius: 15px;
    padding: 25px;
    text-align: center;
}

.beneficio span {
    font-size: 35px;
    color: gold;
}

.beneficio h3 {
    color: gold;
}

.beneficio p {
    color: #ccc;
    line-height: 1.6;
}

.colecciones-dayanna {
    padding: 50px 20px;
    max-width: 1200px;
    margin: auto;
}

.titulo-seccion {
    text-align: center;
    margin-bottom: 35px;
}

.titulo-seccion span {
    color: gold;
    letter-spacing: 3px;
}

.titulo-seccion h2 {
    color: white;
    font-size: 32px;
}

.titulo-seccion p {
    color: #ccc;
}

.grid-colecciones {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 25px;
}

.tarjeta-coleccion {
    position: relative;
    overflow: hidden;
    border: 1px solid #403421;
    border-radius: 15px;
    background: #171717;
    transition: 0.3s;
}

.tarjeta-coleccion:hover {
    border-color: gold;
    transform: translateY(-5px);
}

.tarjeta-coleccion img {
    width: 100%;
    height: 300px;
    object-fit: cover;
    display: block;
}

.info-coleccion {
    text-align: center;
    padding: 20px;
}

.info-coleccion h3 {
    color: gold;
    font-size: 22px;
}

.info-coleccion span {
    color: white;
}

.promo-dayanna {
    text-align: center;
    padding: 60px 20px;
    background: linear-gradient(135deg, #211a10, #0b0b0b);
    border-top: 1px solid gold;
    border-bottom: 1px solid gold;
}

.promo-dayanna span {
    color: gold;
    letter-spacing: 3px;
}

.promo-dayanna h2 {
    font-size: 35px;
    color: white;
}

.promo-dayanna p {
    color: #ddd;
    max-width: 600px;
    margin: 20px auto;
    line-height: 1.8;
}

.newsletter-dayanna {
    text-align: center;
    padding: 50px 20px;
}

.newsletter-dayanna span {
    color: gold;
    letter-spacing: 3px;
}

.newsletter-dayanna h2 {
    color: gold;
}

.newsletter-dayanna p {
    color: #ccc;
}

.inicio-pie {
    text-align: center;
    color: gold;
    padding: 30px;
    border-top: 1px solid #403421;
}

@media(max-width:600px) {
    .hero-dayanna h1 {
        font-size: 34px;
    }

    .titulo-seccion h2 {
        font-size: 26px;
    }

    .promo-dayanna h2 {
        font-size: 28px;
    }

    .tarjeta-coleccion img {
        height: 250px;
    }
}
</style>

<div class="inicio-dayanna">

    <section class="hero-dayanna">

        <img
            src="assets/img/joyas.jpg"
            alt="Joyas Dayanna"
            class="imagen-marca"
        >

        <div class="subtitle">
            EXCLUSIVIDAD · ELEGANCIA · DISTINCIÓN
        </div>

        <h1>
            El lujo que<br>
            <span>deja huella.</span>
        </h1>

        <p>
            Descubre una nueva expresión de elegancia.
            Joyas que reflejan tu esencia, celebran tus momentos
            y convierten cada detalle en algo extraordinario.
        </p>

        <div class="botones-inicio">

            <a href="/joyeria%20dayanna/pages/catalogo.php"
               class="btn-dorado">
                DESCUBRIR COLECCIÓN
            </a>

            <a href="#destacados" class="btn-borde">
                EXPLORAR
            </a>

        </div>

    </section>

    <section class="beneficios-dayanna">

        <div class="beneficio">
            <span>✦</span>
            <h3>Elegancia exclusiva</h3>
            <p>Diseños que expresan personalidad.</p>
        </div>

        <div class="beneficio">
            <span>◇</span>
            <h3>Calidad y detalle</h3>
            <p>Información clara sobre cada pieza.</p>
        </div>

        <div class="beneficio">
            <span>♡</span>
            <h3>Atención personalizada</h3>
            <p>Encuentra la joya perfecta.</p>
        </div>

        <div class="beneficio">
            <span>✧</span>
            <h3>Compra online</h3>
            <p>Explora y solicita tus productos.</p>
        </div>

    </section>

    <!-- CATEGORIAS -->

    <section class="colecciones-dayanna" id="destacados">

        <div class="titulo-seccion">

            <span>JOYAS DAYANNA</span>

            <h2>Descubre nuestras categorías</h2>

            <p>Encuentra la joya ideal para cada momento.</p>

        </div>

        <div class="grid-colecciones">

            <!-- 1. ANILLOS -->
            <a href="/joyeria%20dayanna/pages/catalogo.php?categoria_id=1"
               class="tarjeta-coleccion">

                <img
                    src="https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=900&q=85"
                    alt="Anillos"
                >

                <div class="info-coleccion">
                    <h3>Anillos</h3>
                    <span>Descubrir →</span>
                </div>

            </a>

            <!-- 2. MANILLAS -->
            <a href="/joyeria%20dayanna/pages/catalogo.php?categoria_id=2"
               class="tarjeta-coleccion">

                <img
                    src="https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=900&q=85"
                    alt="Manillas"
                >

                <div class="info-coleccion">
                    <h3>Manillas</h3>
                    <span>Descubrir →</span>
                </div>

            </a>

            <!-- 3. ARETES -->
            <a href="/joyeria%20dayanna/pages/catalogo.php?categoria_id=3"
               class="tarjeta-coleccion">

                <img
                    src="https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=900&q=85"
                    alt="Aretes"
                >

                <div class="info-coleccion">
                    <h3>Aretes</h3>
                    <span>Descubrir →</span>
                </div>

            </a>

            <!-- 4. DIJES -->
            <a href="/joyeria%20dayanna/pages/catalogo.php?categoria_id=4"
               class="tarjeta-coleccion">

                <img
                    src="https://images.unsplash.com/photo-1617038220319-276d3cfab638?auto=format&fit=crop&w=900&q=85"
                    alt="Dijes"
                >

                <div class="info-coleccion">
                    <h3>Dijes</h3>
                    <span>Descubrir →</span>
                </div>

            </a>

            <!-- 5. POCHIS -->
            <a href="/joyeria%20dayanna/pages/catalogo.php?categoria_id=5"
               class="tarjeta-coleccion">

                <img
                    src="https://images.unsplash.com/photo-1602751584552-8ba73aad10e1?auto=format&fit=crop&w=900&q=85"
                    alt="Pochis aretes para bebé"
                >

                <div class="info-coleccion">
                    <h3>Pochis (aretes para bebé)</h3>
                    <span>Descubrir →</span>
                </div>

            </a>

            <!-- 6. PINES -->
            <a href="/joyeria%20dayanna/pages/catalogo.php?categoria_id=6"
               class="tarjeta-coleccion">

                <img
                    src="https://images.unsplash.com/photo-1611652022419-a9419f74343d?auto=format&fit=crop&w=900&q=85"
                    alt="Pines"
                >

                <div class="info-coleccion">
                    <h3>Pines</h3>
                    <span>Descubrir →</span>
                </div>

            </a>

            <!-- 7. CADENAS -->
            <a href="/joyeria%20dayanna/pages/catalogo.php?categoria_id=7"
               class="tarjeta-coleccion">

                <img
                    src="https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=900&q=85"
                    alt="Cadenas"
                >

                <div class="info-coleccion">
                    <h3>Cadenas</h3>
                    <span>Descubrir →</span>
                </div>

            </a>

            <!-- 8. ANILLOS DE PROMOCION -->
            <a href="/joyeria%20dayanna/pages/catalogo.php?categoria_id=8"
               class="tarjeta-coleccion">

                <img
                    src="https://images.unsplash.com/photo-1599459183200-59c768a0279a?auto=format&fit=crop&w=900&q=85"
                    alt="Anillos de promoción"
                >

                <div class="info-coleccion">
                    <h3>Anillos de promoción</h3>
                    <span>Descubrir →</span>
                </div>

            </a>

        </div>

    </section>

    <!-- PROMOCION -->

    <section class="promo-dayanna">

        <span>EL ARTE DE REGALAR</span>

        <h2>Momentos que<br>se vuelven eternos.</h2>

        <p>
            Encuentra el detalle ideal para celebrar
            el amor, la elegancia y los grandes momentos.
        </p>

        <a href="/joyeria%20dayanna/pages/catalogo.php"
           class="btn-dorado">
            VER PRODUCTOS
        </a>

    </section>

    <!-- NEWSLETTER -->

    <section class="newsletter-dayanna">

        <span>JOYAS DAYANNA</span>

        <h2>El brillo comienza contigo.</h2>

        <p>
            Descubre colecciones, novedades y ofertas exclusivas.
        </p>

    </section>

    <!-- PIE -->

    <div class="inicio-pie">

        <h3>Joyas Dayanna</h3>

        <p>Diseño exclusivo en oro 18 Kltes</p>

    </div>

</div>

<?php
include "includes/footer.php";
?>