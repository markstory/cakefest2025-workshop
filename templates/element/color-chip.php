<?php
/**
 * @var \App\Model\Enum\AppColors $color
 */
echo $this->Form->templater()->format('colorPickerIcon', ['color' => $color->tailwindName()]);
echo ' ' . h($color->value);
