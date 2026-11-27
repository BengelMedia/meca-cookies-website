<?php

use Freekattema\Wp\Components\Component;

final class Inhoud extends Component {
    function get_template(): string
    {
        return __DIR__ . '/Inhoud.template.php';
    }
}
