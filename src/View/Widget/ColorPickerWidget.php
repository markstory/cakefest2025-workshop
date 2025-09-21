<?php
declare(strict_types=1);

namespace App\View\Widget;

use App\Model\Enum\AppColors;
use Cake\View\Form\ContextInterface;
use Cake\View\StringTemplate;
use Cake\View\View;
use Cake\View\Widget\BasicWidget;

class ColorPickerWidget extends BasicWidget
{
    /**
     * Data defaults.
     *
     * @var array<string, mixed>
     */
    protected array $defaults = [
        'name' => '',
        'disabled' => null,
        'val' => null,
        'tabindex' => '-1',
        'showName' => true,
        'templateVars' => [],
    ];

    public function __construct(private StringTemplate $templates, private View $view)
    {
    }

    public function render(array $data, ContextInterface $context): string
    {
        $data = $this->mergeDefaults($data, $context);
        $colors = AppColors::cases();
        $selected = $data['val'] ?? null;
        unset($data['data-validity-message'], $data['oninvalid'], $data['oninput']);

        $options = [];
        foreach ($colors as $color) {
            $optionBody = $this->templates->format('colorPickerIcon', [
                'color' => $color->tailwindName(),
            ]);
            if (isset($data['showName']) && $data['showName']) {
                $optionBody .= ' ' . h($color->value);
            }
            $optAttrs = [
                'checked' => $color->value == $selected,
            ];

            $options[] = $this->templates->format('colorPickerOption', [
                'name' => $data['name'],
                'value' => $color->value,
                'text' => $optionBody,
                'attrs' => $this->templates->formatAttributes($optAttrs, ['text', 'value']),
            ]);
        }

        $hidden = $this->templates->format('input', [
            'name' => $data['name'],
            'value' => $selected,
            'type' => 'hidden',
        ]);
        $attrs = $this->templates->formatAttributes($data);

        return $this->templates->format('colorPickerContainer', [
            'templateVars' => $data['templateVars'],
            'attrs' => $attrs,
            'hidden' => $hidden,
            'options' => implode('', $options),
        ]);
    }

    public function secureFields(array $data): array
    {
        return [$data['name']];
    }
}
