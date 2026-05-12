<?php
namespace Obfuscator\Techniques;

use Obfuscator\TechniqueInterface;

class JunkCodeInjection implements TechniqueInterface {
    public function getName(): string { return "junk_code"; }
    public function getDescription(): string { return "Injects dead code and unused variables to confuse de-obfuscators."; }

    public function apply(string $code, array $options): string {
        $junk = [
            '$GLOBALS["_O0O0O_"] = ' . rand(1000, 9999) . ';',
            'if(false){ echo "' . bin2hex(random_bytes(8)) . '"; }',
            '$z' . bin2hex(random_bytes(2)) . ' = array_map("ord", str_split("' . bin2hex(random_bytes(4)) . '"));',
            'while(false){ $x = ' . rand(1, 100) . '; }'
        ];

        $lines = explode("\n", $code);
        $newLines = [];
        foreach ($lines as $line) {
            $newLines[] = $line;
            if (rand(1, 10) > 8 && trim($line) !== '' && strpos($line, '<?php') === false) {
                $newLines[] = $junk[array_rand($junk)];
            }
        }
        return implode("\n", $newLines);
    }
}
