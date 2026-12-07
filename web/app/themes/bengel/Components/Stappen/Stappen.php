<?php

use Freekattema\Wp\Components\Component;

final class Stappen extends Component {
    function get_template(): string
    {
        return __DIR__ . '/Stappen.template.php';
    }
}
