<?php 
require_once("DataRequest.php");
$dataRequest = new DataRequest();

$tipo = $_POST['tipo'] ?? null;
$resultado = [];

if ($tipo !== null) {
    switch ($tipo) {
        case 'clientes':
            $resultado = $dataRequest->dadosClientes();
            break;
        case 'usuarios':
            $resultado = $dataRequest->dadosUsuarios();
            break;
        case 'fornecedores':
            $resultado = $dataRequest->dadosFornecedores();
            break;
        default:
            $resultado = ['erro' => 'Tipo inválido'];
    }

    header('Content-Type: application/json');
    echo json_encode($resultado);
}