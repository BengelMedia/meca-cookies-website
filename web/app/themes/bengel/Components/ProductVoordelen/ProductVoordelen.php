<?php

use Freekattema\Wp\Components\Component;

final class ProductVoordelen extends Component {
    function get_template(): string
    {
        return __DIR__ . '/ProductVoordelen.template.php';
    }
}
