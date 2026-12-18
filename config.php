
<?php

class Database
{
    private $db = "";
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "palmora_db";
    private $port = "3306";

    public function __construct()
    {
        try {

            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->db->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->db->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

        } catch (PDOException $e) {

            die("Koneksi Database Gagal: " . $e->getMessage());

        }
    }

    // Menampilkan seluruh data
    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM $tabel");
        $query->execute();

        return $query->fetchAll();
    }

    // Mengambil data berdasarkan kondisi
    public function getWhere($tabel, $where)
    {
        $a = 0;
        $setCondition = [];

        foreach ($where as $key => $value) {

            $setCondition[$a] = $key . "=?";
            $a++;
        }

        $condition = implode(" AND ", $setCondition);

        $sql = "SELECT * FROM $tabel WHERE $condition";

        $query = $this->db->prepare($sql);
        $query->execute(array_values($where));

        return $query->fetchAll();
    }

    // Mengambil satu data
    public function get($tabel, $where)
    {
        $a = 0;
        $setCondition = [];

        foreach ($where as $key => $value) {

            $setCondition[$a] = $key . "=?";
            $a++;
        }

        $condition = implode(" AND ", $setCondition);

        $sql = "SELECT * FROM $tabel WHERE $condition LIMIT 1";

        $query = $this->db->prepare($sql);
        $query->execute(array_values($where));

        return $query->fetch();
    }

    // Menghitung jumlah data berdasarkan kondisi
    public function countWhere($tabel, $where)
    {
        $a = 0;
        $setCondition = [];

        foreach ($where as $key => $value) {

            $setCondition[$a] = $key . "=?";
            $a++;
        }

        $condition = implode(" AND ", $setCondition);

        $sql = "SELECT * FROM $tabel WHERE $condition";

        $query = $this->db->prepare($sql);
        $query->execute(array_values($where));

        return $query->rowCount();
    }

    // Menghapus data
    public function del($tabel, $where)
    {
        $a = 0;
        $setCondition = [];

        foreach ($where as $key => $value) {

            $setCondition[$a] = $key . "=?";
            $a++;
        }

        $condition = implode(" AND ", $setCondition);

        $sql = "DELETE FROM $tabel WHERE $condition";

        $query = $this->db->prepare($sql);
        $query->execute(array_values($where));

        return $query->rowCount();
    }

    // Menambahkan data
    public function insert($table, $data = [])
    {
        try {

            $columnsArray = array_keys($data);
            $columnsString = implode(',', $columnsArray);

            $valuesArray = array_values($data);
            $valuesPlaceholder = implode(',', array_fill(0, count($valuesArray), '?'));

            $sql = "INSERT INTO $table ($columnsString) VALUES ($valuesPlaceholder)";

            $statement = $this->db->prepare($sql);
            $statement->execute($valuesArray);

            return 1;

        } catch (PDOException $e) {

            return 0;

        }
    }

    // Mengubah data
    public function save($tabel, $setvals = [], $condition = [])
    {
        try {

            $setExp = [];
            $i = 0;

            foreach ($setvals as $key => $value) {

                $setExp[$i] = $key . "=?";
                $i++;
            }

            $setCondition = [];
            $a = 0;

            foreach ($condition as $key => $value) {

                $setCondition[$a] = $key . "=?";
                $a++;
            }

            $sql = "UPDATE $tabel SET "
                . implode(", ", $setExp)
                . " WHERE "
                . implode(" AND ", $setCondition);

            $stmt = $this->db->prepare($sql);

            $stmt->execute(
                array_merge(
                    array_values($setvals),
                    array_values($condition)
                )
            );

            return 1;

        } catch (PDOException $e) {

            return 0;

        }
    }

    // Menjalankan SQL
    public function sql($sql)
    {
        $query = $this->db->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }
}

?>
