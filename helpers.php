<?php
require_once __DIR__ . '/Auth.php';

function base_url(): string {
    $config = require __DIR__ . '/../config/config.php';
    return rtrim($config['app']['base_url'], '/');
}

function redirect(string $path) {
    header('Location: ' . base_url() . $path);
    exit;
}

function h($str) { return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8'); }

function select_options(array $options, $selected) {
    $html = '';
    foreach ($options as $value => $label) {
        $sel = ($value == $selected) ? ' selected' : '';
        $html .= "<option value='" . h($value) . "'{$sel}>" . h($label) . "</option>";
    }
    return $html;
}