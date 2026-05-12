<?php
namespace Obfuscator\Techniques;

use Obfuscator\TechniqueInterface;

class VariableRenaming implements TechniqueInterface {
    public function getName(): string { return "variable_renaming"; }
    public function getDescription(): string { return "Renames variables to randomized cryptic tokens."; }

    private $map = [];
    private $exclude = ['$this', '$_GET', '$_POST', '$_SESSION', '$_COOKIE', '$_SERVER', '$_FILES', '$_REQUEST', '$_ENV', '$GLOBALS'];

    public function apply(string $code, array $options): string {
        $tokens = token_get_all($code);
        $this->map = [];
        $output = '';

        foreach ($tokens as $token) {
            if (is_array($token)) {
                if ($token[0] === T_VARIABLE) {
                    $varName = $token[1];
                    if (!in_array($varName, $this->exclude)) {
                        $output .= $this->getReplacement($varName);
                    } else {
                        $output .= $varName;
                    }
                } else {
                    $output .= $token[1];
                }
            } else {
                $output .= $token;
            }
        }
        return $output;
    }

    private function getReplacement($name) {
        if (!isset($this->map[$name])) {
            $this->map[$name] = '$O0' . bin2hex(random_bytes(3));
        }
        return $this->map[$name];
    }
}
