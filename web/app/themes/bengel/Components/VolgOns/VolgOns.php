<?php

use Freekattema\Wp\Components\Component;

final class VolgOns extends Component {
    function get_template(): string
    {
        return __DIR__ . '/VolgOns.template.php';
    }
}
