<?php
namespace Obfuscator\Techniques;

use Obfuscator\TechniqueInterface;

class StringEncoding implements TechniqueInterface {
    public function getName(): string { return "string_encoding"; }
    public function getDescription(): string { return "Encodes literal strings into hexadecimal escape sequences (skips interpolation)."; }

    public function apply(string $code, array $options): string {
        $tokens = token_get_all($code);
        $output = '';
        foreach ($tokens as $token) {
            if (is_array($token)) {
                if ($token[0] === T_CONSTANT_ENCAPSED_STRING) {
                    $content = $token[1];
                    $quote = $content[0];
                    $str = substr($content, 1, -1);
                    
                    // Logic Error Fix: If it contains a $, it might be a variable interpolation in double quotes
                    // OR it's a literal $ in single quotes. To be safe, we only encode if it's "simple".
                    if ($quote === '"' && strpos($str, '$') !== false) {
                        $output .= $content;
                    } else {
                        $encoded = '';
                        // Convert every byte to \xHH for maximum security and zero escape errors
                        for ($i = 0; $i < strlen($str); $i++) {
                            $encoded .= "\\x" . str_pad(dechex(ord($str[$i])), 2, '0', STR_PAD_LEFT);
                        }
                        $output .= $quote . $encoded . $quote;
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
}
