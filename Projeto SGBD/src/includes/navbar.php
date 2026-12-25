<nav class="navbar">

    <a href="/"
        class="<?= ($activePage ?? '') === 'home' ? 'active' : '' ?>">
        Início
    </a>

    <a href="/pages/gestao-de-registos/"
        class="<?= ($activePage ?? '') === 'registos' ? 'active' : '' ?>">
        Gestão de Registos
    </a>

    <a href="/pages/gestao-de-itens/"
        class="<?= ($activePage ?? '') === 'itens' ? 'active' : '' ?>">
        Gestão de Itens
    </a>

    <a href="/pages/gestao-de-subitens/"
        class="<?= ($activePage ?? '') === 'subitens' ? 'active' : '' ?>">
        Gestão de Subitens
    </a>


    <a href="/pages/gestao-de-unidades/"
        class="<?= ($activePage ?? '') === 'unidades' ? 'active' : '' ?>">
        Gestão de Unidades
    </a>

    <a href="/pages/gestao-de-valores-permitidos/"
        class="<?= ($activePage ?? '') === 'valorespermitidos' ? 'active' : '' ?>">
        Gestão de Valores Permitidos
    </a>

    <a href="/pages/insercao-de-valores/"
        class="<?= ($activePage ?? '') === 'insercaovalores' ? 'active' : '' ?>">
        Inserção de Valores
    </a>

    <a href="/pages/pesquisa/"
        class="<?= ($activePage ?? '') === 'pesquisa' ? 'active' : '' ?>">
        Pesquisa
    </a>

    <a href="/pages/importacao-valores/"
        class="<?= ($activePage ?? '') === 'importacaovalores' ? 'active' : '' ?>">
        Importação de Valores
    </a>

</nav>