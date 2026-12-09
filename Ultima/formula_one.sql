CREATE DATABASE formula_one;

USE formula_one;

CREATE TABLE participantes (
/*both*/
 id INT AUTO_INCREMENT NOT NULL,
 nome VARCHAR(70) NOT NULL,
 patrocinio VARCHAR(70) NOT NULL,
 cargo VARCHAR(1) NOT NULL,	
 
/*piloto*/
 nroPiloto INT ,
 idade INT,
 nacionalidade VARCHAR(100),
 
 /*equipe*/
 diretor VARCHAR(70),
 cor VARCHAR(30),
 carro VARCHAR(100),
 pontos INT NOT NULL DEFAULT 0,
 
 CONSTRAINT pk_campeonato PRIMARY KEY (id)
);

-- Para uma tabela participantes já existente:
-- ALTER TABLE participantes ADD COLUMN pontos INT NOT NULL DEFAULT 0;