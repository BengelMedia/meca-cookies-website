<?php

use Freekattema\Wp\Components\Component;

final class PaginaNietGevonden extends Component {
    function get_template(): string
    {
        return __DIR__ . '/PaginaNietGevonden.template.php';
    }
}
