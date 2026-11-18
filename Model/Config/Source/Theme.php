<?php

declare(strict_types=1);

namespace Edifference\In3OnsiteMessaging\Model\Config\Source;

use Magento\Framework\Data\OptionSourceInterface;

/**
 * @copyright (c) eDifference 2022
 */
class Theme implements OptionSourceInterface
{
    /**
     * Return array of options as value-label pairs
     *
     * @return array
     */
    public function toOptionArray(): array
    {
        return [
            ['value' => 'light', 'label' => __('Light Theme')],
            ['value' => 'dark', 'label' => __('Dark Theme')],
        ];
    }
}
