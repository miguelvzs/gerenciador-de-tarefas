<?php
// Configurações iniciais
header('Content-Type: text/html; charset=utf-8');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Dados do banco
$host = 'localhost';
$dbname = 'gerenciador_saep'; 
$user = 'root';
$pass = '';

// Variáveis para mensagens e valores do formulário
$mensagem = '';
$nome = '';
$email = '';

// Processamento do formulário (se for POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Validações
        if (empty($nome) || empty($email)) {
            throw new Exception("Preencha todos os campos.");
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("E-mail inválido.");
        }

        // Inserção no banco
        $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email) VALUES (:nome, :email)");
        $stmt->bindParam(':nome', $nome);
        $stmt->bindParam(':email', $email);

        if ($stmt->execute()) {
            $mensagem = '<div class="alert alert-success">Cadastro realizado com sucesso!</div>';
            $nome = '';
            $email = '';
        } else {
            throw new Exception("Erro ao cadastrar usuário.");
        }
    } catch (PDOException $e) {
        $mensagem = '<div class="alert alert-danger">Erro de conexão: ' . $e->getMessage() . '</div>';
    } catch (Exception $e) {
        $mensagem = '<div class="alert alert-danger">' . $e->getMessage() . '</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Gerenciador | Cadastrar Usuário</title>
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

  <!-- Formulário -->
  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <?php echo $mensagem; ?>
        <div class="card p-4">
          <h4 class="card-title text-center mb-4 fw-bold">Cadastro de Usuário</h4>
          <form method="POST">
            <div class="mb-3">
              <label for="nome" class="form-label">Nome</label>
              <input type="text" class="form-control" id="nome" name="nome" value="<?php echo htmlspecialchars($nome); ?>" required>
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">E-mail</label>
              <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal de Sucesso (usado apenas para JavaScript) -->
  <div class="modal fade" id="modalSucesso" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content text-center">
        <div class="modal-header border-0">
          <h5 class="modal-title">Cadastro Realizado</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>
        <div class="modal-body">
          Cadastro concluído com sucesso.
        </div>
        <div class="modal-footer justify-content-center border-0">
          <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Fechar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Se houver mensagem de sucesso, mostra o modal
    <?php if (strpos($mensagem, 'sucesso') !== false): ?>
      document.addEventListener('DOMContentLoaded', function() {
        var modal = new bootstrap.Modal(document.getElementById('modalSucesso'));
        modal.show();
      });
    <?php endif; ?>
  </script>
</body>
</html>