<?php declare(strict_types=1);

namespace AnalyticsSnippet\Stdlib;

/**
 * Check if a url path is excluded from the tracking.
 *
 * Same syntax as the exception paths of the module Bot Challenge: a path is a
 * prefix, a leading star matches the end of any path, and a star inside
 * matches any characters.
 */
class ExcludedPaths
{
    public static function match(string $path, array $excludedPaths): bool
    {
        foreach ($excludedPaths as $excludedPath) {
            $excludedPath = (string) $excludedPath;
            if ($excludedPath !== '' && $excludedPath[0] === '*') {
                $segment = rtrim(substr($excludedPath, 1), '/');
                if ($segment === '') {
                    continue;
                }
                if (strpos($segment, '*') !== false) {
                    if (fnmatch('*' . $segment, $path) || fnmatch('*' . $segment . '/*', $path)) {
                        return true;
                    }
                    continue;
                }
                if (substr($path, -strlen($segment)) === $segment
                    || strpos($path, $segment . '/') !== false
                ) {
                    return true;
                }
                continue;
            }
            $excludedPath = rtrim($excludedPath, '/');
            if ($excludedPath === '') {
                continue;
            }
            if ($path === $excludedPath
                || strpos($path, $excludedPath . '/') === 0
            ) {
                return true;
            }
        }
        return false;
    }
}
