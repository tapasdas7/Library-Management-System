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
}
