<?php
/**
 * PHP Obfuscation Studio - Core Engine
 * 
 * Orchestrates the obfuscation process by applying multiple techniques in layers.
 */

namespace Obfuscator;

interface TechniqueInterface {
    public function apply(string $code, array $options): string;
    public function getName(): string;
    public function getDescription(): string;
}

class Engine {
    private $techniques = [];
    private $logs = [];

    public function registerTechnique(TechniqueInterface $technique) {
        $this->techniques[$technique->getName()] = $technique;
    }

    public function obfuscate(string $code, array $config): array {
        $startTime = microtime(true);
        $originalSize = strlen($code);
        $this->logs = [];
        $this->log("Starting obfuscation process...");

        // Ensure we have <?php tag if missing for processing
        $trimmed = ltrim($code);
        if (stripos($trimmed, '<?php') !== 0 && stripos($trimmed, '<?') !== 0) {
            $code = "<?php\n" . $code;
        }

        foreach ($config as $techniqueName => $options) {
            if (isset($this->techniques[$techniqueName]) && $options['enabled']) {
                $this->log("Applying: " . $this->techniques[$techniqueName]->getName());
                try {
                    $code = $this->techniques[$techniqueName]->apply($code, $options);
                } catch (\Exception $e) {
                    $this->log("Error in " . $techniqueName . ": " . $e->getMessage());
                }
            }
        }

        $endTime = microtime(true);
        $processingTime = round(($endTime - $startTime) * 1000, 2);
        $finalSize = strlen($code);
        
        return [
            'obfuscatedCode' => $code,
            'stats' => [
                'originalSize' => $originalSize,
                'finalSize' => $finalSize,
                'compressionRatio' => round(($finalSize / $originalSize) * 100, 2) . '%',
                'processingTime' => $processingTime . 'ms',
                'strength' => $this->calculateStrength($config)
            ],
            'logs' => $this->logs
        ];
    }

    private function log(string $message) {
        $this->logs[] = "[" . date('H:i:s') . "] " . $message;
    }

    private function calculateStrength(array $config): int {
        $enabledCount = 0;
        foreach ($config as $c) {
            if ($c['enabled']) $enabledCount++;
        }
        return min(100, $enabledCount * 10); // Simple heuristic
    }
}
