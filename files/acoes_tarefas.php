<?php
// Conexão com o banco de dados
$host = 'localhost';
$dbname = 'gerenciador_saep'; 
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Processa a ação solicitada
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $acao = $_POST['acao'] ?? '';
        $id = $_POST['id'] ?? 0;
        
        switch ($acao) {
            case 'excluir':
                $stmt = $pdo->prepare("DELETE FROM tarefas WHERE id_tarefa = ?");
                $stmt->execute([$id]);
                echo "success";
                break;
                
            case 'alterar_status':
                $novoStatus = $_POST['status'] ?? '';
                $statusPermitidos = ['a fazer', 'fazendo', 'pronto'];
                
                if (in_array($novoStatus, $statusPermitidos)) {
                    $stmt = $pdo->prepare("UPDATE tarefas SET status = ? WHERE id_tarefa = ?");
                    $stmt->execute([$novoStatus, $id]);
                    echo "success";
                } else {
                    echo "status_invalido";
                }
                break;
                
            default:
                echo "acao_invalida";
        }
    }
} catch (PDOException $e) {
    echo "erro_bd: " . $e->getMessage();
}
?>