<?php
require_once '../config/database.php';
requireAdmin();

header('Content-Type: application/json');

// Executar script Python
// Preferir o Python do venv criado no projeto (venv_py310). Se não existir, cair para python3/python
$venvPython = dirname(__DIR__) . '/venv_py310/bin/python';
$scriptPath = __DIR__ . '/predictor.py';

if (file_exists($venvPython) && is_executable($venvPython)) {
    $pythonPath = $venvPython;
} else {
    // lista de candidatos a tentar (ordem preferencial)
    $candidates = ['/usr/bin/python3', 'python3', '/usr/bin/python', 'python'];
    $pythonPath = null;
    foreach ($candidates as $c) {
        $which = trim(shell_exec("command -v $c 2>/dev/null"));
        if (!empty($which)) {
            $pythonPath = $which;
            break;
        }
    }

    // se ainda não encontrou, devolve erro
    if (empty($pythonPath)) {
        echo json_encode(['error' => 'Python não encontrado no sistema e venv não existe']);
        exit;
    }
}

// Verificar se o arquivo existe
if (!file_exists($scriptPath)) {
    echo json_encode(['error' => 'Script Python não encontrado']);
    exit;
}

// Executar o script
$command = escapeshellcmd("$pythonPath $scriptPath");
$output = shell_exec($command . " 2>&1");

// Verificar se houve erro
if ($output === null || empty($output)) {
    echo json_encode(['error' => 'Erro ao executar script Python']);
    exit;
}

// Tentar decodificar o JSON
$resultado = json_decode($output, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    echo json_encode([
        'error' => 'Erro ao processar resultado',
        'output' => $output
    ]);
    exit;
}

// Retornar resultado
echo json_encode($resultado);
?>