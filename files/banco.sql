CREATE DATABASE gerenciador_saep;

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
);

CREATE TABLE `tarefas` (
  `id_tarefa` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `descricao_tarefa` text NOT NULL,
  `setor` varchar(100) DEFAULT NULL,
  `prioridade` varchar(50) DEFAULT NULL,
  `data_cadastro` datetime DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'a fazer',
  PRIMARY KEY (`id_tarefa`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `tarefas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`)
)


