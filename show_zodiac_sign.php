<?php
// Inclui o cabeçalho
include('layouts/header.php');
// Recebe a data do formulário
$data_nascimento = $_POST['data_nascimento'];
// Carrega o arquivo XML
$signos = simplexml_load_file("signos.xml");
// Converte a data do usuário para o formato Mês/Dia para comparar (ex: 03/20)
$data_usuario = date('m/d', strtotime($data_nascimento));
$meu_signo = null;

foreach ($signos->signo as $signo) {
    // IMPORTANTE: Ajustado para minúsculo conforme seu XML
    $inicio = (string)$signo->datainicio;
    $fim    = (string)$signo->datafim;

    // Invertemos para MM/DD para a comparação de strings funcionar corretamente
    $inicio_comp = substr($inicio, 3, 2) . "/" . substr($inicio, 0, 2);
    $fim_comp    = substr($fim, 3, 2) . "/" . substr($fim, 0, 2);
    $user_comp   = date('m/d', strtotime($data_nascimento));

    // Lógica para signos que cruzam o ano (Capricórnio)
    if ($inicio_comp > $fim_comp) {
        if ($user_comp >= $inicio_comp || $user_comp <= $fim_comp) {
            $meu_signo = $signo;
            break;
        }
    } else {
        if ($user_comp >= $inicio_comp && $user_comp <= $fim_comp) {
            $meu_signo = $signo;
            break;
        }
    }
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center">
            <?php if ($meu_signo): ?>
                <div class="card shadow border-0">
                    <div class="card-header bg-primary text-white py-3">
                        <h2 class="mb-0">Seu signo é: <?php echo $meu_signo->signoNome; ?></h2>
                    </div>
                    <div class="card shadow-lg text-center text-white">
    <div class="card-body p-5">
        <h1 class="display-4 fw-bold mb-3"><?php echo $meu_signo->signoNome; ?></h1>
        <p class="lead mb-4"><?php echo $meu_signo->descricao; ?></p>
        <a href="index.php" class="btn btn-outline-light px-5 rounded-pill">Voltar</a>
    </div>
</div>

                </div>
            <?php else: ?>
                <div class="alert alert-danger shadow">
                    <h4>Ops! Signo não encontrado.</h4>
                    <p>Verifique se a data inserida é válida.</p>
                    <a href="index.php" class="btn btn-danger mt-3">Tentar novamente</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

</body>
</html>
