<?php
// Configurações iniciais
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Dados do banco
$host = 'localhost';
$dbname = 'gerenciador_saep'; 
$user = 'root';
$pass = '';

// Variáveis para o formulário
$mensagem = '';
$tarefa = null;
$edicao = false;

// Verifica se é uma edição
$id_tarefa = $_GET['editar'] ?? 0;
if ($id_tarefa) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id_tarefa = ?");
        $stmt->execute([$id_tarefa]);
        $tarefa = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($tarefa) {
            $edicao = true;
        } else {
            $mensagem = '<div class="alert alert-danger">Tarefa não encontrada</div>';
        }
    } catch (PDOException $e) {
        $mensagem = '<div class="alert alert-danger">Erro ao carregar tarefa: ' . $e->getMessage() . '</div>';
    }
}

// Processamento do formulário (quando não for AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $descricao_tarefa = $_POST['descricao_tarefa'] ?? '';
        $setor = $_POST['setor'] ?? NULL;
        $id_usuario = $_POST['id_usuario'] ?? 0;
        $prioridade = $_POST['prioridade'] ?? 'baixa';
        $id_tarefa = $_POST['id_tarefa'] ?? 0;

        // Validações
        if (empty($descricao_tarefa)) {
            throw new Exception("Descrição da tarefa é obrigatória");
        }
        
        if (empty($id_usuario)) {
            throw new Exception("Usuário responsável é obrigatório");
        }

        // Verifica se usuário existe
        $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE id = ?");
        $stmt->execute([$id_usuario]);
        if ($stmt->rowCount() === 0) {
            throw new Exception("Usuário não encontrado");
        }

        // Valores permitidos para prioridade
        $prioridadesPermitidas = ['baixa', 'media', 'alta'];
        if (!in_array($prioridade, $prioridadesPermitidas)) {
            $prioridade = 'baixa';
        }

        if ($id_tarefa) {
            // Atualização de tarefa existente
            $stmt = $pdo->prepare("UPDATE tarefas SET 
                descricao_tarefa = ?, 
                setor = ?, 
                id_usuario = ?, 
                prioridade = ?
                WHERE id_tarefa = ?");
            
            $success = $stmt->execute([
                $descricao_tarefa,
                $setor,
                $id_usuario,
                $prioridade,
                $id_tarefa
            ]);
            
            $mensagem = '<div class="alert alert-success">Tarefa atualizada com sucesso!</div>';
        } else {
            // Inserção de nova tarefa
            $stmt = $pdo->prepare("INSERT INTO tarefas (
                descricao_tarefa, 
                setor, 
                id_usuario, 
                prioridade
            ) VALUES (?, ?, ?, ?)");
            
            $success = $stmt->execute([
                $descricao_tarefa,
                $setor,
                $id_usuario,
                $prioridade
            ]);
            
            $mensagem = '<div class="alert alert-success">Tarefa cadastrada com sucesso!</div>';
        }

        if (!$success) {
            throw new Exception("Erro ao salvar no banco de dados");
        }
    } catch (Exception $e) {
        $mensagem = '<div class="alert alert-danger">Erro: ' . $e->getMessage() . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Gerenciador | <?= $edicao ? 'Editar' : 'Cadastrar' ?> Tarefa</title>
  <!-- Bootstrap CSS -->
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
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      background-color: var(--cor-fundo);
    }
    .card-title {
      color: var(--cor-primaria);
      font-weight: 600;
    }
    .btn-primary {
      background-color: var(--cor-primaria);
      border: none;
    }
    .btn-primary:hover {
      background-color: #004999;
    }
    .modal-content {
      border-radius: 12px;
    }
    .modal-title {
      color: var(--cor-primaria);
      font-weight: 600;
    }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="gerenciar_tarefas.php">Gerenciador de Tarefas</a>
      <div class="collapse navbar-collapse justify-content-end">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link" href="cadastro_usuario.php">Cadastro de Usuários</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="cadastro_tarefa.php">Cadastro de Tarefas</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="gerenciar_tarefas.php">Gerenciar Tarefas</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <?= $mensagem ?>
        <div class="card p-4">
          <h4 class="card-title text-center mb-4 fw-bold"><?= $edicao ? 'Editar' : 'Cadastrar' ?> Tarefa</h4>
          <form method="POST" id="tarefaForm">
            <?php if ($edicao): ?>
              <input type="hidden" name="id_tarefa" value="<?= $tarefa['id_tarefa'] ?>">
            <?php endif; ?>
            
            <div class="mb-3">
              <label for="descricao_tarefa" class="form-label">Descrição da Tarefa *</label>
              <textarea class="form-control" id="descricao_tarefa" name="descricao_tarefa" rows="3" required><?= htmlspecialchars($tarefa['descricao_tarefa'] ?? '') ?></textarea>
            </div>
            
            <div class="mb-3">
              <label for="setor" class="form-label">Setor *</label>
              <input type="text" class="form-control" id="setor" name="setor" value="<?= htmlspecialchars($tarefa['setor'] ?? '') ?>" required>
            </div>
            
            <div class="mb-3">
              <label for="id_usuario" class="form-label">Usuário Responsável *</label>
              <select class="form-select" id="id_usuario" name="id_usuario" required>
                <option value="">Selecione um usuário</option>
              </select>
            </div>
            
            <div class="mb-3">
              <label for="prioridade" class="form-label">Prioridade *</label>
              <select class="form-select" id="prioridade" name="prioridade" required>
                <option value="baixa" <?= ($tarefa['prioridade'] ?? '') == 'baixa' ? 'selected' : '' ?>>Baixa</option>
                <option value="media" <?= ($tarefa['prioridade'] ?? '') == 'media' ? 'selected' : '' ?>>Média</option>
                <option value="alta" <?= ($tarefa['prioridade'] ?? '') == 'alta' ? 'selected' : '' ?>>Alta</option>
              </select>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 mt-3"><?= $edicao ? 'Atualizar' : 'Cadastrar' ?> Tarefa</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', async function() {
      await carregarUsuarios(<?= $tarefa['id_usuario'] ?? 0 ?>);
      
      const form = document.getElementById('tarefaForm');
      const mensagemDiv = document.createElement('div');
      form.parentNode.insertBefore(mensagemDiv, form);

      form.addEventListener('submit', function(e) {
        // Validação básica do lado do cliente
        if (!form.descricao_tarefa.value.trim() || !form.id_usuario.value) {
          e.preventDefault();
          mostrarMensagem('Os campos marcados com * são obrigatórios!', 'danger', mensagemDiv);
        }
      });

      function mostrarMensagem(texto, tipo, container) {
        container.innerHTML = `<div class="alert alert-${tipo}">${texto}</div>`;
        setTimeout(() => container.innerHTML = '', 5000);
      }
    });

    async function carregarUsuarios(idUsuarioSelecionado = 0) {
      try {
        const response = await fetch('obter_usuarios.php');
        const usuarios = await response.json();
        const select = document.getElementById('id_usuario');
        
        select.innerHTML = '<option value="">Selecione um usuário</option>';
        
        usuarios.forEach(usuario => {
          const option = document.createElement('option');
          option.value = usuario.id;
          option.textContent = usuario.nome;
          if (usuario.id == idUsuarioSelecionado) {
            option.selected = true;
          }
          select.appendChild(option);
        });
      } catch (error) {
        console.error('Erro ao carregar usuários:', error);
      }
    }
  </script>
</body>
</html>