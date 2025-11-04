<?php
namespace Src;
use Symfony\Component\Yaml\Yaml;
class Config
{
    private array $config;
    public function __construct(string $yamlPath)
    {
        $raw = Yaml::parseFile($yamlPath);
        $this->config = $this->parseEnvPlaceholders($raw);
    }
    public function get(string $path)
    {
        $keys = explode('.', $path);
        $value = $this->config;
        foreach ($keys as $key) {
            if (!array_key_exists($key, $value)) {
                return null;
            }
            $value = $value[$key];
        }
        return $value;
    }
    private function parseEnvPlaceholders(array $config): array
    {
        array_walk_recursive($config, function (&$value) {
            if (preg_match('/\${(\w+)(:-([^}]+))?}/', $value, $matches)) {
                $envValue = getenv($matches[1]);
                $value = $envValue !== false ? $envValue : ($matches[3] ?? '');
            }
        });
        return $config;
    }
}