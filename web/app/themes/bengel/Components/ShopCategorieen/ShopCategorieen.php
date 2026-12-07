<?php

use Freekattema\Wp\Components\Component;

final class ShopCategorieen extends Component {
    function get_template(): string
    {
        return __DIR__ . '/ShopCategorieen.template.php';
    }
}
