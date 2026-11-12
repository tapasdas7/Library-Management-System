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

    function issueBook($bookId, $studentId, $issueDate, $dueDate)
    {
        // Check available quantity
        $sql = "SELECT quantity FROM book WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $bookId);
        $stmt->execute();

        $result = $stmt->get_result();
        $book = $result->fetch_assoc();
        $stmt->close();

        if (!$book) {
            return false;
        }

        // Count currently issued copies
        $sql = "SELECT COUNT(*) AS total
                FROM issue
                WHERE book_id = ? AND return_date IS NULL";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $bookId);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();

        // Check availability
        if ($row['total'] >= $book['quantity']) {
            return false;
        }

        // Insert issue record
        $sql = "INSERT INTO issue
                (book_id, student_id, issue_date, due_date)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "iiss",
            $bookId,
            $studentId,
            $issueDate,
            $dueDate
        );

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    function returnBook($issueId)
    {
        $returnDate = date("Y-m-d");

        $sql = "UPDATE issue
                SET return_date = ?
                WHERE issue_id = ?
                AND return_date IS NULL";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $returnDate, $issueId);

        $success = $stmt->execute();

        // Check whether a record was updated
        $updated = $stmt->affected_rows;

        $stmt->close();

        return $success && $updated > 0;
    }

    function getAllIssuedBooks()
    {
        $sql = "SELECT
                    i.issue_id,
                    i.issue_date,
                    i.due_date,
                    s.name AS student_name,
                    s.roll_number,
                    b.title AS book_title,
                    b.isbn
                FROM issue i
                INNER JOIN student s ON s.id = i.student_id
                INNER JOIN book b ON b.id = i.book_id
                WHERE i.return_date IS NULL
                ORDER BY i.due_date ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        $result = $stmt->get_result();
        $issuedBooks = $result->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $issuedBooks;
    }



}
