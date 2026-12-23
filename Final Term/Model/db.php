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

    //Fabliha
    public function emailExists($email)
    {
        $stmt = $this->conn->prepare("SELECT `id` FROM `reg` WHERE `email` = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }
    public function createAdmin($fullName, $email, $phone, $dateOfBirth, $gender, $department, $password)
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare(
            "INSERT INTO `reg` (`full_name`, `email`, `phone`, `date_of_birth`, `gender`, `department`, `password`)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssssss", $fullName, $email, $phone, $dateOfBirth, $gender, $department, $passwordHash);
        $created = $stmt->execute();
        $stmt->close();

        return $created;
    }

    public function loginAdmin($email, $password)
    {
        $stmt = $this->conn->prepare(
            "SELECT `id`, `full_name`, `email`, `department`, `password`
             FROM `reg` WHERE `email` = ?"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->bind_result($id, $fullName, $storedEmail, $department, $passwordHash);
        $found = $stmt->fetch();
        $stmt->close();

        if (!$found || !password_verify($password, $passwordHash)) {
            return null;
        }

        return ["id" => $id, "full_name" => $fullName, "email" => $storedEmail, "department" => $department];
    }

    public function verifyAdminPassword($adminId, $password)
    {
        $stmt = $this->conn->prepare("SELECT `password` FROM `reg` WHERE `id` = ?");
        $stmt->bind_param("i", $adminId);
        $stmt->execute();
        $stmt->bind_result($passwordHash);
        $found = $stmt->fetch();
        $stmt->close();

        return $found && password_verify($password, $passwordHash);
    }

    public function updateAdminPassword($adminId, $newPassword)
    {
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("UPDATE `reg` SET `password` = ? WHERE `id` = ?");
        $stmt->bind_param("si", $passwordHash, $adminId);
        $updated = $stmt->execute();
        $stmt->close();

        return $updated;
    }

    public function getManagedUsers($search)
    {
        $searchTerm = "%" . $search . "%";
        $stmt = $this->conn->prepare(
            "SELECT `id`, `user_id`, `full_name`, `department`, `user_type`, `status`
             FROM `managed_users`
             WHERE `user_id` LIKE ? OR `full_name` LIKE ?
             ORDER BY `id` DESC"
        );
        $stmt->bind_param("ss", $searchTerm, $searchTerm);
        $stmt->execute();
        $stmt->bind_result($id, $userId, $fullName, $department, $userType, $status);

        $users = [];
        while ($stmt->fetch()) {
            $users[] = [
                "id" => $id,
                "user_id" => $userId,
                "full_name" => $fullName,
                "department" => $department,
                "user_type" => $userType,
                "status" => $status
            ];
        }
        $stmt->close();

        return $users;
    }

    public function managedUserIdExists($userId)
    {
        $stmt = $this->conn->prepare("SELECT `id` FROM `managed_users` WHERE `user_id` = ?");
        $stmt->bind_param("s", $userId);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    public function createManagedUser($userId, $fullName, $department, $userType, $status)
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO `managed_users` (`user_id`, `full_name`, `department`, `user_type`, `status`)
             VALUES (?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("sssss", $userId, $fullName, $department, $userType, $status);
        $created = $stmt->execute();
        $stmt->close();

        return $created;
    }

    public function managedUserExists($id)
    {
        $stmt = $this->conn->prepare("SELECT `id` FROM `managed_users` WHERE `id` = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    public function updateManagedUser($id, $userType, $status)
    {
        $stmt = $this->conn->prepare(
            "UPDATE `managed_users` SET `user_type` = ?, `status` = ? WHERE `id` = ?"
        );
        $stmt->bind_param("ssi", $userType, $status, $id);
        $updated = $stmt->execute();
        $stmt->close();

        return $updated;
    }

    public function deleteManagedUser($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM `managed_users` WHERE `id` = ?");
        $stmt->bind_param("i", $id);
        $deleted = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();

        return $deleted;
    }

    public function bulkUpdateManagedUserStatus($ids, $status)
    {
        $ids = array_values(array_unique(array_filter(array_map("intval", $ids), function ($id) {
            return $id > 0;
        })));
        if (!$ids) {
            return 0;
        }

        $idList = implode(",", $ids);
        $stmt = $this->conn->prepare(
            "UPDATE `managed_users` SET `status` = ? WHERE `id` IN (" . $idList . ")"
        );
        $stmt->bind_param("s", $status);
        $stmt->execute();
        $updated = $stmt->affected_rows;
        $stmt->close();

        return $updated;
    }

    public function bulkUpdateManagedUserType($ids, $userType)
    {
        $ids = array_values(array_unique(array_filter(array_map("intval", $ids), function ($id) {
            return $id > 0;
        })));
        if (!$ids) {
            return 0;
        }

        $idList = implode(",", $ids);
        $stmt = $this->conn->prepare(
            "UPDATE `managed_users` SET `user_type` = ? WHERE `id` IN (" . $idList . ")"
        );
        $stmt->bind_param("s", $userType);
        $stmt->execute();
        $updated = $stmt->affected_rows;
        $stmt->close();

        return $updated;
    }

    public function getManagedPosts($search, $category, $status)
    {
        $searchTerm = "%" . $search . "%";
        $stmt = $this->conn->prepare(
            "SELECT `id`, `title`, `owner_name`, `category`, `status`
             FROM `managed_posts`
             WHERE (? = '' OR `title` LIKE ? OR `owner_name` LIKE ?)
               AND (? = '' OR `category` = ?)
               AND (? = '' OR `status` = ?)
             ORDER BY `id` ASC"
        );
        $stmt->bind_param("sssssss", $search, $searchTerm, $searchTerm, $category, $category, $status, $status);
        $stmt->execute();
        $stmt->bind_result($id, $title, $ownerName, $postCategory, $postStatus);

        $posts = [];
        while ($stmt->fetch()) {
            $posts[] = [
                "id" => $id,
                "title" => $title,
                "owner_name" => $ownerName,
                "category" => $postCategory,
                "status" => $postStatus
            ];
        }
        $stmt->close();

        return $posts;
    }

    public function managedPostExists($id)
    {
        $stmt = $this->conn->prepare("SELECT `id` FROM `managed_posts` WHERE `id` = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    public function updateManagedPostStatus($id, $status)
    {
        $stmt = $this->conn->prepare(
            "UPDATE `managed_posts` SET `status` = ? WHERE `id` = ?"
        );
        $stmt->bind_param("si", $status, $id);
        $executed = $stmt->execute();
        $updated = $executed ? $stmt->affected_rows : false;
        $stmt->close();

        return $updated;
    }

    public function bulkUpdateManagedPostStatus($ids, $status)
    {
        $ids = array_values(array_unique(array_filter(array_map("intval", $ids), function ($id) {
            return $id > 0;
        })));
        if (!$ids) {
            return 0;
        }

        $idList = implode(",", $ids);
        $stmt = $this->conn->prepare(
            "UPDATE `managed_posts` SET `status` = ? WHERE `id` IN (" . $idList . ")"
        );
        $stmt->bind_param("s", $status);
        $executed = $stmt->execute();
        $updated = $executed ? $stmt->affected_rows : false;
        $stmt->close();

        return $updated;
    }

    public function getManagedRequests($requestType, $status)
    {
        $stmt = $this->conn->prepare(
            "SELECT `id`, `item_name`, `requester_name`, `request_type`, `status`
             FROM `managed_requests`
             WHERE (? = '' OR `request_type` = ?)
               AND (? = '' OR `status` = ?)
             ORDER BY `id` ASC"
        );
        $stmt->bind_param("ssss", $requestType, $requestType, $status, $status);
        $stmt->execute();
        $stmt->bind_result($id, $itemName, $requesterName, $storedType, $storedStatus);

        $requests = [];
        while ($stmt->fetch()) {
            $requests[] = [
                "id" => $id,
                "item_name" => $itemName,
                "requester_name" => $requesterName,
                "request_type" => $storedType,
                "status" => $storedStatus
            ];
        }
        $stmt->close();

        return $requests;
    }

    public function managedRequestExists($id)
    {
        $stmt = $this->conn->prepare("SELECT `id` FROM `managed_requests` WHERE `id` = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    public function updateManagedRequest($id, $requestType, $status)
    {
        $stmt = $this->conn->prepare(
            "UPDATE `managed_requests`
             SET `request_type` = ?, `status` = ?
             WHERE `id` = ?"
        );
        $stmt->bind_param("ssi", $requestType, $status, $id);
        $updated = $stmt->execute();
        $stmt->close();

        return $updated;
    }

    //Maheem
    public function studentUserExist($username, $email)
    {
        $sql = "SELECT id FROM user WHERE username = ? OR email = ?";
        $stmt= $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0;
        $stmt->close();
        return $exist;
    }
    public function studentCreateUser($fullname, $email, $studentid, $department, $phone, $location, $username, $password, $Gender)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO user (name, email, student_id, department, phone, location, username, password, gender) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssssss", $fullname, $email, $studentid, $department, $phone, $location, $username, $hashpassword, $Gender);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function studentLoginUser($username, $password)
    {
        $sql = "SELECT id, name, username, password FROM user WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if($user && password_verify($password, $user["password"]))
            {
                return $user;
            }
        return null;

    }
    public function studentGetUserById($id)
    {
    $sql = "SELECT id, name, email, student_id, department, phone,location, username, gender FROM user WHERE id = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $user;
    }
    public function studentGetPasswordById($id)
    {
    $sql  = "SELECT password FROM user WHERE id = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    return $row ? $row["password"] : null;
    }

    public function studentUpdatePassword($id, $newPassword)
    {
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    $sql  = "UPDATE user SET password = ? WHERE id = ?";
    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ss", $hash, $id);
    $ok = $stmt->execute();
    $stmt->close();
    return $ok;
    }

    //Rikti
    public function deliveryEmailExists($email)
    {
        $sql = "SELECT id FROM delivery_man WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }

    public function registerDeliveryMan($fullName, $dateOfBirth, $gender, $email, $phone, $address, $deliveryArea, $vehicleType, $nationalId, $password)
    {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $status = "approved";

        $sql = "INSERT INTO delivery_man (full_name, date_of_birth, gender, email, phone, present_address, preferred_delivery_area, vehicle_type, national_id, password, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssssssss", $fullName, $dateOfBirth, $gender, $email, $phone, $address, $deliveryArea, $vehicleType, $nationalId, $passwordHash, $status);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }

    public function loginDeliveryMan($email, $password)
    {
        $sql = "SELECT id, full_name, password, status FROM delivery_man WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $deliveryMan = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($deliveryMan && password_verify($password, $deliveryMan["password"])) {
            return $deliveryMan;
        }

        return false;
    }

    public function getDeliveryDashboardStats($deliveryManId)
    {
        $sql = "SELECT COUNT(*) AS total_assigned, SUM(CASE WHEN status = 'pending_pickup' THEN 1 ELSE 0 END) AS pending_pickups, SUM(CASE WHEN status = 'delivered' THEN 1 ELSE 0 END) AS completed_deliveries, COALESCE(SUM(CASE WHEN status = 'delivered' THEN delivery_fee ELSE 0 END), 0) AS total_earnings FROM deliveries WHERE delivery_man_id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $deliveryManId);
        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $stats = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $stats;
    }

    public function getDeliveryManDeliveries($deliveryManId, $deliveryId = null)
    {
        if ($deliveryId === null) {
            $sql = "SELECT id, product_name, pickup_location, delivery_location, assigned_date, status FROM deliveries WHERE delivery_man_id = ? ORDER BY assigned_date DESC, id DESC";
        } else {
            $sql = "SELECT id, product_name, pickup_location, delivery_location, assigned_date, status FROM deliveries WHERE delivery_man_id = ? AND id = ? ORDER BY assigned_date DESC, id DESC";
        }

        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        if ($deliveryId === null) {
            $stmt->bind_param("i", $deliveryManId);
        } else {
            $stmt->bind_param("ii", $deliveryManId, $deliveryId);
        }
        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $deliveries = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $deliveries;
    }

    public function getDeliveryDetails($deliveryId, $deliveryManId)
    {
        $sql = "SELECT id, customer_name, customer_phone, product_name, pickup_location, delivery_location, assigned_date, status, payment_method, delivery_fee FROM deliveries WHERE id = ? AND delivery_man_id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ii", $deliveryId, $deliveryManId);
        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $delivery = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $delivery ? $delivery : false;
    }

    public function getDeliveryStatusHistory($deliveryId, $deliveryManId)
    {
        $sql = "SELECT previous_status, new_status, updated_at FROM delivery_status_history WHERE delivery_id = ? AND delivery_man_id = ? ORDER BY updated_at DESC, id DESC";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("ii", $deliveryId, $deliveryManId);
        if (!$stmt->execute()) {
            $stmt->close();
            return false;
        }

        $history = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $history;
    }
    public function updateDeliveryStatus($deliveryId, $deliveryManId, $newStatus)
    {
        $this->conn->begin_transaction();

        $sql = "SELECT status FROM deliveries WHERE id = ? AND delivery_man_id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            $this->conn->rollback();
            return false;
        }

        $stmt->bind_param("ii", $deliveryId, $deliveryManId);
        if (!$stmt->execute()) {
            $stmt->close();
            $this->conn->rollback();
            return false;
        }

        $delivery = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if (!$delivery || $delivery["status"] == $newStatus) {
            $this->conn->rollback();
            return false;
        }
        $previousStatus = $delivery["status"];

        $sql = "UPDATE deliveries SET status = ? WHERE id = ? AND delivery_man_id = ?";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            $this->conn->rollback();
            return false;
        }

        $stmt->bind_param("sii", $newStatus, $deliveryId, $deliveryManId);
        $success = $stmt->execute();
        $stmt->close();
        if (!$success) {
            $this->conn->rollback();
            return false;
        }

        $sql = "INSERT INTO delivery_status_history (delivery_id, delivery_man_id, previous_status, new_status) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        if (!$stmt) {
            $this->conn->rollback();
            return false;
        }

        $stmt->bind_param("iiss", $deliveryId, $deliveryManId, $previousStatus, $newStatus);
        $success = $stmt->execute();
        $stmt->close();
        if (!$success) {
            $this->conn->rollback();
            return false;
        }

        return $this->conn->commit();
    }

}
?>
