<?php

class Storage
{
    public static function getTopFolderContents()
    {
        $dir = config('STORAGE_DIR');
        if (!is_dir($dir)) {
            return [];
        }

        $items = scandir($dir);
        if ($items === false) {
            return [];
        }

        return array_values(array_diff($items, ['.', '..']));
    }
}

