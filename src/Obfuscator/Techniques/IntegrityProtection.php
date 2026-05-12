<?php
namespace Obfuscator\Techniques;

use Obfuscator\TechniqueInterface;

class IntegrityProtection implements TechniqueInterface {
    public function getName(): string { return "integrity_protection"; }
    public function getDescription(): string { return "Injects a self-checksum stub that prevents any modification to the code."; }

    public function apply(string $code, array $options): string {
        // Normalize line endings to prevent OS-specific hash failures
        $code = str_replace(["\r\n", "\r"], "\n", $code);
        
        // Strip opening tag safely
        $payload = preg_replace('/^<\?php\s+/i', '', $code);
        $payload = rtrim($payload, "?> "); // Remove trailing tag if exists
        
        $hash = hash('sha256', trim($payload));
        
        // Cryptic protection stub
        $stub = '
$f=file_get_contents(__FILE__);
$s=strpos($f,"/*#S#*/")+7;
$e=strpos($f,"/*#E#*/");
$c=substr($f,$s,$e-$s);
if(hash("sha256",trim($c))!=="' . $hash . '"){die();}
/*#S#*/?>' . $payload . '<?php /*#E#*/';

        return "<?php\n" . $stub;
    }
}
