<?php

use Freekattema\Wp\Components\Component;

final class ProductTab extends Component {
    function get_template(): string
    {
        return __DIR__ . '/ProductTab.template.php';
    }
}
