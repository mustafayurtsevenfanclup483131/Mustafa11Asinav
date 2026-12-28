<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/../database/database.sqlite');
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
$sql = "-- Kod Günlüğü SQLite dışa aktarımı\n";
$tables = $pdo->query("SELECT name, sql FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name")->fetchAll();
foreach ($tables as $table) {
    $sql .= "\n" . $table['sql'] . ";\n";
    $rows = $pdo->query('SELECT * FROM "' . str_replace('"', '""', $table['name']) . '"')->fetchAll();
    foreach ($rows as $row) {
        $columns = array_keys($row);
        $values = array_map(fn ($value) => $value === null ? 'NULL' : $pdo->quote((string) $value), array_values($row));
        $sql .= 'INSERT INTO "' . $table['name'] . '" ("' . implode('", "', $columns) . '") VALUES (' . implode(', ', $values) . ");\n";
    }
}
file_put_contents(__DIR__ . '/../database/kodgunlugu.sql', $sql);
