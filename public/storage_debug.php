<?php
// storage_debug.php
// Upload para public_html/financeiro/storage_debug.php

echo "<h1>Debug de Storage e Imagens</h1>";

$publicStorage = __DIR__ . '/storage';
$coreStorage = realpath(__DIR__ . '/../../financeiro_app_core/storage/app/public');

echo "<p><strong>Caminho Link Público:</strong> $publicStorage</p>";
echo "<p><strong>Caminho Real (Core):</strong> $coreStorage</p>";

echo "<h2>1. Verificando Link Simbólico</h2>";

if (file_exists($publicStorage)) {
    if (is_link($publicStorage)) {
        $target = readlink($publicStorage);
        echo "<p style='color:green;'>✅ 'storage' é um Link Simbólico.</p>";
        echo "<p>Aponta para: <code>$target</code></p>";

        if (realpath($publicStorage) === $coreStorage) {
             echo "<p style='color:green;'>✅ O link aponta corretamente para a pasta de imagens do Core.</p>";
        } else {
             echo "<p style='color:red;'>❌ O link aponta para o lugar errado!</p>";
        }
    } elseif (is_dir($publicStorage)) {
        echo "<p style='color:red;'>❌ 'storage' é uma PASTA COMUM, não um link!</p>";
        echo "<p>Isso acontece se você criou a pasta manualmente ou se o upload do FTP criou ela vazia. O Laravel salva as imagens na pasta protegida, mas o navegador tenta ler desta pasta vazia.</p>";
        echo "<br><p><strong>SOLUÇÃO:</strong> Apague a pasta 'storage' dentro de 'public_html/financeiro' pelo Gerenciador de Arquivos e rode o instalador novamente.</p>";
    }
} else {
    echo "<p style='color:red;'>❌ O arquivo/link 'storage' não existe na pasta pública.</p>";
}

echo "<h2>2. Testando Permissões e Conteúdo</h2>";

if ($coreStorage && file_exists($coreStorage)) {
    echo "<p>Conteúdo da pasta real (Core):</p>";
    $files = scandir($coreStorage);
    echo "<ul>";
    foreach ($files as $f) {
        if ($f != '.' && $f != '..') echo "<li>$f</li>";
    }
    echo "</ul>";

    // Check specific file if user provided one in URL
    // e.g. teams/Gt7iNAVdMQrfwOJPcWIpsrrRN2TMDJJWzbwdGTCW.png
    $testFile = '/teams/Gt7iNAVdMQrfwOJPcWIpsrrRN2TMDJJWzbwdGTCW.png'; // Example from user report
    if (file_exists($coreStorage . $testFile)) {
         echo "<p style='color:green;'>✅ Arquivo de exemplo existe no disco: $testFile</p>";
    } else {
         echo "<p style='color:orange;'>⚠️ O arquivo de exemplo do seu link não está no disco. Você fez o upload agora ou está tentando acessar uma imagem antiga?</p>";
    }

} else {
    echo "<p style='color:red;'>❌ A pasta de destino 'storage/app/public' não foi encontrada no Core.</p>";
}
?>
