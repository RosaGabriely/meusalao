<!-- Sidebar Loja Virtual -->
<ul class="navbar-nav sidebar sidebar-dark accordion" 
    id="accordionSidebar"
    style="background:#0F172A;">


    <!-- Logo -->
    <a class="sidebar-brand d-flex flex-column justify-content-center align-items-center"
       href="?pg=pgdashboard">

        <!-- Ícone do salao -->
        <div class="sidebar-brand-icon">
            <i class="bi bi-scissors"
               style="font-size:2rem;"></i>

        </div>

        <!-- Nome sistema -->
        <div class="sidebar-brand-text mx-2 text-white">
            Studio Beauty
        </div>


    </a>

    <hr class="sidebar-divider my-0">

    <hr class="sidebar-divider">

<div class="sidebar-heading">
    GERENCIAMENTOS
</div>

<!-- Agendamentos -->
<li class="nav-item">
    <a class="nav-link" href="?pg=pgtipoagendamento">
        <i class="bi bi-calendar2-heart-fill"></i>
        <span>Agendamentos</span>
    </a>
</li>

<!-- Cadastros -->
<li class="nav-item">
    <a class="nav-link collapsed"
       href="#"
       data-toggle="collapse"
       data-target="#collapseCadastros"
       aria-expanded="true"
       aria-controls="collapseCadastros">

        <i class="bi bi-person-vcard-fill"></i>
        <span>Cadastros</span>
    </a>

    <div id="collapseCadastros"
         class="collapse"
         data-parent="#accordionSidebar">

        <div class="bg-white py-2 collapse-inner rounded">

            <h6 class="collapse-header">
                Cadastros
            </h6>

            <a class="collapse-item"
               href="?pg=pgcadastrocliente">
                Clientes
            </a>

            <a class="collapse-item"
               href="?pg=pgcadastroprofissional">
                Profissionais
            </a>

            <a class="collapse-item"
               href="?pg=pgcadastroservicos">
                Serviços
            </a>

            <a class="collapse-item"
               href="?pg=pgcadastrocategoria">
                Categoria
            </a>

        </div>
    </div>
</li>

<!-- Listas -->
<li class="nav-item">
    <a class="nav-link collapsed"
       href="#"
       data-toggle="collapse"
       data-target="#collapseListas"
       aria-expanded="true"
       aria-controls="collapseListas">

        <i class="bi bi-card-list"></i>
        <span>Listas</span>
    </a>

    <div id="collapseListas"
         class="collapse"
         data-parent="#accordionSidebar">

        <div class="bg-white py-2 collapse-inner rounded">

            <h6 class="collapse-header">
                Listagens
            </h6>

            <a class="collapse-item"
               href="?pg=pglistacliente">
                Clientes
            </a>

            <a class="collapse-item"
               href="?pg=pglistaprofissional">
                Profissionais
            </a>

            <a class="collapse-item"
               href="?pg=pglistaservicos">
                Serviços
            </a>

            <a class="collapse-item"
               href="?pg=pglistacategoria">
                Categoria
            </a>

        </div>
    </div>
</li>

<!-- Relatórios -->
<li class="nav-item">
    <a class="nav-link collapsed"
       href="#"
       data-toggle="collapse"
       data-target="#collapseRelatorios"
       aria-expanded="true"
       aria-controls="collapseRelatorios">

        <i class="bi bi-bar-chart-line-fill"></i>
        <span>Relatórios Gerenciais</span>
    </a>

    <div id="collapseRelatorios"
         class="collapse"
         data-parent="#accordionSidebar">

        <div class="bg-white py-2 collapse-inner rounded">

            <h6 class="collapse-header">
                Relatórios
            </h6>

            <a class="collapse-item"
               href="utilities-color.html">
                Faturamento por período
            </a>

            <a class="collapse-item"
               href="utilities-border.html">
                Serviços mais realizados
            </a>

            <a class="collapse-item"
               href="utilities-animation.html">
                Desempenho dos profissionais
            </a>

            <a class="collapse-item"
               href="utilities-other.html">
                Clientes mais frequentes
            </a>

        </div>
    </div>
</li>


    <hr class="sidebar-divider">

<div class="sidebar-heading">
    Configurações
</div>

<!-- Páginas -->
<li class="nav-item">
    <a class="nav-link collapsed"
       href="#"
       data-toggle="collapse"
       data-target="#collapsePages"
       aria-expanded="true"
       aria-controls="collapsePages">

        <i class="bi bi-folder-fill"></i>
        <span>Páginas</span>
    </a>

    <div id="collapsePages"
         class="collapse"
         data-parent="#accordionSidebar">

        <div class="bg-white py-2 collapse-inner rounded">

            <h6 class="collapse-header">
                Páginas
            </h6>

            <a class="collapse-item" href="login.html">
                Login
            </a>

            <a class="collapse-item" href="register.html">
                Cadastro
            </a>

            <a class="collapse-item" href="forgot-password.html">
                Esqueci a senha
            </a>

            <div class="collapse-divider"></div>

            <h6 class="collapse-header">
                Outras Páginas
            </h6>

            <a class="collapse-item" href="404.html">
                Erro 404
            </a>

            <a class="collapse-item" href="blank.html">
                Página em Branco
            </a>

        </div>
    </div>
</li>

<!-- Configurações -->
<li class="nav-item">
    <a class="nav-link collapsed"
       href="#"
       data-toggle="collapse"
       data-target="#collapseConfig"
       aria-expanded="true"
       aria-controls="collapseConfig">

        <i class="bi bi-gear-fill"></i>
        <span>Configurações</span>
    </a>

    <div id="collapseConfig"
         class="collapse"
         data-parent="#accordionSidebar">

        <div class="bg-white py-2 collapse-inner rounded">

            <h6 class="collapse-header">
                Configurações
            </h6>

            <a class="collapse-item"
               href="?pg=pgconfiguser">
                Configurações do Usuário
            </a>

            <a class="collapse-item"
               href="?pg=pgconfigsistema">
                Configurações do Sistema
            </a>

        </div>
    </div>
</li>

<hr class="sidebar-divider d-none d-md-block">

<!-- Botão de recolher a Sidebar -->
<div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0"
            id="sidebarToggle"></button>
</div>

<!-- Card de Ajuda -->
<div class="sidebar-card text-center d-none d-lg-flex flex-column align-items-center">

    <i class="bi bi-chat-dots"
       style="font-size:40px;"></i>

    <p class="text-center mb-3">
        <strong>Precisa de ajuda?</strong><br>
        Fale conosco pelas redes sociais!
    </p>

    <div class="d-flex justify-content-center">

        <a href="https://wa.me/5563984887078"
           target="_blank"
           class="btn btn-light mx-1">
            <i class="bi bi-whatsapp"></i>
        </a>

        <a href="https://instagram.com/rosagabriely12"
           target="_blank"
           class="btn btn-light mx-1">
            <i class="bi bi-instagram"></i>
        </a>

    </div>

</div>

</ul>
<!-- End of Sidebar -->