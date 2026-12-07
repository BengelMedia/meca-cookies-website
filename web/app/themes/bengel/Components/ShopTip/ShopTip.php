<?php

use Freekattema\Wp\Components\Component;

final class ShopTip extends Component {
    function get_template(): string
    {
        return __DIR__ . '/ShopTip.template.php';
    }
}
