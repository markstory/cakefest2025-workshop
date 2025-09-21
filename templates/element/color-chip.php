<?php
/**
 * @var \App\Model\Enum\AppColors $color
 * @var bool|null $text Whether to show the text of the color name
 */
$text = $text ?? true;
echo $this->Form->templater()->format('colorPickerIcon', ['color' => $color->tailwindName()]);
if ($text) {
    echo ' ' . h($color->value);
}
