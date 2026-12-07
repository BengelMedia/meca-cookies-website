<?php

use Freekattema\Wp\Components\Component;

final class ProductKaart extends Component {
    function get_template(): string
    {
        return __DIR__ . '/ProductKaart.template.php';
    }
}
