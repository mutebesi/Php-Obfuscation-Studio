<?php
namespace Obfuscator\Techniques;

use Obfuscator\TechniqueInterface;

class WhitespaceStripping implements TechniqueInterface {
    public function getName(): string { return "whitespace_stripping"; }
    public function getDescription(): string { return "Removes unnecessary spaces, tabs, and newlines while preserving syntax integrity."; }

    public function apply(string $code, array $options): string {
        $tokens = token_get_all($code);
        $output = '';
        $lastTokenWasLineComment = false;

        foreach ($tokens as $token) {
            if (is_array($token)) {
                $type = $token[0];
                $content = $token[1];

                if ($type === T_WHITESPACE) {
                    // If the previous token was a line comment (// or #), we MUST keep at least one newline
                    if ($lastTokenWasLineComment) {
                        $output .= "\n";
                    } else {
                        $output .= " "; // Reduce to single space
                    }
                } elseif ($type === T_COMMENT || $type === T_DOC_COMMENT) {
                    $output .= $content;
                    // Check if it's a line comment
                    if (strpos($content, '//') === 0 || strpos($content, '#') === 0) {
                        $lastTokenWasLineComment = true;
                        continue; // Skip the reset at the bottom
                    }
                } else {
                    $output .= $content;
                }
            } else {
                $output .= $token;
            }
            $lastTokenWasLineComment = false;
        }

        // Final cleanup: remove multi-spaces but keep newlines
        $output = preg_replace('/[ \t]+/', ' ', $output);
        
        // Remove spaces around common operators
        $output = str_replace(['; ', ' {', '{ ', '} ', ' (', '( ', ' )', ' ,', ' => '], [';', '{', '{', '}', '(', '(', ')', ',', '=>'], $output);
        
        return trim($output);
    }
}
