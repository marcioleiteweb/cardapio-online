<?php
session_start();
include_once("admin/conexao/conexao.php");

// Verificar se o usuário está logado
$cliente = isset($_SESSION['usuarioIdSite']) ? $_SESSION['usuarioIdSite'] : "0";
$login_ok = isset($_SESSION['usuarioNomeSite']) ? $_SESSION['usuarioNomeSite'] : "nao logado";

// Consulta para o carrinho
$result_produto_carrinho = mysqli_query($conn, "SELECT * FROM carrinho WHERE id_cliente = '$cliente'");
$result_produto_carrinho_unico = mysqli_query($conn, "SELECT * FROM carrinho WHERE id_cliente = '$cliente' LIMIT 1");
$row_produto_carrinho_unico = mysqli_fetch_assoc($result_produto_carrinho_unico);

$id_carrinho = isset($row_produto_carrinho_unico) ? $row_produto_carrinho_unico['id'] : 0;

// Contar itens do carrinho
$sql = "SELECT COUNT(*) AS total FROM carrinho WHERE id_cliente = '$cliente'";
$result = $conn->query($sql);
$linhas = ($result->num_rows > 0) ? $result->fetch_assoc()["total"] : "0";

// Calcular total do carrinho
$result_produto_carrinho2 = mysqli_query($conn, "SELECT SUM(preco_produto) AS total_preco FROM carrinho WHERE id_cliente = '$cliente'");
$row_produto_carrinho2 = mysqli_fetch_assoc($result_produto_carrinho2);
$total = $row_produto_carrinho2['total_preco'] ?? 0;
$total_compra = $total;
?>
<!DOCTYPE html>
<html lang="pt-br" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistema de pedidos online - Cardápio digital">
    <title>Cardápio Digital</title>
    
    <!-- Web App Manifest para PWA -->
    <link rel="manifest" href="manifest.json">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    
    <style>
        :root {
            --primary-color: #4a6cfa;
            --primary-dark: #3a5ae0;
            --secondary-color: #8b5cf6;
            --accent-color: #ec4899;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1f2937;
            --light-color: #f9fafb;
            --gray-color: #9ca3af;
            --transition: all 0.3s ease;
            --shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --radius: 12px;
            --header-height: 80px;
        }
        
        [data-theme="dark"] {
            --primary-color: #6366f1;
            --primary-dark: #5658e3;
            --secondary-color: #a855f7;
            --accent-color: #ec4899;
            --dark-color: #f9fafb;
            --light-color: #1f2937;
            --gray-color: #6b7280;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light-color);
            color: var(--dark-color);
            transition: var(--transition);
            padding-top: var(--header-height);
            line-height: 1.6;
        }
        
        /* Navbar Estilizada */
        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
            padding: 15px 0;
            transition: var(--transition);
            height: var(--header-height);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
        }
        
        [data-theme="dark"] .navbar {
            background-color: rgba(17, 24, 39, 0.95);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.3);
        }
        
        .navbar-brand img {
            transition: var(--transition);
            height: 40px;
        }
        
        .navbar-brand img:hover {
            transform: scale(1.05);
        }
        
        .navbar-toggler {
            border: none;
            outline: none;
            box-shadow: none;
        }
        
        .navbar-toggler:focus {
            box-shadow: none;
        }
        
        /* Search Form Moderno */
        .search-form {
            position: relative;
            width: 100%;
            max-width: 400px;
        }
        
        .search-form input {
            width: 100%;
            padding: 12px 48px 12px 20px;
            border-radius: 50px;
            border: 2px solid #e5e7eb;
            background: white;
            transition: var(--transition);
            font-size: 14px;
            height: 44px;
        }
        
        .search-form input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(74, 108, 250, 0.2);
        }
        
        .search-form button {
            position: absolute;
            right: 5px;
            top: 5px;
            bottom: 5px;
            border-radius: 50px;
            padding: 0 15px;
            background: var(--primary-color);
            color: white;
            border: none;
            transition: var(--transition);
            cursor: pointer;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .search-form button:hover {
            background: var(--primary-dark);
        }
        
        /* Ícone do Carrinho */
        .cart-icon {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--light-color);
            transition: var(--transition);
            cursor: pointer;
            text-decoration: none;
        }
        
        .cart-icon:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .cart-icon:hover i {
            color: white;
        }
        
        .cart-icon i {
            font-size: 20px;
            color: var(--dark-color);
            transition: var(--transition);
        }
        
        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            background: var(--accent-color);
            color: white;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 600;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            transition: var(--transition);
        }
        
        .cart-icon:hover .cart-count {
            transform: scale(1.1);
        }
        
        /* Botões Modernos */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            border-radius: 50px;
            padding: 12px 25px;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        .btn-outline-primary {
            border-radius: 50px;
            padding: 10px 20px;
            font-weight: 500;
            transition: var(--transition);
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
        }
        
        .btn-outline-primary:hover {
            transform: translateY(-2px);
            background-color: var(--primary-color);
            color: white;
        }
        
        /* Sidebar do Carrinho */
        .cart-sidebar {
            position: fixed;
            top: 0;
            right: -100%;
            width: 100%;
            max-width: 400px;
            height: 100vh;
            background: var(--light-color);
            box-shadow: -5px 0 25px rgba(0, 0, 0, 0.1);
            z-index: 1050;
            transition: right 0.4s ease;
            display: flex;
            flex-direction: column;
            padding: 20px;
            overflow-y: auto;
        }
        
        .cart-sidebar.active {
            right: 0;
        }
        
        .cart-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1040;
            display: none;
        }
        
        .cart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 20px;
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 20px;
        }
        
        .cart-header h2 {
            margin: 0;
            font-weight: 700;
            color: var(--dark-color);
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        #close-cart {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--dark-color);
            transition: var(--transition);
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        
        #close-cart:hover {
            color: var(--danger-color);
            background: rgba(239, 68, 68, 0.1);
        }
        
        .cart-item {
            display: flex;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid #e5e7eb;
            animation: fadeIn 0.5s ease;
        }
        
        .cart-item img {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 10px;
            margin-right: 15px;
        }
        
        .cart-item-details {
            flex: 1;
        }
        
        .cart-item-title {
            font-weight: 600;
            margin-bottom: 5px;
            color: var(--dark-color);
        }
        
        .cart-item-price {
            color: var(--primary-color);
            font-weight: 700;
        }
        
        .cart-item-remove {
            background: var(--danger-color);
            color: white;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .cart-item-remove:hover {
            transform: scale(1.1);
        }
        
        .cart-total {
            margin-top: auto;
            padding-top: 20px;
            border-top: 2px solid #e5e7eb;
        }
        
        .cart-total h5 {
            font-weight: 700;
            color: var(--dark-color);
        }
        
        /* Modal Styles */
        .modal-content {
            border-radius: var(--radius);
            border: none;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            background: var(--light-color);
            color: var(--dark-color);
        }
        
        .modal-header {
            border-bottom: 1px solid #e5e7eb;
            padding: 20px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
        }
        
        .modal-header .btn-close {
            filter: invert(1);
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e5e7eb;
            transition: var(--transition);
            background: var(--light-color);
            color: var(--dark-color);
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(74, 108, 250, 0.2);
            background: var(--light-color);
            color: var(--dark-color);
        }
        
        /* Toggle de Tema */
        .theme-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
            margin-left: 15px;
        }
        
        .theme-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }
        
        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }
        
        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }
        
        input:checked + .slider {
            background-color: var(--primary-color);
        }
        
        input:checked + .slider:before {
            transform: translateX(26px);
        }
        
        /* Notificação de Cookies */
        .cookie-notification {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--light-color);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 20px;
            max-width: 90%;
            width: 500px;
            z-index: 1060;
            display: none;
            animation: slideInUp 0.5s ease;
        }
        
        .cookie-notification.active {
            display: block;
        }
        
        .cookie-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .cookie-content p {
            margin: 0;
            flex: 1;
            min-width: 250px;
        }
        
        /* Prompt de instalação PWA */
        .pwa-install-prompt {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: var(--light-color);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 15px;
            z-index: 1050;
            display: none;
            max-width: 320px;
            animation: slideInRight 0.5s ease;
        }
        
        .pwa-install-prompt.active {
            display: block;
        }
        
        .pwa-install-prompt p {
            margin: 0 0 10px 0;
        }
        
        .pwa-install-buttons {
            display: flex;
            gap: 10px;
        }
        
        /* Animações */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideInUp {
            from {
                transform: translate(-50%, 100%);
                opacity: 0;
            }
            to {
                transform: translate(-50%, 0);
                opacity: 1;
            }
        }
        
        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        /* Footer */
        footer {
            background: var(--dark-color);
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }
        
        footer a {
            color: #fff;
            text-decoration: none;
            transition: var(--transition);
        }
        
        footer a:hover {
            color: var(--primary-color);
        }
        
        /* Responsividade */
        @media (max-width: 992px) {
            :root {
                --header-height: 70px;
            }
            
            .navbar-brand img {
                height: 35px;
            }
            
            .search-form {
                max-width: 100%;
                margin: 10px 0;
                order: 3;
                width: 100%;
            }
            
            .navbar-collapse {
                background: var(--light-color);
                padding: 20px;
                border-radius: var(--radius);
                box-shadow: var(--shadow);
                margin-top: 10px;
            }
            
            [data-theme="dark"] .navbar-collapse {
                background: rgba(17, 24, 39, 0.95);
            }
        }
        
        @media (max-width: 768px) {
            .cart-sidebar {
                max-width: 100%;
            }
            
            .cookie-content {
                flex-direction: column;
                text-align: center;
            }
            
            .cookie-content p {
                min-width: auto;
                margin-bottom: 10px;
            }
            
            .modal-dialog {
                margin: 20px;
            }
        }
        
        @media (max-width: 576px) {
            .btn-outline-primary, .btn-primary {
                width: 100%;
                margin-bottom: 10px;
            }
            
            .navbar-nav {
                flex-direction: column;
            }
            
            .modal-header h5 {
                font-size: 1.2rem;
            }
        }
        
        /* Remoção de ícones de categoria */
        .category-icon {
            display: none !important;
        }
        
        .eapps-faq-content-category-title-icon {
            display: none !important;
        }
        
        /* Melhorias para formulários */
        .form-label {
            font-weight: 500;
            margin-bottom: 8px;
            color: var(--dark-color);
        }
        
        .input-group {
            margin-bottom: 20px;
        }
        
        /* Loading spinner */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
        }
        
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }
    </style>
</head>
<body>
    <!-- Notificação de Cookies -->
    <div id="cookie-notification" class="cookie-notification">
        <div class="cookie-content">
            <p>Este site utiliza cookies para melhorar sua experiência. <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModalTermos">Saiba mais</a></p>
            <div>
                <button id="cookie-accept" class="btn btn-primary btn-sm">Aceitar</button>
                <button id="cookie-reject" class="btn btn-outline-secondary btn-sm">Recusar</button>
            </div>
        </div>
    </div>

    <!-- Prompt para instalar PWA -->
    <div id="pwa-install-prompt" class="pwa-install-prompt">
        <p>Instalar nosso aplicativo para uma experiência melhor?</p>
        <div class="pwa-install-buttons">
            <button id="pwa-install-accept" class="btn btn-primary btn-sm">Instalar</button>
            <button id="pwa-install-reject" class="btn btn-outline-secondary btn-sm">Agora não</button>
        </div>
    </div>

    <!-- Overlay para o carrinho -->
    <div class="cart-overlay" id="cart-overlay"></div>

    <header>
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container">
                <a class="navbar-brand" href="./">
                    <img src="img/logo-locu.png" alt="Logo" class="img-fluid">
                </a>
                
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                
                <div class="collapse navbar-collapse" id="navbarContent">
                    <div class="search-form me-lg-3 mb-3 mb-lg-0">
                        <form action="./" method="POST" class="search-form">
                            <input type="text" name="pesquisar" placeholder="O que você está procurando?" required>
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </div>
                    
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0"></ul>
                    
                    <div class="d-flex align-items-center gap-2">
                        <div class="cart-container">
                            <a href="#" class="cart-icon" id="cart-icon">
                                <i class="fas fa-shopping-cart"></i>
                                <span class="cart-count"><?php echo $linhas; ?></span>
                            </a>
                        </div>
                        
                        <div class="theme-switch-wrapper">
                            <label class="theme-switch" for="checkbox">
                                <input type="checkbox" id="checkbox" />
                                <span class="slider"></span>
                            </label>
                        </div>
                        
                        <?php if($cliente != 0): ?>
                            <div class="dropdown">
                                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-user-circle me-1"></i> <?php echo explode(" ", $login_ok)[0]; ?>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                    <li><a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#perfil"><i class="fas fa-user me-2"></i>Perfil</a></li>
                                    <li><a class="dropdown-item" href="#"><i class="fas fa-history me-2"></i>Meus Pedidos</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="admin/sair_site.php"><i class="fas fa-sign-out-alt me-2"></i>Sair</a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#conta" class="btn btn-outline-primary d-none d-md-inline-block">
                                <i class="fas fa-user-plus me-1"></i> Cadastro
                            </a>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#login" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt me-1"></i> Login
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Carrinho Sidebar -->
    <div class="cart-sidebar" id="cart-sidebar">
        <div class="cart-header">
            <h2><i class="fas fa-shopping-cart me-2"></i> Seu Carrinho</h2>
            <button id="close-cart">&times;</button>
        </div>
        <div class="cart-items">
            <?php 
            if(mysqli_num_rows($result_produto_carrinho) > 0):
                mysqli_data_seek($result_produto_carrinho, 0);
                while($row_produto_carrinho = mysqli_fetch_assoc($result_produto_carrinho)):
            ?>
            <div class="cart-item">
                <img src="admin/administrativo/processa/img/<?php echo $row_produto_carrinho['imagem_produto'] ?? 'default.jpg'; ?>" alt="<?php echo $row_produto_carrinho['nome_produto']; ?>">
                <div class="cart-item-details">
                    <div class="cart-item-title"><?php echo $row_produto_carrinho['nome_produto']; ?></div>
                    <div class="cart-item-price">R$ <?php echo number_format($row_produto_carrinho['preco_produto'], 2, ",", "."); ?></div>
                </div>
                <a href="remove_carrinho&id=<?php echo $row_produto_carrinho['id']; ?>" class="cart-item-remove">
                    <i class="fas fa-times"></i>
                </a>
            </div>
            <?php 
                endwhile;
            else:
            ?>
            <div class="text-center py-5">
                <i class="fas fa-shopping-cart fa-3x mb-3 text-muted"></i>
                <p class="text-muted">Seu carrinho está vazio</p>
                <a href="./" class="btn btn-primary">Continuar comprando</a>
            </div>
            <?php endif; ?>
        </div>
        
        <?php if(mysqli_num_rows($result_produto_carrinho) > 0): ?>
        <div class="cart-total">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Total</h5>
                <h5 class="text-primary">R$ <?php echo number_format($total_compra, 2, ",", "."); ?></h5>
            </div>
            
            <form action="admin/administrativo/processa/cadastra/add_pedido.php" method="POST">
                <input type="hidden" id="valor_total" name="valor_total" value="<?php echo $total_compra; ?>" />
                <input type="hidden" id="id_cliente" name="id_cliente" value="<?php echo $cliente; ?>" />
                <input type="hidden" id="id_carrinho" name="id_carrinho" value="<?php echo $id_carrinho; ?>" />
                
                <button type="submit" name="carro" class="btn btn-primary w-100 py-3">
                    <i class="fas fa-check-circle me-2"></i> Finalizar Pedido
                </button>
            </form>
        </div>
        <?php endif; ?>
    </div>

    <main class="container-fluid px-0">
        <?php 
        $url = (isset($_GET['url'])) ? $_GET['url'] : '';
        $explode = explode('/', $url);
        $paginas = array('home', 'remove_carrinho', 'editar_perfil', 'contato');
        
        if(isset($explode[0]) && $explode[0] == '') {
            include "home.php";
        } elseif($explode[0] != '') {
            if(in_array($explode[0], $paginas)) {
                include $explode[0] . ".php";
            } else {
                include "home.php";
            }
        }
        ?>
    </main>

    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="text-uppercase mb-4">Sobre Nós</h5>
                    <p>Oferecemos os melhores produtos com qualidade e entrega rápida para sua satisfação.</p>
                </div>
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="text-uppercase mb-4">Links Rápidos</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="./" class="text-white">Home</a></li>
                        <li class="mb-2"><a href="#" class="text-white">Cardápio</a></li>
                        <li class="mb-2"><a href="#" class="text-white">Contato</a></li>
                        <li class="mb-2"><a href="#" data-bs-toggle="modal" data-bs-target="#exampleModalTermos" class="text-white">Termos de Uso</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5 class="text-uppercase mb-4">Redes Sociais</h5>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white fs-5"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p class="mb-0">&copy; 2025 Pedido Já. Todos os direitos reservados.</p>
            </div>
        </div>
    </footer>

    <!-- Modal Login -->
    <div class="modal fade" id="login" tabindex="-1" aria-labelledby="loginLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loginLabel"><i class="fas fa-sign-in-alt me-2"></i> Login</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-signin" method="POST" action="admin/valida-site.php">
                        <div class="mb-3">
                            <label for="inputEmail" class="form-label">Endereço de email</label>
                            <input type="email" id="inputEmail" name="txt_usuario" class="form-control" placeholder="Seu email" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label for="inputPassword" class="form-label">Senha</label>
                            <input type="password" name="txt_senha" id="inputPassword" class="form-control" placeholder="Senha" required>
                        </div>
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="rememberCheck">
                            <label class="form-check-label" for="rememberCheck">Lembrar-me</label>
                        </div>
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary btn-lg" type="submit">Entrar</button>
                        </div>
                        <div class="text-center mt-3">
                            <a href="#" class="text-muted">Esqueceu sua senha?</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Cadastro -->
    <div class="modal fade" id="conta" tabindex="-1" aria-labelledby="contaLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="contaLabel"><i class="fas fa-user-plus me-2"></i> Criar Conta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal" method="POST" action="admin/administrativo/processa/cadastra/adm_proc_cad_membro.php" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Nome Completo</label>
                                    <input type="text" name="nome" required class="form-control" placeholder="Seu nome completo">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">E-mail</label>
                                    <input type="email" name="email" required class="form-control" placeholder="Seu melhor email">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Senha</label>
                                    <input type="password" name="senha" required class="form-control" placeholder="Crie uma senha">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Celular</label>
                                    <input type="text" id="celular" name="celular" class="form-control" placeholder="(00) 00000-0000">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Data de Nascimento</label>
                                    <input type="date" class="form-control" name="data_nascimento">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">CEP</label>
                                    <input type="text" id="cep" name="cep" required class="form-control" placeholder="00000-000">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Rua</label>
                                    <input type="text" name="rua" required class="form-control" placeholder="Sua rua">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Bairro</label>
                                    <input type="text" name="bairro" required class="form-control" placeholder="Seu bairro">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Cidade</label>
                                    <input type="text" name="cidade" required class="form-control" placeholder="Sua cidade">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Estado</label>
                                    <select class="form-select" name="uf" aria-label="Selecione o estado">
                                        <option selected value="">Selecione...</option>
                                        <option value="AC">AC</option>	
                                        <option value="AL">AL</option>
                                        <option value="AP">AP</option>
                                        <option value="AM">AM</option>
                                        <option value="BA">BA</option>	
                                        <option value="CE">CE</option>	
                                        <option value="DF">DF</option>	
                                        <option value="ES">ES</option>	
                                        <option value="GO">GO</option>	
                                        <option value="MA">MA</option>
                                        <option value="MT">MT</option>
                                        <option value="MS">MS</option>
                                        <option value="MG">MG</option>
                                        <option value="PA">PA</option>	
                                        <option value="PB">PB</option>	
                                        <option value="PR">PR</option>
                                        <option value="PE">PE</option>
                                        <option value="PI">PI</option>	
                                        <option value="RJ">RJ</option>
                                        <option value="RN">RN</option>
                                        <option value="RS">RS</option>
                                        <option value="RO">RO</option>	
                                        <option value="RR">RR</option>	
                                        <option value="SC">SC</option>
                                        <option value="SP">SP</option>	
                                        <option value="SE">SE</option>	
                                        <option value="TO">TO</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Tipo de Pessoa</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="optradio" id="pessoaFisica" value="fisica" onclick="pessoa(this.value);">
                                    <label class="form-check-label" for="pessoaFisica">Pessoa Física</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="optradio" id="pessoaJuridica" value="juridica" onclick="pessoa(this.value);">
                                    <label class="form-check-label" for="pessoaJuridica">Pessoa Jurídica</label>
                                </div>
                            </div>
                        </div>
                        
                        <div id="fisica" style="display:none;">
                            <div class="mb-3">
                                <label class="form-label" for="txtCPF">CPF</label>
                                <input type="text" class="form-control cpf" id="cpf" name="cpf" placeholder="000.000.000-00">
                            </div>
                        </div>

                        <div id="juridica" style="display:none;">
                            <div class="mb-3">
                                <label class="form-label" for="txtCnpj">CNPJ</label>
                                <input type="text" class="form-control cnpj" id="cnpj" name="cnpj" placeholder="00.000.000/0000-00">
                            </div>
                        </div>
                        
                        <input type="hidden" id="postId" name="cad_ext" value="1" />
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">Criar Conta</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Perfil (simplificado para exemplo) -->
    <div class="modal fade" id="perfil" tabindex="-1" aria-labelledby="perfilLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="perfilLabel"><i class="fas fa-user me-2"></i> Meu Perfil</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i> Conteúdo do perfil será carregado aqui.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    
    <script>
        // Gerenciamento do carrinho
        document.getElementById('cart-icon').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('cart-sidebar').classList.add('active');
            document.getElementById('cart-overlay').style.display = 'block';
        });

        document.getElementById('close-cart').addEventListener('click', function() {
            document.getElementById('cart-sidebar').classList.remove('active');
            document.getElementById('cart-overlay').style.display = 'none';
        });

        document.getElementById('cart-overlay').addEventListener('click', function() {
            document.getElementById('cart-sidebar').classList.remove('active');
            this.style.display = 'none';
        });

        // Alternador de tema
        const toggleSwitch = document.querySelector('#checkbox');
        const currentTheme = localStorage.getItem('theme') || 'light';

        if (currentTheme) {
            document.documentElement.setAttribute('data-theme', currentTheme);
            if (currentTheme === 'dark') {
                toggleSwitch.checked = true;
            }
        }

        function switchTheme(e) {
            if (e.target.checked) {
                document.documentElement.setAttribute('data-theme', 'dark');
                localStorage.setItem('theme', 'dark');
            } else {
                document.documentElement.setAttribute('data-theme', 'light');
                localStorage.setItem('theme', 'light');
            }    
        }

        toggleSwitch.addEventListener('change', switchTheme, false);

        // Gerenciamento de cookies
        if (!localStorage.getItem('cookiesAccepted')) {
            document.getElementById('cookie-notification').style.display = 'block';
        }

        document.getElementById('cookie-accept').addEventListener('click', function() {
            localStorage.setItem('cookiesAccepted', true);
            document.getElementById('cookie-notification').style.display = 'none';
        });

        document.getElementById('cookie-reject').addEventListener('click', function() {
            localStorage.setItem('cookiesAccepted', false);
            document.getElementById('cookie-notification').style.display = 'none';
        });

        // Máscaras para formulários
        function applyMasks() {
            // Máscara para CPF
            const cpfInput = document.getElementById('cpf');
            if (cpfInput) {
                cpfInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 11) value = value.slice(0, 11);
                    
                    if (value.length <= 11) {
                        value = value.replace(/(\d{3})(\d)/, '$1.$2');
                        value = value.replace(/(\d{3})(\d)/, '$1.$2');
                        value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
                    }
                    
                    e.target.value = value;
                });
            }
            
            // Máscara para CNPJ
            const cnpjInput = document.getElementById('cnpj');
            if (cnpjInput) {
                cnpjInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 14) value = value.slice(0, 14);
                    
                    if (value.length <= 14) {
                        value = value.replace(/(\d{2})(\d)/, '$1.$2');
                        value = value.replace(/(\d{3})(\d)/, '$1.$2');
                        value = value.replace(/(\d{3})(\d)/, '$1/$2');
                        value = value.replace(/(\d{4})(\d{1,2})$/, '$1-$2');
                    }
                    
                    e.target.value = value;
                });
            }
            
            // Máscara para celular
            const celularInput = document.getElementById('celular');
            if (celularInput) {
                celularInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 11) value = value.slice(0, 11);
                    
                    if (value.length <= 11) {
                        value = value.replace(/(\d{2})(\d)/, '($1) $2');
                        if (value.length > 9) {
                            value = value.replace(/(\d{5})(\d)/, '$1-$2');
                        }
                    }
                    
                    e.target.value = value;
                });
            }
            
            // Máscara para CEP
            const cepInput = document.getElementById('cep');
            if (cepInput) {
                cepInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/\D/g, '');
                    if (value.length > 8) value = value.slice(0, 8);
                    
                    if (value.length > 5) {
                        value = value.replace(/(\d{5})(\d)/, '$1-$2');
                    }
                    
                    e.target.value = value;
                });
            }
        }

        // Inicializar máscaras quando o documento estiver pronto
        document.addEventListener('DOMContentLoaded', applyMasks);
        
        // Função para alternar entre Pessoa Física e Jurídica
        function pessoa(tipo) {
            if (tipo === "fisica") {
                document.getElementById("fisica").style.display = "block";
                document.getElementById("juridica").style.display = "none";
                document.getElementById("cpf").setAttribute("required", "true");
                document.getElementById("cnpj").removeAttribute("required");
            } else if (tipo === "juridica") {
                document.getElementById("fisica").style.display = "none";
                document.getElementById("juridica").style.display = "block";
                document.getElementById("cnpj").setAttribute("required", "true");
                document.getElementById("cpf").removeAttribute("required");
            }
        }

        // Prompt de instalação PWA
        let deferredPrompt;
        const pwaInstallPrompt = document.getElementById('pwa-install-prompt');

        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            
            // Mostrar o prompt apenas se o usuário visitou mais de uma vez
            if (localStorage.getItem('visitCount') > 1 && !localStorage.getItem('pwaInstallDismissed')) {
                pwaInstallPrompt.classList.add('active');
            }
            
            // Incrementar contador de visitas
            let visitCount = localStorage.getItem('visitCount') || 0;
            visitCount++;
            localStorage.setItem('visitCount', visitCount);
        });

        document.getElementById('pwa-install-accept').addEventListener('click', async () => {
            pwaInstallPrompt.classList.remove('active');
            if (deferredPrompt) {
                deferredPrompt.prompt();
                const { outcome } = await deferredPrompt.userChoice;
                if (outcome === 'accepted') {
                    localStorage.setItem('pwaInstalled', true);
                }
                deferredPrompt = null;
            }
        });

        document.getElementById('pwa-install-reject').addEventListener('click', () => {
            pwaInstallPrompt.classList.remove('active');
            localStorage.setItem('pwaInstallDismissed', true);
        });

        // Animações de entrada
        document.addEventListener('DOMContentLoaded', function() {
            const animatedElements = document.querySelectorAll('.animate-fade-in, .animate-slide-in');
            
            animatedElements.forEach(element => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
            });
            
            setTimeout(() => {
                animatedElements.forEach((element, index) => {
                    setTimeout(() => {
                        element.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                    }, index * 100);
                });
            }, 300);
        });
    </script>
</body>
</html>