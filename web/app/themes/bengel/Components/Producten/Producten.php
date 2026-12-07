<?php

use Freekattema\Wp\Components\Component;

final class Producten extends Component {
    function get_template(): string
    {
        return __DIR__ . '/Producten.template.php';
    }
}
