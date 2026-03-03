<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Arial Black', sans-serif; 
}

/* Navbar */
.navbar {
    display: flex;
    justify-content: space-between; 
    align-items: center;
    padding: 10px 5%;
    background-color: #fdfbf8;
    position: sticky;
    width: 100%;
    z-index: 1000;
}

.brand {
    display: flex;
    align-items: center;
    gap: 15px;
}

.brand img {
    height: 45px;
}

.brand-name {
    font-size: 1.8rem;
    font-weight: 900;
    letter-spacing: 1px;
    color: #000;
}

/* Contenedor Derecho (Menú + Botón) */
.nav-right {
    display: flex;
    align-items: center;
    gap: 30px; 
}

.menu a {
    text-decoration: none;
    color: #333;
    font-weight: 500;
    font-size: 1.1rem;
}

.btn-orange {
    background-color: #d97733;
    color: white;
    padding: 12px 35px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 800;
    transition: 0.3s;
}

.btn-orange:hover {
    background-color: #c0662a;
}

/* Ajuste para móvil */
@media (max-width: 768px) {
    .brand-name { font-size: 1.2rem; }
    .menu { display: none; } 
    .navbar { padding: 10px 20px; }
}

.logo img { height: 50px; }

.menu a {
    text-decoration: none;
    color: #333;
    margin: 0 15px;
    font-weight: bold;
    font-size: 1.1rem;
}

.menu a.active {
    background: #fff;
    padding: 10px 25px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05); 
}

.btn-orange {
    background-color: #d97733;
    color: white;
    padding: 10px 30px;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 800;
}

/* Hero Section */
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

.subtitle {
    font-size: 1.5rem;
    text-transform: uppercase;
    letter-spacing: 5px;
    font-weight: 300;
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
    font-size: 1rem;
    transition: transform 0.3s ease;
}

.btn-white:hover {
    transform: scale(1.05);
}

/* Responsivo para Móvil */
@media (max-width: 768px) {
    .menu { display: none; } 
    .subtitle { font-size: 1rem; }
}

/* CUERPO */
.registration-container {
    display: flex;
    max-width: 1400px; /* Aumentado para dar más espacio al 65% */
    width: 100%;
    align-items: center;
    gap: 40px;
}
.registration-section {
    min-height: 100vh;
    background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                url('../images/fondo2.png'); 
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 40px 20px;
}
/* --- LADO IZQUIERDO --- */
.info-side {
    flex: 0 0 35%; 
    color: white;
}

.registration-title {
    font-size: 3.5rem; 
    font-weight: 900;
    line-height: 1.1;
    margin-bottom: 20px;
}

.divider {
    width: 100px;
    height: 4px;
    background-color: white;
    margin-bottom: 30px;
}

.registration-text {
    font-size: 1.2rem;
    margin-bottom: 20px;
    line-height: 1.5;
    max-width: 500px;
}

/* --- TARJETA DE FORMULARIO --- */
.form-side {
    flex: 0 0 65%; 
    display: flex;
    justify-content: center; 
}

.form-card {
    background-color: #fdfbf7;
    padding: 40px;
    border-radius: 4px;
    width: 100%; 
    max-width: 800px; 
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
}

.form-heading {
    color: #4a3228;
    font-size: 1.8rem;
    margin-bottom: 25px;
}

.input-group {
    margin-bottom: 15px;
    display: flex;
    flex-direction: column;
}

.input-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

.input-group label {
    font-size: 0.85rem;
    color: #666;
    margin-bottom: 5px;
}

.input-group input, 
.input-group select {
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    background-color: #fdfbf7;
    font-size: 1rem;
}

.btn-submit {
    width: 100%;
    background-color: #4a3228; 
    color: white;
    padding: 15px;
    border: none;
    border-radius: 25px;
    font-size: 1.1rem;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
    transition: background 0.3s;
}

.btn-submit:hover {
    background-color: #35241d;
}

.form-footer {
    font-size: 0.7rem;
    color: #999;
    text-align: center;
    margin-top: 15px;
}

@media (max-width: 1100px) {
    .registration-container {
        flex-direction: column;
        text-align: center;
    }
    .info-side, .form-side {
        flex: 0 0 100%; 
        width: 100%;
    }
    .info-side {
        display: flex;
        flex-direction: column;
        align-items: center;
        margin-bottom: 30px;
    }
    .registration-title {
        font-size: 2.8rem;
    }
}

</style>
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
<section class="registration-section">
    <div class="registration-container">
        
        <div class="info-side">
            <h1 class="registration-title">Inscription des visiteurs</h1>
            <div class="divider"></div>
            <p class="registration-text">
                Veuillez remplir le formulaire afin de confirmer votre participation à la Premier Foire des Saveurs de la Francophonie.
            </p>
            <p class="registration-text">
                Un code QR personnel vous sera envoyé après votre inscription pour accéder à l'événement et profiter de la dégustation.
            </p>
        </div>

        <div class="form-side">
            <div class="form-card">
                <h2 class="form-heading">Registro</h2>
                
                <form action="{{ route('registro.store') }}" method="POST" class="custom-form">
                    @csrf

                    <div class="input-group">
                        <label>Nombre</label>
                        <input type="text" name="nombre" required>
                    </div>

                    <div class="input-row">
                        <div class="input-group">
                            <label>Apellido Paterno</label>
                            <input type="text" name="apellido_paterno" required>
                        </div>
                        <div class="input-group">
                            <label>Apellido Materno</label>
                            <input type="text" name="apellido_materno" required>
                        </div>
                    </div>

                    <div class="input-row">
                        <div class="input-group">
                            <label>Ciudad</label>
                            <input type="text" name="ciudad" required>
                        </div>
                        <div class="input-group">
                            <label>Municipio</label>
                            <input type="text" name="municipio" required>
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Sexo</label>
                        <select name="sexo" required>
                            <option value="" disabled selected>Seleccione una opción</option>
                            <option value="M">Masculino</option>
                            <option value="F">Femenino</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>

                    <div class="input-group">
                        <label>Email address</label>
                        <input type="email" name="email" required>
                    </div>

                    <button type="submit" class="btn-submit">Registrarme</button>
                    <p class="form-footer">Sus datos están protegidos bajo nuestra política de privacidad.</p>
                </form>
            </div>
        </div>
    </div>
</section>
</body>
</html>