<?php
namespace Obfuscator\Techniques;

use Obfuscator\TechniqueInterface;

class CommentStripping implements TechniqueInterface {
    public function getName(): string { return "comment_stripping"; }
    public function getDescription(): string { return "Removes all PHP comments (//, #, /* */)."; }

    public function apply(string $code, array $options): string {
        $tokens = token_get_all($code);
        $output = '';
        foreach ($tokens as $token) {
            if (is_array($token)) {
                if ($token[0] !== T_COMMENT && $token[0] !== T_DOC_COMMENT) {
                    $output .= $token[1];
                }
            } else {
                $output .= $token;
            }
        }
        return $output;
    }
}
