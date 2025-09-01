<?php
declare(strict_types=1);

echo $this->Html->link(
    __('Organizations'),
    ['controller' => 'Organizations', 'action' => 'index'],
    ['class' => 'block px-3 py-2 rounded hover:bg-amber-100'],
);

echo $this->Html->link(
    __('Projects'),
    ['controller' => 'Projects', 'action' => 'index'],
    ['class' => 'block px-3 py-2 rounded hover:bg-amber-100'],
);

echo $this->Html->link(
    __('Issues'),
    ['controller' => 'Issues', 'action' => 'index'],
    ['class' => 'block px-3 py-2 rounded hover:bg-amber-100'],
);

echo $this->Html->link(
    __('Labels'),
    ['controller' => 'Labels', 'action' => 'index'],
    ['class' => 'block px-3 py-2 rounded hover:bg-amber-100'],
);
