<?php
class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "pabekothay";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if ($this->conn->connect_error) {
            die("Database Connection failed" . $this->conn->connect_error);
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if ($this->conn) {
            $this->conn->close();
        }
    }

    public function userExist($username)
    {
        $sql = "SELECT ID FROM registration WHERE Username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows > 0;
        $stmt->close();

        return $exist;
    }

    public function createUser($firstName, $lastName, $username, $email, $phone, $gender, $areas, $password)
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $area = implode(", ", $areas);
        $sql = "INSERT INTO registration (FirstName, LastName, Username, Email, Phone, Gender, Area, Password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssssss",$firstName,$lastName,$username,$email,$phone,$gender,$area,$passwordHash);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    public function loginUser($username, $password)
    {
        $sql = "SELECT ID, Username, Password FROM registration WHERE Username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user["Password"])) {
            return [
                "ID" => $user["ID"],
                "Username" => $user["Username"],
            ];
        }

        return null;
    }

    public function getReportedPosts()
    {
        $sql = "SELECT id, title, category, reported_by AS reportedBy, reason, status, action FROM exchange_requests WHERE record_type = 'reported_post' ORDER BY id ASC";
        $result = $this->conn->query($sql);
        if (!$result) {
            error_log("Unable to load reported posts: " . $this->conn->error);
            return false;
        }

        $posts = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();

        return $posts;
    }

    public function getExchangeRequests()
    {
        $sql = "SELECT id, title, request_type AS type, requested_by AS requestedBy, offer, request_date AS date, status, action FROM exchange_requests WHERE record_type = 'exchange_request' ORDER BY id ASC";
        $result = $this->conn->query($sql);
        if (!$result) {
            error_log("Unable to load exchange requests: " . $this->conn->error);
            return false;
        }

        $requests = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();

        return $requests;
    }

    public function updateMarketplaceItem($recordType, $recordId, $status, $action)
    {
        if ($recordType !== "reported_post" && $recordType !== "exchange_request") {
            error_log("Invalid marketplace item type.");
            return false;
        }

        $sql = "UPDATE exchange_requests SET status = ?, action = ? WHERE id = ? AND record_type = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log("Unable to prepare marketplace item update: " . $this->conn->error);
            return false;
        }

        $stmt->bind_param("ssis", $status, $action, $recordId, $recordType);
        $success = $stmt->execute();
        if (!$success) {
            error_log("Unable to update marketplace item: " . $stmt->error);
        }
        $stmt->close();

        return $success;
    }

    public function getDashboardSummary()
    {
        $sql = "SELECT COUNT(CASE WHEN request_type = 'complaint' AND status = 'open' THEN 1 END) AS open_complaints, COUNT(CASE WHEN request_type = 'complaint' AND status = 'in_progress' THEN 1 END) AS in_progress, COUNT(CASE WHEN request_type = 'complaint' AND status = 'resolved' THEN 1 END) AS resolved FROM support_requests";
        $result = $this->conn->query($sql);
        $summary = $result->fetch_assoc();
        $result->free();

        return $summary;
    }

    public function getComplaintRequests()
    {
        $sql = "SELECT id, student_name, title, details, status FROM support_requests WHERE request_type = 'complaint' ORDER BY id ASC";
        $result = $this->conn->query($sql);
        if (!$result) {
            error_log("Unable to load complaint requests: " . $this->conn->error);
            return false;
        }

        $requests = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();

        return $requests;
    }

    public function updateComplaintStatus($requestId, $status)
    {
        $sql = "UPDATE support_requests SET status = ? WHERE id = ? AND request_type = 'complaint'";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log("Unable to prepare complaint status update: " . $this->conn->error);
            return false;
        }

        $stmt->bind_param("si", $status, $requestId);
        $success = $stmt->execute();
        if (!$success) {
            error_log("Unable to update complaint status: " . $stmt->error);
        }
        $stmt->close();

        return $success;
    }

    public function createAccessRequest($submittedBy, $requestType, $staffIdentifier, $reason)
    {
        $sql = "INSERT INTO access_requests (submitted_by, request_type, staff_identifier, reason) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            error_log("Unable to prepare access request insert: " . $this->conn->error);
            return false;
        }

        $stmt->bind_param("ssss", $submittedBy, $requestType, $staffIdentifier, $reason);
        $success = $stmt->execute();
        if (!$success) {
            error_log("Unable to create access request: " . $stmt->error);
        }
        $stmt->close();

        return $success;
    }

    public function getRecentSupportRequests()
    {
        $sql = "SELECT request_type, title, status FROM support_requests ORDER BY id DESC LIMIT 5";
        $result = $this->conn->query($sql);
        $requests = $result->fetch_all(MYSQLI_ASSOC);
        $result->free();

        return $requests;
    }
}
?>
