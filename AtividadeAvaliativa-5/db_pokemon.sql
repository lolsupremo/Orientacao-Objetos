CREATE DATABASE pokemons;

USE pokemons;

CREATE TABLE treinador (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    dinheiro INT NOT NULL DEFAULT 1000,
    pokemon_1_id INT,
    pokemon_2_id INT,
    pokemon_3_id INT,
    pokemon_4_id INT,
    pokemon_5_id INT,
    pokemon_6_id INT, 
    CONSTRAINT fk_treinador_pokemon_1 FOREIGN KEY (pokemon_1_id) REFERENCES pokemons (id), ON DELETE CASCADE,
    CONSTRAINT fk_treinador_pokemon_2 FOREIGN KEY (pokemon_2_id) REFERENCES pokemons (id), ON DELETE CASCADE,
    CONSTRAINT fk_treinador_pokemon_3 FOREIGN KEY (pokemon_3_id) REFERENCES pokemons (id), ON DELETE CASCADE,
    CONSTRAINT fk_treinador_pokemon_4 FOREIGN KEY (pokemon_4_id) REFERENCES pokemons (id), ON DELETE CASCADE,
    CONSTRAINT fk_treinador_pokemon_5 FOREIGN KEY (pokemon_5_id) REFERENCES pokemons (id), ON DELETE CASCADE,
    CONSTRAINT fk_treinador_pokemon_6 FOREIGN KEY (pokemon_6_id) REFERENCES pokemons (id), ON DELETE CASCADE,
);

CREATE TABLE pokemons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(70) NOT NULL,
    tipo VARCHAR(2) NOT NULL,
    experiencia INT NOT NULL DEFAULT 0,
    ataque INT NOT NULL,
    defesa INT NOT NULL,
    pontos_vida INT NOT NULL,
    velocidade INT NOT NULL,
    nivel INT NOT NULL DEFAULT 1,
);