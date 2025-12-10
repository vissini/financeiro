<?php
// Coloque este arquivo na pasta PÚBLICA (public_html/financeiro)
// Acessar via: https://financeiro.seudominio.com/install_helper.php
echo "<h1>Assistente de Instalação (Sem SSH)</h1>";
// Caminho para a pasta core
$basePath = realpath(__DIR__ . '/../../financeiro_app_core');
if (!$basePath) {
    die("ERRO: Não encontrei a pasta 'financeiro_app_core'. Verifique se o nome está correto e se ela esta em 'domains/seudominio.com/financeiro_app_core'.");
}
echo "<p>Base Path detectado: $basePath</p>";
// 1. Criar Link Simbólico para Storage (Imagens)
$target = $basePath . '/storage/app/public';
$link = __DIR__ . '/storage';
if (file_exists($link)) {
    echo "<p>✅ Link simbólico 'storage' já existe.</p>";
} else {
    if (symlink($target, $link)) {
        echo "<p>✅ Link simbólico criado com sucesso!</p>";
    } else {
        echo "<p>❌ Falha ao criar link simbólico. Tente criar manualmente ou verifique permissões.</p>";
    }
}
// 2. Rodar Migrações
echo "<h2>Rodando Migrações...</h2>";
echo "<pre>";
// Definir o diretório de trabalho para o artisan
chdir($basePath);
// Tentar rodar via system/exec
// Tentar forçar o binário do PHP 8.3 (já que o .htaccess está usando 8.3)
$phpBinary = 'php'; // Fallback
// Caminhos comuns na Hostinger/Cloudlinux
if (file_exists('/opt/alt/php83/usr/bin/php')) {
    $phpBinary = '/opt/alt/php83/usr/bin/php';
} elseif (file_exists('/usr/bin/php8.3')) {
    $phpBinary = '/usr/bin/php8.3';
} elseif (file_exists('/usr/bin/php83')) {
    $phpBinary = '/usr/bin/php83';
}

echo "<p>Tentando rodar com binário: <strong>$phpBinary</strong></p>";

// Force production migration
exec("$phpBinary artisan migrate --force 2>&1", $output, $returnCode);

print_r($output);

if ($returnCode === 0) {
    echo "\n✅ Migrações concluídas!";
} else {
    echo "\n❌ Erro nas migrações (Código $returnCode)";
    echo "\n\nDICA: Se o erro persistir, tente editar este arquivo e mudar a variável \$phpBinary para o caminho correto do seu servidor.";
}

// 3. Limpar Caches
echo "\n\n<h2>Limpando Caches...</h2>";
// Correção: Adicionado espaço em 'optimize:clear' e usando o mesmo binário
exec("$phpBinary artisan optimize:clear 2>&1", $out2);
print_r($out2);
echo "</pre>";
echo "<p style='color:red; font-weight:bold;'>IMPORTANTE: Agora APAGUE este arquivo (install_helper.php) do servidor via FTP!</p>";
?>
