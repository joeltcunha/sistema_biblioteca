<header>
    <div class="container-fluid p-4 header-logo">
        <div class="row">
            <div class="col-md-1 px-2">
                <img src="../imgs/Ellipse 3.png" alt="Logo EEMLMB" class="logo">
            </div>
            <div class="col-md-9 px-4">
                <h4>Sistema de Biblioteca</h4>
                <h3>E.E. Maria Luiza Miranda Bastos</h3>
            </div>
            <div class="col-md-2 align-content-center">
                <div class="user-icon">
                    <a href="../php/processos/logout.php" title="Sair" aria-label="Sair" onclick="return confirm('Deseja realmente sair?')">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                            <polyline points="16 17 21 12 16 7"></polyline>
                            <line x1="21" y1="12" x2="9" y2="12"></line>
                        </svg>
                    </a>
                </div>
                <a href="https://www.instagram.com/eemarialuizaoficial/" target="_blank"><img src="../imgs/instagram (1).png" alt="Instagram" class="header-insta"></a>
            </div>
        </div>
    </div>
    <hr class="my-0">
    <nav class="navbar navbar-expand-lg nav-menu">
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Sobre</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#novidades">
                            Novidades
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#top10">Top 10</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#eventos">Eventos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#categorias">Gêneros</a>
                    </li>
                </ul>
                <div class="row align-items-end">
                    <form action="resultado_pesquisa.php" method="get" >
                        <div class="col-auto search">
                            <label for="inputSearch" class="col-form-label">Pesquisar</label>
                        </div>
                        <div class="col-auto">
                            <input type="search" name="pesquisa" id="inputSearch" class="form-control" placeholder="Título, nome ou autor">
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </nav>
</header>