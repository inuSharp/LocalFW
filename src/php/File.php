<?php

function getTopFolders($path)
{
    $folders = [];
    foreach (scandir($path) as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        
        if (is_dir($path . DIRECTORY_SEPARATOR . $item)) {
            $folders[] = $item;
        }
    }
    return $folders;
}

// パスではなくフォルダ名のみの一覧
function getTopFolderNames()
{
    $folders = glob(config('STORAGE_DIR') . '/*', GLOB_ONLYDIR);
    $list = [];
    foreach ($folders as $folder) {
        $list[] = basename($folder);
    }
    return $list;
}

function getFileLists(
    string $folder,
    string $filterWord = '',
    array $exceptPregs = [],
    int $order = 0,
    ?int $maxFileCount = null
): array {

    if (!is_dir($folder)) {
        throw new Exception("Not found folder: " . $folder);
    }

    $lists = [];

    if ($maxFileCount === null) {
        scanDirRecursive($folder, $filterWord, $exceptPregs, $order, $lists, PHP_INT_MAX);
        return [$lists, false];
    }

    $limit = $maxFileCount + 1;
    scanDirRecursive($folder, $filterWord, $exceptPregs, $order, $lists, $limit);

    $isOver = count($lists) > $maxFileCount;
    if ($isOver) {
        $lists = array_slice($lists, 0, $maxFileCount);
    }

    return [$lists, $isOver];
}

function scanDirRecursive($folder, $filterWord, $exceptPregs, $order, &$lists, $limit)
{
    if (count($lists) >= $limit) {
        return;
    }

    $files = scandir($folder, $order);

    foreach ($files as $file) {

        if (count($lists) >= $limit) {
            return;
        }

        if (
            $file === '.' ||
            $file === '..' ||
            $file === '.svn' ||
            $file === '.git' ||
            $file === 'vendor' ||
            $file === 'node_modules'
        ) {
            continue;
        }

        foreach ($exceptPregs as $preg) {
            if ($preg === '') {
                throw new Exception('無効な正規表現');
            }
            if (preg_match($preg, $file)) {
                continue 2;
            }
        }

        $path = $folder . DIRECTORY_SEPARATOR . $file;

        if (is_dir($path)) {

            $imageSet = $path . DIRECTORY_SEPARATOR . 'image_set';

            if (is_dir($imageSet)) {
                $lists[] = $imageSet;
            } else {
                scanDirRecursive($path, $filterWord, $exceptPregs, $order, $lists, $limit);
            }

        } else {

            if (
                $filterWord !== '' &&
                !str_starts_with($file, 'cache') &&
                strpos($file, $filterWord) === false
            ) {
                continue;
            }

            $lists[] = $path;
        }
    }
}
