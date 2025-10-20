<?php
$menu = [
    'cadastro' => [
        'Cliente',
        'Fornecedor',
        'Perfil de acesso',
        'Produtos',
        'Usuário'
    ],
    'relatorio' => [
        'Cliente',
        'Faturamento',
        'Produtos'
    ],
    'Dashboard' => []
];


foreach ($menu as $key => &$subitens) {
    sort($subitens);
}
unset($subitens); 

?>

<div class="page-sidebar-wrapper">
    <div class="page-sidebar navbar-collapse collapse">
        <!-- BEGIN SIDEBAR MENU -->
        <ul class="page-sidebar-menu">
            <li class="sidebar-toggler-wrapper">
                <div class="sidebar-toggler hidden-phone"></div>
            </li>
            <li class="sidebar-search-wrapper">
                <form class="sidebar-search" action="extra_search.html" method="POST">
                    <div class="form-container">
                        <div class="input-box">
                            <a href="javascript:;" class="remove"></a>
                            <input type="text" placeholder="Search..."/>
                            <input type="button" class="submit" value=" "/>
                        </div>
                    </div>
                </form>
            </li>

            <?php foreach ($menu as $secao => $subitens): ?>
                <li class="<?php echo ($secao == 'Dashboard') ? 'start active' : ''; ?>">
                    <a href="<?php echo empty($subitens) ? 'index.php' : 'javascript:;'; ?>">
                        <i class="fa fa-<?php echo ($secao == 'cadastro') ? 'file-text' : (($secao == 'relatorio') ? 'bar-chart-o' : 'home'); ?>"></i>
                        <span class="title"><?php echo $secao; ?></span>
                        <?php if (!empty($subitens)): ?>
                            <span class="arrow"></span>
                        <?php endif; ?>
                    </a>
                    <?php if (!empty($subitens)): ?>
                        <ul class="sub-menu">
                            <?php foreach ($subitens as $item): ?>
                                <li><a href="#"><?php echo $item; ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <!-- END SIDEBAR MENU -->
    </div>
</div>
