<?php
// debug_helper.php - VIEW LOGS
// Upload to public_html/financeiro/debug_helper.php

echo "<h1>Debug Log Viewer</h1>";
echo "<p>Mostrando as últimas 100 linhas do log de erros...</p>";

$logPath = realpath(__DIR__ . '/../../financeiro_app_core/storage/logs/laravel.log');

if (!$logPath || !file_exists($logPath)) {
    echo "<h3 style='color:red;'>Arquivo de log não encontrado em: " . ($logPath ?: 'Caminho indefinido') . "</h3>";
    echo "<p>Verifique se a pasta 'storage' existe e tem permissões de escrita (775 ou 777).</p>";
    exit;
}

// Read last lines
$lines = 100;
$content = file($logPath);
$total = count($content);
$start = max(0, $total - $lines);
$output = array_slice($content, $start);

echo "<div style='background: #f0f0f0; padding: 20px; border: 1px solid #ccc; overflow: auto;'>";
echo "<pre>";
foreach ($output as $line) {
    echo htmlspecialchars($line);
}
echo "</pre>";
echo "</div>";

echo "<br><hr>";
echo "<h2>Verificação de Permissões</h2>";
$directories = [
    '/../../financeiro_app_core/storage',
    '/../../financeiro_app_core/storage/framework',
    '/../../financeiro_app_core/storage/framework/views',
    '/../../financeiro_app_core/storage/framework/sessions',
    '/../../financeiro_app_core/storage/logs',
    '/../../financeiro_app_core/bootstrap/cache',
];

echo "<ul>";
foreach ($directories as $dir) {
    $path = realpath(__DIR__ . $dir);
    if ($path) {
        $writable = is_writable($path) ? "<span style='color:green; font-weight:bold;'>ESCRITA OK</span>" : "<span style='color:red; font-weight:bold;'>SEM PERMISSÃO</span>";
        $perms = substr(sprintf('%o', fileperms($path)), -4);
        echo "<li>$path: $writable (Permissões: $perms)</li>";
    } else {
        echo "<li>$dir: <span style='color:red;'>NÃO ENCONTRADO</span></li>";
    }
}
echo "</ul>";
?>
