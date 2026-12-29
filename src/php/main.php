<?php

function main() {

    setWebDefines();

    if (REQUEST_ROUTE_TOP !== 'api') {
        render();
        return;
    }

    try {
        $ret = routeProc();
        responseJson(['result' => $ret], 200);
    } catch (Exception $e) {
        errorHandle($e);
    }
}

function setWebDefines() {
    $protocol   = isset($_SERVER["https"]) ? 'https' : 'http';
    $domain     =  $protocol . '://' . $_SERVER['HTTP_HOST'];
    $requestUrl = $domain . $_SERVER['REQUEST_URI'];
    $route      = ltrim(str_replace($domain, '', $requestUrl), '/');
    if ($route == '') { $route = 'top'; }
    if ($route === 'favicon.ico') { echo 'test'; exit(); }
    define("WEB_ROOT"      , $domain);
    define("REQUEST_URL"   , $requestUrl);
    define("REQUEST_ROUTE" , $route);
    define("REQUEST_METHOD", $_SERVER["REQUEST_METHOD"]);
    $path = explode('?', REQUEST_ROUTE)[0];
    $paths = explode('/', $path);
    define("REQUEST_ROUTE_TOP" , $paths[0]);
    
    if (REQUEST_ROUTE_TOP === 'api') {
        array_shift($paths);
        define("API_ROUTE" , $paths[0]);
        array_shift($paths);
        define("CONTROLLER_METHOD" , $paths[0]);
    } else {
        define("API_ROUTE" , '');
    }
}

// 画面用のjs・cssの内容を返す（$type: 'js' または 'css'）。対応するファイルがなければ空文字を返す
function getPageFileContents($type) {
    // App.jsのstartと同じく、URLの1階層目からファイル名を決める
    $pageName = ucfirst(REQUEST_ROUTE_TOP === '' ? 'top' : REQUEST_ROUTE_TOP);
    // URL由来の文字列でpages配下以外のファイルを読まないよう、英数字と_以外を含むものは対象外にする
    if (!preg_match('/^[A-Z][A-Za-z0-9_]*$/D', $pageName)) {
        return '';
    }
    $filePath = 'src/' . $type . '/pages/' . $pageName . '.' . $type;
    return file_exists($filePath) ? file_get_contents($filePath) . "\n" : '';
}

function render() {
    $css = file_get_contents('src/css/app.css') . "\n";
    $css .= file_get_contents('src/css/modal.css') . "\n";
    $css .= getPageFileContents('css');
    $js = file_get_contents('src/js/App.js');
    $jsFiles = glob('src/js/*.js');
    foreach ($jsFiles as $jsFile) {
        if ($jsFile === 'src/js/App.js') {
            continue;
        }
        $js .= file_get_contents($jsFile) . "\n";
    }
    $js .= getPageFileContents('js');
    $js .= 'window.setTimeout(() => { App.start(); }, 100);';

    $html = file_get_contents('src/views/App.html');

    $css = '<style>' . $css . '</style>';
    $js = '<script>' . $js . '</script>';

    $bef = ['<!-- @STYLE@ -->', '<!-- @SCRIPT@ -->'];
    $aft = [$css, $js];

    // 子htmlを置き換えする。
    while (true) {
        if (preg_match_all('/@html\(.*?\)/s', $html, $matches)) {
            Log::debug($matches);
            foreach ($matches[0] as $hit) {
                $fileName = str_replace(['@html(', ')'], '', $hit);
                $filePath = 'src/html/' . $fileName . '.html';
                if (file_exists($filePath)) {
                    $bef[] = $hit;
                    $aft[] = file_get_contents($filePath);
                } else {
                    Log::debug('not found:' . $filePath);
                }
            }
        }
        if (count($bef) !== 0) {
            $html = str_replace($bef, $aft, $html);
            $bef = [];
            $aft = [];
        } else {
            break;
        }
    }

    $VIEW = [];
    foreach (glob('src/views/*.html') as $filePath) {
        $fileName = basename($filePath);
        if ($fileName === 'App.html') {
            continue;
        }

        $key = str_replace('.html', '', $fileName);
        $VIEW[$key] = file_get_contents($filePath);
    }

    $v = $VIEW[REQUEST_ROUTE] ?? '404';
    $html = str_replace(
        ['@WEB_ROOT@', '<!-- @PAGE@ -->'],
        [WEB_ROOT, $v],
        $html
    );
    echo $html;
}
