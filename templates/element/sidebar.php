<?php
declare(strict_types=1);
$menu = [
    'Organizations' => ['controller' => 'Organizations', 'action' => 'index'],
    'Projects' => ['controller' => 'Projects', 'action' => 'index'],
    'Issues' => ['controller' => 'Issues', 'action' => 'index'],
    'Labels' => ['controller' => 'Labels', 'action' => 'index'],
];

$currentTarget = [
    'controller' => $this->request->getParam('controller'),
];
foreach ($menu as $label => $target) {
    $className = 'block px-3 py-2 rounded hover:bg-amber-100';
    if (array_intersect_key($target, $currentTarget) == $currentTarget) {
        $className .= ' bg-yellow-100';
    }
    echo $this->Html->link($label, $target, ['class' => $className]);
}
