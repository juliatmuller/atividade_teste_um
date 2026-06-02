CREATE DATABASE sistema_simples;
-- nomeou nossa tabela 

USE sistema_simples;
-- criaando uma tabela chamada de users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL,
    password VARCHAR(255) NOT NULL
);
-- colocou quantidade de caracter e qual e principal no nosso sql 

INSERT INTO users (username, password) VALUES ('admin', '123');

-- colocou como exemplo o username que o nome de login e o password que serua a senha 