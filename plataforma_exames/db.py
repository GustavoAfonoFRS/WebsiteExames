import mysql.connector


conn = mysql.connector.connect(
    host="localhost",
    user="root",      
    password=""       
)
cursor = conn.cursor()


cursor.execute("CREATE DATABASE IF NOT EXISTS plataforma_exames")
cursor.execute("USE plataforma_exames")


cursor.execute("""
CREATE TABLE IF NOT EXISTS professores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    senha VARCHAR(255)
)
""")

cursor.execute("""
CREATE TABLE IF NOT EXISTS alunos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_aluno VARCHAR(20) UNIQUE,
    nome VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    senha VARCHAR(255),
    turma VARCHAR(50)
)
""")

cursor.execute("""
CREATE TABLE IF NOT EXISTS questoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    texto TEXT NOT NULL,
    tipo ENUM('multipla','dissertativa','verdadeiro_falso') NOT NULL,
    opcoes_json TEXT,
    resposta_correta TEXT,
    dificuldade ENUM('facil','medio','dificil'),
    disciplina VARCHAR(50),
    criado_por INT,
    FOREIGN KEY (criado_por) REFERENCES professores(id)
)
""")

cursor.execute("""
CREATE TABLE IF NOT EXISTS exames (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(100),
    data_hora_inicio DATETIME,
    duracao_minutos INT,
    criado_por INT,
    FOREIGN KEY (criado_por) REFERENCES professores(id)
)
""")

cursor.execute("""
CREATE TABLE IF NOT EXISTS exame_questoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exame_id INT,
    questao_id INT,
    pontuacao INT,
    ordem INT,
    FOREIGN KEY (exame_id) REFERENCES exames(id),
    FOREIGN KEY (questao_id) REFERENCES questoes(id)
)
""")

cursor.execute("""
CREATE TABLE IF NOT EXISTS submissoes_exame (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exame_id INT,
    aluno_id INT,
    data_submissao DATETIME,
    pontuacao_total FLOAT,
    estado ENUM('pendente','corrigido'),
    FOREIGN KEY (exame_id) REFERENCES exames(id),
    FOREIGN KEY (aluno_id) REFERENCES alunos(id)
)
""")

cursor.execute("""
CREATE TABLE IF NOT EXISTS respostas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    submissao_id INT,
    questao_id INT,
    resposta_dada TEXT,
    pontuacao_atribuida FLOAT,
    FOREIGN KEY (submissao_id) REFERENCES submissoes_exame(id),
    FOREIGN KEY (questao_id) REFERENCES questoes(id)
)
""")

conn.commit()
cursor.close()
conn.close()
print("Base de dados criada com sucesso!")