CREATE DATABASE Liga_pokemon

CREATE TABLE pokemons (
 id INT AUTO_INCREMENT NOT NULL,
 dono_id INT NOT NULL,
 tipo VARCHAR(10) NOT NULL,
 nome_pokemon VARCHAR(70) NOT NULL,
 experiencia INT NOT NULL,
 ataque INT NOT NULL,
 defesa INT NOT NULL,
 pontosVida INT NOT NULL,
 velocidade INT NOT NULL,
 nivel INT NOT NULL,
 CONSTRAINT pk_pokemons PRIMARY KEY (id)
);

CREATE TABLE treinador (
 id INT AUTO_INCREMENT NOT NULL,
 nome VARCHAR(100) NOT NULL,
 pokemon_1_id INT NOT NULL,
 pokemon_2_id INT,
 pokemon_3_id INT,
 pokemon_4_id INT,
 pokemon_5_id INT,
 pokemon_6_id INT,
 CONSTRAINT pk_treinador PRIMARY KEY (id)
);