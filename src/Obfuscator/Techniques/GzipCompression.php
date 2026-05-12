<?php
namespace Obfuscator\Techniques;

use Obfuscator\TechniqueInterface;

class GzipCompression implements TechniqueInterface {
    public function getName(): string { return "gzip_compression"; }
    public function getDescription(): string { return "Compresses code using Gzip (Pure PHP files only)."; }

    public function apply(string $code, array $options): string {
        // Logical Error Fix: Prevent wrapping if the code contains closing tags
        if (strpos($code, '?>') !== false) {
            return $code; 
        }

        $code = str_replace('<?php', '', $code);
        $code = trim($code);
        
        $compressed = base64_encode(gzdeflate($code, 9));
        $stub = '<?php eval(gzinflate(base64_decode("' . $compressed . '")));';
        return $stub;
    }
}
