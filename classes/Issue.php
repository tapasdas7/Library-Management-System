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
        $book = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$book) {
            return false;
        }

        // Count currently issued copies
        $sql = "SELECT COUNT(*) AS total FROM issue WHERE book_id = ? AND return_date IS NULL";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $bookId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($row['total'] >= $book['quantity']) {
            return false;
        }

        // Insert issue record
        $sql = "INSERT INTO issue (book_id, student_id, issue_date, due_date) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiss", $bookId, $studentId, $issueDate, $dueDate);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    function returnBook($issueId, $adminId)
    {
        // Get admin name
        $sql = "SELECT name FROM admin WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $adminId);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $receivedBy = $admin['name'];
        $returnDate = date("Y-m-d");

        // Fetch issue details
        $sql = "SELECT
                    b.title AS book_title,
                    s.name AS student_name,
                    s.roll_number,
                    i.issue_date
                FROM issue i
                INNER JOIN book b ON b.id = i.book_id
                INNER JOIN student s ON s.id = i.student_id
                WHERE i.issue_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $issueId);
        $stmt->execute();
        $record = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if (!$record) {
            return false;
        }

        // Insert into issue_history
        $sql = "INSERT INTO issue_history
                (book_title, student_name, roll_number, issue_date, return_date, received_by)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param(
            "ssssss",
            $record['book_title'],
            $record['student_name'],
            $record['roll_number'],
            $record['issue_date'],
            $returnDate,
            $receivedBy
        );
        $stmt->execute();
        $stmt->close();

        // Delete from active issue table
        $sql = "DELETE FROM issue WHERE issue_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $issueId);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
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
    function getIssueHistory()
    {
        $sql = "SELECT * FROM issue_history ORDER BY return_date DESC, history_id DESC";
        $result = $this->conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}