<?php
date_default_timezone_set('America/Panama');
function fecha() {
    $m = ['enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre'];
    return date('j') . ' de ' . $m[date('n')-1] . ' del ' . date('Y');
}
function hora() {
    return date('g:i a');
}
?>
<div class="page-header">
    <h1><?= $titulo ?></h1>
    <div class="header-info">
        <i class="fas fa-calendar-alt"></i>
        <span><?= fecha() ?></span>
        <span class="bullet">•</span>
        <span><?= hora() ?></span>
        <span class="pipe">|</span>
        <button class="modo-btn" onclick="toggleModo()"><i class="fas fa-sun" id="icono-modo"></i></button>
    </div>
</div>
<script src="../../assets/js/main.js"></script>
