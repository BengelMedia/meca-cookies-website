<?php

use Freekattema\Wp\Components\Component;

final class Kruimelpad extends Component {
    function get_template(): string
    {
        return __DIR__ . '/Kruimelpad.template.php';
    }
}
