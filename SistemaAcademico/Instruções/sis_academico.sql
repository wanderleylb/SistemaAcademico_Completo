CREATE DATABASE sis_academico
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

CREATE TABLE aluno (
  codigo INT AUTO_INCREMENT,         -- Coluna para o código de aluno, autoincremento
  nome varchar(100) NOT NULL,       -- Coluna para o nome do aluno, não pode ser nulo
  data_nasc date,                   -- Coluna para a data de nascimento
  sexo VARCHAR(10) NOT NULL,        -- Coluna para o sexo, não pode ser nulo
  cpf char(14),                     -- Coluna para o CPF
  endereco varchar(100) NOT NULL,   -- Coluna para o endereço, não pode ser nulo
  complemento varchar(100),         -- Coluna para o complemento de endereço
  cep char(9),                      -- Coluna para o CEP
  bairro varchar(25) NOT NULL,      -- Coluna para o bairro, não pode ser nulo
  cidade varchar(50) NOT NULL,      -- Coluna para a cidade, não pode ser nulo
  estado char(2) NOT NULL,          -- Coluna para o estado, não pode ser nulo
  telefone char(15),                -- Coluna para o telefone
  PRIMARY KEY (codigo)              -- Define a coluna código como chave primária
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER USER 'root'@'localhost' IDENTIFIED BY '123';

select * from aluno;


CREATE TABLE professor(
cpf CHAR (14) NOT NULL,
nome VARCHAR (100) NOT NULL,
data_nasc date,   
sexo VARCHAR(10) NOT NULL,
endereco VARCHAR(100) NOT NULL,
complemento VARCHAR(100),
cep CHAR(9), 
bairro VARCHAR(25) NOT NULL,
cidade VARCHAR(50) NOT NULL,
estado CHAR(2) NOT NULL,
telefone CHAR(15), 
formacao VARCHAR(25),
titulacao CHAR(20),
PRIMARY KEY (cpf) 
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


USE sis_academico;

CREATE TABLE cursos(
 id_cursos INT AUTO_INCREMENT PRIMARY KEY,
 nome VARCHAR(100) NOT NULL,
 duracao VARCHAR(100),
 professor CHAR (14),
 nivel VARCHAR(25),
 complemento VARCHAR(50),
 FOREIGN KEY (professor) REFERENCES professor(cpf)
)ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;


CREATE TABLE matricula(
    id_matricula INT AUTO_INCREMENT PRIMARY KEY,
    id_aluno INT,
    id_cursos INT,
    FOREIGN KEY (id_aluno) REFERENCES aluno(codigo),
    FOREIGN KEY (id_cursos) REFERENCES cursos(id_cursos)
 )ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;






