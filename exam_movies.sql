CREATE TABLE exam_movies (
    movieID INT NOT NULL AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    releaseYear INT NOT NULL,
    PRIMARY KEY (movieID)
);

INSERT INTO exam_movies (title, releaseYear) VALUES
('Spirited Away', 2001),
('Parasite', 2019),
('The Godfather', 1972);
