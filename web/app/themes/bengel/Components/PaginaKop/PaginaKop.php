<?php

use Freekattema\Wp\Components\Component;

final class PaginaKop extends Component {
    function get_template(): string
    {
        return __DIR__ . '/PaginaKop.template.php';
    }
}
