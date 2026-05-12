<?php
namespace Obfuscator\Techniques;

use Obfuscator\TechniqueInterface;

class Base64Wrapper implements TechniqueInterface {
    public function getName(): string { return "base64_wrapper"; }
    public function getDescription(): string { return "Wraps the script in a base64 stub (Pure PHP files only)."; }

    public function apply(string $code, array $options): string {
        // Logical Error Fix: Prevent wrapping if the code contains closing tags (HTML mixed with PHP)
        if (strpos($code, '?>') !== false) {
            // We can't safely wrap mixed HTML/PHP files with eval()
            return $code; 
        }

        $code = str_replace('<?php', '', $code);
        $code = trim($code);
        
        $encoded = base64_encode($code);
        $stub = '<?php eval(base64_decode("' . $encoded . '"));';
        return $stub;
    }
}
