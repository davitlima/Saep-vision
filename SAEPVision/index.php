<?php
require_once 'vendor/autoload.php';
session_start();


?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="node_modules/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="node_modules/toastify-js/src/toastify.css">
    <link rel="stylesheet" href="templates/css/index.css">
    <link rel="shortcut icon" href="templates/assets/img/saepVision.jpg" type="image/jpeg">
    <title>SAEPVision | Fotografias</title>
</head>

<body class="d-flex flex-column">

    <!-- CABEÇALHO:  seção empresa | seção de login -->
    <header class="headerSite">
        <nav class="d-flex justify-content-between align-items-center flex-wrap gap-2 px-4 py-3">
            <div class="company d-flex align-items-center gap-3">
                <img src="templates/assets/img/saepVision.jpg" alt="Mascote SAEPVision" class="rounded-circle">
                <h1>SAEP<span>Vision</span></h1>
            </div>

            <div>
                <button type="button" id="btnOpenLogin" class="btnOpenLogin rounded-2 px-3 py-2">Login</button>

                <div id="userLogged" class="d-none align-items-center flex-wrap gap-3">
                    <img id="userPhoto" class="userPhoto rounded-circle" alt="Foto do usuário">
                    <span id="userName"></span>
                    <button type="button" id="btnProfile" class="btnHeader rounded-2 px-3 py-2">Ver perfil</button>
                    <button type="button" id="btnNewPhoto" class="btnHeader rounded-2 px-3 py-2" hidden>Nova foto</button>
                    <button type="button" id="btnLogout" class="btnHeader rounded-2 px-3 py-2">Logout</button>
                </div>
            </div>
        </nav>
    </header>

    <main class="container-fluid flex-grow-1 px-4 py-4">

        <!-- CAMPO DE BUSCA -->
        <section class="mb-4">
            <div class="input-group searchInput">
                <input type="text" id="searchInput" class="form-control p-2" placeholder="Digite o nome do fotógrafo"
                    autocomplete="off">
                <button type="button" id="btnSearch" class="btnSearch px-3" aria-label="Buscar">
                    <i class="ico icoSearch"></i>
                </button>
            </div>
            <p id="searchError" class="errorText" role="alert"></p>
        </section>

        <!--  GALERIA DE FOTOS -->
        <section id="gallery" class="row g-3"></section>
    </main>

    <!-- RODAPÉ -->
    <footer class="footerSite text-center py-4">
        <div class="d-flex justify-content-center gap-4 mb-2">
            <a href="#"><img src="templates/assets/icons/instagram.svg" alt="Instagram"></a>
            <a href="#"><img src="templates/assets/icons/linkedIn.svg" alt="LinkedIn"></a>
            <a href="#"><img src="templates/assets/icons/tiktok.svg" alt="TikTok"></a>
            <a href="#"><img src="templates/assets/icons/youtube.svg" alt="YouTube"></a>
        </div>
        <small>© 2026 SAEPVision — plataforma para fotógrafos</small>
    </footer>

    <!-- MENU LATERAL (perfil do fotógrafo) -->
    <aside class="offcanvas offcanvas-end sideMenu" tabindex="-1" id="sideMenu">
        <div class="offcanvas-header justify-content-end">
            <button type="button" class="btnClose fechar" data-bs-dismiss="offcanvas" aria-label="Fechar">
                <i class="ico icoClose"></i>
            </button>
        </div>
        <div class="offcanvas-body text-center">
            <img id="profilePhoto" class="rounded-circle mb-3" alt="Foto do fotógrafo">
            <h2 id="profileName" class="fs-4 fw-bold"></h2>
            <p class="mt-3 mb-1"><strong id="profileLikes">0</strong> Likes</p>
            <p><strong id="profilePublications">0</strong> Publicações</p>
            <button type="button" id="btnMyPublications" class="btnMyPublications mt-4">Suas publicações</button>
        </div>
    </aside>

    <!-- MODAL DE LOGIN -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="loginForm" class="modal-content modalSaep p-3" novalidate>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="fs-4 fw-bold m-0">Login</h2>
                    <button type="button" class="btnClose" data-bs-dismiss="modal" aria-label="Fechar">
                        <i class="ico icoClose"></i>
                    </button>
                </div>

                <label for="loginEmail" class="mt-2">E-mail</label>
                <input type="email" id="loginEmail" class="form-control p-2" placeholder="Digite seu e-mail"
                    autocomplete="username">
                <p id="emailError" class="errorText"></p>

                <label for="loginPassword">Senha</label>
                <input type="password" id="loginPassword" class="form-control p-2" placeholder="Digite sua senha"
                    autocomplete="current-password">
                <p id="passwordError" class="errorText"></p>

                <p id="loginError" class="errorText" role="alert"></p>

                <div class="d-flex justify-content-end gap-2 mt-2">
                    <button type="button" class="btnCancel rounded-2 px-3 py-2" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btnLogin rounded-2 px-3 py-2">Login</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL DE CADASTRO DE FOTOGRAFIAS -->
    <div class="modal fade" id="uploadModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form id="uploadForm" class="modal-content modalSaep p-3" enctype="multipart/form-data" novalidate>
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="fs-4 fw-bold m-0">Cadastro de Fotografias</h2>
                    <button type="button" class="btnClose" data-bs-dismiss="modal" aria-label="Fechar">
                        <i class="ico icoClose"></i>
                    </button>
                </div>

                <label for="photoTitle" class="mt-2">Título da Imagem</label>
                <input type="text" id="photoTitle" class="form-control p-2" placeholder="Ex.: Dedo de Deus"
                    maxlength="120">

                <label for="photoPlace" class="mt-3">Local onde foi tirada</label>
                <input type="text" id="photoPlace" class="form-control p-2" placeholder="Ex.: Rio de Janeiro"
                    maxlength="120">

                <label for="photoFile" class="mt-3">Imagem</label>
                <input type="file" id="photoFile" class="form-control p-2" accept="image/jpeg,image/png,image/webp">

                <p id="uploadError" class="errorText" role="alert"></p>

                <div class="d-flex justify-content-end gap-2 mt-2">
                    <button type="button" class="btnCancel rounded-2 px-3 py-2" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btnLogin rounded-2 px-3 py-2">Publicar</button>
                </div>
            </form>
        </div>
    </div>

    <script src="node_modules/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="node_modules/toastify-js/src/toastify.js"></script>
    <script src="templates/js/index.js"></script>
</body>

</html>
