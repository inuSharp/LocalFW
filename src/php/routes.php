<?php

// apiのエンドポイントになる関数は必ずreturnでデータを返す。
// returnしたものを {result: return value } の形で返す
// 画面はurlをみて動的にhtmlを返すためroutesへの追加は不要。src/viewsにファイルを作成する

$routes = [
    '/api/top/index' => 'findTopData',

    // sample
    '/api/sample/string' => 'findSampleString',
    '/api/sample/array' => 'fetchSampleArray',
];
