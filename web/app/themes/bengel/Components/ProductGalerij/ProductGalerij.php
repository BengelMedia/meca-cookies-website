<?php

use Freekattema\Wp\Components\Component;

final class ProductGalerij extends Component {
    function get_template(): string
    {
        return __DIR__ . '/ProductGalerij.template.php';
    }
}
