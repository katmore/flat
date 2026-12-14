<?php
// Resolve without existing locks/vendors, then audit fresh and committed graphs.
if (error_reporting() !== E_ALL) throw new RuntimeException('The resolution check requires E_ALL');
$root = dirname(__DIR__, 2);
$runtime = json_decode(file_get_contents($root.'/tests/docker/runtime/composer.json'), true, 512, JSON_THROW_ON_ERROR);
$tools = json_decode(file_get_contents($root.'/tests/docker/tools/composer.json'), true, 512, JSON_THROW_ON_ERROR);
foreach ([$runtime, $tools] as $manifest) {
    if (!empty($manifest['config']['audit']['ignore'])) {
        throw new RuntimeException('PHP 8.1 dependency resolution must not except security advisories');
    }
}
$consumer = [
    'name'=>'flat-test/fresh-consumer',
    'version'=>'1.0.0',
    'repositories'=>[['type'=>'path', 'url'=>$root, 'options'=>['versions'=>['katmore/flat'=>'dev-php-8.1']]]],
    'require'=>['katmore/flat'=>'dev-php-8.1'],
    // A default install must work without the optional database and queue extensions.
    'config'=>['platform'=>['php'=>$runtime['config']['platform']['php'], 'ext-mongodb'=>false, 'ext-sockets'=>false]],
];
// Autoload paths do not affect resolution; avoid the build-stage /app layout.
unset($runtime['autoload'], $tools['autoload']);
$runtime['name'] = 'flat-test/fresh-runtime';
$runtime['version'] = '1.0.0';
$tools['name'] = 'flat-test/locked-tools';
$tools['version'] = '1.0.0';
$work = sys_get_temp_dir().'/flat-resolution-'.bin2hex(random_bytes(8));
mkdir($work);
function run_composer(array $arguments, string $directory): array {
    $command = array_merge([getenv('FLAT_TEST_COMPOSER') ?: 'composer'], $arguments);
    $process = proc_open($command, [0=>['file','/dev/null','r'], 1=>['file',$directory.'/output','w'], 2=>['file',$directory.'/stderr','w']], $pipes, $directory);
    if (!is_resource($process)) throw new RuntimeException('Cannot run Composer');
    $status = proc_close($process);
    return [$status, file_get_contents($directory.'/output'), file_get_contents($directory.'/stderr')];
}
function audit_graph(string $label, string $directory): void {
    [$status, $output, $error] = run_composer(['audit', '--locked', '--format=json', '--abandoned=fail', '--no-interaction'], $directory);
    if (trim($error) !== '') {
        throw new RuntimeException($label." audit emitted diagnostics:\n".$error);
    }
    $audit = json_decode($output, true, 512, JSON_THROW_ON_ERROR);
    if (!array_key_exists('advisories', $audit) || !empty($audit['advisories']) || !empty($audit['ignored-advisories'])) {
        throw new RuntimeException($label." has security advisories or ignored advisories:\n".$output.$error);
    }
    if (!empty($audit['filter']) || !empty($audit['cooldown'])) {
        throw new RuntimeException($label." has dependency policy findings:\n".$output.$error);
    }
    $abandoned = array_keys($audit['abandoned'] ?? []);
    // Pinned Composer 2.11 returns status 1 for any audited issue. Only the
    // already reported abandonment may explain it after the checks above.
    if ($status !== ($abandoned ? 1 : 0)) {
        throw new RuntimeException($label.' audit failed ('.$status."):\n".$output.$error);
    }
    echo $label.': no security advisories or exceptions'.($abandoned ? '; abandoned: '.implode(', ', $abandoned) : '')."\n";
}
try {
    foreach (['fresh consumer'=>$consumer, 'fresh runtime'=>$runtime] as $label=>$manifest) {
        if (is_file($work.'/composer.lock')) unlink($work.'/composer.lock');
        file_put_contents($work.'/composer.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR)."\n");
        $args = ['update', '--no-install', '--no-interaction', '--no-progress', '--no-plugins', '--no-scripts'];
        // Only the full test runtime needs sockets. The PHP image verifies it.
        if ($label === 'fresh runtime') $args[] = '--ignore-platform-req=ext-sockets';
        [$status, $output, $error] = run_composer($args, $work);
        if ($status !== 0 || !is_file($work.'/composer.lock')) {
            throw new RuntimeException($label.' failed to resolve from scratch ('.$status."):\n".$output.$error);
        }
        if ($label === 'fresh consumer') {
            $lock = json_decode(file_get_contents($work.'/composer.lock'), true, 512, JSON_THROW_ON_ERROR);
            $optional = ['php-amqplib/php-amqplib', 'azuyalabs/yasumi', 'mongodb/mongodb', 'alcaeus/mongo-php-adapter'];
            $unexpected = array_intersect($optional, array_column($lock['packages'], 'name'));
            if ($unexpected) throw new RuntimeException('Default install pulled in '.implode(', ', $unexpected));
        }
        audit_graph($label, $work);
    }
    foreach (['runtime'=>$runtime, 'tools'=>$tools] as $label=>$manifest) {
        file_put_contents($work.'/composer.json', json_encode($manifest, JSON_THROW_ON_ERROR));
        copy($root.'/tests/docker/'.$label.'/composer.lock', $work.'/composer.lock');
        audit_graph('locked '.$label, $work);
    }
} finally {
    foreach (glob($work.'/*') as $file) unlink($file);
    rmdir($work);
}
