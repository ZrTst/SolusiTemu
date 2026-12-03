<?php
class ServiceModel
{
    // Define variable
    private PDO $pdo;
    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    // db_getAllServices()
    public function get(string $role): array
    {
        try {
            if ($role === 'u') {
                // Get all services in database
                $sql = "SELECT * FROM `perkhidmatan` WHERE `Nama_PK` NOT LIKE '%[X]%' ORDER BY `ID_PK` ASC";
            } elseif ($role === 'a') {
                $sql = "SELECT * FROM `perkhidmatan` ORDER BY `ID_PK` ASC";
            } else {
                return ['hardware' => [], 'software' => []];
            }
            $stmt = $this->pdo->query($sql);
            $rows = $stmt->fetchAll();

            // Define how should the services list
            $tree = [
                'hardware' => [],
                'software' => []
            ];

            // Save the services in array using foreach
            foreach ($rows as $row) {
                $idService = $row['ID_PK'];
                $servicesFullName = $row['Nama_PK'];

                // Seperate services to major category, subcategory, activity/status
                $part = explode('.', $servicesFullName);

                // To prevent unexpected situation and skip that row
                if (count($part) < 3) {
                    continue;
                }

                // Define each part by each category 
                $mainCat = trim($part[0]);
                $subCat = trim($part[1]);
                $activity = trim($part[2]);

                // Put data in to hardware[]
                if ($mainCat === 'HW') {
                    if (!isset($tree['hardware'][$subCat])) {
                        $tree['hardware'][$subCat] = [];
                    }
                    $tree['hardware'][$subCat][] = [
                        'idService' => $idService,
                        'serviceActivity' => $activity
                    ];
                    // Put data in to software[]
                } elseif ($mainCat === 'SW') {
                    if (!isset($tree['software'][$subCat])) {
                        $tree['software'][$subCat] = [];
                    }
                    $tree['software'][$subCat][] = [
                        'idService' => $idService,
                        'serviceActivity' => $activity
                    ];
                }
                // Final will become (use SW.SYSTEM.BOOTLOOP and SW.BROWSER.CRASH as e.g.)
                // $tree = [
                //     'hardware' => [...],
                //     'software' => [
                //         'SYSTEM' => [['idService' => 'PK031', 'serviceActivity' => 'BOOTLOOP'],
                //                      ['idService' => 'PK032', 'serviceActivity' => 'UPGRADE'],
                //                      ...
                //                     ],
                //         'BROWSER' => [['idService' => 'PK038', 'serviceActivity' => 'CRASH'], 
                //                      [...]
                //                     ],
                //         ...
                //     ]
                // ];
            }
            return $tree;
        } catch (PDOException $e) {
            error_log("Database query failed in ServiceModel::get: " . $e->getMessage());
            return ['hardware' => [], 'software' => []];
        }
    }

    // db_updateService()

    public function add(string $data)
    {
        $trimData = trim($data);

        try {
            $this->pdo->beginTransaction();
            $stmtCheckId = $this->pdo->query("SELECT ID_PK FROM `perkhidmatan` ORDER BY ID_PK DESC LIMIT 1 FOR UPDATE");
            $lastRow = $stmtCheckId->fetch();

            if ($lastRow) {
                $lastId = $lastRow['ID_PK'];
                $numberId = substr($lastId, 2);
                $nextNumber = (int) $numberId + 1;
                $newId = 'PK' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            } else {
                $newId = 'PK001';
            }

            $sql = 'INSERT INTO `perkhidmatan` (`ID_PK` , `Nama_PK`) VALUES (?, ?)';
            $stmt = $this->pdo->prepare($sql);
            $success = $stmt->execute([$newId, $trimData]);
            if ($success) {
                $this->pdo->commit();
            }
            return $success;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack(); // Undo operation
            }
            error_log("Database query failed in ServiceModel::add " . $e->getMessage());
            return 'error';
        }
    }

    // db_manageService()
    public function manage(string $serviceId, string $action)
    {
        if ($serviceId === '' || $action === '') {
            return false;
        }
        try {
            if ($action === 'delete') {
                $sql = "UPDATE `perkhidmatan` SET `Nama_PK` = CONCAT(
                    SUBSTRING_INDEX(`Nama_PK`, '.', 2), 
                    '.[X]',                            
                    SUBSTRING_INDEX(`Nama_PK`, '.', -1) 
                )
                WHERE `ID_PK` = ? AND `Nama_PK` NOT LIKE '%[X]%'";
            } elseif ($action === 'restore') {
                $sql = "UPDATE `perkhidmatan` SET `Nama_PK` = CONCAT(
                        SUBSTRING_INDEX(`Nama_PK`, '.', 2),
                        '.',
                        SUBSTRING(SUBSTRING_INDEX(`Nama_PK`, '.', -1), 4)
                    )
                    WHERE `ID_PK` = ? AND `Nama_PK` LIKE '%[X]%' ";
            }
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$serviceId]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            error_log("Fail manage data in ServiceModel::manage: " . $e->getMessage());
            return false;
        }
    }
}