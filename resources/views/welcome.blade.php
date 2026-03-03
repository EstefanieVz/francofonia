<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        /* --- RESET Y BASE --- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial Black', sans-serif;
        }

        /* --- NAVBAR --- */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 5%;
            background-color: #fdfbf8;
            position: sticky;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand img { height: 45px; }

        .brand-name {
            font-size: 1.8rem;
            font-weight: 900;
            color: #000;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .menu a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
        }

        .btn-orange {
            background-color: #000000;
            color: white;
            padding: 12px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 800;
        }

        /* --- HERO SECTION --- */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                        url('/images/fondo1.png');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
        }

        .main-title {
            font-size: clamp(3rem, 10vw, 8rem);
            letter-spacing: -2px;
            margin: 10px 0 30px 0;
        }

        .btn-white {
            background-color: #f8f8f8;
            color: #111;
            padding: 15px 45px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 900;
        }

        /* --- SECCIÓN FOODS (SPLIT) --- */
        .split-section {
            background-color: #f8f7f2;
            height: 100vh;
            display: flex;
            align-items: center;
        }

        .content-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            height: 100%;
        }
        .subtitle {
            font-size: 1.8rem;          
            text-transform: uppercase;   
            letter-spacing: 8px;        
            font-weight: 900;           
            margin-bottom: 10px;        
            display: block;             
        }

        .text-side {
            padding: 10%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .title-black {
            font-size: 3.5rem;
            font-weight: 900;
            margin-bottom: 20px;
        }

        .description {
            font-size: 1.1rem;
            line-height: 1.6;
            margin-bottom: 30px;
            color: #333;
        }

        .image-side {
            width: 100%;
            height: 100%;
        }

        .image-side img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* --- BOTONES CARRUSEL --- */
        .carousel-controls {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn-nav, .btn-back-home {
            background: transparent;
            border: 2px solid black;
            padding: 10px 20px;
            border-radius: 20px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-back-home {
            border-color: #000000;
            color: #1c1c1c;
            margin-left: 10px;
        }
    </style>
</head>
<body>

<header class="navbar">
    <div class="brand">
        <img src="{{ asset('images/logo.png') }}" alt="Logo">
        <span class="brand-name">FRANCOPHONIE</span>
    </div>
    <div class="nav-right">
        <nav class="menu">
            <a href="{{ url('/') }}">Accueil</a>
        </nav>
        <div class="nav-button">
            <a href="{{ route('registro.form') }}" class="btn-orange">Registre</a>
        </div>
    </div>
</header>

<section class="hero">
    <div class="hero-content">
        <p class="subtitle">Premier Foire des Saveurs de la</p>
        <h1 class="main-title">FRANCOPHONIE</h1>
        <a href="{{ route('registro.form') }}" class="btn-white">REGISTRE</a>
    </div>
</section>

<section id="bon-appetit-section" class="split-section">
    <div id="initial-content" class="content-wrapper">
        <div class="text-side">
            <h2 class="title-black">BON APPÉTIT</h2>
            <p class="description">
                Dans le cadre de la Premier Foire des Saveurs de la Francophonie, l'Université Technologique de Gutiérrez Zamora vous invite à déguster une exquise sélection de desserts français...
            </p>
            <button onclick="startCarousel()" class="btn-orange" style="width: fit-content;">Voir les desserts</button>
        </div>
        <div class="image-side">
            <img src="{{ asset('images/derecho.png') }}" alt="Croquembouche">
        </div>
    </div>

    <div id="carousel-content" class="content-wrapper" style="display: none;">
        <div class="text-side">
            <h2 id="food-title" class="title-black"></h2>
            <p id="food-description" class="description"></p>
            <div class="carousel-controls">
                <button onclick="prevFood()" class="btn-nav">← Atrás</button>
                <button onclick="nextFood()" class="btn-nav">Siguiente →</button>
                <button onclick="showInitial()" class="btn-back-home">Volver al inicio</button>
            </div>
        </div>
        <div class="image-side">
            <img id="food-image" src="" alt="Food Image">
        </div>
    </div>
</section>

<script>
    // Datos recuperados de tu captura de pantalla
    const foods = @json($foods);
    let currentIndex = 0;

    function startCarousel() {
        document.getElementById('initial-content').style.display = 'none';
        document.getElementById('carousel-content').style.display = 'grid';
        updateCarousel();
    }

    function showInitial() {
        document.getElementById('carousel-content').style.display = 'none';
        document.getElementById('initial-content').style.display = 'grid';
        document.getElementById('bon-appetit-section').scrollIntoView({ behavior: 'smooth' });
    }

    function updateCarousel() {
        if(foods.length > 0) {
            const food = foods[currentIndex];
            document.getElementById('food-title').innerText = food.nombre;
            document.getElementById('food-description').innerText = food.descripcion;
            document.getElementById('food-image').src = `/storage/${food.imagen}`;
        }
    }

    function nextFood() {
        currentIndex = (currentIndex + 1) % foods.length;
        updateCarousel();
    }

    function prevFood() {
        currentIndex = (currentIndex - 1 + foods.length) % foods.length;
        updateCarousel();
    }
</script>

</body>
</html>