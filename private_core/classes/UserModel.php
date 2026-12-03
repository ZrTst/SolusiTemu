<?php
class UserModel
{
    // Define variable
    private PDO $pdo;
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    //  db_getUserById()
    public function getById(string $id)
    {
        if (!preg_match('/^[PJA]\d{3}$/i', $id)) {
            return false;
        }

        //Get the prefix of the id
        $prefix = strtoupper(substr($id, 0, 1));

        //Match the prefix with corresponding table
        if ($prefix === 'P') {
            $tablename = 'pelanggan';
            $idtype = 'ID_P';
            $numColumn = 'No_Tel_P';
        } elseif ($prefix === 'J' || $prefix === 'A') {
            $tablename = 'staf';
            $idtype = 'ID_S';
            $numColumn = 'No_Tel_S';
        } else {
            return false; // prevent invalid input
        }

        //Get info from table 
        try {
            $sql = "SELECT * FROM `{$tablename}` WHERE `{$idtype}` = ? AND IFNULL(`{$numColumn}`, '') NOT LIKE '[X]%'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch();

        } catch (PDOException $e) {
            error_log("Database query failed at UserModel::getById: " . $e->getMessage());
            return false;
        }
    }

    // db_getUserByName()
    public function getByName(string $name)
    {
        //Check if the name is empty or not
        if (trim($name) === '') {
            return false;
        }

        try {
            //Check if the name exists in PELANGGAN and STAF table
            $sql = "SELECT 
                    `ID_P`, `Nama_P`, `Pswd_P`, `No_Tel_P`, `Alamat`, 
                    NULL AS `ID_S`, NULL AS `Nama_S`, NULL AS `Pswd_S`, NULL AS `No_Tel_S`, NULL AS `Peranan`, NULL AS `Gbr_S`,
                    'pelanggan' AS `peranan`
                FROM `pelanggan` 
                WHERE `Nama_P` = ? AND IFNULL(`No_Tel_P`, '') NOT LIKE '[X]%'
                UNION ALL
                SELECT 
                    NULL AS `ID_P`, NULL AS `Nama_P`, NULL AS `Pswd_P`, NULL AS `No_Tel_P`, NULL AS `Alamat`, 
                    `ID_S`, `Nama_S`, `Pswd_S`, `No_Tel_S`, `Peranan`, `Gbr_S`,
                    `Peranan` AS `peranan`
                FROM `staf` 
                WHERE `Nama_S` = ? AND IFNULL(`No_Tel_S`, '') NOT LIKE '[X]%'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$name, $name]);
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Database query failed in UserModel::getByName: " . $e->getMessage());
            return false;
        }
    }

    // db_checkName()
    public function checkName(string $name)
    {
        //Check if the name is empty or not
        if (empty(trim($name))) {
            return 'invalid';
        }
        try {
            //Check if the name exists in PELANGGAN table
            $sql = "SELECT 1 FROM `pelanggan` WHERE `Nama_P` = ?
                UNION ALL
                SELECT 1 FROM `staf` WHERE `Nama_S` = ?
                LIMIT 1";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$name, $name]);
            $user = $stmt->fetch();
            if ($user) {
                return true;
            }
            return false;

        } catch (PDOException $e) {
            error_log("Database query failed in UserModel::checkName: " . $e->getMessage());
            return 'error';
        }
    }

    // db_userRegister()
    public function register(string $name, string $password)
    {
        if (trim($name) === '' || trim($password) === '') {
            return 'invalid';
        }

        // Check the strength of the password
        // Pattern analyze
        //(?=.*[a-z]) = Must contain a-z
        //(?=.*[A-Z]) = Must contain A-Z
        //(?=.*[0-9]) = Must contain 0-9
        //{8, } = Must be at least 8 characters long
        $passwordPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9]).{8,}$/';
        if (!preg_match($passwordPattern, $password)) {
            return 'weakpass';
        }
        try {
            $this->pdo->beginTransaction(); //To prevent Id duplicate when more then one people register together

            // ===== Step 1 : Auto-incrementing User ID =====
            $stmtCheckId = $this->pdo->query("SELECT ID_P FROM `pelanggan` ORDER BY ID_P DESC LIMIT 1 FOR UPDATE");
            $lastRow = $stmtCheckId->fetch();

            if ($lastRow) {
                $lastId = $lastRow['ID_P'];
                $numberId = substr($lastId, 1);
                $nextNumber = (int) $numberId + 1;
                $newId = 'P' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            } else {
                $newId = 'P001';
            }

            // == Step 2 : Hash the password
            $hashed_pass = password_hash($password, PASSWORD_DEFAULT);

            // ===== Step 3 : Insert data into the database =====
            $sql = "INSERT INTO `pelanggan` (`ID_P`, `Nama_P`, `Pswd_P`) VALUES (?,?,?)";
            $stmt = $this->pdo->prepare($sql);
            $success = $stmt->execute([$newId, $name, $hashed_pass]);
            if ($success) {
                $this->pdo->commit();
            }
            return $success;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack(); // Undo operation
            }
            error_log("Fail insert data into database at AuthService::register: " . $e->getMessage());
            return false;
        }
    }

    // db_addUser()
    public function add(string $uName, string $uPass, string $uNum, string $info, string $uType)
    {
        //Check if the name of password is empty or not
        if (trim($uName) === '' || trim($uPass) === '') {
            return 'invalid';
        }

        if ($this->checkName($uName) !== false) {
            return 'name_used';
        }
        // Check the strength of the password
        $passwordPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[!@#$%^&*])[a-zA-Z0-9!@#$%^&*]{8,}$/';
        if (!preg_match($passwordPattern, $uPass)) {
            return 'weak_pass';
        }
        if ($uType === 'customer') {
            $tablename = 'pelanggan';
            $idtype = 'ID_P';
            $prefix = 'P';
        } elseif ($uType === 'staff') {
            $tablename = 'staf';
            $idtype = 'ID_S';
            $prefix = (strtolower(trim($info)) === 'admin') ? 'A' : 'J';
        } else {
            return false; //Prevent invalid input
        }

        try {
            $this->pdo->beginTransaction(); //To prevent Id duplicate when more then one people register together

            // ===== Step 1 : Auto-incrementing User ID =====
            $stmtCheckId = $this->pdo->prepare("SELECT `{$idtype}` FROM `{$tablename}` WHERE `{$idtype}` LIKE ? ORDER BY `{$idtype}` DESC LIMIT 1 FOR UPDATE");
            $stmtCheckId->execute([$prefix . '%']);
            $lastRow = $stmtCheckId->fetch();

            if ($lastRow) {
                $lastId = $lastRow[$idtype];
                $numberId = substr($lastId, 1);
                $nextNumber = (int) $numberId + 1;
                $newId = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            } else {
                $newId = $prefix . '001';
            }

            // == Step 2 : Hash the password
            $hashed_pass = password_hash($uPass, PASSWORD_DEFAULT);

            // ===== Step 3 : Insert data into the database =====
            if ($tablename === 'staf') {
                $sql = "INSERT INTO `staf` (`ID_S`, `Nama_S`, `Pswd_S`, `No_Tel_S`, `Peranan`) VALUES (?,?,?,?,?)";
            } else {
                $sql = "INSERT INTO `pelanggan` (`ID_P`, `Nama_P`, `Pswd_P`, `No_Tel_P`, `Alamat`) VALUES (?,?,?,?,?)";
            }
            $stmt = $this->pdo->prepare($sql);
            $success = $stmt->execute([$newId, $uName, $hashed_pass, $uNum, $info]);
            if ($success) {
                $this->pdo->commit();
            }
            return $success;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack(); // Undo operation
            }
            error_log("Fail insert data into database at UserModel::add: " . $e->getMessage());
            return false;
        }
    }

    // db_updateData()
    public function update(string $userId, string $dataType, string $dataChange)
    {
        $trimUserId = trim($userId);
        $trimDataChange = trim($dataChange);
        $trimDbColumn = trim($dataType);

        if ($trimUserId === '' || $trimDbColumn === '' || $trimDataChange === '') {
            return 'invalid';
        }

        if (!preg_match('/^[PJA]\d{3}$/i', $trimUserId)) {
            return 'invalid';
        }

        $prefix = strtoupper(substr($trimUserId, 0, 1));
        //Match the prefix with corresponding table
        if ($prefix === 'P') {
            $tablename = 'pelanggan';
            $idtype = 'ID_P';
            $allowedColumns = ['Nama_P', 'Pswd_P', 'No_Tel_P', 'Alamat'];
        } elseif ($prefix === 'J' || $prefix === 'A') {
            $tablename = 'staf';
            $idtype = 'ID_S';
            $allowedColumns = ['Nama_S', 'Pswd_S', 'No_Tel_S', 'Gbr_S'];
        } else {
            return false; //Prevent invalid input
        }

        // Prevent changing something not allowed e.g User ID, Role 
        if (!in_array($trimDbColumn, $allowedColumns, true))
            return 'invalid';

        // If the user data wanted to change is password
        if ($trimDbColumn === 'Pswd_P' || $trimDbColumn === 'Pswd_S') {
            $trimDataChange = password_hash($trimDataChange, PASSWORD_DEFAULT);
        }

        try {
            $sql = "UPDATE `$tablename` SET `$trimDbColumn` = ? WHERE `$idtype` = ?";
            $stmt = $this->pdo->prepare($sql);
            $success = $stmt->execute([$trimDataChange, $trimUserId]);
            return $success;

        } catch (PDOException $e) {
            error_log("Database query failed in UserModel::upadate: " . $e->getMessage());
            return 'error';
        }
    }

    // db_changeUserStatus()
    public function changeStatus(string $userId, string $action)
    {
        $userId = isset($userId) ? trim($userId) : '';
        $action = isset($action) ? trim($action) : '';
        $prefix = strtoupper(substr($userId, 0, 1));

        if ($prefix === 'P') {
            $tablename = 'pelanggan';
            $idtype = 'ID_P';
            $numColumn = 'No_Tel_P';
        } elseif ($prefix === 'J' || $prefix === 'A') {
            $tablename = 'staf';
            $idtype = 'ID_S';
            $numColumn = 'No_Tel_S';
        } else {
            return false; //Prevent invalid input
        }
        if (!in_array($action, ['restore', 'delete'], true)) {
            return false;
        }
        try {
            if ($action === 'delete') {
                $sql = "UPDATE `{$tablename}` SET `{$numColumn}` = CONCAT('[X]', IFNULL(`{$numColumn}`, '')) WHERE `{$idtype}` = ? AND IFNULL(`{$numColumn}`, '') NOT LIKE '[X]%'";
                $stmt = $this->pdo->prepare($sql);
                $success = $stmt->execute([$userId]);
            } elseif ($action === 'restore') {
                $sql = "UPDATE `{$tablename}` SET `{$numColumn}` = REPLACE(`{$numColumn}`,'[X]', '') WHERE `{$idtype}` = ? AND 
            `{$numColumn}` LIKE '[X]%'";
                $stmt = $this->pdo->prepare($sql);
                $success = $stmt->execute([$userId]);
            } else {
                return false;
            }
            return $success;
        } catch (PDOException $e) {
            error_log("Fail insert data into database at UserModel::changeStatus: " . $e->getMessage());
            return false;
        }
    }

    // db_getAllUser()
    public function getAll()
    {
        try {
            // Customers'
            $sqlCustomer = "SELECT `ID_P`, `Nama_P`, `No_Tel_P`, `Alamat` FROM `pelanggan` 
                        ORDER BY 
                            CASE
                                WHEN `No_Tel_P` LIKE '[X]%' THEN 1
                                ELSE 0
                                END 
                                ASC,
                                `ID_P` ASC";
            $stmtCustomer = $this->pdo->query($sqlCustomer);
            $customers = $stmtCustomer->fetchAll();

            // Staffs'
            $sqlStaff = "SELECT `ID_S`, `Nama_S`, `No_Tel_S`, `Peranan`, `Gbr_S` FROM `staf`  
                    ORDER BY  
                        CASE
                            WHEN `No_Tel_S` LIKE '[X]%' THEN 1
                            ELSE 0
                            END 
                            ASC,
                            `ID_S` ASC";
            $stmtStaff = $this->pdo->query($sqlStaff);
            $staffs = $stmtStaff->fetchAll();


            $users = [
                'customer' => $customers,
                'staff' => $staffs
            ];

            return $users;
        } catch (PDOException $e) {
            error_log("Database query failed in UserModel::getAll: " . $e->getMessage());
            return 'error';
        }
    }

    // db_getAvailableTechnicians()
    public function getAvailableTechnicians(string $timeDate): array
    {
        if (empty($timeDate)) {
            return [];
        }
        try {
            $sql = "SELECT s.ID_S, s.Nama_S, s.No_Tel_S, s.Gbr_S 
                FROM staf s 
                WHERE s.Peranan = 'juruteknik' 
                AND IFNULL(s.No_Tel_S, '') NOT LIKE '[X]%'
                AND NOT EXISTS (
                    SELECT 1 FROM janjitemu jt 
                    WHERE jt.ID_S = s.ID_S AND jt.Tarikh_Masa = ?
                )";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$timeDate]);
            $technicans = $stmt->fetchAll();
            return $technicans;
        } catch (PDOException $e) {
            error_log("Database query failed in UserModel::getAvailableTechnicians: " . $e->getMessage());
            return [];
        }
    }

    // db_getAdmin()
    public function getAdmin(): array
    {
        try {
            $sql = "SELECT `No_Tel_S`, `Peranan`, `Gbr_S` FROM `staf` WHERE `Peranan` = 'admin' AND `No_Tel_S` NOT LIKE '[X]%' AND `No_Tel_S` NOT LIKE ''";
            $stmt = $this->pdo->query($sql);
            $admin = $stmt->fetchAll();

            return $admin;
        } catch (PDOException $e) {
            error_log("Fail get data at UserModel::getAdmin: " . $e->getMessage());
            return [];
        }
    }
}