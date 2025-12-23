<?php
namespace App\Infrastructure\Database;
use PDO;

class Migrator
{
    public function __construct(private PDO $db, private string $path)
    {
        $this->db->exec("CREATE TABLE IF NOT EXISTS migrations_log (migration TEXT PRIMARY KEY, run_at DATETIME DEFAULT CURRENT_TIMESTAMP)");
    }

    /**
     * @return string[]
     */
    public function migrate(): array
    {
        $files = glob($this->path . '/*.sql');
        sort($files);

        $stmt = $this->db->query("SELECT migration FROM migrations_log");
        $ran = $stmt->fetchAll(PDO::FETCH_COLUMN);

        $migrationsRun = [];

        foreach ($files as $file) {
            $name = basename($file);
            if (!\in_array($name, $ran)) {
                $this->db->exec(file_get_contents($file));
                $this->db->prepare("INSERT INTO migrations_log (migration) VALUES (?)")->execute([$name]);
                $migrationsRun[] = $name;
            }
        }

        return $migrationsRun;
    }
}
