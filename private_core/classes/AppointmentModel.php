<?php
class AppointmentModel
{
    // Define variable
    private PDO $pdo;
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // db_addAppointment()
    public function add(string $userId, string $staffId, string $idService, string $brandName, string $modalName, string $timeDate)
    {
        try {
            $this->pdo->beginTransaction();
            $stmtCheckId = $this->pdo->query("SELECT ID_JT FROM `janjitemu` ORDER BY ID_JT DESC LIMIT 1 FOR UPDATE");
            $lastRow = $stmtCheckId->fetch();

            if ($lastRow) {
                $lastId = $lastRow['ID_JT'];
                $numberId = substr($lastId, 2);
                $nextNumber = (int) $numberId + 1;
                $newId = 'JT' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            } else {
                $newId = 'JT001';
            }

            $sql = 'INSERT INTO `janjitemu` (`ID_JT`, `Tarikh_Masa`, `Jenama`, `Model`, `Status`, `ID_P`, `ID_S`, `ID_PK`) VALUES (?, ?, ?, ?, ?, ?, ?, ?)';
            $stmt = $this->pdo->prepare($sql);
            $success = $stmt->execute([$newId, $timeDate, $brandName, $modalName, 'SCHEDULED.WAITING', $userId, $staffId, $idService]);
            if ($success) {
                $this->pdo->commit();
            }
            return $success;

        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack(); // Undo operation
            }
            error_log("Database query failed in AppointmentModel::add: " . $e->getMessage());
            return 'error';
        }
    }

    // db_getHistoryAppointment()
    public function getByCustomer(string $userId): array
    {
        if ($userId === '' || empty($userId)) {
            return [];
        }
        $trimUserId = trim($userId);
        try {
            $sql = "SELECT jt.*, s.Nama_S, pk.Nama_PK 
            FROM janjitemu jt
            INNER JOIN staf s ON jt.ID_S = s.ID_S 
            INNER JOIN perkhidmatan pk ON jt.ID_PK = pk.ID_PK
            WHERE ID_P = ?
            ORDER BY 
                CASE
                    WHEN `Status` LIKE 'CANCELLED%' THEN 1
                    ELSE 0
                    END,
                    `ID_JT` DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$trimUserId]);
            $history = $stmt->fetchAll();
            if ($history !== '') {
                return $history;
            }
            return [];
        } catch (PDOException $e) {
            error_log("Database query failed in AppointmentModel::getByCustomer: " . $e->getMessage());
            return [];
        }
    }

    // db_getSelfAppointment()

    public function getByTechnician(string $userId): array
    {
        if ($userId === '' || empty($userId)) {
            return [];
        }
        $trimUserId = trim($userId);
        try {
            $sql = "SELECT jt.*, p.Nama_P, pk.Nama_PK 
            FROM janjitemu jt
            INNER JOIN pelanggan p ON jt.ID_P = p.ID_P
            INNER JOIN perkhidmatan pk ON jt.ID_PK = pk.ID_PK
            WHERE ID_S = ?
            ORDER BY 
                CASE 
                WHEN `Status` LIKE 'CANCELLED%' THEN 1
                ELSE 0
                END,
                `ID_JT` DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$trimUserId]);
            $history = $stmt->fetchAll();
            if ($history !== '') {
                return $history;
            }
            return [];
        } catch (PDOException $e) {
            error_log("Database query failed in AppointmentModel::getByTechnician: " . $e->getMessage());
            return [];
        }
    }

    // db_getAllAppointment()
    public function getByAdmin(): array
    {
        try {
            $sql = "SELECT jt.*, s.Nama_S, pk.Nama_PK , p.Nama_P
            FROM janjitemu jt
            INNER JOIN pelanggan p ON jt.ID_P = p.ID_P
            INNER JOIN staf s ON jt.ID_S = s.ID_S 
            INNER JOIN perkhidmatan pk ON jt.ID_PK = pk.ID_PK
            ORDER BY 
                CASE 
                    WHEN `Status` LIKE 'CANCELLED' THEN 1
                    ELSE 0
                    END,
                    `ID_JT` DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $rows = $stmt->fetchAll();
            if ($rows !== '') {
                return $rows;
            }
            return [];
        } catch (PDOException $e) {
            error_log("Database query failed in AppointmentModel::getByAdmin: " . $e->getMessage());
            return [];
        }
    }

    // db_changeAppointmentStatus()
    public function changeStatus(string $tableRowId, string $status): bool
    {
        $appId = trim($tableRowId) ?? '';
        $status = trim($status) ?? '';

        if ($appId !== '' && $status !== '') {
            try {
                $toChangeStatus = $status === 'SCHEDULED.WAITING' ? 'SCHEDULED.READY' : $status;
                $sql = 'UPDATE `janjitemu` SET `Status` = ? WHERE `janjitemu`.`ID_JT` = ?';
                $stmt = $this->pdo->prepare($sql);
                $success = $stmt->execute([$toChangeStatus, $appId]);
                return $success;
            } catch (PDOException $e) {
                error_log("Fail insert data into database at AppointmentModel::changeStatus: " . $e->getMessage());
                return false;
            }
        }
        return false;
    }

    // db_cancelAp()
    public function cancel(string $apId): bool
    {
        try {
            $sql = "UPDATE `janjitemu` SET `Status` = 'CANCELLED' WHERE `ID_JT` = ? AND `Status` NOT LIKE 'CANCELLED%'";
            $stmt = $this->pdo->prepare($sql);
            $result = $stmt->execute([$apId]);

            if ($result && $stmt->rowCount() > 0) {
                return true;
            }

            return false;
        } catch (PDOException $e) {
            error_log("Fail to change status in AppointmentModel::cancel: " . $e->getMessage());
            return false;
        }
    }
}