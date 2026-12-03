<?php

/**
 * Driver Herd/Valet pour le développement local. Herd le charge depuis la racine
 * du dossier servi (principal ou worktree). Exclu du paquet de livraison
 * (deploy/preprod/build-preprod.ps1) : il ne sert à rien sur Apache.
 *
 * Le driver Basic de Herd ne gère pas les URL « script.php/chemin » :
 * /adminXXX/index.php/improve/modules/manage retombait sur le index.php du front (404).
 * Ce driver sert le script PHP existant et lui passe le reste en PATH_INFO,
 * comme le fait Apache pour les pages Symfony du back-office PrestaShop.
 * Il ajoute aussi la barre finale aux dossiers, comme Apache.
 */
class LocalValetDriver extends Valet\Drivers\BasicValetDriver
{
    public function frontControllerPath(string $sitePath, string $siteName, string $uri): ?string
    {
        // Comme Apache (DirectorySlash) : /adminXXX → /adminXXX/. Sans cela, la redirection
        // relative « index.php?controller=... » du BO partait vers le index.php du front.
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH) ?: '';
        if ($uri !== '/' && substr($path, -1) !== '/' && is_dir($sitePath.$uri)) {
            $query = $_SERVER['QUERY_STRING'] ?? '';
            header('Location: '.$path.'/'.($query !== '' ? '?'.$query : ''), true, 301);
            exit;
        }

        if (preg_match('#^(.+?\.php)(/.*)$#', $uri, $m) && $this->isActualFile($sitePath.$m[1])) {
            $script = $sitePath.$m[1];
            $_SERVER['SCRIPT_FILENAME'] = $script;
            $_SERVER['SCRIPT_NAME'] = $m[1];
            $_SERVER['PHP_SELF'] = $m[1].$m[2];
            $_SERVER['PATH_INFO'] = $m[2];
            $_SERVER['DOCUMENT_ROOT'] = $sitePath;

            return $script;
        }

        return parent::frontControllerPath($sitePath, $siteName, $uri);
    }
}
