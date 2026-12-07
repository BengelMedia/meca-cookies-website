<?php

use Freekattema\Wp\Components\Component;

final class WinkelmandLeeg extends Component {
    function get_template(): string
    {
        return __DIR__ . '/WinkelmandLeeg.template.php';
    }
}
