<?php

require_once __DIR__ . "/../config/db.php";

class Book
{
    private $conn;
    private $database;

    function __construct()
    {
        $this->database = new Database();
        $this->conn = $this->database->getConnection();
    }

    // Display all books, or filter by title, author, ISBN or category.
    // available_quantity is calculated from total quantity minus active issues.
    function displayBooks($keyword = "")
    {
        $sql = "SELECT
                    b.*,
                    GREATEST(b.quantity - COALESCE(i.issued_count, 0), 0)
                        AS available_quantity
                FROM book b
                LEFT JOIN (
                    SELECT book_id, COUNT(*) AS issued_count
                    FROM issue
                    WHERE return_date IS NULL
                    GROUP BY book_id
                ) i ON i.book_id = b.id";

        if ($keyword !== "") {
            $sql .= " WHERE b.title LIKE ?
                      OR b.author LIKE ?
                      OR b.isbn LIKE ?
                      OR b.category LIKE ?";

            $stmt = $this->conn->prepare($sql . " ORDER BY b.title ASC");
            $search = "%" . $keyword . "%";
            $stmt->bind_param("ssss", $search, $search, $search, $search);
            $stmt->execute();
            $result = $stmt->get_result();
            $books = $result->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            return $books;
        }

        $sql .= " ORDER BY b.title ASC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    function getBookById($id)
    {
        $sql = "SELECT * FROM book WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $book = $result->fetch_assoc();
        $stmt->close();

        return $book;
    }

function addBook($isbn, $title, $quantity, $edition, $publisher, $publicationYear, $author, $category, $description, $coverImg)
{
    $sql = "INSERT INTO book
            (isbn, title, quantity, edition, publisher,
             publication_year, author, category, description, cover_img)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param(
        "ssisssssss",
        $isbn,
        $title,
        $quantity,
        $edition,
        $publisher,
        $publicationYear,
        $author,
        $category,
        $description,
        $coverImg
    );

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}

public function updateBook($id, $isbn, $title, $quantity, $edition, $publisher, $publicationYear, $author, $category, $description, $coverImg)
{
    $sql = "UPDATE book SET
            isbn = ?, title = ?, quantity = ?, edition = ?,
            publisher = ?, publication_year = ?, author = ?,
            category = ?, description = ?, cover_img = ?
            WHERE id = ?";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param(
        "ssississssi",
        $isbn,
        $title,
        $quantity,
        $edition,
        $publisher,
        $publicationYear,
        $author,
        $category,
        $description,
        $coverImg,
        $id
    );

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}

public function deleteBook($id)
{
    // Check whether this book has any issue records
    $sql = "SELECT COUNT(*) AS total FROM issue WHERE book_id = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $stmt->close();

    // Do not delete books with issue history
    if ($row['total'] > 0) {
        return false;
    }

    // Delete the book
    $sql = "DELETE FROM book WHERE id = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $id);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}



}
