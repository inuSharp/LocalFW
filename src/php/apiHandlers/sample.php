<?php


function findSampleString()
{
    return 'test';
}

function fetchSampleArray()
{
    $topFolders = Storage::getTopFolderContents();
    return [
        'data' => $topFolders,
    ];
}
