<?php

$requiredParsedown = false;
$markdown = null;
function parseMarkdown($text)
{
    // global $requiredParsedown, $markdown;

    // if (!$requiredParsedown) {
    //     $requiredParsedown = true;
    // }

    // if (!$markdown) {
    //     $markdown = new Parsedown();
    // }
    // return $markdown->text($text);
    return simpleMarkdownParser($text);
}

function singularByPlural($plural) { if ($plural === '') {return '';} $irregular_rules = array( 'men' => 'man', 'seamen' => 'seaman', 'snowmen' => 'snowman', 'women' => 'woman', 'people' => 'person', 'children' => 'child', 'sexes' => 'sex', 'moves' => 'move', 'databases' => 'database', 'feet' => 'foot', 'cruces' => 'crux', 'oases' => 'oasis', 'phenomena' => 'phenomenon', 'teeth' => 'tooth', 'geese' => 'goose', 'atlases' => 'atlas', 'corpuses' => 'corpus', 'genies' => 'genie', 'genera' => 'genus', 'graffiti' => 'graffito', 'loaves' => 'loaf', 'mythoi' => 'mythos', 'niches' => 'niche', 'numina' => 'numen', 'octopuses' => 'octopus', 'opuses' => 'opus', 'penises' => 'penis', 'equipment' => 'equipment', 'information' => 'information', 'rice' => 'rice', 'money' => 'money', 'species' => 'species', 'series' => 'series', 'fish' => 'fish', 'sheep' => 'sheep', 'swiss' => 'swiss', ); $singular_rules = array( '(quiz)zes$' => '$1', '(matr)ices$' => '$1ix', '(vert|ind)ices$' => '$1ex', '^(ox)en' => '$1', '(alias|status)es$' => '$1', '(octop|vir)i$' => '$1us', '(cris|ax|test)es$' => '$1is', '(shoe)s$' => '$1', '(o)es$' => '$1', '(bus)es$' => '$1', '([m|l])ice$' => '$1ouse', '(x|ch|ss|sh)es$' => '$1', 'movies$' => 'movie', 'series$' => 'series', '([^aeiouy]|qu)ies$' => '$1y', '([lr])ves$' => '$1f', '(tive)s$' => '$1', '(hive)s$' => '$1', '([^f])ves$' => '$1fe', '(^analy)ses$' => '$1sis', '(analy|ba|diagno|parenthe|progno|synop|the)ses$' => '$1sis', '([ti])a$' => '$1um', '(n)ews$' => '$1ews', '(.)s$' => '$1', ); $singular = $plural; if (array_key_exists(strtolower($plural), $irregular_rules)) { $singular = $irregular_rules[strtolower($plural)]; } else { foreach($singular_rules as $key => $value) { if (preg_match('/' . $key . '/', $plural)) { $singular = preg_replace('/' . $key . '/', $value, $plural); break; } } } return $singular; }
function camelize($str) { return lcfirst(strtr(ucwords(strtr($str, ['_' => ' '])), [' ' => ''])); }
function toPascal($text) { return ucfirst(camelize(singularByPlural($text))); }

function base64url_encode(string $data): string {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64url_decode(string $data): string {
    $replaced = strtr($data, '-_', '+/');
    $padding = strlen($replaced) % 4;
    if ($padding > 0) {
        $replaced .= str_repeat('=', 4 - $padding);
    }
    return base64_decode($replaced);
}
