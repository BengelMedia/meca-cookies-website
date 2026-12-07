<?php

use Freekattema\Wp\Components\Component;

final class Bedankt extends Component {
    function get_template(): string
    {
        return __DIR__ . '/Bedankt.template.php';
    }
}
