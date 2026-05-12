<?php
namespace Obfuscator\Techniques;

use Obfuscator\TechniqueInterface;

class ConstantObfuscation implements TechniqueInterface {
    public function getName(): string { return "constant_obfuscation"; }
    public function getDescription(): string { return "Transforms numbers and strings into complex mathematical expressions."; }

    public function apply(string $code, array $options): string {
        $tokens = token_get_all($code);
        $output = '';

        foreach ($tokens as $token) {
            if (is_array($token)) {
                if ($token[0] === T_LNUMBER) {
                    $val = (int)$token[1];
                    $output .= $this->obfuscateNumber($val);
                } else {
                    $output .= $token[1];
                }
            } else {
                $output .= $token;
            }
        }
        return $output;
    }

    private function obfuscateNumber($n) {
        $a = rand(1, 100);
        $b = rand(1, 100);
        $res = $n + $a - $b;
        return "(" . $res . " - " . $a . " + " . $b . ")";
    }
}
