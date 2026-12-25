<?php

declare(strict_types=1);

class Page
{
    private string $template;

    public function __construct(string $template)
    {
        $this->template = $template;
    }

    public function Render(array $data): string
    {
        $content = file_get_contents($this->template);

        if ($content === false) {
            throw new RuntimeException('Cannot read page template');
        }

        $replacements = [];
        foreach ($data as $key => $value) {
            $replacements['{{ ' . $key . ' }}'] = (string) $value;
        }

        return strtr($content, $replacements);
    }
}
