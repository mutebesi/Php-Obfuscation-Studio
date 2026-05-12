<?php
namespace Obfuscator\Techniques;

use Obfuscator\TechniqueInterface;

class AntiDebugging implements TechniqueInterface {
    public function getName(): string { return "anti_debugging"; }
    public function getDescription(): string { return "Detects and blocks debuggers like Xdebug or Zend Debugger."; }

    public function apply(string $code, array $options): string {
        $stub = '
        if (extension_loaded("xdebug") || extension_loaded("zend_debugger") || (function_exists("debugger_on") && debugger_on())) {
            header("HTTP/1.1 500 Internal Server Error");
            die("Environment error.");
        }
        if (php_sapi_name() === "cli" && (isset($_SERVER["TERM"]) || isset($_SERVER["SHELL"]))) {
            // Basic check for interactive shell
        }
        ';
        
        if (strpos($code, '<?php') !== false) {
            return str_replace('<?php', '<?php' . $stub, $code);
        }
        return "<?php" . $stub . "\n" . $code;
    }
}
