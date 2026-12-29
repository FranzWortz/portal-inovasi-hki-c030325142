<?php

$compiledViews = $_ENV['VIEW_COMPILED_PATH'] ?? $_SERVER['VIEW_COMPILED_PATH'] ?? '/tmp/views';
if (! is_dir($compiledViews)) {
    @mkdir($compiledViews, 0777, true);
}

require __DIR__.'/../public/index.php';
