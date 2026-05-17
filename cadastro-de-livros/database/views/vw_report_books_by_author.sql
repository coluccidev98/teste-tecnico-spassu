DROP VIEW IF EXISTS vw_report_books_by_author;

CREATE VIEW vw_report_books_by_author AS
SELECT
    l.CodI AS bookId,
    l.Titulo AS bookTitle,
    l.Editora AS bookPublisher,
    l.Edicao AS bookEdition,
    l.AnoPublicacao AS bookPublicationYear,
    l.Valor AS bookPrice,

    GROUP_CONCAT(DISTINCT a.Nome ORDER BY a.Nome SEPARATOR ', ') AS authors,
    GROUP_CONCAT(DISTINCT s.Descricao ORDER BY s.Descricao SEPARATOR ', ') AS subjects

FROM Livro l

LEFT JOIN Livro_Autor la
    ON la.Livro_CodI = l.CodI

LEFT JOIN Autor a
    ON a.CodAu = la.Autor_CodAu

LEFT JOIN Livro_Assunto ls
    ON ls.Livro_CodI = l.CodI

LEFT JOIN Assunto s
    ON s.codAs = ls.Assunto_codAs

GROUP BY
    l.CodI,
    l.Titulo,
    l.Editora,
    l.Edicao,
    l.AnoPublicacao,
    l.Valor;