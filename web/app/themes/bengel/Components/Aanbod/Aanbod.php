<?php

use Freekattema\Wp\Components\Component;

final class Aanbod extends Component {
    function get_template(): string
    {
        return __DIR__ . '/Aanbod.template.php';
    }
}
