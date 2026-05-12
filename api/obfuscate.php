<?php
/**
 * API - Obfuscate Code
 */

header('Content-Type: application/json');

// Resource Hardening
ini_set('memory_limit', '512M');
set_time_limit(120); // 2 minutes for extreme processing

// Autoloader (Composer or Manual)
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require __DIR__ . '/../vendor/autoload.php';
} else {
    spl_autoload_register(function ($class) {
        $prefix = 'Obfuscator\\';
        $base_dir = __DIR__ . '/../src/Obfuscator/';
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) return;
        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
        if (file_exists($file)) require $file;
    });
}

use Obfuscator\Engine;
use Obfuscator\Techniques\CommentStripping;
use Obfuscator\Techniques\WhitespaceStripping;
use Obfuscator\Techniques\StringEncoding;
use Obfuscator\Techniques\VariableRenaming;
use Obfuscator\Techniques\Base64Wrapper;
use Obfuscator\Techniques\JunkCodeInjection;
use Obfuscator\Techniques\GzipCompression;
use Obfuscator\Techniques\IntegrityProtection;
use Obfuscator\Techniques\AntiDebugging;
use Obfuscator\Techniques\ConstantObfuscation;

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['code'])) {
    echo json_encode(['error' => 'No code provided']);
    exit;
}

$engine = new Engine();
// Order matters for some techniques
$engine->registerTechnique(new CommentStripping());
$engine->registerTechnique(new VariableRenaming());
$engine->registerTechnique(new ConstantObfuscation());
$engine->registerTechnique(new StringEncoding());
$engine->registerTechnique(new JunkCodeInjection());
$engine->registerTechnique(new WhitespaceStripping());
$engine->registerTechnique(new AntiDebugging());
$engine->registerTechnique(new Base64Wrapper());
$engine->registerTechnique(new GzipCompression());
$engine->registerTechnique(new IntegrityProtection());

$config = $input['config'] ?? [];

$result = $engine->obfuscate($input['code'], $config);

echo json_encode($result);
