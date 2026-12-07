<?php

use Freekattema\Wp\Components\Component;

final class Bestelpagina extends Component {
    function get_template(): string
    {
        return __DIR__ . '/Bestelpagina.template.php';
    }
}
