<?php
$host = 'localhost';
$dbname = 'gerenciador_saep'; 
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("
        SELECT t.*, u.nome as usuario_nome 
        FROM tarefas t
        JOIN usuarios u ON t.id_usuario = u.id
        ORDER BY t.data_cadastro DESC
    ");
    $tarefas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    $tarefasPorStatus = [
        'a fazer' => [],
        'fazendo' => [],
        'pronto' => []
    ];
    
    foreach ($tarefas as $tarefa) {
        $tarefasPorStatus[$tarefa['status']][] = $tarefa;
    }
} catch (PDOException $e) {
    die("Erro de conexão: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Gerenciador | Gerenciar Tarefas</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --cor-primaria: #0056b3;
      --cor-texto: #000000;
      --cor-fundo: #ffffff;
    }
    body {
      background-color: var(--cor-fundo);
      color: var(--cor-texto);
      font-family: 'Segoe UI', sans-serif;
    }
    .navbar {
      background-color: var(--cor-primaria);
    }
    .navbar-brand, .nav-link {
      color: #fff !important;
      font-weight: 500;
    }
    .nav-link:hover {
      color: #d0e6ff !important;
    }
    .status-column {
      min-height: 500px;
      background-color: #f8f9fa;
      border-radius: 8px;
      padding: 15px;
    }
    .status-header {
      text-align: center;
      margin-bottom: 20px;
      padding-bottom: 10px;
      border-bottom: 2px solid #dee2e6;
    }
    .task-card {
      background: white;
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 15px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .badge {
      font-size: 0.9em;
      padding: 0.5em 0.75em;
    }
    .badge-baixa {
      background-color: #28a745;
    }
    .badge-media {
      background-color: #ffc107;
      color: #000;
    }
    .badge-alta {
      background-color: #dc3545;
    }
    .status-a-fazer {
      border-left: 4px solid #6c757d;
    }
    .status-fazendo {
      border-left: 4px solid #17a2b8;
    }
    .status-pronto {
      border-left: 4px solid #28a745;
    }
    .status-select {
      width: 100%;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">Gerenciador de Tarefas</a>
      <div class="collapse navbar-collapse justify-content-end">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link active" href="cadastro_usuario.php">Cadastro de Usuários</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="cadastro_tarefa.php">Cadastro de Tarefas</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="gerenciar_tarefas.php">Gerenciar Tarefas</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-5">
    <div class="row">
      <div class="col-md-12">
        <div class="card p-4">
          <h4 class="card-title text-center mb-4 fw-bold">Gerenciar Tarefas</h4>
          
          <div class="row">
            <div class="col-md-4">
              <div class="status-column">
                <h5 class="status-header">A Fazer</h5>
                <div id="a-fazer-tasks">
                  <?php foreach ($tarefasPorStatus['a fazer'] as $tarefa): ?>
                    <div class="task-card status-a-fazer" data-id="<?= $tarefa['id_tarefa'] ?>">
                      <h6><?= htmlspecialchars($tarefa['descricao_tarefa']) ?></h6>
                      <p><strong>Setor:</strong> <?= htmlspecialchars($tarefa['setor'] ?? '-') ?></p>
                      <p><strong>Responsável:</strong> <?= htmlspecialchars($tarefa['usuario_nome']) ?></p>
                      <p>
                        <strong>Prioridade:</strong> 
                        <span class="badge badge-<?= $tarefa['prioridade'] ?>">
                          <?= ucfirst($tarefa['prioridade']) ?>
                        </span>
                      </p>
                      <p><strong>Data:</strong> <?= date('d/m/Y H:i', strtotime($tarefa['data_cadastro'])) ?></p>
                      <div class="mt-3">
                        <select class="form-select status-select" id="status-<?= $tarefa['id_tarefa'] ?>">
                          <option value="a fazer" selected>A Fazer</option>
                          <option value="fazendo">Fazendo</option>
                          <option value="pronto">Pronto</option>
                        </select>
                        <div class="d-flex justify-content-between">
                          <button class="btn btn-sm btn-primary" 
                                  onclick="editarTarefa(<?= $tarefa['id_tarefa'] ?>)">Editar</button>
                          <button class="btn btn-sm btn-danger" 
                                  onclick="confirmarExclusao(<?= $tarefa['id_tarefa'] ?>)">Excluir</button>
                          <button class="btn btn-sm btn-success" 
                                  onclick="alterarStatus(<?= $tarefa['id_tarefa'] ?>)">Alterar Status</button>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
            
            <div class="col-md-4">
              <div class="status-column">
                <h5 class="status-header">Fazendo</h5>
                <div id="fazendo-tasks">
                  <?php foreach ($tarefasPorStatus['fazendo'] as $tarefa): ?>
                    <div class="task-card status-fazendo" data-id="<?= $tarefa['id_tarefa'] ?>">
                      <h6><?= htmlspecialchars($tarefa['descricao_tarefa']) ?></h6>
                      <p><strong>Setor:</strong> <?= htmlspecialchars($tarefa['setor'] ?? '-') ?></p>
                      <p><strong>Responsável:</strong> <?= htmlspecialchars($tarefa['usuario_nome']) ?></p>
                      <p>
                        <strong>Prioridade:</strong> 
                        <span class="badge badge-<?= $tarefa['prioridade'] ?>">
                          <?= ucfirst($tarefa['prioridade']) ?>
                        </span>
                      </p>
                      <p><strong>Data:</strong> <?= date('d/m/Y H:i', strtotime($tarefa['data_cadastro'])) ?></p>
                      <div class="mt-3">
                        <select class="form-select status-select" id="status-<?= $tarefa['id_tarefa'] ?>">
                          <option value="a fazer">A Fazer</option>
                          <option value="fazendo" selected>Fazendo</option>
                          <option value="pronto">Pronto</option>
                        </select>
                        <div class="d-flex justify-content-between">
                          <button class="btn btn-sm btn-primary" 
                                  onclick="editarTarefa(<?= $tarefa['id_tarefa'] ?>)">Editar</button>
                          <button class="btn btn-sm btn-danger" 
                                  onclick="confirmarExclusao(<?= $tarefa['id_tarefa'] ?>)">Excluir</button>
                          <button class="btn btn-sm btn-success" 
                                  onclick="alterarStatus(<?= $tarefa['id_tarefa'] ?>)">Alterar Status</button>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
            
            <div class="col-md-4">
              <div class="status-column">
                <h5 class="status-header">Pronto</h5>
                <div id="pronto-tasks">
                  <?php foreach ($tarefasPorStatus['pronto'] as $tarefa): ?>
                    <div class="task-card status-pronto" data-id="<?= $tarefa['id_tarefa'] ?>">
                      <h6><?= htmlspecialchars($tarefa['descricao_tarefa']) ?></h6>
                      <p><strong>Setor:</strong> <?= htmlspecialchars($tarefa['setor'] ?? '-') ?></p>
                      <p><strong>Responsável:</strong> <?= htmlspecialchars($tarefa['usuario_nome']) ?></p>
                      <p>
                        <strong>Prioridade:</strong> 
                        <span class="badge badge-<?= $tarefa['prioridade'] ?>">
                          <?= ucfirst($tarefa['prioridade']) ?>
                        </span>
                      </p>
                      <p><strong>Data:</strong> <?= date('d/m/Y H:i', strtotime($tarefa['data_cadastro'])) ?></p>
                      <div class="mt-3">
                        <select class="form-select status-select" id="status-<?= $tarefa['id_tarefa'] ?>">
                          <option value="a fazer">A Fazer</option>
                          <option value="fazendo">Fazendo</option>
                          <option value="pronto" selected>Pronto</option>
                        </select>
                        <div class="d-flex justify-content-between">
                          <button class="btn btn-sm btn-primary" 
                                  onclick="editarTarefa(<?= $tarefa['id_tarefa'] ?>)">Editar</button>
                          <button class="btn btn-sm btn-danger" 
                                  onclick="confirmarExclusao(<?= $tarefa['id_tarefa'] ?>)">Excluir</button>
                          <button class="btn btn-sm btn-success" 
                                  onclick="alterarStatus(<?= $tarefa['id_tarefa'] ?>)">Alterar Status</button>
                        </div>
                      </div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Confirmação</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" id="confirmModalBody">
          Tem certeza que deseja excluir esta tarefa?
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-danger" id="confirmButton">Confirmar</button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    let tarefaParaExcluir = null;
    const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
    
    function editarTarefa(id) {
      window.location.href = `cadastro_tarefa.php?editar=${id}`;
    }
    
    function confirmarExclusao(id) {
      tarefaParaExcluir = id;
      document.getElementById('confirmModalBody').textContent = 'Tem certeza que deseja excluir esta tarefa?';
      document.getElementById('confirmButton').onclick = excluirTarefa;
      confirmModal.show();
    }
    
    async function excluirTarefa() {
      if (!tarefaParaExcluir) return;
      
      try {
        const response = await fetch('acoes_tarefas.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `acao=excluir&id=${tarefaParaExcluir}`
        });
        
        const result = await response.text();
        
        if (result === 'success') {
          document.querySelector(`.task-card[data-id="${tarefaParaExcluir}"]`).remove();
          confirmModal.hide();
          alert('Tarefa excluída com sucesso!');
        } else {
          throw new Error(result || 'Erro ao excluir tarefa');
        }
      } catch (error) {
        alert('Erro: ' + error.message);
      } finally {
        tarefaParaExcluir = null;
      }
    }
    
    async function alterarStatus(id) {
      const novoStatus = document.getElementById(`status-${id}`).value;
      
      try {
        const response = await fetch('acoes_tarefas.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `acao=alterar_status&id=${id}&status=${novoStatus}`
        });
        
        const result = await response.text();
        
        if (result === 'success') {
          window.location.reload();
        } else {
          throw new Error(result || 'Erro ao alterar status');
        }
      } catch (error) {
        alert('Erro: ' + error.message);
      }
    }
  </script>
</body>
</html>