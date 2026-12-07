<?php

use Freekattema\Wp\Components\Component;

final class ProductBalk extends Component {
    function get_template(): string
    {
        return __DIR__ . '/ProductBalk.template.php';
    }
}
