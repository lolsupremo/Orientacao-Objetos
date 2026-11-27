CREATE DATABASE banco_pokemons


USE banco_pokemons;

CREATE TABLE treinador (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    dinheiro INT NOT NULL DEFAULT 1000,
    ginasios_vencidos VARCHAR(20) NOT NULL DEFAULT '',
    pokemon_1_id INT,
    pokemon_2_id INT,
    pokemon_3_id INT,
    pokemon_4_id INT,
    pokemon_5_id INT,
    pokemon_6_id INT
);

CREATE TABLE pokemons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dono_id INT NOT NULL,
    nome VARCHAR(70) NOT NULL,
    tipo VARCHAR(2) NOT NULL,
    experiencia INT NOT NULL DEFAULT 0,
    ataque INT NOT NULL,
    defesa INT NOT NULL,
    pontos_vida INT NOT NULL,
    velocidade INT NOT NULL,
    nivel INT NOT NULL DEFAULT 1,
    CONSTRAINT fk_pokemon_treinador
        FOREIGN KEY (dono_id) REFERENCES treinador(id)
        ON DELETE CASCADE
);