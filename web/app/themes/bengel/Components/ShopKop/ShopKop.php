<?php

use Freekattema\Wp\Components\Component;

final class ShopKop extends Component {
    function get_template(): string
    {
        return __DIR__ . '/ShopKop.template.php';
    }
}
