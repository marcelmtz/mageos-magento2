<?php
/**
 * Copyright © Mage-OS. All rights reserved.
 * See COPYING.txt for license details.
 */
declare(strict_types=1);

namespace Magento\Framework\View\Layout;

/**
 * Reports whether a layout build is in progress.
 *
 * @api
 */
interface BuildStateInterface
{
    /**
     * Whether build() is currently running
     *
     * @return bool
     */
    public function isBuilding(): bool;
}
