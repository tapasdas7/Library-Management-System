
<?php

require_once __DIR__ . "/../config/db.php";

class Announcement
{
    private $conn;
    private $database;

    function __construct()
    {
        $this->database = new Database();
        $this->conn = $this->database->getConnection();
    }

    // Add a new announcement
    function addAnnouncement($title, $message, $adminId)
    {
        $sql = "INSERT INTO announcements (title, message, admin_id)
                VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $title, $message, $adminId);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

// Get all announcements
    function getAnnouncements()
    {
        $sql = "SELECT
                    a.id,
                    a.title,
                    a.message,
                    a.created_at,
                    ad.name AS admin_name
                FROM announcements a
                INNER JOIN admin ad ON ad.id = a.admin_id
                ORDER BY a.created_at DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        $result = $stmt->get_result();
        $announcements = $result->fetch_all(MYSQLI_ASSOC);

        $stmt->close();

        return $announcements;
    }

    // Delete an announcement
    function deleteAnnouncement($id)
    {
        $sql = "DELETE FROM announcements WHERE id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }


}
