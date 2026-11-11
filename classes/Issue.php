<?php

require_once __DIR__ . "/../config/db.php";

class Issue
{
    private $conn;
    private $database;

    function __construct()
    {
        $this->database = new Database();
        $this->conn = $this->database->getConnection();
    }

    // Return only the books that are currently issued to the given student.
    function getIssuedBooks($studentId)
    {
        $sql = "SELECT
                    i.issue_id,
                    i.issue_date,
                    i.due_date,
                    b.id AS book_id,
                    b.title,
                    b.author,
                    b.isbn,
                    b.cover_img
                FROM issue i
                INNER JOIN book b ON b.id = i.book_id
                WHERE i.student_id = ?
                  AND i.return_date IS NULL
                ORDER BY i.due_date ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $studentId);
        $stmt->execute();

        $result = $stmt->get_result();
        $books = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $books;
    }
}
