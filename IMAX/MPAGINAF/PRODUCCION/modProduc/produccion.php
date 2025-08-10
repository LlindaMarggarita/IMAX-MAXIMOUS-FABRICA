<!DOCTYPE html>
<html lang="en">
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="MAXIMOUS ~ FABRICA - Innovación textil y diseño exclusivo. Descubre nuestros productos de moda, ropa interior, ropa deportiva, pijamas, ropa de cama, vestidos de baño, joyas y accesorios. Vive la experiencia MAXIMOUS.">
    <meta name="keywords" content="MAXIMOUS, moda, ropa para ti Mujer.">
    <title>MAXIMOUS ~ FABRICA PRODUCCION</title>">
    <link rel="stylesheet" href="../../styllles.css">
    <link rel="stylesheet" href="../../../responsive.css">
    <link rel="stylesheet" href="../../max.css">
    <link rel="stylesheet" href="./modproduc.css">

 </head>
<body>
    <header>
        <nav>
            <div class="nav-right">
                <span class="logo-text">MAXIMOUS ~ FABRICA</span>
                <img src="../../../Image/MAXIMOUS.jpeg" alt="Logo MAXIMOUS" class="mini-logo">
            </div>
            
            <div class="nav-left">
                 <button class="signup-btn" onclick="window.location.href='http://127.0.0.1:5504/IMAX/MPAGINA/index.html'">
                    <img src="../../../ICONS/hogar.gif" alt=" " class="nav-icon-max" >
                <span>Home</span>
                </button>
            </div>

     <div class="nav-left">
              <button class="signup-btn" onclick="window.location.href='http://localhost/MAXIMOUS~GROUP/IMAX/MPLOGIN/loginClienteMaxB/login.php'">
                 <img src="../../../ICONS/ropaEmpaque.gif" alt=" " class="nav-icon-max">
                   <span>PRODUCCION</span>
               </button>
           </div>

     <div class="nav-left">
              <button class="signup-btn" onclick="window.location.href='http://localhost/MAXIMOUS~GROUP/IMAX/MPLOGIN/loginClienteMaxB/login.php'">
                 <img src="../../../ICONS/reloj-de-arena.gif" alt=" " class="nav-icon-max">
                   <span>Alertas</span>
               </button>
           </div>
       
     <div class="nav-left">
              <button class="signup-btn" onclick="window.location.href='http://localhost/MAXIMOUS~GROUP/IMAX/MPLOGIN/loginClienteMaxB/login.php'">
                 <img src="../../../ICONS/perfil.gif" alt=" " class="nav-icon-max">
                   <span>Perfil</span>
               </button>
           </div>
     </nav>

 <nav>
    <button class="hamburger-menu-toggle" aria-label="Abrir menú principal">
        <span class="bar"></span>
        <span class="bar"></span>
        <span class="bar"></span>
    </button>
    <nav class="main-modules-nav">
        <ul>
            <li class="nav-item-module">
                <a href="#" class="module-link">Administración</a>
            </li>
            <li class="nav-item-module">
                <a href="#" class="module-link">Inventario</a>
            </li>
            <li class="nav-item-module">
                <a href="#" class="module-link">Producción</a>
            </li>
            <li class="nav-item-module">
                <a href="#" class="module-link">Logística</a>
            </li>
            <li class="nav-item-module">
                <a href="#" class="module-link">Talento Humano</a>
            </li>
            <li class="nav-item-module">
                <a href="#" class="module-link">Financiero</a>
            </li>
            <li class="nav-item-module">
                <a href="#" class="module-link">Ventas</a>
            </li>
        </ul>
    </nav>
    </div>
 </nav>
    </header>

    <section id="hero" class="hero-carousel">
        <div class="carousel-item active" style="background-image: url('../../Image/VESTIDO\ BLANCOCORT.jpeg');">
            <div class="hero-text">MAXIMOUS~LA VIDA ES ÚNICA</div>
        </div>
        <div class="carousel-item" style="background-image: url('../../Image/vestidoAzulTodo.png');">
            <div class="hero-text">MAXIMOUS~EL VIVIR ES AHORA </div>
        </div>
         <div class="carousel-item" style="background-image: url('../../Image/VESTIDO\ DEGRADE.jpeg');">
            <div class="hero-text">MAXIMOUS~LA VIDA ES MARAVILLOSA </div>
        </div>
        <div class="carousel-item" style="background-image: url('../../Image/VESTIDO\ CEREZA.jpeg');">
            <div class="hero-text">MAXIMOUS~UN SUEÑO HECHO REALIDAD </div>
        </div>
        </section>
  
         <nav>
            <ul>
                <li><a href="index.php?module=produccion">Producción</a></li>
                <li><a href="#">Inventario</a></li>
                <li><a href="#">Reportes</a></li>
                </ul>
        </nav>
    </header>
 <?php


// Ejemplo de datos (simulando una consulta a DB)
$ordenes_produccion = [
    ['id' => 1, 'producto' => 'Producto A', 'cantidad' => 100, 'estado' => 'En Proceso'],
    ['id' => 2, 'producto' => 'Producto B', 'cantidad' => 150, 'estado' => 'Completado'],
    ['id' => 3, 'producto' => 'Producto C', 'cantidad' => 75, 'estado' => 'Pendiente'],
];
?>

<h1>Módulo de Producción</h1>

<p>Bienvenido al módulo de gestión de producción. Aquí puedes ver el estado de las órdenes, añadir nuevas y gestionar tus procesos.</p>

---

<h2>Órdenes de Producción Activas</h2>

<button class="btn" onclick="alert('Funcionalidad para añadir nueva orden')">Añadir Nueva Orden</button>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($ordenes_produccion as $orden): ?>
        <tr>
            <td><?php echo htmlspecialchars($orden['id']); ?></td>
            <td><?php echo htmlspecialchars($orden['producto']); ?></td>
            <td><?php echo htmlspecialchars($orden['cantidad']); ?></td>
            <td><?php echo htmlspecialchars($orden['estado']); ?></td>
            <td>
                <button class="btn btn-small">Ver Detalles</button>
                <button class="btn btn-small">Editar</button>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<aside class="sidebar">
    <h3>Navegación del Módulo</h3>
    <ul>
        <li><a href="#">Visión General</a></li>
        <li><a href="#">Órdenes de Producción</a></li>
        <li><a href="#">Maquinaria</a></li>
        <li><a href="#">Personal</a></li>
    </ul>
</aside>
    
    <footer id="contacto" class="bg-indigo-600 text-white py-10 text-center">
        <h3 class="text-2xl font-bold mb-4">Contacto</h3>
        <p>Email: contacto@maximousfabrica.com</p>
        <p>Celular: +57 312 830 3204</p>
        <p>Dirección: Calle 11 Bis # 20-60 Bulevar #123, Sogamoso-Boyacá, Colombia</p>
        <p class="mt-4 text-sm">&copy; IMAX2025 MAXIMOUS~FABRICA. Todos los derechos reservados.</p>
      </footer>

    <script src="../scriptt.js"></script> 
    <script src="./produc.js"></script> 
</body>
</html>