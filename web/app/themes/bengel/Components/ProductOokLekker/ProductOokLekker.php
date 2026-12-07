<?php

use Freekattema\Wp\Components\Component;

final class ProductOokLekker extends Component {
    function get_template(): string
    {
        return __DIR__ . '/ProductOokLekker.template.php';
    }
}
