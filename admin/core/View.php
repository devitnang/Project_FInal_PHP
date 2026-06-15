<?php
/**
 * SETEC Library — View Renderer
 * Simple template engine that renders PHP view files with extracted data.
 */

class View
{
    /** @var string Base directory for view files */
    private static string $viewsDir = '';

    /**
     * Set the base views directory (called once during bootstrap).
     */
    public static function setViewsDir(string $dir): void
    {
        self::$viewsDir = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR;
    }

    /**
     * Render a view file.
     *
     * @param string $view  View name using dot-notation (e.g., 'partials.sidebar')
     * @param array  $data  Associative array of variables to extract into the view scope
     */
    public static function render(string $view, array $data = []): void
    {
        $file = self::$viewsDir . str_replace('.', DIRECTORY_SEPARATOR, $view) . '.php';

        if (!file_exists($file)) {
            throw new RuntimeException("View not found: {$view} ({$file})");
        }

        extract($data, EXTR_SKIP);
        include $file;
    }

    /**
     * Capture a view's output as a string instead of echoing it.
     *
     * @param string $view  View name using dot-notation
     * @param array  $data  Variables to pass
     * @return string       Rendered HTML
     */
    public static function capture(string $view, array $data = []): string
    {
        ob_start();
        self::render($view, $data);
        return ob_get_clean();
    }
}
